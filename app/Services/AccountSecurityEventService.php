<?php

namespace App\Services;

use App\Models\AccountSecurityEvent;
use App\Models\User;
use Illuminate\Http\Request;
use Throwable;

class AccountSecurityEventService
{
    private const SUSPICIOUS_EVENTS = [
        'email_change_password_failed',
        'email_change_otp_failed',
        'email_change_rate_limited',
        'email_change_duplicate_rejected',
        'admin_email_change_blocked',
        'session_version_mismatch',
        'pending_email_login_attempt',
        'pending_email_password_reset',
    ];

    /**
     * Persist security telemetry without ever recording passwords or OTP values.
     * Logging is deliberately non-blocking so a monitoring outage cannot make
     * normal authentication or profile requests fail unexpectedly.
     */
    public function record(
        Request $request,
        string $eventType,
        string $severity = 'info',
        ?User $user = null,
        ?string $attemptedEmail = null,
        ?string $oldEmail = null,
        array $metadata = [],
    ): void {
        try {
            if (in_array($eventType, self::SUSPICIOUS_EVENTS, true)) {
                $recent = AccountSecurityEvent::query()
                    ->whereIn('event_type', self::SUSPICIOUS_EVENTS)
                    ->where('created_at', '>=', now()->subMinutes(15))
                    ->where(function ($query) use ($user, $request): void {
                        if ($user) {
                            $query->where('user_id', $user->id);
                        }

                        if ($request->ip()) {
                            $user
                                ? $query->orWhere('ip_address', $request->ip())
                                : $query->where('ip_address', $request->ip());
                        }
                    })
                    ->count();

                if ($recent >= 2) {
                    $severity = 'high';
                    $metadata['frequency_flag'] = 'three_or_more_security_events_within_15_minutes';
                    $metadata['recent_security_events'] = $recent + 1;
                }
            }

            AccountSecurityEvent::query()->create([
                'user_id' => $user?->id,
                'event_type' => substr($eventType, 0, 64),
                'severity' => in_array($severity, ['info', 'warning', 'high'], true) ? $severity : 'info',
                'old_email' => $oldEmail ? substr(strtolower(trim($oldEmail)), 0, 255) : null,
                'attempted_email' => $attemptedEmail ? substr(strtolower(trim($attemptedEmail)), 0, 255) : null,
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'metadata' => $metadata ?: null,
                'created_at' => now(),
            ]);
        } catch (Throwable $exception) {
            report($exception);
        }
    }
}
