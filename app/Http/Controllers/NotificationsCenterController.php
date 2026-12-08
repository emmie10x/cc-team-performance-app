<?php

namespace App\Http\Controllers;

use App\Models\Counsellor;

use Illuminate\Http\Request;

use Illuminate\Pagination\LengthAwarePaginator;

use Illuminate\Support\Facades\DB;

use Illuminate\View\View;

use Illuminate\Http\RedirectResponse;

class NotificationsCenterController extends Controller

{

    public function index(Request $request): View

    {

        $user = $request->user();

        abort_unless($user, 401);

        $role = $this->roleValue($user);

        abort_unless(

            in_array(

                $role,

                ['counsellor', 'qa', 'admin', 'super_admin', 'mis'],

                true

            ),

            403

        );

        $filter = (string) $request->query('filter', 'all');

        if (! in_array($filter, [

            'all',

            'needs_action',

            'reschedules',

            'escalations',

            'history',

        ], true)) {

            $filter = 'all';

        }

        /*

         * Assemble the feed from the existing sources.

         * Each item is labelled so the view can render the correct actions.

         */

        $items = collect();

        if ($role === 'counsellor') {

            $items = $this->counsellorItems($user);

        }

        if ($role === 'qa') {

            $items = $items

                ->merge($this->rescheduleItems($user))

                ->merge($this->escalationItems($user, $role))

                ->merge($this->deskCallResponseItems($user));

        }

        if (in_array($role, ['admin', 'super_admin'], true)) {

    $items = $this->escalationItems($user, $role)

        ->merge($this->deskCallResponseItems($user));

}

        if ($role === 'mis') {

            $items = $this->deskCallResponseItems($user);

        }

        // MIS receives desk-call response updates; unrelated escalation sources remain role-restricted.

        $items = $items

            ->sortByDesc('sort_timestamp')

            ->values();

        $summary = [

            'needs_action' => $items

                ->filter(fn ($item) => $item->needs_action)

                ->count(),

            'unread' => $items

                ->filter(fn ($item) => $item->unread)

                ->count(),

            'resolved' => $items

    ->filter(fn ($item) =>

        ! $item->needs_action

        && ! (

            $item->category === 'reschedules'

            && in_array(

                $item->status_label,

                ['Pending review', 'Awaiting QA review'],

                true

            )

        )

    )

    ->count(),

        ];

        $filteredItems = match ($filter) {

            'needs_action' => $items

                ->filter(fn ($item) => $item->needs_action)

                ->values(),

            'reschedules' => $items

                ->where('category', 'reschedules')

                ->values(),

            'escalations' => $items

                ->where('category', 'escalations')

                ->values(),

            'history' => $items

    ->filter(fn ($item) =>

        ! $item->needs_action

        && ! (

            $item->category === 'reschedules'

            && in_array(

                $item->status_label,

                ['Pending review', 'Awaiting QA review'],

                true

            )

        )

    )

    ->values(),

            default => $items,

        };

        $perPage = 20;

        $page = LengthAwarePaginator::resolveCurrentPage();

        $notifications = new LengthAwarePaginator(

            $filteredItems

                ->slice(($page - 1) * $perPage, $perPage)

                ->values(),

            $filteredItems->count(),

            $perPage,

            $page,

            [

                'path' => $request->url(),

                'query' => $request->query(),

            ]

        );

        return view('notifications.index', [

            'notifications' => $notifications,

            'summary' => $summary,

            'role' => $role,

            'filter' => $filter,

        ]);

    }

