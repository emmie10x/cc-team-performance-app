<?php

namespace App\Http\Controllers;

use App\Models\Counsellor;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class LiveAuditRescheduleController extends Controller
{
    /**
     * Show reschedule requests belonging to the logged-in QA.
     */
    public function index(Request $request): View
    {
        $user = $request->user();

        abort_unless($user && $user->canAccessPermission('qa.audit.view'), 403);

        $requests = DB::table('qa_live_audit_reschedule_requests as sr')
            ->join(
                'qa_live_audit_requests as r',
                'r.id',
                '=',
                'sr.live_audit_request_id'
            )
            ->join('counsellors as c', 'c.id', '=', 'sr.counsellor_id')
            ->join('teams as t', 't.id', '=', 'r.team_id')
            ->leftJoin(
                'users as requester',
                'requester.id',
                '=',
                'sr.requested_by_user_id'
            )
            ->leftJoin(
                'users as reviewer',
                'reviewer.id',
                '=',
                'sr.reviewed_by_user_id'
            )
            ->where('r.qa_user_id', $user->id)
            ->orderByRaw(
                "CASE WHEN sr.status = 'pending' THEN 0 ELSE 1 END"
            )
            ->orderByDesc('sr.created_at')
            ->select([
                'sr.id',
                'sr.live_audit_request_id',
                'sr.counsellor_id',
                'sr.reason',
                'sr.proposed_start_at',
                'sr.proposed_end_at',
                'sr.status',
                'sr.reviewed_at',
                'sr.review_note',
                'sr.created_at',
                'c.name as counsellor_name',
                't.name as team_name',
                'requester.name as requester_name',
                'reviewer.name as reviewer_name',
                'r.scheduled_start_at',
                'r.scheduled_end_at',
                'r.status as original_request_status',
            ])
            ->paginate(20);

        return view(
            'qa.live-audit-reschedules.index',
            compact('requests')
        );
    }

    /**
     * Submit a reschedule request from a counsellor notification.
     *
     * The original scheduled slot is preserved while QA reviews the request.
     */
    public function store(
        Request $request,
        int $notification
    ): RedirectResponse {
        $user = $request->user();

        $counsellor = Counsellor::query()
            ->whereKey($user->counsellor_id)
            ->where('is_active', true)
            ->first();

        if (! $counsellor) {
            abort(
                403,
                'Your user account is not linked to an active counsellor profile.'
            );
        }

        $validated = $request->validate([
            'reason' => ['required', 'string', 'min:5', 'max:1000'],
            'proposed_start_at' => [
                'nullable',
                'date_format:Y-m-d\TH:i',
            ],
            'proposed_end_at' => [
                'nullable',
                'date_format:Y-m-d\TH:i',
            ],
        ]);

        $proposedStartInput = $validated['proposed_start_at'] ?? null;
        $proposedEndInput = $validated['proposed_end_at'] ?? null;

        if (filled($proposedStartInput) xor filled($proposedEndInput)) {
            return back()
                ->withErrors([
                    'proposed_start_at' =>
                        'Enter both a preferred start and end time, or leave both empty.',
                ])
                ->withInput();
        }

        $liveAudit = DB::table('qa_live_audit_requests')
            ->where('counsellor_id', $counsellor->id)
            ->where(function ($query) use ($notification) {
                $query->where('notification_id', $notification)
                    ->orWhere('reminder_notification_id', $notification);
            })
            ->first();

        if (! $liveAudit) {
            abort(404);
        }

        if (
            ! in_array(
                $liveAudit->status,
                ['scheduled', 'acknowledged'],
                true
            )
            || $liveAudit->escalated_at !== null
            || Carbon::parse($liveAudit->scheduled_end_at)->lte(now())
        ) {
            return back()->with(
                'info',
                'This Live Audit slot can no longer be rescheduled through this request.'
            );
        }

        $alreadyPending = DB::table('qa_live_audit_reschedule_requests')
            ->where('live_audit_request_id', $liveAudit->id)
            ->where('status', 'pending')
            ->exists();

        if ($alreadyPending) {
            return back()->with(
                'info',
                'A reschedule request for this Live Audit is already awaiting QA review.'
            );
        }

        $timezone = config('app.timezone', 'Asia/Kolkata');
        $proposedStart = null;
        $proposedEnd = null;

        if (filled($proposedStartInput) && filled($proposedEndInput)) {
            $proposedStart = Carbon::createFromFormat(
                'Y-m-d\TH:i',
                $proposedStartInput,
                $timezone
            );

            $proposedEnd = Carbon::createFromFormat(
                'Y-m-d\TH:i',
                $proposedEndInput,
                $timezone
            );

            if (! $proposedStart->isFuture()) {
                return back()
                    ->withErrors([
                        'proposed_start_at' =>
                            'The preferred start time must be in the future.',
                    ])
                    ->withInput();
            }

            if (! $proposedEnd->gt($proposedStart)) {
                return back()
                    ->withErrors([
                        'proposed_end_at' =>
                            'The preferred end time must be later than the start time.',
                    ])
                    ->withInput();
            }

            if ($this->hasOverlappingSlot(
                $liveAudit,
                $proposedStart,
                $proposedEnd
            )) {
                return back()
                    ->withErrors([
                        'proposed_start_at' =>
                            'The preferred slot conflicts with another Live Audit. Choose another time.',
                    ])
                    ->withInput();
            }
        }

        $now = now($timezone);

        $rescheduleId = DB::table(
            'qa_live_audit_reschedule_requests'
        )->insertGetId([
            'live_audit_request_id' => $liveAudit->id,
            'counsellor_id' => $counsellor->id,
            'requested_by_user_id' => $user->id,
            'reason' => $validated['reason'],
            'proposed_start_at' => $proposedStart?->toDateTimeString(),
            'proposed_end_at' => $proposedEnd?->toDateTimeString(),
            'status' => 'pending',
            'reviewed_by_user_id' => null,
            'reviewed_at' => null,
            'review_note' => null,
            'replacement_live_audit_request_id' => null,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        // Pause reminder/escalation processing while the change is reviewed.
        DB::table('qa_live_audit_requests')
            ->where('id', $liveAudit->id)
            ->whereIn('status', ['scheduled', 'acknowledged'])
            ->update([
                'status' => 'reschedule_pending',
                'updated_at' => $now,
            ]);

        // Prevent the old unanswered popup from reopening while under review.
        $notificationIds = array_filter([
            $liveAudit->notification_id,
            $liveAudit->reminder_notification_id,
        ]);

        if (! empty($notificationIds)) {
            DB::table('qa_notifications')
                ->whereIn('id', $notificationIds)
                ->where('counsellor_id', $counsellor->id)
                ->whereNull('response_status')
                ->where('status', 'unread')
                ->update([
                    'status' => 'read',
                    'seen_at' => $now,
                    'updated_at' => $now,
                ]);
        }

        // Notify the QA owner through the existing in-app alert centre.
       

        return back()->with(
            'success',
            'Your reschedule request has been sent to QA for review. The existing slot is retained until a decision is made.'
        );
    }

    /**
     * Approve or decline a pending reschedule request.
     */
    public function review(
        Request $request,
        int $rescheduleRequest
    ): RedirectResponse {
        $user = $request->user();

        abort_unless($user && $user->canAccessPermission('qa.live_audit.manage'), 403);

        $validated = $request->validate([
            'decision' => ['required', 'in:approve,decline'],
            'review_note' => ['nullable', 'string', 'max:2000'],
            'approved_start_at' => [
                'nullable',
                'date_format:Y-m-d\TH:i',
            ],
            'approved_end_at' => [
                'nullable',
                'date_format:Y-m-d\TH:i',
            ],
        ]);

        $decision = $validated['decision'];
        $reviewNote = trim((string) ($validated['review_note'] ?? ''));

        if ($decision === 'decline' && $reviewNote === '') {
            return back()
                ->withErrors([
                    'review_note' =>
                        'Please explain why the reschedule request is being declined.',
                ])
                ->withInput();
        }

        $approvedStartInput = $validated['approved_start_at'] ?? null;
        $approvedEndInput = $validated['approved_end_at'] ?? null;

        if ($decision === 'approve') {
            if (
                ! filled($approvedStartInput)
                || ! filled($approvedEndInput)
            ) {
                return back()
                    ->withErrors([
                        'approved_start_at' =>
                            'Set the confirmed start and end time before approving.',
                    ])
                    ->withInput();
            }

            $timezone = config('app.timezone', 'Asia/Kolkata');

            $approvedStart = Carbon::createFromFormat(
                'Y-m-d\TH:i',
                $approvedStartInput,
                $timezone
            );

            $approvedEnd = Carbon::createFromFormat(
                'Y-m-d\TH:i',
                $approvedEndInput,
                $timezone
            );

            if (! $approvedStart->isFuture()) {
                return back()
                    ->withErrors([
                        'approved_start_at' =>
                            'The confirmed start time must be in the future.',
                    ])
                    ->withInput();
            }

            if (! $approvedEnd->gt($approvedStart)) {
                return back()
                    ->withErrors([
                        'approved_end_at' =>
                            'The confirmed end time must be later than the start time.',
                    ])
                    ->withInput();
            }
        } else {
            $approvedStart = null;
            $approvedEnd = null;
        }

        $newNotificationId = null;

        try {
            $result = DB::transaction(function () use (
                $user,
                $rescheduleRequest,
                $decision,
                $reviewNote,
                $approvedStart,
                $approvedEnd,
                &$newNotificationId
            ) {
                $reschedule = DB::table(
                    'qa_live_audit_reschedule_requests'
                )
                    ->where('id', $rescheduleRequest)
                    ->lockForUpdate()
                    ->first();

                if (! $reschedule) {
                    abort(404);
                }

                $original = DB::table('qa_live_audit_requests')
                    ->where('id', $reschedule->live_audit_request_id)
                    ->lockForUpdate()
                    ->first();

                if (
                    ! $original
                    || (int) $original->qa_user_id !== (int) $user->id
                ) {
                    abort(404);
                }

                if ($reschedule->status !== 'pending') {
                    return 'already_reviewed';
                }

                if ($original->status !== 'reschedule_pending') {
                    return 'original_changed';
                }

                $now = now();
                $qaName = trim((string) $user->name);

                if ($decision === 'decline') {
                    $originalResponse = DB::table('qa_notifications')
                        ->where('id', $original->notification_id)
                        ->value('response_status');

                    $reminderResponse = $original->reminder_notification_id
                        ? DB::table('qa_notifications')
                            ->where('id', $original->reminder_notification_id)
                            ->value('response_status')
                        : null;

                    $responseExists =
                        $originalResponse !== null
                        || $reminderResponse !== null;

                    $restoredStatus = Carbon::parse(
                        $original->scheduled_end_at
                    )->lte($now)
                        ? 'missed'
                        : ($responseExists ? 'acknowledged' : 'scheduled');

                    DB::table('qa_live_audit_requests')
                        ->where('id', $original->id)
                        ->update([
                            'status' => $restoredStatus,
                            'updated_at' => $now,
                        ]);

                    DB::table('qa_live_audit_reschedule_requests')
                        ->where('id', $reschedule->id)
                        ->where('status', 'pending')
                        ->update([
                            'status' => 'declined',
                            'reviewed_by_user_id' => $user->id,
                            'reviewed_at' => $now,
                            'review_note' => $reviewNote,
                            'updated_at' => $now,
                        ]);

                    $newNotificationId = DB::table('qa_notifications')
                        ->insertGetId([
                            'counsellor_id' => $original->counsellor_id,
                            'sent_by' => $user->id,
                            'type' => 'live_audit_reschedule_decision',
                            'message' =>
                                "Live Audit reschedule update\n\n"
                                . "QA: {$qaName}\n"
                                . "Your reschedule request was declined.\n"
                                . "Reason: {$reviewNote}\n"
                                . "The original slot remains in place if it has not already ended.",
                            'sent_at' => $now,
                            'seen_at' => null,
                            'status' => 'unread',
                            'response_status' => null,
                            'responded_at' => null,
                            'responded_by' => null,
                            'created_at' => $now,
                            'updated_at' => $now,
                        ]);

                    $this->markRescheduleAlertRead(
                        $original->id,
                        (int) $user->id,
                        (int) $reschedule->id,
                        $now
                    );

                    return 'declined';
                }

                if ($this->hasOverlappingSlot(
                    $original,
                    $approvedStart,
                    $approvedEnd
                )) {
                    return 'overlap';
                }

                $counsellor = DB::table('counsellors as c')
                    ->join('teams as t', 't.id', '=', 'c.team_id')
                    ->where('c.id', $original->counsellor_id)
                    ->select([
                        'c.id',
                        'c.name',
                        'c.team_id',
                        't.name as team_name',
                    ])
                    ->first();

                if (! $counsellor) {
                    return 'counsellor_missing';
                }

                $message =
                    "Live Audit Request — Rescheduled\n\n"
                    . "QA: {$qaName}\n"
                    . "Team: {$counsellor->team_name}\n"
                    . "Scheduled slot: "
                    . $approvedStart->format('d M Y, h:i A')
                    . ' - '
                    . $approvedEnd->format('h:i A')
                    . "\n\nThis is your confirmed replacement slot. "
                    . "Please acknowledge this request. You will receive a reminder 5 minutes before the scheduled start time.";

                // qa_notifications is an existing MyISAM table, so it does not
                // roll back with the InnoDB transaction. The catch below removes
                // this notification if the schedule transaction fails.
                $newNotificationId = DB::table('qa_notifications')
                    ->insertGetId([
                        'counsellor_id' => $original->counsellor_id,
                        'sent_by' => $user->id,
                        'type' => 'live_audit',
                        'message' => $message,
                        'sent_at' => $now,
                        'seen_at' => null,
                        'status' => 'unread',
                        'response_status' => null,
                        'responded_at' => null,
                        'responded_by' => null,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]);

                $replacementId = DB::table(
                    'qa_live_audit_requests'
                )->insertGetId([
                    'counsellor_id' => $original->counsellor_id,
                    'team_id' => $original->team_id,
                    'qa_user_id' => $original->qa_user_id,
                    'notification_id' => $newNotificationId,
                    'scheduled_start_at' => $approvedStart->toDateTimeString(),
                    'scheduled_end_at' => $approvedEnd->toDateTimeString(),
                    'status' => 'scheduled',
                    'reminder_sent_at' => null,
                    'reminder_notification_id' => null,
                    'escalated_at' => null,
                    'completed_audit_id' => null,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);

                DB::table('qa_live_audit_requests')
                    ->where('id', $original->id)
                    ->update([
                        'status' => 'rescheduled',
                        'updated_at' => $now,
                    ]);

                DB::table('qa_live_audit_reschedule_requests')
                    ->where('id', $reschedule->id)
                    ->where('status', 'pending')
                    ->update([
                        'status' => 'approved',
                        'reviewed_by_user_id' => $user->id,
                        'reviewed_at' => $now,
                        'review_note' => $reviewNote !== ''
                            ? $reviewNote
                            : null,
                        'replacement_live_audit_request_id' => $replacementId,
                        'updated_at' => $now,
                    ]);

                $this->markRescheduleAlertRead(
                    $original->id,
                    (int) $user->id,
                    (int) $reschedule->id,
                    $now
                );

                return 'approved';
            });
        } catch (\Throwable $exception) {
            if ($newNotificationId !== null) {
                DB::table('qa_notifications')
                    ->where('id', $newNotificationId)
                    ->delete();
            }

            throw $exception;
        }

        $messages = [
            'approved' => [
                'success',
                'Reschedule approved. The replacement slot has been created and the counsellor notified.',
            ],
            'declined' => [
                'success',
                'Reschedule declined. The counsellor has been notified.',
            ],
            'already_reviewed' => [
                'info',
                'This reschedule request has already been reviewed.',
            ],
            'original_changed' => [
                'info',
                'The original slot has changed. Refresh the page and check the latest status.',
            ],
            'overlap' => [
                'info',
                'The confirmed slot overlaps another Live Audit for this counsellor or QA. Choose a different time.',
            ],
            'counsellor_missing' => [
                'info',
                'The counsellor profile could not be found. No replacement slot was created.',
            ],
        ];

        [$flashType, $flashMessage] = $messages[$result]
            ?? ['info', 'The reschedule request could not be completed.'];

        return back()->with($flashType, $flashMessage);
    }

    /**
     * Check counsellor and QA schedule conflicts, excluding the old request.
     */
    private function hasOverlappingSlot(
        object $original,
        Carbon $start,
        Carbon $end
    ): bool {
        $query = DB::table('qa_live_audit_requests')
            ->where('id', '<>', $original->id)
            ->whereIn('status', [
                'scheduled',
                'acknowledged',
                'escalated',
                'reschedule_pending',
            ])
            ->where(
                'scheduled_start_at',
                '<',
                $end->toDateTimeString()
            )
            ->where(
                'scheduled_end_at',
                '>',
                $start->toDateTimeString()
            );

        return (clone $query)
            ->where('counsellor_id', $original->counsellor_id)
            ->exists()
            || (clone $query)
                ->where('qa_user_id', $original->qa_user_id)
                ->exists();
    }

    /**
     * Mark the specific QA alert that was created for this reschedule request.
     */
    private function markRescheduleAlertRead(
        int $originalRequestId,
        int $qaUserId,
        int $rescheduleId,
        $now
    ): void {
        DB::table('qa_live_audit_alerts')
            ->where('request_id', $originalRequestId)
            ->where('recipient_user_id', $qaUserId)
            ->where('alert_type', 'resched_req_' . $rescheduleId)
            ->whereNull('read_at')
            ->update([
                'read_at' => $now,
                'updated_at' => $now,
            ]);
    }

    private function roleValue($user): string
    {
        $role = $user->role;

        return strtolower(
            $role instanceof \BackedEnum
                ? $role->value
                : (string) $role
        );
    }
}
