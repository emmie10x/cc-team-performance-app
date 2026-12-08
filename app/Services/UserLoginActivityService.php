<?php

namespace App\Services;

use App\Models\User;
use App\Models\UserLoginSession;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UserLoginActivityService
{
    private const IDLE_AFTER_SECONDS = 300;
    private const MAX_HEARTBEAT_CREDIT_SECONDS = 90;
    private const STALE_AFTER_SECONDS = 150;

    private function timezone(): string
    {
        return (string) config('app.timezone', 'Asia/Kolkata');
    }

    private function now(): Carbon
    {
        return Carbon::now($this->timezone());
    }

    private function sessionHash(Request $request): string
    {
        return hash('sha256', (string) $request->session()->getId());
    }

    private function roleValue(User $user): string
    {
        $role = $user->role;

        return $role instanceof \BackedEnum ? (string) $role->value : (string) $role;
    }

    /** Create the historical record after Laravel has regenerated the session ID. */
    public function startSession(Request $request, User $user): UserLoginSession
    {
        $now = $this->now();
        $userAgent = (string) $request->userAgent();
        [$browser, $device] = $this->parseUserAgent($userAgent);
        $hash = $this->sessionHash($request);

        return DB::transaction(function () use ($request, $user, $now, $userAgent, $browser, $device, $hash) {
            $existing = UserLoginSession::query()
                ->where('session_key_hash', $hash)
                ->lockForUpdate()
                ->first();

            if ($existing) {
                return $existing;
            }

            return UserLoginSession::query()->create([
                'user_id' => $user->id,
                'user_name' => (string) $user->name,
                'user_email' => (string) $user->email,
                'user_role' => $this->roleValue($user),
                'session_key_hash' => $hash,
                'ip_address' => $request->ip(),
                'user_agent' => $userAgent !== '' ? $userAgent : null,
                'browser_name' => $browser,
                'device_type' => $device,
                'login_at' => $now,
                'last_seen_at' => $now,
                'last_activity_at' => $now,
                'session_status' => 'active',
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        });
    }

    /** Close the current tracked session before Laravel invalidates it. */
    public function endSession(Request $request, string $reason = 'user_logout'): void
    {
        $hash = $this->sessionHash($request);
        $now = $this->now();

        DB::transaction(function () use ($hash, $now, $reason) {
            $record = UserLoginSession::query()
                ->where('session_key_hash', $hash)
                ->lockForUpdate()
                ->first();

            if (!$record || in_array($record->session_status, ['logged_out'], true)) {
                return;
            }

            $lastSeen = $record->last_seen_at
                ? Carbon::parse($record->last_seen_at, $this->timezone())
                : null;

            $gap = $lastSeen ? max(0, (int) $lastSeen->diffInSeconds($now)) : 0;
            $credit = min($gap, self::MAX_HEARTBEAT_CREDIT_SECONDS);

            // Do not credit a long gap after the browser stopped sending heartbeats.
            if ($credit > 0 && $gap <= self::STALE_AFTER_SECONDS) {
                $bucket = $record->session_status === 'idle' ? 'idle_seconds' : 'active_seconds';
                $this->addDailySeconds($record, $lastSeen, $credit, $bucket, $now);
            }

            $record->session_status = 'logged_out';
            $record->logout_at = $now;
            $record->ended_at = $now;
            $record->end_reason = $reason;
            $record->last_seen_at = $now;
            $record->updated_at = $now;
            $record->save();
        });
    }

    /** Record one heartbeat. Time is measured server-side between received heartbeats. */
    public function heartbeat(Request $request, bool $pageActive, int $activityAgeSeconds): array
    {
        $now = $this->now();
        $hash = $this->sessionHash($request);

        $this->markStaleSessions($now);

        return DB::transaction(function () use ($hash, $now, $pageActive, $activityAgeSeconds) {
            $record = UserLoginSession::query()
                ->where('session_key_hash', $hash)
                ->lockForUpdate()
                ->first();

            // Tracking starts on the next fresh login after this feature is deployed.
            if (!$record) {
                return ['tracked' => false, 'status' => 'not_started'];
            }

            // A browser may resume an authenticated Laravel session after a long sleep.
            // Do not count the missing interval; resume counting from this heartbeat.
            if ($record->session_status === 'interrupted') {
                $record->session_status = $pageActive && $activityAgeSeconds <= self::IDLE_AFTER_SECONDS
                    ? 'active'
                    : 'idle';
                $record->end_reason = 'resumed_after_gap';
                $record->ended_at = null;
                $record->logout_at = null;
            } else {
                $lastSeen = $record->last_seen_at
                    ? Carbon::parse($record->last_seen_at, $this->timezone())
                    : $now;
                $gap = max(0, (int) $lastSeen->diffInSeconds($now));
                $credit = min($gap, self::MAX_HEARTBEAT_CREDIT_SECONDS);

                if ($credit > 0) {
                    $isActive = $pageActive && $activityAgeSeconds <= self::IDLE_AFTER_SECONDS;
                    $bucket = $isActive ? 'active_seconds' : 'idle_seconds';
                    $this->addDailySeconds($record, $lastSeen, $credit, $bucket, $now);
                }

                $record->session_status = $pageActive && $activityAgeSeconds <= self::IDLE_AFTER_SECONDS
                    ? 'active'
                    : 'idle';
            }

            if ($record->session_status === 'active') {
                $safeAge = min(max(0, $activityAgeSeconds), self::IDLE_AFTER_SECONDS);
                $record->last_activity_at = $now->copy()->subSeconds($safeAge);
            }

            $record->last_seen_at = $now;
            $record->updated_at = $now;
            $record->save();

            return [
                'tracked' => true,
                'status' => $record->session_status,
                'server_time' => $now->toIso8601String(),
            ];
        });
    }

    /** Mark sessions with no heartbeat as interrupted when a page/report is requested. */
    public function markStaleSessions(?Carbon $now = null): int
    {
        $now ??= $this->now();
        $cutoff = $now->copy()->subSeconds(self::STALE_AFTER_SECONDS);

        return DB::table('user_login_sessions')
            ->whereIn('session_status', ['active', 'idle'])
            ->whereNotNull('last_seen_at')
            ->where('last_seen_at', '<', $cutoff->toDateTimeString())
            ->update([
                'session_status' => 'interrupted',
                'end_reason' => 'heartbeat_timeout',
                'ended_at' => DB::raw('last_seen_at'),
                'updated_at' => $now->toDateTimeString(),
            ]);
    }

    /** Add seconds to the correct IST calendar date(s), including midnight crossings. */
    private function addDailySeconds(
        UserLoginSession $session,
        Carbon $start,
        int $seconds,
        string $column,
        Carbon $updatedAt
    ): void {
        if ($seconds <= 0 || !in_array($column, ['active_seconds', 'idle_seconds'], true)) {
            return;
        }

        $cursor = $start->copy()->timezone($this->timezone());
        $remaining = $seconds;

        while ($remaining > 0) {
            $nextMidnight = $cursor->copy()->startOfDay()->addDay();
            $secondsUntilMidnight = max(1, (int) $cursor->diffInSeconds($nextMidnight));
            $chunk = min($remaining, $secondsUntilMidnight);
            $date = $cursor->toDateString();

            DB::table('user_login_daily_activity')->insertOrIgnore([
                'login_session_id' => $session->id,
                'user_id' => $session->user_id,
                'activity_date' => $date,
                'active_seconds' => 0,
                'idle_seconds' => 0,
                'created_at' => $updatedAt->toDateTimeString(),
                'updated_at' => $updatedAt->toDateTimeString(),
            ]);

            DB::table('user_login_daily_activity')
                ->where('login_session_id', $session->id)
                ->where('activity_date', $date)
                ->increment($column, $chunk, [
                    'updated_at' => $updatedAt->toDateTimeString(),
                ]);

            $cursor->addSeconds($chunk);
            $remaining -= $chunk;
        }
    }

    /** Basic user-agent parsing without an additional Composer dependency. */
    private function parseUserAgent(string $agent): array
    {
        $browser = 'Unknown';

        if (preg_match('/Edg\//i', $agent)) {
            $browser = 'Microsoft Edge';
        } elseif (preg_match('/OPR\//i', $agent)) {
            $browser = 'Opera';
        } elseif (preg_match('/Firefox\//i', $agent)) {
            $browser = 'Firefox';
        } elseif (preg_match('/Chrome\//i', $agent) && !preg_match('/Edg\//i', $agent)) {
            $browser = 'Google Chrome';
        } elseif (preg_match('/Safari\//i', $agent) && !preg_match('/Chrome\//i', $agent)) {
            $browser = 'Safari';
        }

        if (preg_match('/iPad|Tablet|Android(?!.*Mobile)/i', $agent)) {
            $device = 'tablet';
        } elseif (preg_match('/Mobile|iPhone|iPod|Android.*Mobile|Windows Phone/i', $agent)) {
            $device = 'mobile';
        } else {
            $device = 'desktop';
        }

        return [$browser, $device];
    }
}