    /**

 * Poll for unread notifications and newly received events.

 * Used by the dashboard's background notification checker.

 */

public function poll(Request $request)

{

    $user = $request->user();

    abort_unless($user, 401);

    $role = $this->roleValue($user);

    abort_unless(

        in_array(

            $role,

            ['counsellor', 'qa', 'admin', 'super_admin', 'mis'],

            true

        ),

        403

    );

    $sinceTimestamp = filter_var(

        $request->query('since'),

        FILTER_VALIDATE_INT

    );

    // Default to the current time so the first poll does not replay

    // notifications from before this page was opened.

    $sinceTimestamp = $sinceTimestamp !== false

        && $sinceTimestamp !== null

        && $sinceTimestamp > 0

            ? $sinceTimestamp

            : now()->timestamp;

    $since = \Illuminate\Support\Carbon::createFromTimestamp(

        $sinceTimestamp,

        config('app.timezone')

    )->toDateTimeString();

    $events = [];

    $unreadCount = 0;

    /*

    |--------------------------------------------------------------------------

    | COUNSELLOR: incoming QA and desk-call notifications

    |--------------------------------------------------------------------------

    */

    if ($role === 'counsellor') {

        $counsellorId = (int) ($user->counsellor_id ?? 0);

        if ($counsellorId > 0) {

            $unreadCount = DB::table('qa_notifications')

                ->where('counsellor_id', $counsellorId)

                ->where('status', 'unread')

                ->count();

            $rows = DB::table('qa_notifications as n')

                ->leftJoin(

                    'users as sender',

                    'sender.id',

                    '=',

                    'n.sent_by'

                )

                ->where('n.counsellor_id', $counsellorId)

                ->where('n.status', 'unread')

                ->where(function ($query) use ($since) {

                    $query

                        ->where('n.sent_at', '>=', $since)

                        ->orWhere('n.created_at', '>=', $since);

                })

                ->orderByDesc('n.id')

                ->limit(10)

                ->get([

                    'n.id',

                    'n.type',

                    'n.message',

                    'n.sent_at',

                    'n.created_at',

                    'sender.name as sender_name',

                ]);

            foreach ($rows as $row) {

                $title = match (strtolower((string) $row->type)) {

                    'desk_call' => 'Call to Desk',

                    'live_audit' => 'Live Audit Request',

                    'live_audit_reminder' => 'Live Audit Reminder',

                    'qa_audit_reminder' => 'QA Reminder',

                    'extra_qa_audit' => 'Extra QA Audit Request',

                    default => 'New Notification',

                };

                $events[] = [

                    'id' => 'qa-notification-' . $row->id,

                    'title' => $title,

                    'message' => (string) $row->message,

                    'subtitle' => $row->sender_name

                        ? 'From ' . $row->sender_name

                        : 'New notification',

                    'url' => route('notifications.center.index'),

                    'created_at' => $row->sent_at ?: $row->created_at,

                ];

            }

        }

    }

    /*

    |--------------------------------------------------------------------------

    | ADMIN / SUPER ADMIN: desk-call responses and Live Audit escalations

    |--------------------------------------------------------------------------

    */

    if (in_array($role, ['admin', 'super_admin'], true)) {

        $unreadResponseQuery = DB::table('desk_call_response_alerts')

            ->where('recipient_user_id', $user->id)

            ->whereNull('read_at');

        $unreadCount += $unreadResponseQuery->count();

        $responseRows = DB::table('desk_call_response_alerts as a')

            ->leftJoin(

                'counsellors as c',

                'c.id',

                '=',

                'a.counsellor_id'

            )

            ->where('a.recipient_user_id', $user->id)

            ->whereNull('a.read_at')

            ->where('a.created_at', '>=', $since)

            ->orderByDesc('a.id')

            ->limit(10)

            ->get([

                'a.id',

                'a.message',

                'a.response_status',

                'a.responded_at',

                'a.created_at',

                'c.name as counsellor_name',

            ]);

        foreach ($responseRows as $row) {

            $responseLabel = $row->response_status === 'coming'

                ? "I'm Coming"

                : "I'm On Call";

            $events[] = [

                'id' => 'desk-call-response-' . $row->id,

                'title' => 'Desk Call Response',

                'message' => (string) $row->message,

                'subtitle' => ($row->counsellor_name ?: 'A counsellor')

                    . ' · ' . $responseLabel,

                'url' => route('notifications.center.index'),

                'created_at' => $row->responded_at ?: $row->created_at,

            ];

        }

        // Preserve the existing unread Live Audit escalation alerts.

        $escalationQuery = DB::table('qa_live_audit_alerts as a')

            ->join(

                'qa_live_audit_requests as r',

                'r.id',

                '=',

                'a.request_id'

            )

            ->where('a.recipient_user_id', $user->id)

            ->whereIn('a.alert_type', [

                'live_audit_ignored_auto',

                'live_audit_ignored_manual',

            ]);

        if ($role === 'admin') {

            $user->loadMissing('teams');

            $teamIds = $user->teams

                ->pluck('id')

                ->map(fn ($id) => (int) $id)

                ->all();

            $escalationQuery->whereIn('r.team_id', $teamIds);

        }

        $unreadCount += (clone $escalationQuery)

            ->whereNull('a.read_at')

            ->count();

        $escalationRows = (clone $escalationQuery)

            ->join(

                'counsellors as c',

                'c.id',

                '=',

                'r.counsellor_id'

            )

            ->whereNull('a.read_at')

            ->where('a.created_at', '>=', $since)

            ->orderByDesc('a.id')

            ->limit(10)

            ->get([

                'a.id',

                'a.message',

                'a.alert_type',

                'a.created_at',

                'c.name as counsellor_name',

            ]);

        foreach ($escalationRows as $row) {

            $events[] = [

                'id' => 'live-audit-alert-' . $row->id,

                'title' => $row->alert_type === 'live_audit_ignored_auto'

                    ? 'Automatic Live Audit Escalation'

                    : 'Manual Live Audit Escalation',

                'message' => (string) $row->message,

                'subtitle' => $row->counsellor_name ?: 'Live Audit alert',

                'url' => route('notifications.center.index'),

                'created_at' => $row->created_at,

            ];

        }

    }

    /*

    |--------------------------------------------------------------------------

    | QA: pending reschedules and assigned Live Audit escalation alerts

    |--------------------------------------------------------------------------

    */

    if ($role === 'qa') {

        $pendingRescheduleQuery = DB::table(

            'qa_live_audit_reschedule_requests as sr'

        )

            ->join(

                'qa_live_audit_requests as r',

                'r.id',

                '=',

                'sr.live_audit_request_id'

            )

            ->where('r.qa_user_id', $user->id)

            ->where('sr.status', 'pending');

        $unreadCount += $pendingRescheduleQuery->count();

        $rescheduleRows = (clone $pendingRescheduleQuery)

            ->join(

                'counsellors as c',

                'c.id',

                '=',

                'sr.counsellor_id'

            )

            ->where('sr.created_at', '>=', $since)

            ->orderByDesc('sr.id')

            ->limit(10)

            ->get([

                'sr.id',

                'sr.reason',

                'sr.created_at',

                'c.name as counsellor_name',

            ]);

        foreach ($rescheduleRows as $row) {

            $events[] = [

                'id' => 'reschedule-' . $row->id,

                'title' => 'Live Audit Reschedule Request',

                'message' => (string) ($row->reason ?: 'A reschedule was requested.'),

                'subtitle' => $row->counsellor_name ?: 'Counsellor',

                'url' => route('notifications.center.index'),

                'created_at' => $row->created_at,

            ];

        }

        $qaAlertQuery = DB::table('qa_live_audit_alerts as a')

            ->join(

                'qa_live_audit_requests as r',

                'r.id',

                '=',

                'a.request_id'

            )

            ->where('a.recipient_user_id', $user->id)

            ->where('r.qa_user_id', $user->id)

            ->whereIn('a.alert_type', [

                'live_audit_ignored_auto',

                'live_audit_ignored_manual',

            ]);

        $unreadCount += (clone $qaAlertQuery)

            ->whereNull('a.read_at')

            ->count();

        $qaAlertRows = (clone $qaAlertQuery)

            ->join(

                'counsellors as c',

                'c.id',

                '=',

                'r.counsellor_id'

            )

            ->whereNull('a.read_at')

            ->where('a.created_at', '>=', $since)

            ->orderByDesc('a.id')

            ->limit(10)

            ->get([

                'a.id',

                'a.message',

                'a.alert_type',

                'a.created_at',

                'c.name as counsellor_name',

            ]);

        foreach ($qaAlertRows as $row) {

            $events[] = [

                'id' => 'qa-live-audit-alert-' . $row->id,

                'title' => $row->alert_type === 'live_audit_ignored_auto'

                    ? 'Automatic Live Audit Escalation'

                    : 'Manual Live Audit Escalation',

                'message' => (string) $row->message,

                'subtitle' => $row->counsellor_name ?: 'Live Audit alert',

                'url' => route('notifications.center.index'),

                'created_at' => $row->created_at,

            ];

        }

    }

    // MIS: alert the original MIS requester when a counsellor responds to a desk call.

    if ($role === 'mis') {

        $misDeskResponseQuery = DB::table('desk_call_response_alerts as a')

            ->where('a.recipient_user_id', $user->id)

            ->whereNull('a.read_at');

        $unreadCount += (clone $misDeskResponseQuery)->count();

        $misDeskResponseRows = (clone $misDeskResponseQuery)

            ->leftJoin('counsellors as c', 'c.id', '=', 'a.counsellor_id')

            ->where('a.created_at', '>=', $since)

            ->orderByDesc('a.id')

            ->limit(10)

            ->get([

                'a.id',

                'a.counsellor_id',

                'a.message',

                'a.response_status',

                'a.responded_at',

                'a.created_at',

                'c.name as counsellor_name',

            ]);

        foreach ($misDeskResponseRows as $row) {

            $responseLabel = match (strtolower((string) $row->response_status)) {

                'coming' => "I'm Coming",

                'on_call' => "I'm On Call",

                'acknowledged' => 'Acknowledged',

                default => ucfirst(str_replace('\_', ' ', (string) $row->response_status)),

            };

            $events[] = [

                'id' => 'desk-call-response-' . $row->id,

                'title' => 'Call to Desk Response',

                'message' => (string) $row->message,

                'subtitle' => ($row->counsellor_name ?: 'A counsellor') . ' · ' . $responseLabel,

                'url' => route('counsellors', ['counsellor' => $row->counsellor_id]),

                'created_at' => $row->responded_at ?: $row->created_at,

            ];

        }

    }

    // QA: alert the original QA requester as soon as the counsellor responds to a desk call.

    if ($role === 'qa') {

        $qaDeskResponseQuery = DB::table('desk_call_response_alerts as a')

            ->where('a.recipient_user_id', $user->id)

            ->whereNull('a.read_at');

        $unreadCount += (clone $qaDeskResponseQuery)->count();

        $qaDeskResponseRows = (clone $qaDeskResponseQuery)

            ->leftJoin('counsellors as c', 'c.id', '=', 'a.counsellor_id')

            ->where('a.created_at', '>=', $since)

            ->orderByDesc('a.id')

            ->limit(10)

            ->get([

                'a.id',

                'a.counsellor_id',

                'a.message',

                'a.response_status',

                'a.responded_at',

                'a.created_at',

                'c.name as counsellor_name',

            ]);

        foreach ($qaDeskResponseRows as $row) {

            $responseLabel = match (strtolower((string) $row->response_status)) {

                'coming' => "I'm Coming",

                'on_call' => "I'm On Call",

                'acknowledged' => 'Acknowledged',

                default => ucfirst(str_replace('\_', ' ', (string) $row->response_status)),

            };

            $events[] = [

                'id' => 'desk-call-response-' . $row->id,

                'title' => 'Call to Desk Response',

                'message' => (string) $row->message,

                'subtitle' => ($row->counsellor_name ?: 'A counsellor') . ' · ' . $responseLabel,

                'url' => route('qa.audit.create', ['counsellor' => $row->counsellor_id]),

                'created_at' => $row->responded_at ?: $row->created_at,

            ];

        }

    }

    // Support Centre alerts use their own tables and counters. They are returned

    // separately so the existing Notifications Centre feed and unread badge remain intact.

    $supportEvents = [];

    $supportUnread = [

        'assistance' => 0,

        'chats' => 0,

    ];

    if (\Illuminate\Support\Facades\Schema::hasTable('admin_assistance_requests')) {

        if (in_array($role, ['super_admin', 'admin', 'mis', 'qa'], true)) {

            $supportUnread['assistance'] = DB::table('admin_assistance_requests')

                ->where('recipient_user_id', $user->id)

                ->where('status', 'pending')

                ->count();

            // Notify for every request created since the previous poll, even if

            // its status has already changed from Pending. This prevents a fast

            // acknowledgement from suppressing the original browser alert.

            $assistanceRows = DB::table('admin_assistance_requests')

                ->where('recipient_user_id', $user->id)

                ->where('created_at', '>=', $since)

                ->orderByDesc('id')

                ->limit(10)

                ->get(['id', 'requester_name', 'subject', 'issue', 'created_at']);

            foreach ($assistanceRows as $row) {

                $issuePreview = trim((string) $row->issue);

                if (mb_strlen($issuePreview) > 150) {

                    $issuePreview = mb_substr($issuePreview, 0, 147) . '…';

                }

                $supportEvents[] = [

                    'id' => 'support-assistance-' . $row->id,

                    'title' => 'New Assistance Request',

                    'subtitle' => 'From ' . ($row->requester_name ?: 'a counsellor'),

                    'message' => (string) $row->subject . ($issuePreview !== '' ? ': ' . $issuePreview : ''),

                    'url' => route('support.assistance.show', ['assistanceRequest' => $row->id]),

                    'link_text' => 'Open full request',

                    'created_at' => $row->created_at,

                ];

            }

        }

        if ($role === 'counsellor') {

            $statusRows = DB::table('admin_assistance_requests')

                ->where('requester_user_id', $user->id)

                ->whereIn('status', ['acknowledged', 'contacted', 'resolved'])

                ->where('updated_at', '>=', $since)

                ->orderByDesc('updated_at')

                ->limit(10)

                ->get(['id', 'recipient_name', 'subject', 'status', 'updated_at']);

            foreach ($statusRows as $row) {

                $supportEvents[] = [

                    'id' => 'support-assistance-status-' . $row->id . '-' . strtotime((string) $row->updated_at),

                    'title' => 'Assistance Request Update',

                    'subtitle' => 'Update from ' . ($row->recipient_name ?: 'your administrator'),

                    'message' => '“' . $row->subject . '” is now ' . ucfirst($row->status) . '.',

                    'url' => route('support.assistance.create'),

                    'link_text' => 'View My Requests',

                    'created_at' => $row->updated_at,

                ];

            }

        }

    }

    if (\Illuminate\Support\Facades\Schema::hasTable('private_conversations')
        && \Illuminate\Support\Facades\Schema::hasTable('private_messages')
        && \Illuminate\Support\Facades\Schema::hasColumn('private_conversations', 'counsellor_last_read_at')
        && \Illuminate\Support\Facades\Schema::hasColumn('private_conversations', 'admin_last_read_at')) {

        $chatParticipantScope = function ($query) use ($role, $user) {
            if ($role === 'counsellor') {
                $query->where('c.counsellor_user_id', $user->id);
                return;
            }

            // Administrators can occupy either participant slot in admin/admin chats.
            $query->where(function ($participantQuery) use ($user) {
                $participantQuery
                    ->where('c.counsellor_user_id', $user->id)
                    ->orWhere('c.admin_user_id', $user->id);
            });
        };

        $participantReadAt = 'CASE WHEN c.counsellor_user_id = ? THEN c.counsellor_last_read_at ELSE c.admin_last_read_at END';
        $participantReadBindings = [(int) $user->id];

        $supportUnread['chats'] = DB::table('private_conversations as c')
            ->where($chatParticipantScope)
            ->whereNotNull('c.last_message_at')
            ->where(function ($query) use ($participantReadAt, $participantReadBindings) {
                $query->whereRaw($participantReadAt . ' IS NULL', $participantReadBindings)
                    ->orWhereRaw('c.last_message_at > ' . $participantReadAt, $participantReadBindings);
            })
            ->count();

        // Group fresh incoming messages by conversation so a busy chat does
        // not generate a stack of separate popup cards for every message.
        $messageSummaryQuery = DB::table('private_messages as m')
            ->join('private_conversations as c', 'c.id', '=', 'm.conversation_id')
            ->where($chatParticipantScope)
            ->where('m.sender_user_id', '<>', $user->id)
            ->where('m.expires_at', '>', now())
            ->where('m.created_at', '>=', $since)
            ->select('m.conversation_id')
            ->selectRaw('COUNT(*) as message_count')
            ->selectRaw('MAX(m.id) as latest_message_id')
            ->groupBy('m.conversation_id');

        $messageRows = DB::query()
            ->fromSub($messageSummaryQuery, 'message_summary')
            ->join('private_messages as m', 'm.id', '=', 'message_summary.latest_message_id')
            ->leftJoin('users as sender', 'sender.id', '=', 'm.sender_user_id')
            ->orderByDesc('m.id')
            ->limit(15)
            ->get([
                'm.id', 'm.conversation_id', 'm.body', 'm.created_at',
                'message_summary.message_count',
                'sender.name as sender_name',
            ]);

        foreach ($messageRows as $row) {
            $preview = trim((string) $row->body);
            if (mb_strlen($preview) > 180) {
                $preview = mb_substr($preview, 0, 177) . '…';
            }

            $messageCount = max(1, (int) $row->message_count);
            $supportEvents[] = [
                'id' => 'support-chat-conversation-' . $row->conversation_id . '-' . $row->id,
                'event_type' => 'private_chat',
                'title' => $messageCount > 1 ? 'New Private Chat Messages' : 'New Private Chat Message',
                'subtitle' => 'From ' . ($row->sender_name ?: 'your conversation partner'),
                'message' => $preview,
                'message_count' => $messageCount,
                'url' => route('support.chats.show', ['conversation' => $row->conversation_id]),
                'link_text' => 'Open Private Chat',
                'conversation_id' => (int) $row->conversation_id,
                'created_at' => $row->created_at,
            ];
        }
    }

    return response()->json([

        'unread_count' => (int) $unreadCount,

        'server_time' => now()->timestamp,

        'events' => collect($events)

            ->sortByDesc('created_at')

            ->values(),

        'support_unread' => $supportUnread,

        'support_events' => collect($supportEvents)

            ->sortByDesc('created_at')

            ->values(),

    ]);

}

