<?php

namespace App\Http\Requests\Auth;

use App\Models\UserLoginSecurityEvent;
use App\Models\UserPendingEmailChange;
use App\Services\AccountSecurityEventService;
use Illuminate\Auth\Events\Lockout;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Throwable;

class LoginRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
        ];
    }

    /**
     * Attempt to authenticate the request's credentials.
     *
     * @throws ValidationException
     */
    public function authenticate(): void
    {
        $this->ensureIsNotRateLimited();

        $submittedEmail = Str::lower(trim((string) $this->input('email', '')));
        $pendingChange = UserPendingEmailChange::query()
            ->whereRaw('LOWER(pending_email) = ?', [$submittedEmail])
            ->where('expires_at', '>', now())
            ->first();

        if ($pendingChange) {
            app(AccountSecurityEventService::class)->record(
                $this,
                'pending_email_login_attempt',
                'warning',
                $pendingChange->user,
                $submittedEmail,
                (string) ($pendingChange->user?->email ?? ''),
                ['result' => 'rejected_pending_address_is_not_login_identity']
            );
            RateLimiter::hit($this->throttleKey());
            $this->recordSecurityEvent('invalid_credentials');

            throw ValidationException::withMessages([
                'email' => trans('auth.failed'),
            ]);
        }

        if (! Auth::attempt($this->only('email', 'password'), $this->boolean('remember'))) {
            RateLimiter::hit($this->throttleKey());
            $this->recordSecurityEvent('invalid_credentials');

            throw ValidationException::withMessages([
                'email' => trans('auth.failed'),
            ]);
        }

        RateLimiter::clear($this->throttleKey());
    }

    /**
     * Ensure the login request is not rate limited.
     *
     * @throws ValidationException
     */
    public function ensureIsNotRateLimited(): void
    {
        if (! RateLimiter::tooManyAttempts($this->throttleKey(), 5)) {
            return;
        }

        event(new Lockout($this));
        $this->recordSecurityEvent('rate_limited');

        $seconds = RateLimiter::availableIn($this->throttleKey());

        throw ValidationException::withMessages([
            'email' => trans('auth.throttle', [
                'seconds' => $seconds,
                'minutes' => ceil($seconds / 60),
            ]),
        ]);
    }

    /**
     * Store a failed authentication event without storing credentials.
     * Monitoring failures must never prevent the normal login response.
     */
    private function recordSecurityEvent(string $eventType): void
    {
        try {
            $email = Str::lower(trim((string) $this->input('email', '')));
            $email = substr($email, 0, 255);
            $now = now(config('app.timezone', 'Asia/Kolkata'))->toDateTimeString();
            $userId = $email !== ''
                ? DB::table('users')->where('email', $email)->value('id')
                : null;

            UserLoginSecurityEvent::query()->create([
                'user_id' => $userId ? (int) $userId : null,
                'attempted_email' => $email,
                'ip_address' => $this->ip(),
                'user_agent' => $this->userAgent(),
                'event_type' => $eventType,
                'attempted_at' => $now,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        } catch (Throwable $exception) {
            // Login/security telemetry is non-blocking: a tracking-table problem
            // must not turn a failed login into an application error.
            report($exception);
        }
    }

    /**
     * Get the rate limiting throttle key for the request.
     */
    public function throttleKey(): string
    {
        return Str::transliterate(Str::lower($this->string('email')).'|'.$this->ip());
    }
}
