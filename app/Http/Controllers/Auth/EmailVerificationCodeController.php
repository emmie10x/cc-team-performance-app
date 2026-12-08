<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Throwable;

class EmailVerificationCodeController extends Controller
{
    private const CODE_TTL_MINUTES = 10;
    private const RESEND_COOLDOWN_SECONDS = 60;
    private const MAX_SENDS_PER_HOUR = 5;
    private const MAX_CODE_ATTEMPTS = 5;

    /**
     * Send a one-time verification code to the authenticated user's current email.
     */
    public function send(Request $request): RedirectResponse
    {
        $user = $request->user();

        if ($user->email_verified_at !== null) {
            return back()->with('email_verification_status', 'already-verified');
        }

        $email = strtolower(trim((string) $user->email));

        if ($email === '' || ! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return back()->withErrors([
                'email_verification' => 'Your account does not have a valid email address. Update your profile first.',
            ]);
        }

        // Do not silently write verification codes to Laravel's log/array mailer.
        // A log mailer would expose the OTP in application logs.
        if (in_array(config('mail.default'), ['log', 'array'], true)) {
            return back()->withErrors([
                'email_verification' => 'System email is not configured yet. Configure the SMTP settings before requesting a verification code.',
            ]);
        }

        $rateLimitKey = 'email-verification-send:'.$user->id.':'.$request->ip();

        if (RateLimiter::tooManyAttempts($rateLimitKey, self::MAX_SENDS_PER_HOUR)) {
            $seconds = RateLimiter::availableIn($rateLimitKey);

            return back()->withErrors([
                'email_verification' => 'Too many verification-code requests. Please try again in '.max(1, (int) ceil($seconds / 60)).' minute(s).',
            ]);
        }

        $existing = DB::table('email_verification_codes')
            ->where('user_id', $user->id)
            ->first();

        if ($existing && $existing->sent_at) {
            $lastSentAt = Carbon::parse($existing->sent_at);
            $nextSendAt = $lastSentAt->copy()->addSeconds(self::RESEND_COOLDOWN_SECONDS);

            if ($nextSendAt->isFuture()) {
                return back()->withErrors([
                    'email_verification' => 'Please wait '.max(1, $nextSendAt->diffInSeconds(now())).' second(s) before requesting another code.',
                ]);
            }
        }

        $code = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        $codeHash = Hash::make($code);
        $now = now();

        // One active code per user. The email snapshot prevents a code sent to
        // an old address from verifying a subsequently changed email address.
        DB::table('email_verification_codes')->updateOrInsert(
            ['user_id' => $user->id],
            [
                'email' => $email,
                'code_hash' => $codeHash,
                'attempts' => 0,
                'expires_at' => $now->copy()->addMinutes(self::CODE_TTL_MINUTES),
                'sent_at' => $now,
                'created_at' => $existing?->created_at ?? $now,
                'updated_at' => $now,
            ]
        );

        // Count this request even if the SMTP connection fails, so repeated
        // failures cannot be used to hammer the mail provider.
        RateLimiter::hit($rateLimitKey, 3600);

        try {
            $name = (string) $user->name;
            $appName = (string) config('app.name', 'CC Team Performance');

            $body = "Hello {$name},\n\n"
                ."Your {$appName} email verification code is:\n\n"
                ."{$code}\n\n"
                .'This code expires in '.self::CODE_TTL_MINUTES." minutes and can be used only once.\n"
                ."Do not share this code with anyone.\n\n"
                .'If you did not request this code, you can ignore this email.';

            Mail::raw($body, function ($message) use ($email, $appName): void {
                $message->to($email)
                    ->subject($appName.' email verification code');
            });
        } catch (Throwable $exception) {
            // Remove the unusable code if delivery failed. Do not log the OTP.
            DB::table('email_verification_codes')
                ->where('user_id', $user->id)
                ->where('code_hash', $codeHash)
                ->delete();

            report($exception);

            return back()->withErrors([
                'email_verification' => 'The verification email could not be sent. Check the mail connection and try again later.',
            ]);
        }

        return back()->with('email_verification_status', 'verification-code-sent');
    }

    /**
     * Verify the six-digit code for the authenticated user's current email.
     */
    public function verify(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'regex:/^[0-9]{6}$/'],
        ], [
            'code.required' => 'Enter the six-digit verification code.',
            'code.regex' => 'The verification code must contain exactly six digits.',
        ]);

        $user = $request->user();

        if ($user->email_verified_at !== null) {
            return back()->with('email_verification_status', 'already-verified');
        }

        $rateLimitKey = 'email-verification-check:'.$user->id.':'.$request->ip();

        if (RateLimiter::tooManyAttempts($rateLimitKey, 10)) {
            $seconds = RateLimiter::availableIn($rateLimitKey);

            return back()->withErrors([
                'verification_code' => 'Too many attempts. Please try again in '.max(1, (int) ceil($seconds / 60)).' minute(s).',
            ]);
        }

        RateLimiter::hit($rateLimitKey, 600);

        $result = DB::transaction(function () use ($user, $validated): string {
            $record = DB::table('email_verification_codes')
                ->where('user_id', $user->id)
                ->lockForUpdate()
                ->first();

            if (! $record) {
                return 'missing';
            }

            if (strtolower((string) $record->email) !== strtolower((string) $user->email)) {
                DB::table('email_verification_codes')->where('user_id', $user->id)->delete();

                return 'email-changed';
            }

            if (Carbon::parse($record->expires_at)->isPast()) {
                DB::table('email_verification_codes')->where('user_id', $user->id)->delete();

                return 'expired';
            }

            if ((int) $record->attempts >= self::MAX_CODE_ATTEMPTS) {
                DB::table('email_verification_codes')->where('user_id', $user->id)->delete();

                return 'locked';
            }

            if (! Hash::check($validated['code'], $record->code_hash)) {
                $attempts = (int) $record->attempts + 1;

                DB::table('email_verification_codes')
                    ->where('user_id', $user->id)
                    ->update([
                        'attempts' => $attempts,
                        'updated_at' => now(),
                    ]);

                return $attempts >= self::MAX_CODE_ATTEMPTS ? 'locked' : 'incorrect';
            }

            $user->forceFill(['email_verified_at' => now()])->save();

            DB::table('email_verification_codes')
                ->where('user_id', $user->id)
                ->delete();

            return 'verified';
        });

        if ($result === 'verified') {
            RateLimiter::clear($rateLimitKey);

            return back()->with('email_verification_status', 'email-verified');
        }

        $messages = [
            'missing' => 'No active verification code was found. Request a new code.',
            'email-changed' => 'Your email address has changed. Request a new code for the updated address.',
            'expired' => 'The verification code has expired. Request a new code.',
            'locked' => 'The code was entered incorrectly too many times. Request a new code.',
            'incorrect' => 'The verification code is incorrect. Please check it and try again.',
        ];

        return back()->withErrors([
            'verification_code' => $messages[$result] ?? 'The verification code could not be checked. Request a new code.',
        ])->withInput($request->except('code'));
    }
}