    /**

     * Accept responsibility for an escalation.

     */

    public function acknowledgeEscalation(

        Request $request,

        int $alert

    ): RedirectResponse {

        $user = $request->user();

        $role = $this->roleValue($user);

        abort_unless(

            in_array($role, ['admin', 'super_admin'], true),

            403

        );

        $result = DB::transaction(function () use (

            $user,

            $role,

            $alert

        ) {

            $alertRow = $this->accessibleEscalationAlert(

                $user,

                $role,

                $alert

            );

            $case = DB::table('qa_live_audit_requests')

                ->where('id', $alertRow->request_id)

                ->lockForUpdate()

                ->first();

            if (! $case || ! $case->escalated_at) {

                return 'not_escalated';

            }

            if ($case->escalation_resolved_at !== null) {

                return 'resolved';

            }

            if ($case->escalation_acknowledged_at !== null) {

                return (int) $case->escalation_acknowledged_by_user_id

                    === (int) $user->id

                    ? 'already_owned'

                    : 'owned_by_other';

            }

            DB::table('qa_live_audit_requests')

                ->where('id', $case->id)

                ->update([

                    'escalation_acknowledged_at' => now(),

                    'escalation_acknowledged_by_user_id' => $user->id,

                    'updated_at' => now(),

                ]);

            return 'acknowledged';

        });

        $messages = [

            'acknowledged' => [

                'success',

                'Escalation acknowledged. You are now responsible for following up.',

            ],

            'already_owned' => [

                'info',

                'You have already acknowledged this escalation.',

            ],

            'owned_by_other' => [

                'info',

                'Another user has already taken responsibility for this escalation.',

            ],

            'resolved' => [

                'info',

                'This escalation has already been resolved.',

            ],

            'not_escalated' => [

                'info',

                'This request is not currently recorded as escalated.',

            ],

        ];

        [$type, $message] = $messages[$result];

        return back()->with($type, $message);

    }

