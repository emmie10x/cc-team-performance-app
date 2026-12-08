<?php

namespace App\Services;

use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class QALiveAuditScheduleProcessor
{
    /**
     * Process scheduled reminders and unanswered-request escalations.
     * Intended to be called by the Laravel scheduler once per minute.
     */
    public function processDue(): array
    {
        $now = now();

        $acknowledged = $this->syncAcknowledgedRequests();
        $reminders = $this->sendDueReminders($now);
        $escalations = $this->escalateOverdueRequests($now);

        return [
            'acknowledged_synced' => $acknowledged,
            'reminders_sent' => $reminders,
            'escalations_created' => $escalations,
        ];
    }

    /**
     * Mark scheduled rows as acknowledged whenever the existing
     * qa_notifications acknowledgement action has recorded a response.
     */
    private function syncAcknowledgedRequests(): int
    {
        $rows = DB::table('qa_live_audit_requests as r')
            ->join('qa_notifications as n', 'n.id', '=', 'r.notification_id')
            ->leftJoin('qa_notifications as rn', 'rn.id', '=', 'r.reminder_notification_id')
            ->where('r.status', 'scheduled')
            ->whereRaw('COALESCE(n.response_status, rn.response_status) IS NOT NULL')
            ->select('r.id')
            ->limit(500)
            ->get();

        $count = 0;
        foreach ($rows as $row) {
            $count += DB::table('qa_live_audit_requests')
                ->where('id', $row->id)
                ->where('status', 'scheduled')
                ->update([
                    'status' => 'acknowledged',
                    'updated_at' => now(),
                ]);
        }

        return $count;
    }

    private function sendDueReminders(Carbon $now): int
    {
        // Send only while the slot is still in the future. The timestamp on
        // the schedule row makes this safe to run repeatedly.
        $dueRows = DB::table('qa_live_audit_requests as r')
            ->join('qa_notifications as n', 'n.id', '=', 'r.notification_id')
            ->join('counsellors as c', 'c.id', '=', 'r.counsellor_id')
            ->leftJoin('users as qa', 'qa.id', '=', 'r.qa_user_id')
            ->whereIn('r.status', ['scheduled', 'acknowledged'])
            ->whereNull('r.reminder_sent_at')
            ->whereNull('r.escalated_at')
            ->leftJoin('qa_notifications as rn', 'rn.id', '=', 'r.reminder_notification_id')
            ->where('r.scheduled_start_at', '>', $now->toDateTimeString())
            ->where('r.scheduled_start_at', '<=', $now->copy()->addMinutes(5)->toDateTimeString())
            ->select([
                'r.id',
                'r.counsellor_id',
                'r.qa_user_id',
                'r.notification_id',
                'r.scheduled_start_at',
                'r.scheduled_end_at',
                'c.name as counsellor_name',
                'qa.name as qa_name',
            ])
            ->orderBy('r.scheduled_start_at')
            ->limit(200)
            ->get();

        $sent = 0;

        foreach ($dueRows as $row) {
            $didSend = DB::transaction(function () use ($row, $now) {
                $locked = DB::table('qa_live_audit_requests')
                    ->where('id', $row->id)
                    ->lockForUpdate()
                    ->first();

                if (
                    ! $locked ||
                    ! in_array($locked->status, ['scheduled', 'acknowledged'], true) ||
                    $locked->reminder_sent_at !== null ||
                    $locked->escalated_at !== null
                ) {
                    return false;
                }

                $responseStatus = DB::table('qa_notifications')
                    ->where('id', $locked->notification_id)
                    ->value('response_status');
                $reminderResponseStatus = $locked->reminder_notification_id
                    ? DB::table('qa_notifications')->where('id', $locked->reminder_notification_id)->value('response_status')
                    : null;

                // Send the five-minute reminder even if the counsellor
                // acknowledged the original request; the reminder is a slot
                // reminder, not a duplicate acknowledgement request.
                if ($responseStatus !== null || $reminderResponseStatus !== null) {
                    DB::table('qa_live_audit_requests')
                        ->where('id', $locked->id)
                        ->where('status', 'scheduled')
                        ->update([
                            'status' => 'acknowledged',
                            'updated_at' => now(),
                        ]);
                }

                $start = Carbon::parse($locked->scheduled_start_at);
                $end = Carbon::parse($locked->scheduled_end_at);
                $qaName = trim((string) ($row->qa_name ?: 'QA team member'));

                $reminderNotificationId = DB::table('qa_notifications')->insertGetId([
                    'counsellor_id' => $locked->counsellor_id,
                    'sent_by' => $locked->qa_user_id,
                    'type' => 'live_audit_reminder',
                    'message' => "Live Audit Reminder\n\nThis is your 5-minute reminder for the Live Audit scheduled by {$qaName}.\nSlot: "
                        . $start->format('d M Y, h:i A')
                        . ' - '
                        . $end->format('h:i A')
                        . "\nPlease be ready at the scheduled time.",
                    'sent_at' => $now,
                    'seen_at' => null,
                    'status' => 'unread',
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);

                DB::table('qa_live_audit_requests')
                    ->where('id', $locked->id)
                    ->whereNull('reminder_sent_at')
                    ->update([
                        'reminder_sent_at' => $now,
                        'reminder_notification_id' => $reminderNotificationId,
                        'updated_at' => $now,
                    ]);

                return true;
            });

            if ($didSend) {
                $sent++;
            }
        }

        return $sent;
    }

    private function escalateOverdueRequests(Carbon $now): int
    {
        $dueIds = DB::table('qa_live_audit_requests as r')
            ->join('qa_notifications as n', 'n.id', '=', 'r.notification_id')
            ->leftJoin('qa_notifications as rn', 'rn.id', '=', 'r.reminder_notification_id')
            ->where('r.status', 'scheduled')
            ->whereNull('r.escalated_at')
            ->whereNull('n.response_status')
            ->whereNull('rn.response_status')
            ->where('r.scheduled_start_at', '<=', $now->copy()->subMinutes(5)->toDateTimeString())
            ->orderBy('r.scheduled_start_at')
            ->limit(200)
            ->pluck('r.id');

        $count = 0;
        foreach ($dueIds as $id) {
            if ($this->escalateRequest((int) $id, null, 'automatic')) {
                $count++;
            }
        }

        return $count;
    }

    /**
     * Escalate a request once. Admin users are the team's TLs; the Super Admin
     * and the originating QA user also receive an in-app alert.
     */
    public function escalateRequest(
        int $requestId,
        ?int $initiatedBy,
        string $reason = 'manual'
    ): bool {
        return DB::transaction(function () use ($requestId, $initiatedBy, $reason): bool {
            // Lock the InnoDB schedule row so a manual and automatic processor
            // run cannot create two separate escalation batches for one request.
            $request = DB::table('qa_live_audit_requests')
                ->where('id', $requestId)
                ->lockForUpdate()
                ->first();

            if (
                ! $request ||
                $request->escalated_at !== null ||
                $request->status !== 'scheduled'
            ) {
                return false;
            }

            $notification = DB::table('qa_notifications')
                ->where('id', $request->notification_id)
                ->first();
            $reminderResponseStatus = $request->reminder_notification_id
                ? DB::table('qa_notifications')
                    ->where('id', $request->reminder_notification_id)
                    ->value('response_status')
                : null;
            $anyResponseStatus = $notification?->response_status ?? $reminderResponseStatus ?? null;

            if (! $notification || $anyResponseStatus !== null) {
                if ($notification && $anyResponseStatus !== null) {
                    DB::table('qa_live_audit_requests')
                        ->where('id', $requestId)
                        ->where('status', 'scheduled')
                        ->update([
                            'status' => 'acknowledged',
                            'updated_at' => now(),
                        ]);
                }

                return false;
            }

            $now = now();
            $updated = DB::table('qa_live_audit_requests')
                ->where('id', $requestId)
                ->where('status', 'scheduled')
                ->whereNull('escalated_at')
                ->update([
                    'status' => 'escalated',
                    'escalated_at' => $now,
                    'updated_at' => $now,
                ]);

            if ($updated < 1) {
                return false;
            }

            $counsellorName = DB::table('counsellors')
                ->where('id', $request->counsellor_id)
                ->value('name') ?: 'Counsellor';
            $qaName = DB::table('users')
                ->where('id', $request->qa_user_id)
                ->value('name') ?: 'QA team member';
            $start = Carbon::parse($request->scheduled_start_at);
            $end = Carbon::parse($request->scheduled_end_at);
            $requestSentAt = $notification->sent_at
                ? Carbon::parse($notification->sent_at)->format('d M Y, h:i A')
                : 'not available';

            $message = "Live Audit request not acknowledged\n\nCounsellor: {$counsellorName}\nQA: {$qaName}\nTeam ID: {$request->team_id}\nScheduled slot: "
                . $start->format('d M Y, h:i A')
                . ' - '
                . $end->format('h:i A')
                . "\nRequest sent: {$requestSentAt}\nThe counsellor has not acknowledged the Live Audit request.";

            $recipients = [(int) $request->qa_user_id];

            $superAdmins = DB::table('users')
                ->where('role', 'super_admin')
                ->where('is_active', 1)
                ->pluck('id');

            foreach ($superAdmins as $userId) {
                $recipients[] = (int) $userId;
            }

            // The existing Admin role is the Team Leader role. Only notify
            // active Admins assigned to the counsellor's team via team_user.
            $teamAdmins = DB::table('team_user as tu')
                ->join('users as u', 'u.id', '=', 'tu.user_id')
                ->where('tu.team_id', $request->team_id)
                ->where('u.role', 'admin')
                ->where('u.is_active', 1)
                ->pluck('u.id');

            foreach ($teamAdmins as $userId) {
                $recipients[] = (int) $userId;
            }

            $recipients = array_values(array_unique(array_filter($recipients)));
            $alertType = $reason === 'automatic'
                ? 'live_audit_ignored_auto'
                : 'live_audit_ignored_manual';

            foreach ($recipients as $recipientId) {
                DB::table('qa_live_audit_alerts')->insertOrIgnore([
                    'request_id' => $requestId,
                    'recipient_user_id' => $recipientId,
                    'alert_type' => $alertType,
                    'message' => $message,
                    'read_at' => null,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }

            return true;
        });
    }

}
