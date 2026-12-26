<?php

namespace App\Services;

use App\Models\User;
use App\Models\UserPendingEmailChange;
use Illuminate\Http\Request;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Throwable;

class PendingEmailChangeService
{
    private const CODE_TTL_MINUTES = 10;
    private const RESEND_COOLDOWN_SECONDS = 60;
    private const MAX_SENDS_PER_HOUR = 3;
    private const MAX_CODE_ATTEMPTS = 5;
    private const MAX_VERIFY_ATTEMPTS_PER_WINDOW = 10;

    public function __construct(
        private readonly AccountSecurityEventService $securityEvents,
        private readonly UserLoginActivityService $loginActivity,
    ) {
    }

    /** Start or replace a pending email change. The active login email is not modified. */
    public function requestChange(User $user, string $email, Request $request): array
    {
        UserPendingEmailChange::query()->where('expires_at', '<=', now())->delete();
        $email = Str::lower(trim($email));

        if ($email === Str::lower((string) $user->email)) {
            $this->cancelPending($user, $request);

            return ['status' => 'unchanged'];
        }

        $rateLimitKey = $this->sendRateLimitKey($user, $request);

        if (RateLimiter::tooManyAttempts($rateLimitKey, self::MAX_SENDS_PER_HOUR)) {
            $this->securityEvents->record($request, 'email_change_rate_limited', 'high', $user, $email, $user->email);

            return ['status' => 'rate_limited', 'seconds' => RateLimiter::availableIn($rateLimitKey)];
        }

        if ($this->emailAlreadyInUse($email, $user)) {
            $this->securityEvents->record($request, 'email_change_duplicate_rejected', 'warning', $user, $email, $user->email);

            return ['status' => 'email_in_use'];
        }

        $existing = UserPendingEmailChange::query()->where('user_id', $user->id)->first();

        if ($existing && $existing->sent_at && $existing->sent_at->copy()->addSeconds(self::RESEND_COOLDOWN_SECONDS)->isFuture()) {
            return [
                'status' => 'cooldown',
                'seconds' => max(1, $existing->sent_at->copy()->addSeconds(self::RESEND_COOLDOWN_SECONDS)->diffInSeconds(now())),
            ];
        }

        return $this->issueCode($user, $email, $request, $existing);
    }

    /** Resend the code only to the email already pending for this account. */
    public function resend(User $user, Request $request): array
    {
        $pending = UserPendingEmailChange::query()->where('user_id', $user->id)->first();

        if (! $pending) {
            return ['status' => 'missing'];
        }

        $rateLimitKey = $this->sendRateLimitKey($user, $request);

        if (RateLimiter::tooManyAttempts($rateLimitKey, self::MAX_SENDS_PER_HOUR)) {
            $this->securityEvents->record($request, 'email_change_rate_limited', 'high', $user, $pending->pending_email, $user->email);

            return ['status' => 'rate_limited', 'seconds' => RateLimiter::availableIn($rateLimitKey)];
        }

        if ($pending->sent_at && $pending->sent_at->copy()->addSeconds(self::RESEND_COOLDOWN_SECONDS)->isFuture()) {
            return [
                'status' => 'cooldown',
                'seconds' => max(1, $pending->sent_at->copy()->addSeconds(self::RESEND_COOLDOWN_SECONDS)->diffInSeconds(now())),
            ];
        }

        return $this->issueCode($user, $pending->pending_email, $request, $pending);
    }