    /**

     * Resolve an escalation after follow-up has been completed.

     */

    public function resolveEscalation(

        Request $request,

        int $alert

    ): RedirectResponse {

        $user = $request->user();

        $role = $this->roleValue($user);

        abort_unless(

            in_array($role, ['admin', 'super_admin'], true),

            403

        );

        $validated = $request->validate([

            'resolution_note' => [

                'required',

                'string',

                'min:5',

                'max:2000',

            ],

        ]);

        $note = trim($validated['resolution_note']);

        if (mb_strlen($note) < 5) {

            return back()

                ->withErrors([

                    'resolution_note' =>

                        'Please enter a meaningful resolution note.',

                ])

                ->withInput();

        }

        $result = DB::transaction(function () use (

            $user,

            $role,

            $alert,

            $note

        ) {

            $alertRow = $this->accessibleEscalationAlert(

                $user,

                $role,

                $alert

            );

            $case = DB::table('qa_live_audit_requests')

                ->where('id', $alertRow->request_id)

                ->lockForUpdate()

                ->first();

            if (! $case || ! $case->escalated_at) {

                return 'not_escalated';

            }

            if ($case->escalation_resolved_at !== null) {

                return 'already_resolved';

            }

            if ($case->escalation_acknowledged_at === null) {

                return 'must_acknowledge';

            }

            $isOwner =

                (int) $case->escalation_acknowledged_by_user_id

                === (int) $user->id;

            if (! $isOwner && $role !== 'super_admin') {

                return 'owned_by_other';

            }

            DB::table('qa_live_audit_requests')

                ->where('id', $case->id)

                ->update([

                    'escalation_resolved_at' => now(),

                    'escalation_resolved_by_user_id' => $user->id,

                    'escalation_resolution_note' => $note,

                    'updated_at' => now(),

                ]);

            return 'resolved';

        });

        $messages = [

            'resolved' => [

                'success',

                'Escalation marked as resolved. The resolution note has been recorded.',

            ],

            'already_resolved' => [

                'info',

                'This escalation has already been resolved.',

            ],

            'must_acknowledge' => [

                'info',

                'Acknowledge this escalation before resolving it.',

            ],

            'owned_by_other' => [

                'info',

                'This escalation belongs to another handler. A Super Admin can resolve it if necessary.',

            ],

            'not_escalated' => [

                'info',

                'This request is not currently recorded as escalated.',

            ],

        ];

        [$type, $message] = $messages[$result];

        return back()->with($type, $message);

    }

