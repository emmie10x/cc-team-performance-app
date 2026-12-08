<?php

namespace App\Http\Controllers;

use App\Models\Counsellor;
use App\Services\QALiveAuditScheduleProcessor;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class QALiveAuditScheduleController extends Controller
{
    /** QA's schedule creation and tracking page. */
    public function index(Request $request): View
    {
        $user = $request->user();
        abort_unless($user && $this->roleValue($user) === 'qa', 403);

        $user->loadMissing('teams');
        $teamIds = $user->teams->pluck('id')->map(fn ($id) => (int) $id)->all();

        $counsellors = collect();
        if (! empty($teamIds)) {
            $counsellors = DB::table('counsellors as c')
                ->join('teams as t', 't.id', '=', 'c.team_id')
                ->where('c.is_active', 1)
                ->whereIn('c.team_id', $teamIds)
                ->orderBy('t.name')
                ->orderBy('c.name')
                ->get([
                    'c.id',
                    'c.name',
                    'c.team_id',
                    't.name as team_name',
                ]);
        }

        $requests = DB::table('qa_live_audit_requests as r')
            ->join('counsellors as c', 'c.id', '=', 'r.counsellor_id')
            ->join('teams as t', 't.id', '=', 'r.team_id')
            ->leftJoin('users as qa', 'qa.id', '=', 'r.qa_user_id')
            ->leftJoin('qa_notifications as n', 'n.id', '=', 'r.notification_id')
            ->leftJoin('qa_notifications as rn', 'rn.id', '=', 'r.reminder_notification_id')
            ->where('r.qa_user_id', $user->id)
            ->orderByRaw('CASE WHEN r.scheduled_start_at >= ? THEN 0 ELSE 1 END', [now()->toDateTimeString()])
            ->orderByRaw('CASE WHEN r.scheduled_start_at >= ? THEN r.scheduled_start_at END ASC', [now()->toDateTimeString()])
            ->orderByRaw('CASE WHEN r.scheduled_start_at < ? THEN r.scheduled_start_at END DESC', [now()->toDateTimeString()])
            ->limit(100)
            ->get([
                'r.id',
                'r.counsellor_id',
                'r.team_id',
                'r.qa_user_id',
                'r.notification_id',
                'r.scheduled_start_at',
                'r.scheduled_end_at',
                'r.status',
                'r.reminder_sent_at',
                'r.escalated_at',
                'r.created_at',
                'c.name as counsellor_name',
                't.name as team_name',
                'qa.name as qa_name',
                'n.status as notification_status',
                DB::raw('COALESCE(n.response_status, rn.response_status) as response_status'),
                DB::raw('COALESCE(n.responded_at, rn.responded_at) as responded_at'),
                'n.sent_at',
            ]);

        $requests = $this->decorateRequests($requests);

        return view('qa.live-audit-schedules.index', [
            'counsellors' => $counsellors,
            'requests' => $requests,
            'hasTeamAccess' => ! empty($teamIds),
        ]);
    }

    /** Create a batch of individually timed Live Audit requests. */
    public function store(Request $request): RedirectResponse
    {
        $user = $request->user();
        abort_unless($user && $this->roleValue($user) === 'qa', 403);

        $validated = $request->validate([
            'rows' => ['required', 'array', 'min:1', 'max:20'],
            'rows.*.counsellor_id' => ['required', 'integer', 'exists:counsellors,id'],
            'rows.*.scheduled_date' => ['required', 'date_format:Y-m-d', 'after_or_equal:today'],
            'rows.*.start_time' => ['required', 'date_format:H:i'],
            'rows.*.end_time' => ['required', 'date_format:H:i'],
        ], [
            'rows.max' => 'A single batch can contain up to 20 counsellors.',
            'rows.*.scheduled_date.after_or_equal' => 'A Live Audit slot must be scheduled for today or a future date.',
        ]);

        $user->loadMissing('teams');
        $teamIds = $user->teams->pluck('id')->map(fn ($id) => (int) $id)->all();

        if (empty($teamIds)) {
            return back()->withErrors([
                'rows' => 'Your QA account has no team access. Ask Super Admin to assign your team access before scheduling audits.',
            ])->withInput();
        }

        $counsellorIds = collect($validated['rows'])
            ->pluck('counsellor_id')
            ->map(fn ($id) => (int) $id)
            ->unique()
            ->values();

        $counsellorRows = DB::table('counsellors as c')
            ->join('teams as t', 't.id', '=', 'c.team_id')
            ->whereIn('c.id', $counsellorIds->all())
            ->whereIn('c.team_id', $teamIds)
            ->where('c.is_active', 1)
            ->get([
                'c.id',
                'c.name',
                'c.team_id',
                't.name as team_name',
            ])
            ->keyBy('id');

        if ($counsellorRows->count() !== $counsellorIds->count()) {
            return back()->withErrors([
                'rows' => 'One or more counsellors are inactive or outside your permitted teams. Nothing was scheduled.',
            ])->withInput();
        }

        $timezone = config('app.timezone', 'Asia/Kolkata');
        $prepared = [];
        $slotErrors = [];

        foreach ($validated['rows'] as $index => $row) {
            $counsellorId = (int) $row['counsellor_id'];
            $counsellor = $counsellorRows->get($counsellorId);

            try {
                $start = Carbon::createFromFormat(
                    'Y-m-d H:i',
                    $row['scheduled_date'].' '.$row['start_time'],
                    $timezone
                );
                $end = Carbon::createFromFormat(
                    'Y-m-d H:i',
                    $row['scheduled_date'].' '.$row['end_time'],
                    $timezone
                );
            } catch (\Throwable $e) {
                $slotErrors["rows.{$index}.start_time"] = 'One of the selected date/time values is invalid.';
                continue;
            }

            if (! $start || ! $end || ! $end->gt($start)) {
                $slotErrors["rows.{$index}.end_time"] = 'End time must be later than start time on the selected date.';
                continue;
            }

            if (! $start->gt(now($timezone))) {
                $slotErrors["rows.{$index}.start_time"] = 'The Live Audit start time must be in the future.';
                continue;
            }

            // Do not book the same QA or counsellor into overlapping slots.
            $overlapForCounsellor = DB::table('qa_live_audit_requests')
                ->where('counsellor_id', $counsellorId)
                ->whereIn('status', ['scheduled', 'acknowledged', 'escalated'])
                ->where('scheduled_start_at', '<', $end->toDateTimeString())
                ->where('scheduled_end_at', '>', $start->toDateTimeString())
                ->exists();

            $overlapForQa = DB::table('qa_live_audit_requests')
                ->where('qa_user_id', $user->id)
                ->whereIn('status', ['scheduled', 'acknowledged', 'escalated'])
                ->where('scheduled_start_at', '<', $end->toDateTimeString())
                ->where('scheduled_end_at', '>', $start->toDateTimeString())
                ->exists();

            $overlapsCurrentBatch = false;
            foreach ($prepared as $preparedRow) {
                if (
                    $start->lt($preparedRow['end']) &&
                    $end->gt($preparedRow['start'])
                ) {
                    $overlapsCurrentBatch = true;
                    break;
                }
            }

            if ($overlapForCounsellor || $overlapForQa || $overlapsCurrentBatch) {
                $slotErrors["rows.{$index}.start_time"] = 'This slot overlaps another scheduled Live Audit for you or this counsellor. Please choose a different time.';
                continue;
            }

            $prepared[] = [
                'counsellor' => $counsellor,
                'start' => $start,
                'end' => $end,
            ];
        }

        if (! empty($slotErrors)) {
            return back()->withErrors($slotErrors)->withInput();
        }

        if (empty($prepared)) {
            return back()->withErrors([
                'rows' => 'No valid slots were found. Please check the date and time values.',
            ])->withInput();
        }

        $created = 0;
        foreach ($prepared as $slot) {
            $counsellor = $slot['counsellor'];
            $start = $slot['start'];
            $end = $slot['end'];
            $sentAt = now($timezone);
            $qaName = trim((string) $user->name);
            $message = "Live Audit Request\n\nQA: {$qaName}\nTeam: {$counsellor->team_name}\nScheduled slot: "
                . $start->format('d M Y, h:i A')
                . ' - '
                . $end->format('h:i A')
                . "\n\nPlease acknowledge this request. You will receive a reminder 5 minutes before the scheduled start time.";

            DB::transaction(function () use (
                $counsellor,
                $user,
                $start,
                $end,
                $sentAt,
                $message
            ) {
                $scheduleId = DB::table('qa_live_audit_requests')->insertGetId([
                    'counsellor_id' => $counsellor->id,
                    'team_id' => $counsellor->team_id,
                    'qa_user_id' => $user->id,
                    'notification_id' => null,
                    'scheduled_start_at' => $start->toDateTimeString(),
                    'scheduled_end_at' => $end->toDateTimeString(),
                    'status' => 'scheduled',
                    'reminder_sent_at' => null,
                    'escalated_at' => null,
                    'completed_audit_id' => null,
                    'created_at' => $sentAt,
                    'updated_at' => $sentAt,
                ]);

                // Reuse the existing counsellor notification/acknowledgement
                // pathway so its current dashboard action continues to work.
                $notificationId = DB::table('qa_notifications')->insertGetId([
                    'counsellor_id' => $counsellor->id,
                    'sent_by' => $user->id,
                    'type' => 'live_audit',
                    'message' => $message,
                    'sent_at' => $sentAt,
                    'seen_at' => null,
                    'status' => 'unread',
                    'created_at' => $sentAt,
                    'updated_at' => $sentAt,
                ]);

                DB::table('qa_live_audit_requests')
                    ->where('id', $scheduleId)
                    ->update([
                        'notification_id' => $notificationId,
                        'updated_at' => $sentAt,
                    ]);
            });

            $created++;
        }

        return redirect()
            ->route('qa.live-audit-schedules.index')
            ->with('success', "Scheduled {$created} Live Audit request(s). Each counsellor has been notified and can acknowledge from their dashboard.");
    }

    /** Poll acknowledgement state without refreshing the QA scheduling page. */
    public function status(Request $request): JsonResponse
    {
        $user = $request->user();
        abort_unless($user && $this->roleValue($user) === 'qa', 403);

        $rows = DB::table('qa_live_audit_requests as r')
            ->leftJoin('qa_notifications as n', 'n.id', '=', 'r.notification_id')
            ->leftJoin('qa_notifications as rn', 'rn.id', '=', 'r.reminder_notification_id')
            ->where('r.qa_user_id', $user->id)
            ->orderByDesc('r.id')
            ->limit(100)
            ->get([
                'r.id',
                'r.status',
                'r.reminder_sent_at',
                'r.escalated_at',
                DB::raw('COALESCE(n.response_status, rn.response_status) as response_status'),
                DB::raw('COALESCE(n.responded_at, rn.responded_at) as responded_at'),
            ]);

        $data = [];
        foreach ($rows as $row) {
            [$label, $class] = $this->statusLabel($row);
            $data[$row->id] = [
                'status_label' => $label,
                'status_class' => $class,
                'responded_at_label' => $row->responded_at
                    ? Carbon::parse($row->responded_at)->format('d M Y, h:i A')
                    : null,
            ];
        }

        return response()->json(['requests' => $data])
            ->header('Cache-Control', 'no-store, private');
    }

    /** QA can escalate their own unanswered request before the automatic deadline. */
    public function escalateNow(
        Request $request,
        int $liveAuditRequest,
        QALiveAuditScheduleProcessor $processor
    ): RedirectResponse {
        $user = $request->user();
        abort_unless($user && $this->roleValue($user) === 'qa', 403);

        $record = DB::table('qa_live_audit_requests')
            ->where('id', $liveAuditRequest)
            ->where('qa_user_id', $user->id)
            ->first();

        if (! $record) {
            abort(404);
        }

        $user->loadMissing('teams');
        $teamIds = $user->teams->pluck('id')->map(fn ($id) => (int) $id)->all();
        if (! in_array((int) $record->team_id, $teamIds, true)) {
            abort(403);
        }

        if ($record->status !== 'scheduled' || $record->escalated_at !== null) {
            return back()->with('info', 'This request has already been acknowledged or escalated.');
        }

        $notification = DB::table('qa_notifications')
            ->where('id', $record->notification_id)
            ->first();
        $reminderResponseStatus = $record->reminder_notification_id
            ? DB::table('qa_notifications')->where('id', $record->reminder_notification_id)->value('response_status')
            : null;

        if (($notification && $notification->response_status !== null) || $reminderResponseStatus !== null) {
            return back()->with('info', 'The counsellor has already responded; escalation was not sent.');
        }

        $sent = $processor->escalateRequest($record->id, (int) $user->id, 'manual');

        return back()->with(
            $sent ? 'success' : 'info',
            $sent
                ? 'Escalation sent to the relevant Admin/TL, Super Admin, and QA schedule alerts.'
                : 'The request could not be escalated because its status changed. Refresh the page and check the latest response.'
        );
    }

    /** In-app escalation/alert centre for QA, Admin (TL), and Super Admin. */
    public function alerts(Request $request): View
    {
        $user = $request->user();
        abort_unless($user && in_array($this->roleValue($user), ['qa', 'admin', 'super_admin'], true), 403);

        
$query = DB::table('qa_live_audit_alerts as a')
    ->join('qa_live_audit_requests as r', 'r.id', '=', 'a.request_id')
    ->join('counsellors as c', 'c.id', '=', 'r.counsellor_id')
    ->join('teams as t', 't.id', '=', 'r.team_id')
    ->leftJoin('users as qa', 'qa.id', '=', 'r.qa_user_id')
    ->where('a.recipient_user_id', $user->id)
    ->whereIn('a.alert_type', [
        'live_audit_ignored_auto',
        'live_audit_ignored_manual',
    ]);


        if ($this->roleValue($user) === 'qa') {
            $query->where('r.qa_user_id', $user->id);
        } elseif ($this->roleValue($user) === 'admin') {
            $user->loadMissing('teams');
            $teamIds = $user->teams->pluck('id')->map(fn ($id) => (int) $id)->all();
            $query->whereIn('r.team_id', $teamIds);
        }

        $alerts = $query
            ->orderByRaw('CASE WHEN a.read_at IS NULL THEN 0 ELSE 1 END')
            ->orderByDesc('a.created_at')
            ->limit(200)
            ->get([
                'a.id',
                'a.request_id',
                'a.alert_type',
                'a.message',
                'a.read_at',
                'a.created_at as alert_created_at',
                'r.scheduled_start_at',
                'r.scheduled_end_at',
                'r.status as request_status',
                'c.name as counsellor_name',
                't.name as team_name',
                'qa.name as qa_name',
            ]);

        return view('qa.live-audit-schedules.alerts', [
            'alerts' => $alerts,
            'role' => $this->roleValue($user),
        ]);
    }

    public function markAlertRead(Request $request, int $alert): RedirectResponse
    {
        $user = $request->user();
        abort_unless($user && in_array($this->roleValue($user), ['qa', 'admin', 'super_admin'], true), 403);

        $record = DB::table('qa_live_audit_alerts as a')
            ->join('qa_live_audit_requests as r', 'r.id', '=', 'a.request_id')
            ->where('a.id', $alert)
            ->where('a.recipient_user_id', $user->id)
            ->select(['a.id', 'r.qa_user_id', 'r.team_id'])
            ->first();

        if (! $record) {
            abort(404);
        }

        if ($this->roleValue($user) === 'qa' && (int) $record->qa_user_id !== (int) $user->id) {
            abort(403);
        }

        if ($this->roleValue($user) === 'admin') {
            $user->loadMissing('teams');
            $teamIds = $user->teams->pluck('id')->map(fn ($id) => (int) $id)->all();
            abort_unless(in_array((int) $record->team_id, $teamIds, true), 403);
        }

        DB::table('qa_live_audit_alerts')
            ->where('id', $alert)
            ->where('recipient_user_id', $user->id)
            ->whereNull('read_at')
            ->update([
                'read_at' => now(),
                'updated_at' => now(),
            ]);

        return back()->with('success', 'Alert marked as read.');
    }

    /**
     * The User model casts role to the App\UserRole enum. Normalize it to
     * the stored string value for comparisons with middleware/database roles.
     */
    private function roleValue($user): string
    {
        $role = $user->role ?? '';

        if (is_object($role) && isset($role->value)) {
            return (string) $role->value;
        }

        return (string) $role;
    }

    private function decorateRequests($requests)
    {
        return $requests->map(function ($row) {
            [$label, $class] = $this->statusLabel($row);
            $row->status_label = $label;
            $row->status_class = $class;
            $row->scheduled_start_label = Carbon::parse($row->scheduled_start_at)->format('d M Y, h:i A');
            $row->scheduled_end_label = Carbon::parse($row->scheduled_end_at)->format('h:i A');
            $row->sent_at_label = $row->sent_at
                ? Carbon::parse($row->sent_at)->format('d M Y, h:i A')
                : null;
            $row->responded_at_label = $row->responded_at
                ? Carbon::parse($row->responded_at)->format('d M Y, h:i A')
                : null;
            return $row;
        });
    }

    private function statusLabel(object $row): array
    {
        $response = $row->response_status ?? null;
        $escalated = ($row->escalated_at ?? null) !== null || ($row->status ?? null) === 'escalated';

        if ($response !== null) {
            $label = match ($response) {
                'coming' => 'Coming',
                'on_call' => 'On Call',
                'acknowledged' => 'Acknowledged',
                default => 'Responded',
            };

            return [$escalated ? $label.' (after escalation)' : $label, $escalated ? 'warning' : 'success'];
        }

        if ($escalated) {
            return ['Ignored - Escalated', 'danger'];
        }

        if (($row->reminder_sent_at ?? null) !== null) {
            return ['Reminder sent - awaiting response', 'warning'];
        }

        return ['Awaiting response', 'secondary'];
    }
}