    /** Verify a pending address and atomically make it the active login email. */
    public function verify(User $user, string $code, Request $request): array
    {
        $rateLimitKey = 'email-change-verify:'.$user->id.':'.$request->ip();

        if (RateLimiter::tooManyAttempts($rateLimitKey, self::MAX_VERIFY_ATTEMPTS_PER_WINDOW)) {
            $this->securityEvents->record($request, 'email_change_rate_limited', 'high', $user);

            return ['status' => 'rate_limited', 'seconds' => RateLimiter::availableIn($rateLimitKey)];
        }

        RateLimiter::hit($rateLimitKey, 600);

        $result = DB::transaction(function () use ($user, $code, $request): array {
            $pending = UserPendingEmailChange::query()
                ->where('user_id', $user->id)
                ->lockForUpdate()
                ->first();

            if (! $pending) {
                return ['status' => 'missing'];
            }

            if ($pending->expires_at->isPast()) {
                $this->securityEvents->record($request, 'email_change_otp_expired', 'warning', $user, $pending->pending_email, $user->email);

                return ['status' => 'expired', 'email' => $pending->pending_email];
            }

            if ((int) $pending->attempts >= self::MAX_CODE_ATTEMPTS) {
                return ['status' => 'locked', 'email' => $pending->pending_email];
            }

            if (! Hash::check($code, $pending->code_hash)) {
                $pending->attempts = (int) $pending->attempts + 1;
                $pending->save();

                $this->securityEvents->record(
                    $request,
                    'email_change_otp_failed',
                    $pending->attempts >= self::MAX_CODE_ATTEMPTS ? 'high' : 'warning',
                    $user,
                    $pending->pending_email,
                    $user->email,
                    ['failed_attempts' => $pending->attempts]
                );

                return [
                    'status' => $pending->attempts >= self::MAX_CODE_ATTEMPTS ? 'locked' : 'incorrect',
                    'email' => $pending->pending_email,
                ];
            }

            if ($this->emailAlreadyInUse($pending->pending_email, $user)) {
                $this->securityEvents->record($request, 'email_change_duplicate_rejected', 'high', $user, $pending->pending_email, $user->email);
                $pending->delete();

                return ['status' => 'email_in_use'];
            }

            $oldEmail = (string) $user->email;
            $newEmail = (string) $pending->pending_email;
            $nextSessionVersion = ((int) ($user->session_version ?? 1)) + 1;

            $user->forceFill([
                'email' => $newEmail,
                'email_verified_at' => now(),
                'session_version' => $nextSessionVersion,
                'remember_token' => Str::random(60),
            ])->save();

            DB::table('email_verification_codes')->where('user_id', $user->id)->delete();
            DB::table('password_reset_tokens')->whereIn('email', [$oldEmail, $newEmail])->delete();
            $pending->delete();

            $this->securityEvents->record(
                $request,
                'email_change_completed',
                'info',
                $user,
                $newEmail,
                $oldEmail,
                ['session_version_rotated' => true, 'email_verified' => true]
            );

            return ['status' => 'verified', 'old_email' => $oldEmail, 'new_email' => $newEmail];
        });

        if (($result['status'] ?? null) !== 'verified') {
            return $result;
        }

        // Keep the session that completed verification, but revoke all other
        // sessions via the account session-version check on every web request.
        try {
            $this->loginActivity->endSession($request, 'email_changed');
        } catch (Throwable $exception) {
            report($exception);
        }

        $request->session()->regenerate();
        $user->refresh();
        $request->session()->put('auth_session_version', (int) $user->session_version);

        try {
            $this->loginActivity->startSession($request, $user);
        } catch (Throwable $exception) {
            report($exception);
        }

        RateLimiter::clear($rateLimitKey);

        $this->notifyOldAddress($user, $result['old_email'], $result['new_email'], $request);

        return ['status' => 'verified'];
    }

    public function pendingFor(User $user): ?UserPendingEmailChange
    {
        return UserPendingEmailChange::query()->where('user_id', $user->id)->first();
    }

    private function issueCode(User $user, string $email, Request $request, ?UserPendingEmailChange $existing): array
    {
        $email = Str::lower(trim($email));
        if ($this->emailAlreadyInUse($email, $user)) {
            $this->securityEvents->record($request, 'email_change_duplicate_rejected', 'warning', $user, $email, $user->email);

            return ['status' => 'email_in_use'];
        }

        if (! $this->mailTransportCanSafelySendOtp()) {
            $this->securityEvents->record($request, 'email_change_mail_not_configured', 'warning', $user, $email, $user->email);

            return ['status' => 'mail_not_configured'];
        }

        $email = Str::lower(trim($email));
        $isNewAddress = ! $existing || Str::lower((string) $existing->pending_email) !== $email;
        $code = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        $codeHash = Hash::make($code);
        $now = now();

        try {
            UserPendingEmailChange::query()->updateOrCreate(
                ['user_id' => $user->id],
                [
                    'pending_email' => $email,
                    'code_hash' => $codeHash,
                    'attempts' => 0,
                    'expires_at' => $now->copy()->addMinutes(self::CODE_TTL_MINUTES),
                    'sent_at' => $now,
                    'requested_ip' => $request->ip(),
                    'requested_user_agent' => $request->userAgent(),
                ]
            );
        } catch (QueryException $exception) {
            report($exception);
            $sqlState = (string) ($exception->errorInfo[0] ?? $exception->getCode());

            if ($sqlState === '23000') {
                $this->securityEvents->record($request, 'email_change_duplicate_rejected', 'warning', $user, $email, $user->email);

                return ['status' => 'email_in_use'];
            }

            $this->securityEvents->record($request, 'email_change_storage_failed', 'high', $user, $email, $user->email);

            return ['status' => 'storage_failed'];
        } catch (Throwable $exception) {
            report($exception);
            $this->securityEvents->record($request, 'email_change_storage_failed', 'high', $user, $email, $user->email);

            return ['status' => 'storage_failed'];
        }

        // Count the attempt even when the SMTP provider fails, preventing abuse.
        $rateLimitKey = $this->sendRateLimitKey($user, $request);
        RateLimiter::hit($rateLimitKey, 3600);

        try {
            $name = (string) $user->name;
            $appName = (string) config('app.name', 'CC Team Performance');
            $body = "Hello {$name},\n\n"
                ."A request was made to change your {$appName} account email address to {$email}.\n\n"
                ."Your six-digit verification code is: {$code}\n\n"
                .'This code expires in '.self::CODE_TTL_MINUTES." minutes and can be used only once.\n"
                ."Do not share this code with anyone.\n\n"
                .'Your current login email remains unchanged until this code is verified. '
                .'If you did not request this change, ignore this message and contact your administrator.';

            Mail::raw($body, function ($message) use ($email, $appName): void {
                $message->to($email)->subject($appName.' email change verification');
            });
        } catch (Throwable $exception) {
            UserPendingEmailChange::query()
                ->where('user_id', $user->id)
                ->where('code_hash', $codeHash)
                ->delete();
            report($exception);
            $this->securityEvents->record($request, 'email_change_delivery_failed', 'warning', $user, $email, $user->email);

            return ['status' => 'delivery_failed'];
        }

        if ($isNewAddress) {
            $this->notifyOldAddressOfRequest($user, (string) $user->email, $email, $request);
        }

        $this->securityEvents->record(
            $request,
            $isNewAddress ? 'email_change_requested' : 'email_change_otp_resent',
            'info',
            $user,
            $email,
            $user->email,
            ['expires_in_minutes' => self::CODE_TTL_MINUTES]
        );

        return ['status' => 'sent', 'email' => $email];
    }