    /**

     * Find an actual escalation assigned to the signed-in user.

     * Must be called inside a database transaction.

     */

    private function accessibleEscalationAlert(

        $user,

        string $role,

        int $alert

    ): object {

        $row = DB::table('qa_live_audit_alerts as a')

            ->join(

                'qa_live_audit_requests as r',

                'r.id',

                '=',

                'a.request_id'

            )

            ->where('a.id', $alert)

            ->where('a.recipient_user_id', $user->id)

            ->whereIn('a.alert_type', [

                'live_audit_ignored_auto',

                'live_audit_ignored_manual',

            ])

            ->select([

                'a.id',

                'a.request_id',

                'r.team_id',

            ])

            ->lockForUpdate()

            ->first();

        if (! $row) {

            abort(404);

        }

        if ($role === 'admin') {

            $assignedToTeam = DB::table('team_user')

                ->where('user_id', $user->id)

                ->where('team_id', $row->team_id)

                ->exists();

            abort_unless($assignedToTeam, 403);

        }

        return $row;

    }

    /**

     * Counsellor: existing QA notifications and their linked audit requests.

     */

    private function counsellorItems($user)

    {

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

        $rows = DB::table('qa_notifications as n')

            ->leftJoin('users as sender', 'sender.id', '=', 'n.sent_by')

            ->leftJoin('qa_live_audit_requests as la', function ($join) {

                $join->on(function ($condition) {

                    $condition

                        ->on('la.notification_id', '=', 'n.id')

                        ->orOn('la.reminder_notification_id', '=', 'n.id');

                });

                $join->on(

                    'la.counsellor_id',

                    '=',

                    'n.counsellor_id'

                );

            })

            ->leftJoin('teams as t', 't.id', '=', 'la.team_id')

            ->leftJoin(

                'qa_live_audit_reschedule_requests as pr',

                function ($join) {

                    $join->on(

                        'pr.live_audit_request_id',

                        '=',

                        'la.id'

                    )->where('pr.status', '=', 'pending');

                }

            )

            ->where('n.counsellor_id', $counsellor->id)

            ->orderByDesc('n.sent_at')

            ->orderByDesc('n.id')

            ->get([

                'n.id',

                'n.type',

                'n.message',

                'n.sent_at',

                'n.created_at',

                'n.seen_at',

                'n.status',

                'n.response_status',

                'n.responded_at',

                'sender.name as sender_name',

                'la.id as live_audit_request_id',

                'la.status as live_audit_status',

                'la.scheduled_start_at',

                'la.scheduled_end_at',

                'la.reminder_sent_at',

                'la.escalated_at',

                't.name as team_name',

                'pr.id as pending_reschedule_id',

                'pr.reason as reschedule_reason',

                'pr.proposed_start_at as reschedule_proposed_start_at',

                'pr.proposed_end_at as reschedule_proposed_end_at',

                'pr.created_at as reschedule_created_at',

            ]);

        return $rows->map(function ($row) {

            $type = strtolower((string) $row->type);

            $isLiveAuditNotification = in_array(

                $type,

                ['live_audit', 'live_audit_reminder'],

                true

            );

            $isDeskCallNotification = $type === 'desk_call';

            $reschedulePending =

                $row->live_audit_status === 'reschedule_pending'

                || ! empty($row->pending_reschedule_id);

            $isRescheduleDecision =

                $type === 'live_audit_reschedule_decision';

            $hasResponse = filled($row->response_status);

            $needsAction =

    ! $reschedulePending

    && ! $isRescheduleDecision

    && ! $hasResponse

    && (

        $isDeskCallNotification

        || (

            $isLiveAuditNotification

            && $row->live_audit_status === 'scheduled'

            && empty($row->escalated_at)

        )

    );

            $unread = $row->status === 'unread';

            $category = (

    $reschedulePending || $isRescheduleDecision

)

    ? 'reschedules'

    : (

        ($isLiveAuditNotification || $isDeskCallNotification)

            ? 'requests'

            : 'updates'

    );

            $title = match ($type) {

                'live_audit' => 'Live Audit Request',

                'live_audit_reminder' => 'Live Audit Reminder',

                'desk_call' => 'Call to Desk',

                'live_audit_reschedule_decision' => 'Reschedule Decision',

                'extra_qa_audit' => 'Extra QA Audit Request',

                'qa_audit_reminder' => 'QA Reminder',

                default => 'Notification',

            };

            $responseLabel = match (

                strtolower((string) $row->response_status)

            ) {

                'coming' => 'Coming',

                'on_call' => 'On Call',

                'ready' => 'Ready for audit',

                'acknowledged' => 'Acknowledged',

                default => $row->response_status

                    ? ucfirst(str_replace('\_', ' ', $row->response_status))

                    : null,

            };

            $statusLabel = $reschedulePending

                ? 'Awaiting QA review'

                : ($responseLabel

                    ?? ($needsAction

                        ? 'Awaiting response'

                        : ($unread ? 'Unread' : 'Read')));

            $canReschedule =

                ! empty($row->live_audit_request_id)

                && in_array(

                    $row->live_audit_status,

                    ['scheduled', 'acknowledged'],

                    true

                )

                && empty($row->escalated_at)

                && ! empty($row->scheduled_end_at)

                && strtotime($row->scheduled_end_at) > time()

                && empty($row->pending_reschedule_id);

            $createdAt = $row->sent_at

                ?: $row->created_at

                ?: null;

            return (object) [

                'id' => 'notification-' . $row->id,

                'kind' => 'counsellor_notification',

                'category' => $category,

                'title' => $reschedulePending

                    ? 'Reschedule Request'

                    : $title,

                'message' => $reschedulePending

                    ? ($row->reschedule_reason ?: 'You requested a different time for this Live Audit.')

                    : $row->message,

                'created_at' => $createdAt,

                'sort_timestamp' => $createdAt

                    ? (strtotime($createdAt) ?: 0)

                    : 0,

                'unread' => $unread,

                'needs_action' => $needsAction,

                'status_label' => $statusLabel,

                'notification_id' => (int) $row->id,

                'response_status' => $row->response_status,

                'response_label' => $responseLabel,

                'responded_at' => $row->responded_at,

                'sender_name' => $row->sender_name

                    ?: 'QA team member',

                'live_audit_request_id' =>

                    $row->live_audit_request_id,

                'live_audit_status' => $row->live_audit_status,

                'scheduled_start_at' => $row->scheduled_start_at,

                'scheduled_end_at' => $row->scheduled_end_at,

                'reminder_sent_at' => $row->reminder_sent_at,

                'escalated_at' => $row->escalated_at,

                'team_name' => $row->team_name,

                'pending_reschedule_id' =>

                    $row->pending_reschedule_id,

                'reschedule_reason' => $row->reschedule_reason,

                'proposed_start_at' => $row->reschedule_proposed_start_at,

                'proposed_end_at' => $row->reschedule_proposed_end_at,

                'reschedule_created_at' => $row->reschedule_created_at,

                'can_reschedule' => $canReschedule,

                'read_at' => $row->seen_at,

            ];

        });

    }

