<?php

namespace App\Http\Controllers;

use App\Models\Counsellor;
use App\Models\Team;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class CallToDeskController extends Controller
{
    /**
     * Dedicated Support Centre workspace for sending desk calls and tracking
     * existing qa_notifications records. Counsellor response handling remains
     * in the existing CounsellorDashboardController workflow.
     */
    public function index(Request $request): View
    {
        $role = $this->roleValue($request);
        abort_unless(in_array($role, ['super_admin', 'admin', 'mis'], true), 403);

        $teamIds = $this->accessibleTeamIds($request);
        $search = trim((string) $request->query('search', ''));
        $selectedTeamId = $request->filled('team') ? (int) $request->query('team') : null;
        $selectedStatus = (string) $request->query('status', 'all');
        if (! in_array($selectedStatus, ['all', 'pending', 'responded'], true)) {
            $selectedStatus = 'all';
        }

        $dateFrom = $request->query('date_from');
        $dateTo = $request->query('date_to');
        $request->validate([
            'date_from' => ['nullable', 'date'],
            'date_to' => ['nullable', 'date', 'after_or_equal:date_from'],
            'team' => ['nullable', 'integer'],
            'status' => ['nullable', 'in:all,pending,responded'],
            'search' => ['nullable', 'string', 'max:120'],
        ]);

        $teamsQuery = Team::query()->orderBy('name');
        if ($teamIds !== null) {
            if ($teamIds === []) {
                $teamsQuery->whereRaw('1 = 0');
            } else {
                $teamsQuery->whereIn('id', $teamIds);
            }
        }
        $teams = $teamsQuery->get(['id', 'name']);

        if ($selectedTeamId && ! $teams->contains('id', $selectedTeamId)) {
            $selectedTeamId = null;
        }

        $recipientQuery = Counsellor::query()
            ->with('team')
            ->where('is_active', true)
            ->whereNotIn('name', ['Total', 'Grand Total']);

        if ($teamIds !== null) {
            $recipientQuery->whereIn('team_id', $teamIds ?: [-1]);
        }
        if ($selectedTeamId) {
            $recipientQuery->where('team_id', $selectedTeamId);
        }
        if ($search !== '') {
            $recipientQuery->where(function ($query) use ($search) {
                $query->where('name', 'like', '%' . $search . '%')
                    ->orWhere('email', 'like', '%' . $search . '%');
            });
        }

        $activeCounsellorCount = (clone $recipientQuery)->count();
        $recipients = (clone $recipientQuery)
            ->orderBy('name')
            ->paginate(15, ['*'], 'recipient_page')
            ->withQueryString();

        $recipientIds = $recipients->getCollection()->pluck('id')->map(fn ($id) => (int) $id)->all();
        $latestCallStatuses = collect();
        if ($recipientIds !== []) {
            $latestIds = DB::table('qa_notifications')
                ->selectRaw('MAX(id) as id')
                ->where('type', 'desk_call')
                ->whereIn('counsellor_id', $recipientIds)
                ->groupBy('counsellor_id');

            $latestCallStatuses = DB::table('qa_notifications as n')
                ->joinSub($latestIds, 'latest_calls', function ($join) {
                    $join->on('n.id', '=', 'latest_calls.id');
                })
                ->leftJoin('users as sender', 'sender.id', '=', 'n.sent_by')
                ->get([
                    'n.id', 'n.counsellor_id', 'n.status', 'n.response_status',
                    'n.sent_at', 'n.responded_at', 'sender.name as sender_name',
                ])
                ->keyBy('counsellor_id');
        }

        // Build an access-scoped activity query. Admin/TLs only see requests
        // for counsellors in their assigned CC Teams; Super Admin and MIS see all.
        $activityBase = DB::table('qa_notifications as n')
            ->join('counsellors as c', 'c.id', '=', 'n.counsellor_id')
            ->leftJoin('teams as t', 't.id', '=', 'c.team_id')
            ->leftJoin('users as sender', 'sender.id', '=', 'n.sent_by')
            ->leftJoin('users as responder', 'responder.id', '=', 'n.responded_by')
            ->where('n.type', 'desk_call');

        if ($teamIds !== null) {
            $activityBase->whereIn('c.team_id', $teamIds ?: [-1]);
        }
        if ($selectedTeamId) {
            $activityBase->where('c.team_id', $selectedTeamId);
        }
        if ($dateFrom) {
            $activityBase->whereDate('n.sent_at', '>=', $dateFrom);
        }
        if ($dateTo) {
            $activityBase->whereDate('n.sent_at', '<=', $dateTo);
        }
        if ($search !== '') {
            $activityBase->where(function ($query) use ($search) {
                $query->where('c.name', 'like', '%' . $search . '%')
                    ->orWhere('c.email', 'like', '%' . $search . '%')
                    ->orWhere('t.name', 'like', '%' . $search . '%')
                    ->orWhere('sender.name', 'like', '%' . $search . '%')
                    ->orWhere('n.message', 'like', '%' . $search . '%');
            });
        }

        $pendingCount = (clone $activityBase)
            ->whereNull('n.response_status')
            ->whereIn('n.status', ['unread', 'read'])
            ->count('n.id');
        $respondedCount = (clone $activityBase)
            ->whereNotNull('n.response_status')
            ->count('n.id');
        $sentTodayCount = (clone $activityBase)
            ->whereDate('n.sent_at', today())
            ->count('n.id');

        $activityQuery = clone $activityBase;
        if ($selectedStatus === 'pending') {
            $activityQuery->whereNull('n.response_status')->whereIn('n.status', ['unread', 'read']);
        } elseif ($selectedStatus === 'responded') {
            $activityQuery->whereNotNull('n.response_status');
        }

        $activities = $activityQuery
            ->orderByDesc('n.sent_at')
            ->orderByDesc('n.id')
            ->limit(100)
            ->get([
                'n.id as notification_id', 'n.counsellor_id', 'n.message', 'n.status',
                'n.response_status', 'n.sent_at', 'n.seen_at', 'n.responded_at',
                'c.name as counsellor_name', 'c.email as counsellor_email',
                't.name as team_name', 'sender.name as sender_name',
                'responder.name as responder_name',
            ]);


        return view('support.call-to-desk.index', [
            'teams' => $teams,
            'recipients' => $recipients,
            'activities' => $activities,
            'latestCallStatuses' => $latestCallStatuses,
            'activeCounsellorCount' => $activeCounsellorCount,
            'pendingCount' => $pendingCount,
            'respondedCount' => $respondedCount,
            'sentTodayCount' => $sentTodayCount,
            'search' => $search,
            'selectedTeamId' => $selectedTeamId,
            'selectedStatus' => $selectedStatus,
            'dateFrom' => $dateFrom,
            'dateTo' => $dateTo,
        ]);
    }

    /** Send a single desk-call request using the existing notification table. */
    public function sendDeskCall(Request $request, Counsellor $counsellor): RedirectResponse
    {
        $user = $request->user();
        abort_unless($user, 401);
        $role = $this->roleValue($request);
        abort_unless(in_array($role, ['admin', 'super_admin', 'mis'], true), 403);

        $this->assertCounsellorAccess($request, $counsellor);
        if (! $counsellor->is_active || in_array(trim((string) $counsellor->name), ['Total', 'Grand Total'], true)) {
            return back()->with('error', 'Only active counsellors can receive desk-call requests.');
        }

        $validated = $request->validate(['note' => ['nullable', 'string', 'max:240']]);
        $hasPendingRequest = DB::table('qa_notifications')
            ->where('counsellor_id', $counsellor->id)
            ->where('type', 'desk_call')
            ->whereNull('response_status')
            ->whereIn('status', ['unread', 'read'])
            ->exists();

        if ($hasPendingRequest) {
            return back()->with('error', 'This counsellor already has an unanswered desk-call request.');
        }

        $note = trim((string) ($validated['note'] ?? ''));
        $now = now();
        $message = "Please come to my desk as soon as possible.\n\nRequested by: {$user->name}";
        if ($note !== '') {
            $message .= "\n\nAdditional note: {$note}";
        }

        DB::table('qa_notifications')->insert([
            'counsellor_id' => $counsellor->id,
            'sent_by' => $user->id,
            'type' => 'desk_call',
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

        return back()->with('success', "Desk-call request sent to {$counsellor->name}.");
    }

    /** Send independent desk-call requests to selected counsellors. */
    public function sendBulkDeskCall(Request $request): RedirectResponse
    {
        $user = $request->user();
        abort_unless($user, 401);
        $role = $this->roleValue($request);
        abort_unless(in_array($role, ['admin', 'super_admin', 'mis'], true), 403);

        $validated = $request->validate([
            'counsellor_ids' => ['required', 'array', 'min:1', 'max:100'],
            'counsellor_ids.*' => ['required', 'integer', 'distinct', 'exists:counsellors,id'],
            'note' => ['nullable', 'string', 'max:240'],
        ]);

        $requestedIds = collect($validated['counsellor_ids'])->map(fn ($id) => (int) $id)->unique()->values();
        $selectedCounsellors = Counsellor::query()->whereIn('id', $requestedIds)->get();

        if ($role === 'admin') {
            $teamIds = $this->accessibleTeamIds($request) ?? [];
            $unauthorised = $selectedCounsellors->contains(
                fn ($counsellor) => ! in_array((int) $counsellor->team_id, $teamIds, true)
            );
            abort_unless(! $unauthorised, 403);
        }

        $activeCounsellors = $selectedCounsellors->filter(function ($counsellor) {
            return $counsellor->is_active
                && ! in_array(trim((string) $counsellor->name), ['Total', 'Grand Total'], true);
        })->values();
        $skippedInactive = $requestedIds->count() - $activeCounsellors->count();
        $activeIds = $activeCounsellors->pluck('id')->map(fn ($id) => (int) $id)->all();

        $pendingIds = $activeIds === [] ? collect() : DB::table('qa_notifications')
            ->where('type', 'desk_call')
            ->whereIn('counsellor_id', $activeIds)
            ->whereNull('response_status')
            ->whereIn('status', ['unread', 'read'])
            ->pluck('counsellor_id')
            ->map(fn ($id) => (int) $id)
            ->unique();

        $recipients = $activeCounsellors->reject(
            fn ($counsellor) => $pendingIds->contains((int) $counsellor->id)
        )->values();
        $skippedPending = $activeCounsellors->count() - $recipients->count();

        if ($recipients->isEmpty()) {
            $message = 'No new desk-call requests were sent.';
            if ($skippedPending > 0) $message .= " {$skippedPending} already had an unanswered request.";
            if ($skippedInactive > 0) $message .= " {$skippedInactive} were inactive or unavailable.";
            return back()->with('error', $message);
        }

        $note = trim((string) ($validated['note'] ?? ''));
        $message = "Please come to my desk as soon as possible.\n\nRequested by: {$user->name}";
        if ($note !== '') $message .= "\n\nAdditional note: {$note}";
        $now = now();
        $rows = [];
        foreach ($recipients as $counsellor) {
            $rows[] = [
                'counsellor_id' => $counsellor->id,
                'sent_by' => $user->id,
                'type' => 'desk_call',
                'message' => $message,
                'sent_at' => $now,
                'seen_at' => null,
                'status' => 'unread',
                'response_status' => null,
                'responded_at' => null,
                'responded_by' => null,
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        DB::table('qa_notifications')->insert($rows);
        $result = 'Desk-call requests sent to ' . count($rows) . ' counsellor(s).';
        if ($skippedPending > 0) $result .= " Skipped {$skippedPending} with an unanswered request.";
        if ($skippedInactive > 0) $result .= " Skipped {$skippedInactive} inactive or unavailable counsellor(s).";

        return back()->with('success', $result);
    }

    /** Live snapshot polling for notification rows visible to the current user. */
    public function activityStatuses(Request $request): JsonResponse
    {
        $user = $request->user();
        abort_unless($user, 401);
        $role = $this->roleValue($request);
        abort_unless(in_array($role, ['admin', 'super_admin', 'mis'], true), 403);

        $validated = $request->validate([
            'notification_ids' => ['required', 'array', 'min:1', 'max:100'],
            'notification_ids.*' => ['required', 'integer', 'distinct'],
        ]);
        $ids = collect($validated['notification_ids'])->map(fn ($id) => (int) $id)->unique()->values();

        $query = DB::table('qa_notifications as n')
            ->join('counsellors as c', 'c.id', '=', 'n.counsellor_id')
            ->where('n.type', 'desk_call')
            ->whereIn('n.id', $ids);
        $teamIds = $this->accessibleTeamIds($request);
        if ($teamIds !== null) $query->whereIn('c.team_id', $teamIds ?: [-1]);

        $statuses = $query->get([
            'n.id', 'n.status', 'n.response_status', 'n.seen_at', 'n.responded_at',
        ])->keyBy('id')->map(function ($row) {
            return $this->formatStatus($row->status, $row->response_status, $row->responded_at, $row->seen_at);
        });

        return response()->json(['statuses' => $statuses]);
    }

    /** Backward-compatible status endpoint for any older cached counsellor page. */
    public function deskCallStatuses(Request $request): JsonResponse
    {
        $user = $request->user();
        abort_unless($user, 401);
        $role = $this->roleValue($request);
        abort_unless(in_array($role, ['admin', 'super_admin', 'mis'], true), 403);

        $validated = $request->validate([
            'counsellor_ids' => ['required', 'array', 'min:1', 'max:100'],
            'counsellor_ids.*' => ['required', 'integer', 'distinct', 'exists:counsellors,id'],
        ]);
        $counsellorIds = collect($validated['counsellor_ids'])->map(fn ($id) => (int) $id)->unique()->values();
        $counsellorQuery = Counsellor::query()->whereIn('id', $counsellorIds);
        $teamIds = $this->accessibleTeamIds($request);
        if ($teamIds !== null) $counsellorQuery->whereIn('team_id', $teamIds ?: [-1]);
        $visibleIds = $counsellorQuery->pluck('id')->map(fn ($id) => (int) $id);
        if ($visibleIds->isEmpty()) return response()->json(['statuses' => (object) []]);

        $latestIds = DB::table('qa_notifications')
            ->selectRaw('MAX(id) as id')
            ->where('type', 'desk_call')
            ->whereIn('counsellor_id', $visibleIds)
            ->groupBy('counsellor_id');
        $rows = DB::table('qa_notifications as n')
            ->joinSub($latestIds, 'latest_calls', fn ($join) => $join->on('n.id', '=', 'latest_calls.id'))
            ->leftJoin('users as sender', 'sender.id', '=', 'n.sent_by')
            ->get(['n.counsellor_id', 'n.status', 'n.response_status', 'n.sent_at', 'n.responded_at', 'sender.name as sender_name']);

        $statuses = $rows->keyBy('counsellor_id')->map(function ($row) {
            return $this->formatStatus($row->status, $row->response_status, $row->responded_at, null) + [
                'sent_at' => $row->sent_at,
                'sender_name' => $row->sender_name,
            ];
        });

        return response()->json(['statuses' => $statuses]);
    }

    private function roleValue(Request $request): string
    {
        $role = $request->user()?->role;
        return strtolower(trim($role instanceof \BackedEnum ? $role->value : (string) $role));
    }

    /** null means unrestricted (Super Admin/MIS); an array scopes an Admin/TL. */
    private function accessibleTeamIds(Request $request): ?array
    {
        if ($this->roleValue($request) !== 'admin') return null;
        return $request->user()->teams()->pluck('teams.id')->map(fn ($id) => (int) $id)->all();
    }

    private function assertCounsellorAccess(Request $request, Counsellor $counsellor): void
    {
        $teamIds = $this->accessibleTeamIds($request);
        if ($teamIds !== null) abort_unless(in_array((int) $counsellor->team_id, $teamIds, true), 403);
    }

    private function formatStatus(?string $status, ?string $responseStatus, $respondedAt = null, $seenAt = null): array
    {
        $responseLabel = match (strtolower((string) $responseStatus)) {
            'coming' => "I'm Coming",
            'on_call' => "I'm On Call",
            'acknowledged' => 'Acknowledged',
            'ready' => 'Ready',
            default => $responseStatus ? ucfirst(str_replace('_', ' ', (string) $responseStatus)) : null,
        };

        if ($responseLabel !== null) {
            return ['label' => $responseLabel, 'state' => 'responded', 'responded_at' => $respondedAt];
        }
        if (strtolower((string) $status) === 'read' || $seenAt) {
            return ['label' => 'Viewed · Awaiting response', 'state' => 'viewed', 'responded_at' => null];
        }
        return ['label' => 'Awaiting response', 'state' => 'pending', 'responded_at' => null];
    }
}