    private function notifyOldAddressOfRequest(User $user, string $oldEmail, string $newEmail, Request $request): void
    {
        if (! $this->mailTransportCanSafelySendOtp()) {
            $this->securityEvents->record($request, 'email_change_request_notification_failed', 'warning', $user, $newEmail, $oldEmail);

            return;
        }

        try {
            $appName = (string) config('app.name', 'CC Team Performance');
            $name = (string) $user->name;
            $body = "Hello {$name},\n\n"
                ."A request was made to change your {$appName} account email address to {$newEmail}.\n\n"
                .'Your current email remains the active login address until the new address is verified. '
                .'If you did not request this change, do not share any verification code and contact your administrator.';

            Mail::raw($body, function ($message) use ($oldEmail, $appName): void {
                $message->to($oldEmail)->subject($appName.' email-change request alert');
            });
        } catch (Throwable $exception) {
            report($exception);
            $this->securityEvents->record($request, 'email_change_request_notification_failed', 'warning', $user, $newEmail, $oldEmail);
        }
    }

    private function notifyOldAddress(User $user, string $oldEmail, string $newEmail, Request $request): void
    {
        if (! $this->mailTransportCanSafelySendOtp()) {
            $this->securityEvents->record($request, 'email_change_old_address_notification_failed', 'warning', $user, $newEmail, $oldEmail);

            return;
        }

        try {
            $appName = (string) config('app.name', 'CC Team Performance');
            $name = (string) $user->name;
            $body = "Hello {$name},\n\n"
                ."The email address on your {$appName} account was successfully changed to {$newEmail}.\n\n"
                .'If you did not make this change, contact your administrator immediately and ask them to secure your account.';

            Mail::raw($body, function ($message) use ($oldEmail, $appName): void {
                $message->to($oldEmail)->subject($appName.' account email changed');
            });
        } catch (Throwable $exception) {
            report($exception);
            $this->securityEvents->record($request, 'email_change_old_address_notification_failed', 'warning', $user, $newEmail, $oldEmail);
        }
    }

    private function cancelPending(User $user, Request $request): void
    {
        $pending = UserPendingEmailChange::query()->where('user_id', $user->id)->first();

        if (! $pending) {
            return;
        }

        $pendingEmail = $pending->pending_email;
        $pending->delete();
        $this->securityEvents->record($request, 'email_change_cancelled', 'info', $user, $pendingEmail, $user->email);
    }

    private function emailAlreadyInUse(string $email, User $user): bool
    {
        $active = DB::table('users')
            ->whereRaw('LOWER(email) = ?', [Str::lower($email)])
            ->where('id', '<>', $user->id)
            ->exists();

        if ($active) {
            return true;
        }

        return DB::table('user_pending_email_changes')
            ->whereRaw('LOWER(pending_email) = ?', [Str::lower($email)])
            ->where('expires_at', '>', now())
            ->where('user_id', '<>', $user->id)
            ->exists();
    }

    private function sendRateLimitKey(User $user, Request $request): string
    {
        return 'email-change-send:'.$user->id.':'.$request->ip();
    }

    private function mailTransportCanSafelySendOtp(): bool
    {
        $mailer = (string) config('mail.default');

        if (in_array($mailer, ['log', 'array'], true)) {
            return false;
        }

        // Laravel's common failover configuration falls back to the log mailer.
        // Never allow an OTP to be written to logs as a fallback transport.
        if ($mailer === 'failover') {
            $fallbacks = (array) config('mail.mailers.failover.mailers', []);
            if (array_intersect($fallbacks, ['log', 'array']) !== []) {
                return false;
            }
        }

        return true;
    }
}