    /**

     * QA: reschedule requests assigned to this QA user.

     */

    private function rescheduleItems($user)

    {

        $rows = DB::table('qa_live_audit_reschedule_requests as sr')

            ->join(

                'qa_live_audit_requests as r',

                'r.id',

                '=',

                'sr.live_audit_request_id'

            )

            ->join('counsellors as c', 'c.id', '=', 'sr.counsellor_id')

            ->join('teams as t', 't.id', '=', 'r.team_id')

            ->leftJoin(

                'qa_live_audit_requests as replacement',

                'replacement.id',

                '=',

                'sr.replacement_live_audit_request_id'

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

            ->get([

                'sr.id',

                'sr.live_audit_request_id',

                'sr.reason',

                'sr.proposed_start_at',

                'sr.proposed_end_at',

                'sr.status',

                'sr.reviewed_at',

                'sr.review_note',

                'sr.created_at',

                'sr.replacement_live_audit_request_id',

                'replacement.scheduled_start_at as replacement_scheduled_start_at',

                'replacement.scheduled_end_at as replacement_scheduled_end_at',

                'replacement.status as replacement_status',

                'reviewer.name as reviewer_name',

                'c.name as counsellor_name',

                't.name as team_name',

                'r.scheduled_start_at',

                'r.scheduled_end_at',

            ]);

        return $rows->map(function ($row) {

            $pending = $row->status === 'pending';

            return (object) [

                'id' => 'reschedule-' . $row->id,

                'kind' => 'reschedule',

                'category' => 'reschedules',

                'title' => 'Live Audit Reschedule Request',

                'message' => $row->reason,

                'created_at' => $row->created_at,

                'sort_timestamp' => $row->created_at

                    ? (strtotime($row->created_at) ?: 0)

                    : 0,

                'unread' => false,

                'needs_action' => $pending,

                'status_label' => $pending

                    ? 'Pending review'

                    : ucfirst(str_replace('\_', ' ', $row->status)),

                'reschedule_id' => (int) $row->id,

                'live_audit_request_id' =>

                    (int) $row->live_audit_request_id,

                'counsellor_name' => $row->counsellor_name,

                'team_name' => $row->team_name,

                'scheduled_start_at' => $row->scheduled_start_at,

                'scheduled_end_at' => $row->scheduled_end_at,

                'proposed_start_at' => $row->proposed_start_at,

                'proposed_end_at' => $row->proposed_end_at,

                'reviewed_at' => $row->reviewed_at,

                'review_note' => $row->review_note,

                'reviewer_name' => $row->reviewer_name,

                'replacement_live_audit_request_id' =>

                    $row->replacement_live_audit_request_id,

                'replacement_scheduled_start_at' =>

    $row->replacement_scheduled_start_at,

'replacement_scheduled_end_at' =>

    $row->replacement_scheduled_end_at,

'replacement_status' =>

    $row->replacement_status,

                'notification_id' => null,

                'alert_id' => null,

                'read_at' => null,

            ];

        });

    }

    /**

 * Desk-call responses sent to the original requester.

 */

private function deskCallResponseItems($user)

{

    $rows = DB::table('desk_call_response_alerts as a')

        ->join('counsellors as c', 'c.id', '=', 'a.counsellor_id')

        ->leftJoin('teams as t', 't.id', '=', 'c.team_id')

        ->leftJoin('users as responder', 'responder.id', '=', 'a.responded_by')

        ->where('a.recipient_user_id', $user->id)

        ->orderByRaw('CASE WHEN a.read_at IS NULL THEN 0 ELSE 1 END')

        ->orderByDesc('a.created_at')

        ->orderByDesc('a.id')

        ->limit(200)

        ->get([

            'a.id',

            'a.qa_notification_id',

            'a.counsellor_id',

            'a.response_status',

            'a.message',

            'a.responded_at',

            'a.read_at',

            'a.created_at',

            'c.name as counsellor_name',

            't.name as team_name',

            'responder.name as responder_name',

        ]);

    return $rows->map(function ($row) {

        $responseLabel = match (strtolower((string) $row->response_status)) {

            'coming' => "I'm Coming",

            'on_call' => "I'm On Call",

            'acknowledged' => 'Acknowledged',

            default => ucfirst(

                str_replace('\_', ' ', (string) $row->response_status)

            ),

        };

        return (object) [

            'id' => 'desk-call-response-' . $row->id,

            'kind' => 'desk_call_response',

            'category' => 'updates',

            'title' => 'Desk Call Response',

            'message' => $row->message,

            'created_at' => $row->created_at,

            'sort_timestamp' => $row->created_at

                ? (strtotime($row->created_at) ?: 0)

                : 0,

            'unread' => $row->read_at === null,

            'needs_action' => false,

            'status_label' => $row->read_at === null

                ? 'New response'

                : 'Read',

            'desk_call_response_alert_id' => (int) $row->id,

            'qa_notification_id' => (int) $row->qa_notification_id,

            'response_status' => $row->response_status,

            'response_label' => $responseLabel,

            'responded_at' => $row->responded_at,

            'counsellor_name' => $row->counsellor_name,

            'team_name' => $row->team_name,

            'responder_name' => $row->responder_name,

            'read_at' => $row->read_at,

            'notification_id' => null,

            'alert_id' => null,

            'reschedule_id' => null,

            'can_acknowledge' => false,

            'can_resolve' => false,

            'can_reschedule' => false,

            'scheduled_start_at' => null,

            'scheduled_end_at' => null,

            'live_audit_status' => null,

            'pending_reschedule_id' => null,

            'review_note' => null,

            'resolution_note' => null,

        ];

    });

}

    /**

     * QA, Admin/TL and Super Admin: actual escalation alerts only.

     */

    /**

     * QA, Admin/TL and Super Admin: actual escalation alerts only.

     * Read status is separate from case handling status.

     */

    private function escalationItems($user, string $role)

    {

        $query = DB::table('qa_live_audit_alerts as a')

            ->join(

                'qa_live_audit_requests as r',

                'r.id',

                '=',

                'a.request_id'

            )

            ->join('counsellors as c', 'c.id', '=', 'r.counsellor_id')

            ->join('teams as t', 't.id', '=', 'r.team_id')

            ->leftJoin('users as qa', 'qa.id', '=', 'r.qa_user_id')

            ->leftJoin(

                'users as escalation_handler',

                'escalation_handler.id',

                '=',

                'r.escalation_acknowledged_by_user_id'

            )

            ->leftJoin(

                'users as escalation_resolver',

                'escalation_resolver.id',

                '=',

                'r.escalation_resolved_by_user_id'

            )

            ->where('a.recipient_user_id', $user->id)

            ->whereIn('a.alert_type', [

                'live_audit_ignored_auto',

                'live_audit_ignored_manual',

            ]);

        if ($role === 'qa') {

            $query->where('r.qa_user_id', $user->id);

        }

        if ($role === 'admin') {

            $user->loadMissing('teams');

            $teamIds = $user->teams

                ->pluck('id')

                ->map(fn ($id) => (int) $id)

                ->all();

            $query->whereIn('r.team_id', $teamIds);

        }

        $rows = $query

            ->orderByRaw(

                'CASE WHEN r.escalation_resolved_at IS NULL THEN 0 ELSE 1 END'

            )

            ->orderByRaw(

                'CASE WHEN a.read_at IS NULL THEN 0 ELSE 1 END'

            )

            ->orderByDesc('a.created_at')

            ->get([

                'a.id',

                'a.request_id',

                'a.alert_type',

                'a.message',

                'a.read_at',

                'a.created_at',

                'r.status as live_audit_status',

                'r.scheduled_start_at',

                'r.scheduled_end_at',

                'r.escalation_acknowledged_at',

                'r.escalation_acknowledged_by_user_id',

                'r.escalation_resolved_at',

                'r.escalation_resolved_by_user_id',

                'r.escalation_resolution_note',

                'c.name as counsellor_name',

                't.name as team_name',

                'qa.name as qa_name',

                'escalation_handler.name as escalation_handler_name',

                'escalation_resolver.name as escalation_resolver_name',

            ]);

        return $rows->map(function ($row) use ($user, $role) {

            $unread = $row->read_at === null;

            $isAcknowledged =

                $row->escalation_acknowledged_at !== null;

            $isResolved =

                $row->escalation_resolved_at !== null;

            $isHandler =

                (int) ($row->escalation_acknowledged_by_user_id ?? 0)

                === (int) $user->id;

            $canManage = in_array(

                $role,

                ['admin', 'super_admin'],

                true

            );

            $canAcknowledge =

                $canManage

                && ! $isAcknowledged

                && ! $isResolved;

            $canResolve =

                $canManage

                && $isAcknowledged

                && ! $isResolved

                && ($isHandler || $role === 'super_admin');

            $statusLabel = $isResolved

                ? 'Resolved'

                : ($isAcknowledged ? 'In progress' : 'New');

            $needsAction = $canAcknowledge || $canResolve;

            return (object) [

                'id' => 'escalation-' . $row->id,

                'kind' => 'escalation',

                'category' => 'escalations',

                'title' => $row->alert_type === 'live_audit_ignored_auto'

                    ? 'Automatic Live Audit Escalation'

                    : 'Manual Live Audit Escalation',

                'message' => $row->message,

                'created_at' => $row->created_at,

                'sort_timestamp' => $row->created_at

                    ? (strtotime($row->created_at) ?: 0)

                    : 0,

                // Read status is per recipient; case status is shared.

                'unread' => $unread,

                'needs_action' => $needsAction,

                'status_label' => $statusLabel,

                'can_acknowledge' => $canAcknowledge,

                'can_resolve' => $canResolve,

                'alert_id' => (int) $row->id,

                'request_id' => (int) $row->request_id,

                'alert_type' => $row->alert_type,

                'live_audit_status' => $row->live_audit_status,

                'counsellor_name' => $row->counsellor_name,

                'team_name' => $row->team_name,

                'qa_name' => $row->qa_name,

                'scheduled_start_at' => $row->scheduled_start_at,

                'scheduled_end_at' => $row->scheduled_end_at,

                'acknowledged_at' => $row->escalation_acknowledged_at,

                'handler_user_id' =>

                    $row->escalation_acknowledged_by_user_id,

                'handler_name' => $row->escalation_handler_name,

                'resolved_at' => $row->escalation_resolved_at,

                'resolver_user_id' =>

                    $row->escalation_resolved_by_user_id,

                'resolver_name' => $row->escalation_resolver_name,

                'resolution_note' => $row->escalation_resolution_note,

                'read_at' => $row->read_at,

                'notification_id' => null,

                'reschedule_id' => null,

            ];

        });

    }

    /**

 * Mark a desk-call response alert as read by its recipient.

 */

public function markDeskCallResponseRead(

    Request $request,

    int $alert

): RedirectResponse {

    $user = $request->user();

    abort_unless($user, 401);

    $role = $this->roleValue($user);

    abort_unless(

        in_array($role, ['admin', 'super_admin', 'mis', 'qa'], true),

        403

    );

    $alertRow = DB::table('desk_call_response_alerts')

        ->where('id', $alert)

        ->where('recipient_user_id', $user->id)

        ->first();

    abort_unless($alertRow, 404);

    if ($alertRow->read_at === null) {

        DB::table('desk_call_response_alerts')

            ->where('id', $alert)

            ->where('recipient_user_id', $user->id)

            ->whereNull('read_at')

            ->update([

                'read_at' => now(),

                'updated_at' => now(),

            ]);

    }

    return back()->with(

        'success',

        'Desk-call response marked as read.'

    );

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
