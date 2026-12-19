<?php


namespace App\Http\Controllers;


use App\Exports\QAAuditHistoryExport;


use App\Models\Counsellor;


use Carbon\Carbon;


use Illuminate\Http\Request;


use Illuminate\Http\JsonResponse;


use Illuminate\View\View;


use Illuminate\Http\RedirectResponse;


use Illuminate\Support\Facades\DB;


use Maatwebsite\Excel\Facades\Excel;


class QAAuditController extends Controller


{


    /**


     * Open a new QA audit for a counsellor.


     *


     * This step only verifies that the selected counsellor is


     * within the QA user's permitted team access.


     */


    public function create(


        Request $request,


        Counsellor $counsellor


    ): View {


        $user = $request->user();

        abort_unless($user && $user->canAccessPermission('qa.audit.manage'), 403);

        $teamIds = $user->accessibleTeamIds();


        $counsellorTeamId = (int) $counsellor->team_id;


        if (


            empty($teamIds) ||


            ! in_array($counsellorTeamId, $teamIds, true)


        ) {


            abort(403);


        }


        $liveAuditRequest = null;
        $liveAuditRequestId = (int) $request->query('live_audit_request_id', 0);
        if ($liveAuditRequestId > 0) {
            abort_unless($user->canAccessPermission('qa.live_audit.manage'), 403);
            $liveAuditRequest = DB::table('qa_live_audit_requests')
                ->where('id', $liveAuditRequestId)
                ->where('counsellor_id', $counsellor->id)
                ->where('team_id', $counsellor->team_id)
                ->whereNull('completed_audit_id')
                ->whereNotIn('status', ['completed', 'cancelled'])
                ->first();
            if (! $liveAuditRequest) {
                abort(404, 'This Live Audit schedule is no longer available for completion.');
            }
            if (Carbon::parse($liveAuditRequest->scheduled_start_at)->gt(now())) {
                abort(403, 'This Live Audit cannot be started before its scheduled time.');
            }
        }

        $latestDeskCall = DB::table('qa_notifications')
            ->where('counsellor_id', $counsellor->id)
            ->where('sent_by', $user->id)
            ->where('type', 'desk_call')
            ->orderByDesc('id')
            ->first(['id', 'response_status', 'sent_at', 'responded_at']);

        return view('qa.audit-create', [
            'counsellor' => $counsellor->load('team'),
            'isExtraAudit' => false,
            'extraAuditRequest' => null,
            'liveAuditRequest' => $liveAuditRequest,
            'latestDeskCall' => $latestDeskCall,
        ]);


    }


    /**


     * Open a pending extra QA audit for a counsellor.


     *


     * This verifies that the selected extra-audit request belongs to


     * the counsellor, the counsellor's team, and is still pending.


     */


    public function extraAuditCreate(


        Request $request,


        Counsellor $counsellor,


        int $extraAuditRequest


    ): View {


        $user = $request->user();

        abort_unless($user && $user->canAccessPermission('qa.audit.manage'), 403);

        $teamIds = $user->accessibleTeamIds();


        $counsellorTeamId = (int) $counsellor->team_id;


        if (


            empty($teamIds) ||


            ! in_array($counsellorTeamId, $teamIds, true)


        ) {


            abort(403);


        }


        $requestRecord = DB::table('qa_extra_audit_requests')


            ->where('id', $extraAuditRequest)


            ->where('counsellor_id', $counsellor->id)


            ->where('team_id', $counsellor->team_id)


            ->where('status', 'pending')


            ->first();


        if (! $requestRecord) {


            abort(404);


        }


        $latestDeskCall = DB::table('qa_notifications')
            ->where('counsellor_id', $counsellor->id)
            ->where('sent_by', $user->id)
            ->where('type', 'desk_call')
            ->orderByDesc('id')
            ->first(['id', 'response_status', 'sent_at', 'responded_at']);

        return view('qa.audit-create', [
            'counsellor' => $counsellor->load('team'),
            'isExtraAudit' => true,
            'extraAuditRequest' => $requestRecord,
            'liveAuditRequest' => null,
            'latestDeskCall' => $latestDeskCall,
        ]);


    }


    /**
     * Send a desk-call notification to the selected active counsellor.
     * QA users may only call counsellors in their assigned teams.
     */
    public function sendDeskCall(
        Request $request,
        Counsellor $counsellor
    ): RedirectResponse {
        $user = $request->user();
        abort_unless($user, 401);


        $teamIds = $user->accessibleTeamIds();

        if (empty($teamIds) || ! in_array((int) $counsellor->team_id, $teamIds, true)) {
            abort(403, 'You are not authorised to call this counsellor.');
        }

        if (! $counsellor->is_active) {
            return back()->with('error', 'Only active counsellors can receive desk-call requests.');
        }

        $validated = $request->validate([
            'note' => ['nullable', 'string', 'max:240'],
        ]);

        // Do not create a second desk call while the previous one is unanswered.
        $hasPendingRequest = DB::table('qa_notifications')
            ->where('counsellor_id', $counsellor->id)
            ->where('type', 'desk_call')
            ->where('status', 'unread')
            ->whereNull('response_status')
            ->exists();

        if ($hasPendingRequest) {
            return back()->with('error', 'This counsellor already has an unanswered desk-call request.');
        }

        $note = trim((string) ($validated['note'] ?? ''));
        $sentAt = now();
        $message = "Please come to the QA desk as soon as possible.\n\nRequested by: {$user->name}";

        if ($note !== '') {
            $message .= "\n\nAdditional note: {$note}";
        }

        DB::table('qa_notifications')->insert([
            'counsellor_id' => $counsellor->id,
            'sent_by' => $user->id,
            'type' => 'desk_call',
            'message' => $message,
            'sent_at' => $sentAt,
            'seen_at' => null,
            'status' => 'unread',
            'response_status' => null,
            'responded_at' => null,
            'responded_by' => null,
            'created_at' => $sentAt,
            'updated_at' => $sentAt,
        ]);

        return back()->with(
            'desk_call_success',
            "Desk-call notification sent to {$counsellor->name}."
        );
    }



    /**
     * Return the latest desk-call response for this QA user and counsellor.
     * The same assigned-team authorization as the audit page is enforced.
     */
    public function deskCallStatus(
        Request $request,
        Counsellor $counsellor
    ): JsonResponse {
        $user = $request->user();
        abort_unless($user, 401);

        $teamIds = $user->accessibleTeamIds();

        abort_unless(
            ! empty($teamIds) && in_array((int) $counsellor->team_id, $teamIds, true),
            403
        );

        $row = DB::table('qa_notifications')
            ->where('counsellor_id', $counsellor->id)
            ->where('sent_by', $user->id)
            ->where('type', 'desk_call')
            ->orderByDesc('id')
            ->first(['id', 'response_status', 'sent_at', 'responded_at']);

        if (! $row) {
            return response()->json([
                'requested' => false,
                'status' => 'not_sent',
                'status_label' => 'Not sent',
                'message' => 'No desk-call request has been sent to this counsellor yet.',
                'sent_at_label' => null,
                'responded_at_label' => null,
            ])->header('Cache-Control', 'no-store, private');
        }

        $status = $row->response_status ?: 'awaiting_response';
        [$statusLabel, $message] = match ($status) {
            'coming' => ["I'm Coming", 'The counsellor has confirmed they are coming to the QA desk.'],
            'on_call' => ["I'm On Call", 'The counsellor has informed QA that they are currently on a call.'],
            'acknowledged' => ['Acknowledged', 'The counsellor has acknowledged the desk-call request.'],
            default => ['Waiting for Response', 'Desk-call sent. Waiting for the counsellor to respond.'],
        };

        return response()->json([
            'requested' => true,
            'notification_id' => (int) $row->id,
            'status' => $status,
            'status_label' => $statusLabel,
            'message' => $message,
            'sent_at_label' => $row->sent_at
                ? Carbon::parse($row->sent_at)->format('d M Y, h:i A')
                : null,
            'responded_at_label' => $row->responded_at
                ? Carbon::parse($row->responded_at)->format('d M Y, h:i A')
                : null,
        ])->header('Cache-Control', 'no-store, private');
    }


    public function sendNotification(


    Request $request,


    Counsellor $counsellor


): RedirectResponse {


    $user = $request->user();




    $teamIds = $user->accessibleTeamIds();


    $counsellorTeamId = (int) $counsellor->team_id;


    if (


        empty($teamIds) ||


        ! in_array($counsellorTeamId, $teamIds, true)


    ) {


        abort(403);


    }


    DB::table('qa_notifications')->insert([


        'counsellor_id' => $counsellor->id,


        'sent_by' => $user->id,


        'type' => 'qa_audit_reminder',


        'message' => 'QA has requested your attention regarding a quality audit. Please connect with QA as soon as possible.',


        'sent_at' => now(),


        'seen_at' => null,


        'status' => 'unread',


        'created_at' => now(),


        'updated_at' => now(),


    ]);


    return redirect()


        ->route('qa.audit.create', $counsellor)


        ->with('notification_success', 'Notification sent to the counsellor.');


}


    public function sendLiveAuditNotification(


        Request $request,


        Counsellor $counsellor


    ): RedirectResponse|JsonResponse {


        $user = $request->user();




        $teamIds = $user->accessibleTeamIds();


        $counsellorTeamId = (int) $counsellor->team_id;


        if (


            empty($teamIds) ||


            ! in_array($counsellorTeamId, $teamIds, true)


        ) {


            abort(403);


        }


        $sentAt = now();


        $notificationId = DB::table('qa_notifications')->insertGetId([


            'counsellor_id' => $counsellor->id,


            'sent_by' => $user->id,


            'type' => 'live_audit',


            'message' => "Live Audit Request\n\nQA has requested a Live Call Audit for your call.\n\nPlease connect with QA as soon as possible and be ready for the live audit.\n\nPlease do not ignore this notification.",


            'sent_at' => $sentAt,


            'seen_at' => null,


            'status' => 'unread',


            'created_at' => $sentAt,


            'updated_at' => $sentAt,


        ]);


        // The audit form uses AJAX so a live-audit request will not clear


        // any parameter selections or feedback already entered by QA.


        if ($request->expectsJson()) {


            return response()->json([


                'success' => true,


                'notification_id' => $notificationId,


                'status' => 'awaiting_response',


                'status_label' => 'Awaiting Response',


                'sent_at_label' => $sentAt->format('d M Y, h:i A'),


                'message' => 'Live Audit request sent to the counsellor.',


            ])->header('Cache-Control', 'no-store, private');


        }


        return redirect()


            ->route('qa.audit.create', [


                'counsellor' => $counsellor->id,


                'live_audit_notification_id' => $notificationId,


            ])


            ->with(


                'live_audit_success',


                'Live Audit notification sent to the counsellor.'


            );


    }


    /**


     * Return the response for one specific live-audit request sent by


     * the logged-in QA user to the selected counsellor.


     */


    public function liveAuditStatus(


        Request $request,


        Counsellor $counsellor


    ): JsonResponse {


        $user = $request->user();




        $teamIds = $user->accessibleTeamIds();


        if (


            empty($teamIds) ||


            ! in_array((int) $counsellor->team_id, $teamIds, true)


        ) {


            abort(403);


        }


        $notificationId = filter_var(


            $request->query('notification_id'),


            FILTER_VALIDATE_INT,


            ['options' => ['min_range' => 1]]


        );


        if ($notificationId === false) {


            return response()->json([


                'requested' => false,


                'status' => 'not_requested',


                'status_label' => 'No Live Request',


                'sent_at_label' => null,


                'responded_at_label' => null,


            ])->header('Cache-Control', 'no-store, private');


        }


        $notification = DB::table('qa_notifications')


            ->where('id', $notificationId)


            ->where('counsellor_id', $counsellor->id)


            ->where('sent_by', $user->id)


            ->where('type', 'live_audit')


            ->first();


        if (! $notification) {


            return response()->json([


                'requested' => false,


                'status' => 'not_requested',


                'status_label' => 'No Live Request',


                'sent_at_label' => null,


                'responded_at_label' => null,


            ])->header('Cache-Control', 'no-store, private');


        }


        $responseStatus = $notification->response_status ?? null;


        [$status, $statusLabel] = match ($responseStatus) {


            'coming' => ['coming', 'Coming'],


            'on_call' => ['on_call', 'On Call'],


            'acknowledged' => ['acknowledged', 'Acknowledged'],


            default => ['awaiting_response', 'Awaiting Response'],


        };


        return response()->json([


            'requested' => true,


            'notification_id' => (int) $notification->id,


            'status' => $status,


            'status_label' => $statusLabel,


            'sent_at_label' => $notification->sent_at


                ? Carbon::parse($notification->sent_at)->format('d M Y, h:i A')


                : null,


            'responded_at_label' => $notification->responded_at


                ? Carbon::parse($notification->responded_at)->format('d M Y, h:i A')


                : null,


        ])->header('Cache-Control', 'no-store, private');


    }


    public function result(

        Request $request,

        int $audit

    ): View {

        $user = $request->user();

        $isSuperAdmin = $user->isSuperAdmin();


        // Super Admin can review audit results across all active teams.

        // QA users remain limited to teams assigned to their account.

        if ($isSuperAdmin) {

            $teamIds = DB::table('teams')

                ->orderBy('name')

                ->pluck('id')

                ->map(fn ($id) => (int) $id)

                ->values()

                ->all();

        } else {

            $teamIds = $user->accessibleTeamIds();

        }


        if (empty($teamIds)) {

            abort(403);

        }


        $auditRecord = DB::table('qa_audits')

            ->where('qa_audits.id', $audit)

            ->whereIn('qa_audits.team_id', $teamIds)

            ->first();


        if (! $auditRecord) {

            abort(404);

        }

        $isExtraAudit = DB::table('qa_extra_audit_requests')
            ->where('completed_audit_id', (int) $auditRecord->id)
            ->exists();
        $auditRecord->display_audit_type = $isExtraAudit ? 'extra' : (string) ($auditRecord->audit_type ?? 'regular');

        $counsellor = DB::table('counsellors')

            ->where('id', $auditRecord->counsellor_id)

            ->first();


        $team = DB::table('teams')

            ->where('id', $auditRecord->team_id)

            ->first();


        $qaUser = DB::table('users')

            ->where('id', $auditRecord->qa_user_id)

            ->first();


        $parameters = DB::table('qa_audit_parameters')

            ->where('qa_audit_id', $auditRecord->id)

            ->orderBy('parameter_code')

            ->get();


        $extraAuditRequest = DB::table('qa_extra_audit_requests')

            ->where(function ($query) use ($auditRecord) {

                $query

                    ->where('original_audit_id', $auditRecord->id)

                    ->orWhere('completed_audit_id', $auditRecord->id);

            })

            ->orderByDesc('id')

            ->first();


        $revisionLogs = DB::table('qa_audit_change_logs as revisions')

            ->leftJoin('users as editors', 'editors.id', '=', 'revisions.changed_by')

            ->where('revisions.qa_audit_id', $auditRecord->id)

            ->orderByDesc('revisions.created_at')

            ->limit(25)

            ->get([

                'revisions.id',

                'revisions.action',

                'revisions.change_reason',

                'revisions.old_values',

                'revisions.new_values',

                'revisions.created_at',

                'editors.name as changed_by_name',

            ]);


        return view('qa.audit-result', [

            'audit' => $auditRecord,

            'counsellor' => $counsellor,

            'team' => $team,

            'qaUser' => $qaUser,

            'parameters' => $parameters,

            'extraAuditRequest' => $extraAuditRequest,

            'revisionLogs' => $revisionLogs,

            'isSuperAdmin' => $isSuperAdmin,

        ]);

    }


        public function requestExtraAudit(


        Request $request,


        int $audit


    ): RedirectResponse {


        $user = $request->user();




        $teamIds = $user->accessibleTeamIds();


        if (empty($teamIds)) {


            abort(403);


        }


        /*


        |--------------------------------------------------------------------------


        | FIND ORIGINAL AUDIT


        |--------------------------------------------------------------------------


        */


        $auditRecord = DB::table('qa_audits')


            ->where('qa_audits.id', $audit)


            ->whereIn('qa_audits.team_id', $teamIds)


            ->first();


        if (! $auditRecord) {


            abort(404);


        }


        /*


        |--------------------------------------------------------------------------


        | EXTRA AUDIT IS ONLY FOR RED / FAILED AUDITS


        |--------------------------------------------------------------------------


        */


        if ($auditRecord->qa_status !== 'red') {


            return back()->withErrors([


                'extra_audit' =>


                    'An extra audit can only be requested for a failed QA audit.',


            ]);


        }


        /*


        |--------------------------------------------------------------------------


        | PREVENT DUPLICATE PENDING REQUEST


        |--------------------------------------------------------------------------


        */


        $existingRequest = DB::table(


            'qa_extra_audit_requests'


        )


            ->where(


                'original_audit_id',


                $auditRecord->id


            )


            ->where(


                'status',


                'pending'


            )


            ->first();


        if ($existingRequest) {


            return back()->with(


                'extra_audit_info',


                'An extra audit is already pending for this failed audit.'


            );


        }


        /*


        |--------------------------------------------------------------------------


        | CREATE EXTRA AUDIT REQUEST


        |--------------------------------------------------------------------------


        */


        DB::transaction(function () use (


            $auditRecord,


            $user


        ) {


            DB::table(


                'qa_extra_audit_requests'


            )->insert([


                'original_audit_id' =>


                    $auditRecord->id,


                'counsellor_id' =>


                    $auditRecord->counsellor_id,


                'team_id' =>


                    $auditRecord->team_id,


                'requested_by' =>


                    $user->id,


                'completed_audit_id' =>


                    null,


                'status' =>


                    'pending',


                'requested_at' =>


                    now(),


                'completed_at' =>


                    null,


                'created_at' =>


                    now(),


                'updated_at' =>


                    now(),


            ]);


            /*


            |--------------------------------------------------------------------------


            | NOTIFY COUNSELLOR


            |--------------------------------------------------------------------------


            */


            DB::table('qa_notifications')->insert([


                'counsellor_id' =>


                    $auditRecord->counsellor_id,


                'sent_by' =>


                    $user->id,


                'type' =>


                    'extra_qa_audit',


                'message' =>


                    'Your QA audit has failed. QA has requested an extra audit. Please complete the additional QA review as instructed.',


                'sent_at' =>


                    now(),


                'seen_at' =>


                    null,


                'status' =>


                    'unread',


                'created_at' =>


                    now(),


                'updated_at' =>


                    now(),


            ]);


        });


        return back()->with(


            'extra_audit_success',


            'Extra audit requested successfully. The counsellor has been notified.'


        );


    }


    /**


     * Save a completed QA audit.


     */


    public function store(


        Request $request,


        Counsellor $counsellor


    ): RedirectResponse {


        $user = $request->user();
        abort_unless($user && $user->canAccessPermission('qa.audit.manage'), 403);


        /*


        |--------------------------------------------------------------------------


        | QA TEAM ACCESS


        |--------------------------------------------------------------------------


        */




        $teamIds = $user->accessibleTeamIds();


        $counsellorTeamId = (int) $counsellor->team_id;


        if (


            empty($teamIds)


            || ! in_array($counsellorTeamId, $teamIds, true)


        ) {


            abort(403);


        }


        /*


        |--------------------------------------------------------------------------


        | VALIDATION


        |--------------------------------------------------------------------------


        */


        $rules = [];


        $rules['call_date'] = [


            'required',


            'date_format:Y-m-d',


        ];


        // Call duration is entered as MM:SS, e.g. 08:35.


        $rules['call_duration'] = [


            'required',


            'string',


            'regex:/^\d{1,3}:[0-5]\d$/',


        ];


        foreach (range('A', 'H') as $code) {


            $rules["parameter_{$code}"] = [


                'required',


                'in:pass,fail,NA',


            ];


            $rules["reason_{$code}"] = [


                'nullable',


                'string',


                'max:5000',


            ];


        }


        $rules['phone_number'] = [
    'required',
    'string',
    'max:20',

    function ($attribute, $value, $fail) {
        $value = (string) $value;

        $allowedCharacters = '0123456789+()- ';

        $containsOnlyAllowedCharacters =
            strspn($value, $allowedCharacters) === strlen($value);

        $containsAtLeastOneDigit =
            strspn($value, '0123456789') > 0;

        if (
            $value !== ''
            && (
                !$containsOnlyAllowedCharacters
                || !$containsAtLeastOneDigit
            )
        ) {
            $fail('Please enter a valid phone number.');
        }
    },
];


        $rules['feedback'] = [


            'nullable',


            'string',


            'max:10000',


        ];


        $rules['extra_audit_request_id'] = [
            'nullable',
            'integer',
        ];

        $rules['live_audit_request_id'] = [
            'nullable',
            'integer',
        ];


        $validated = $request->validate($rules);


        // The entered date is the CALL DATE. The audit timestamp is the


        // actual date/time QA completes and saves this audit.


        $callDate = $validated['call_date'];


        $auditTimestamp = now();


        [$durationMinutes, $durationSeconds] = array_map(


            'intval',


            explode(':', $validated['call_duration'])


        );


        $callDurationSeconds = ($durationMinutes * 60) + $durationSeconds;


        /*


        |--------------------------------------------------------------------------


        | EXTRA AUDIT REQUEST VALIDATION


        |--------------------------------------------------------------------------


        */


        $extraAuditRequestRecord = null;


        if (! empty($validated['extra_audit_request_id'])) {


            $extraAuditRequestRecord = DB::table(


                'qa_extra_audit_requests'


            )


                ->where(


                    'id',


                    (int) $validated['extra_audit_request_id']


                )


                ->where(


                    'counsellor_id',


                    $counsellor->id


                )


                ->where(


                    'team_id',


                    $counsellor->team_id


                )


                ->where(


                    'status',


                    'pending'


                )


                ->first();


            if (! $extraAuditRequestRecord) {


                abort(404);


            }


        }


        $liveAuditRequestRecord = null;
        if (! empty($validated['live_audit_request_id'])) {
            abort_unless($user->canAccessPermission('qa.live_audit.manage'), 403);
            if ($extraAuditRequestRecord) {
                abort(422, 'A completed audit cannot be both an Extra Audit and a scheduled Live Audit.');
            }
            $liveAuditRequestRecord = DB::table('qa_live_audit_requests')
                ->where('id', (int) $validated['live_audit_request_id'])
                ->where('counsellor_id', $counsellor->id)
                ->where('team_id', $counsellor->team_id)
                ->whereNull('completed_audit_id')
                ->whereNotIn('status', ['completed', 'cancelled'])
                ->first();
            if (! $liveAuditRequestRecord) {
                abort(404, 'This Live Audit schedule is no longer available for completion.');
            }
            if (Carbon::parse($liveAuditRequestRecord->scheduled_start_at)->gt($auditTimestamp)) {
                abort(403, 'This Live Audit cannot be completed before its scheduled time.');
            }
        }

        /*


        |--------------------------------------------------------------------------


        | PARAMETER DEFINITIONS


        |--------------------------------------------------------------------------


        */


        $parameterNames = [


            'A' => 'Opening of the call',


            'B' => 'Language / Grammar / Sentence Construction / Punctuation',


            'C' => 'Active listening',


            'D' => 'Politeness',


            'E' => 'Was correct & complete Information provided',


            'F' => 'USP not informed',


            'G' => 'Call Closure',


            'H' => 'Lead Conversion',


        ];


        /*


        |--------------------------------------------------------------------------


        | CALCULATE AQS


        |--------------------------------------------------------------------------


        */


        $passCount = 0;


        foreach (range('A', 'H') as $code) {


            if (


                $validated["parameter_{$code}"] === 'pass'


                || $validated["parameter_{$code}"] === 'NA'


            ) {


                $passCount++;


            }


        }


        $aqsPercentage = (int) round(


            ($passCount / 8) * 100


        );


        /*


        |--------------------------------------------------------------------------


        | AQS STATUS


        |--------------------------------------------------------------------------


        */


        if ($aqsPercentage === 100) {


            $qaStatus = 'green';


        } elseif ($aqsPercentage >= 88) {


            $qaStatus = 'amber';


        } else {


            $qaStatus = 'red';


        }


        /*


        |--------------------------------------------------------------------------


        | SAVE AUDIT + PARAMETERS


        |--------------------------------------------------------------------------


        */


        $auditId = DB::transaction(function () use (


            $user,


            $counsellor,


            $validated,


            $parameterNames,


            $aqsPercentage,


            $qaStatus,


            $extraAuditRequestRecord,
            $liveAuditRequestRecord,

            $callDate,


            $auditTimestamp,


            $callDurationSeconds


        ) {


            $auditId = DB::table('qa_audits')->insertGetId([


                'counsellor_id' => $counsellor->id,


                'team_id' => $counsellor->team_id,


                'qa_user_id' => $user->id,


                'audit_type' => $liveAuditRequestRecord ? 'live' : 'regular',


                'phone_number' => $validated['phone_number'],


                'call_date' => $callDate,


                'audited_at' => $auditTimestamp->toDateTimeString(),


                'call_duration_seconds' => $callDurationSeconds,


                'aqs_percentage' => $aqsPercentage,


                'qa_status' => $qaStatus,


                'feedback' => $validated['feedback'] ?? null,


                'created_at' => $auditTimestamp,


                'updated_at' => $auditTimestamp,


            ]);


            foreach ($parameterNames as $code => $name) {


                DB::table('qa_audit_parameters')->insert([


                    'qa_audit_id' => $auditId,


                    'parameter_code' => $code,


                    'parameter_name' => $name,


                    'rating' => $validated["parameter_{$code}"],


                    'detailed_reason' =>


                        $validated["reason_{$code}"] ?? null,


                    'created_at' => now(),


                    'updated_at' => now(),


                ]);


            }


            if ($extraAuditRequestRecord) {


                DB::table('qa_extra_audit_requests')


                    ->where('id', $extraAuditRequestRecord->id)


                    ->update([


                        'completed_audit_id' => $auditId,


                        'status' => 'completed',


                        'completed_at' => now(),


                        'updated_at' => now(),


                    ]);


            }

            if ($liveAuditRequestRecord) {
                $lockedLiveRequest = DB::table('qa_live_audit_requests')
                    ->where('id', $liveAuditRequestRecord->id)
                    ->lockForUpdate()
                    ->first();

                if (! $lockedLiveRequest
                    || (int) $lockedLiveRequest->counsellor_id !== (int) $counsellor->id
                    || (int) $lockedLiveRequest->team_id !== (int) $counsellor->team_id
                    || $lockedLiveRequest->completed_audit_id !== null
                    || in_array($lockedLiveRequest->status, ['completed', 'cancelled'], true)
                    || Carbon::parse($lockedLiveRequest->scheduled_start_at)->gt($auditTimestamp)) {
                    abort(409, 'This Live Audit schedule was already completed or is not yet due. Please refresh the schedule list.');
                }

                DB::table('qa_live_audit_requests')
                    ->where('id', $lockedLiveRequest->id)
                    ->update([
                        'completed_audit_id' => $auditId,
                        'status' => 'completed',
                        'updated_at' => $auditTimestamp,
                    ]);
            }

            return $auditId;


        });


        if ($liveAuditRequestRecord) {
            return redirect()
                ->route('qa.audit.result', $auditId)
                ->with('live_audit_success', "Scheduled Live Audit completed and linked successfully. AQS: {$aqsPercentage}%.");
        }

        if ($extraAuditRequestRecord) {


            return redirect()


                ->route('qa.audit.result', $auditId)


                ->with(


                    'extra_audit_success',


                    "Extra QA audit saved successfully. AQS: {$aqsPercentage}%."


                );


        }


        return redirect()


            ->route('qa.dashboard')


            ->with(


                'success',


                "QA audit saved successfully. AQS: {$aqsPercentage}%."


            );


    }


    /**

     * Edit an existing audit. QA users can only edit audits for their assigned teams.

     * Original audited_at / QA ownership remain unchanged; amendments are separately logged.

     */

    public function edit(Request $request, int $audit): View

    {

        $user = $request->user();

        $teamIds = $user->accessibleTeamIds();

        if (empty($teamIds)) {

            abort(403);

        }


        $auditRecord = DB::table('qa_audits')

            ->where('id', $audit)

            ->whereIn('team_id', $teamIds)

            ->first();


        if (! $auditRecord) {

            abort(404);

        }


        $counsellor = DB::table('counsellors')

            ->where('id', $auditRecord->counsellor_id)

            ->first();

        $team = DB::table('teams')

            ->where('id', $auditRecord->team_id)

            ->first();

        $parameters = DB::table('qa_audit_parameters')

            ->where('qa_audit_id', $auditRecord->id)

            ->get()

            ->keyBy('parameter_code');


        $seconds = max(0, (int) ($auditRecord->call_duration_seconds ?? 0));

        $callDuration = intdiv($seconds, 60) . ':' . str_pad((string) ($seconds % 60), 2, '0', STR_PAD_LEFT);


        return view('qa.audit-edit', [

            'audit' => $auditRecord,

            'counsellor' => $counsellor,

            'team' => $team,

            'parameters' => $parameters,

            'callDuration' => $callDuration,

        ]);

    }


    /**

     * Save amended audit metadata, parameter ratings and feedback, retaining a before/after snapshot.

     */

    public function updateAudit(Request $request, int $audit): RedirectResponse

    {

        $user = $request->user();

        $teamIds = $user->accessibleTeamIds();


        if (empty($teamIds)) {

            abort(403);

        }


        $validated = $request->validate([

            'call_date' => ['required', 'date_format:Y-m-d'],

            'call_duration' => ['required', 'string', 'regex:/^\d{1,3}:[0-5]\d$/'],

            'phone_number' => [
    'required',
    'string',
    'max:20',

    function ($attribute, $value, $fail) {
        $value = (string) $value;

        $allowedCharacters = '0123456789+()- ';

        if (
            $value !== ''
            && (
                strspn($value, $allowedCharacters) !== strlen($value)
                || strspn($value, '0123456789') === 0
            )
        ) {
            $fail('Please enter a valid phone number.');
        }
    },
],

            'feedback' => ['nullable', 'string', 'max:10000'],

            'change_reason' => ['required', 'string', 'max:2000'],

            'parameter_A' => ['required', 'in:pass,fail,NA'],

            'parameter_B' => ['required', 'in:pass,fail,NA'],

            'parameter_C' => ['required', 'in:pass,fail,NA'],

            'parameter_D' => ['required', 'in:pass,fail,NA'],

            'parameter_E' => ['required', 'in:pass,fail,NA'],

            'parameter_F' => ['required', 'in:pass,fail,NA'],

            'parameter_G' => ['required', 'in:pass,fail,NA'],

            'parameter_H' => ['required', 'in:pass,fail,NA'],

            'reason_A' => ['nullable', 'string', 'max:5000'],

            'reason_B' => ['nullable', 'string', 'max:5000'],

            'reason_C' => ['nullable', 'string', 'max:5000'],

            'reason_D' => ['nullable', 'string', 'max:5000'],

            'reason_E' => ['nullable', 'string', 'max:5000'],

            'reason_F' => ['nullable', 'string', 'max:5000'],

            'reason_G' => ['nullable', 'string', 'max:5000'],

            'reason_H' => ['nullable', 'string', 'max:5000'],

        ]);


        [$durationMinutes, $durationSeconds] = array_map('intval', explode(':', $validated['call_duration']));

        $callDurationSeconds = ($durationMinutes * 60) + $durationSeconds;


        $parameterNames = [

            'A' => 'Opening of the call',

            'B' => 'Language / Grammar / Sentence Construction / Punctuation',

            'C' => 'Active listening',

            'D' => 'Politeness',

            'E' => 'Was correct & complete Information provided',

            'F' => 'USP not informed',

            'G' => 'Call Closure',

            'H' => 'Lead Conversion',

        ];


        $passCount = 0;

        $newParameters = [];

        foreach ($parameterNames as $code => $name) {

            $rating = $validated['parameter_' . $code];

            if ($rating === 'pass' || $rating === 'NA') {

                $passCount++;

            }

            $newParameters[$code] = [

                'parameter_code' => $code,

                'parameter_name' => $name,

                'rating' => $rating,

                'detailed_reason' => $validated['reason_' . $code] ?? null,

            ];

        }


        $aqsPercentage = (int) round(($passCount / 8) * 100);

        $qaStatus = $aqsPercentage === 100 ? 'green' : ($aqsPercentage >= 88 ? 'amber' : 'red');


        DB::transaction(function () use (

            $audit, $teamIds, $user, $validated, $newParameters,

            $callDurationSeconds, $aqsPercentage, $qaStatus

        ): void {

            $auditRecord = DB::table('qa_audits')

                ->where('id', $audit)

                ->whereIn('team_id', $teamIds)

                ->lockForUpdate()

                ->first();


            if (! $auditRecord) {

                abort(404);

            }


            $oldParameters = DB::table('qa_audit_parameters')

                ->where('qa_audit_id', $auditRecord->id)

                ->orderBy('parameter_code')

                ->get(['parameter_code', 'parameter_name', 'rating', 'detailed_reason'])

                ->map(fn ($row) => (array) $row)

                ->values()

                ->all();


            $oldSnapshot = [

                'call_date' => $auditRecord->call_date ?? null,

                'phone_number' => $auditRecord->phone_number ?? null,

                'call_duration_seconds' => $auditRecord->call_duration_seconds ?? null,

                'aqs_percentage' => $auditRecord->aqs_percentage ?? null,

                'qa_status' => $auditRecord->qa_status ?? null,

                'feedback' => $auditRecord->feedback ?? null,

                'parameters' => $oldParameters,

            ];


            DB::table('qa_audits')

                ->where('id', $auditRecord->id)

                ->update([

                    'call_date' => $validated['call_date'],

                    'phone_number' => $validated['phone_number'],

                    'call_duration_seconds' => $callDurationSeconds,

                    'aqs_percentage' => $aqsPercentage,

                    'qa_status' => $qaStatus,

                    'feedback' => $validated['feedback'] ?? null,

                    'updated_at' => now(),

                    // audited_at intentionally remains the original audit completion timestamp.

                ]);


            foreach ($newParameters as $code => $parameter) {

                $existing = DB::table('qa_audit_parameters')

                    ->where('qa_audit_id', $auditRecord->id)

                    ->where('parameter_code', $code)

                    ->exists();


                if ($existing) {

                    DB::table('qa_audit_parameters')

                        ->where('qa_audit_id', $auditRecord->id)

                        ->where('parameter_code', $code)

                        ->update([

                            'parameter_name' => $parameter['parameter_name'],

                            'rating' => $parameter['rating'],

                            'detailed_reason' => $parameter['detailed_reason'],

                            'updated_at' => now(),

                        ]);

                } else {

                    DB::table('qa_audit_parameters')->insert([

                        'qa_audit_id' => $auditRecord->id,

                        'parameter_code' => $parameter['parameter_code'],

                        'parameter_name' => $parameter['parameter_name'],

                        'rating' => $parameter['rating'],

                        'detailed_reason' => $parameter['detailed_reason'],

                        'created_at' => now(),

                        'updated_at' => now(),

                    ]);

                }

            }


            $newSnapshot = [

                'call_date' => $validated['call_date'],

                'phone_number' => $validated['phone_number'],

                'call_duration_seconds' => $callDurationSeconds,

                'aqs_percentage' => $aqsPercentage,

                'qa_status' => $qaStatus,

                'feedback' => $validated['feedback'] ?? null,

                'parameters' => array_values($newParameters),

            ];


            DB::table('qa_audit_change_logs')->insert([

                'qa_audit_id' => $auditRecord->id,

                'changed_by' => $user->id,

                'action' => 'updated',

                'change_reason' => $validated['change_reason'],

                'old_values' => json_encode($oldSnapshot, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),

                'new_values' => json_encode($newSnapshot, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),

                'created_at' => now(),

            ]);

        });


        return redirect()

            ->route('qa.audit.result', $audit)

            ->with('audit_amended', 'Audit ratings and details were amended successfully. The previous values have been retained in the amendment history.');

    }


    public function destroy(


        Request $request,


        int $audit


    ): RedirectResponse {


        $user = $request->user();




        $teamIds = $user->accessibleTeamIds();


        if (empty($teamIds)) {


            abort(403);


        }


        $auditRecord = DB::table('qa_audits')


            ->where('id', $audit)


            ->whereIn('team_id', $teamIds)


            ->first();


        if (! $auditRecord) {


            abort(404);


        }


        // Do not delete an audit that is part of an Extra Audit chain.


        $isLinkedToExtraAudit = DB::table('qa_extra_audit_requests')


            ->where(function ($query) use ($auditRecord) {


                $query


                    ->where('original_audit_id', $auditRecord->id)


                    ->orWhere('completed_audit_id', $auditRecord->id);


            })


            ->exists();


        if ($isLinkedToExtraAudit) {


            return redirect()


                ->route('qa.audit.result', $auditRecord->id)


                ->with(


                    'delete_audit_error',


                    'This audit is linked to an Extra Audit request and cannot be deleted here. This protects the related audit history.'


                );


        }


        DB::transaction(function () use ($auditRecord, $user) {

            $parameterSnapshot = DB::table('qa_audit_parameters')

                ->where('qa_audit_id', $auditRecord->id)

                ->orderBy('parameter_code')

                ->get(['parameter_code', 'parameter_name', 'rating', 'detailed_reason'])

                ->map(fn ($row) => (array) $row)

                ->values()

                ->all();


            DB::table('qa_audit_change_logs')->insert([

                'qa_audit_id' => $auditRecord->id,

                'changed_by' => $user->id,

                'action' => 'deleted',

                'change_reason' => 'Audit deleted by QA from the audit result page.',

                'old_values' => json_encode([

                    'audit' => (array) $auditRecord,

                    'parameters' => $parameterSnapshot,

                ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),

                'new_values' => null,

                'created_at' => now(),

            ]);


            DB::table('qa_audit_parameters')->where('qa_audit_id', $auditRecord->id)->delete();

            DB::table('qa_audits')->where('id', $auditRecord->id)->delete();

        });


        return redirect()


            ->route('qa.audit.history')


            ->with(


                'audit_deleted',


                'Audit #' . $auditRecord->id . ' was deleted successfully.'


            );


    }


    /**


     * Update Action Items / QA follow-up notes for an existing audit.


     *


     * The current schema stores these notes in qa_audits.feedback.


     * Audit scores and parameter ratings are intentionally not editable here.


     */


    public function updateActionItems(


        Request $request,


        int $audit


    ): RedirectResponse {


        $user = $request->user();




        $teamIds = $user->accessibleTeamIds();


        if (empty($teamIds)) {


            abort(403);


        }


        $validated = $request->validate([


            'action_items' => ['nullable', 'string', 'max:10000'],


        ]);


        $auditRecord = DB::table('qa_audits')


            ->where('id', $audit)


            ->whereIn('team_id', $teamIds)


            ->first();


        if (! $auditRecord) {


            abort(404);


        }


        $oldFeedback = $auditRecord->feedback ?? null;

        $newFeedback = $validated['action_items'] ?? null;


        DB::transaction(function () use ($auditRecord, $user, $oldFeedback, $newFeedback): void {

            DB::table('qa_audits')->where('id', $auditRecord->id)->update([

                'feedback' => $newFeedback,

                'updated_at' => now(),

            ]);


            DB::table('qa_audit_change_logs')->insert([

                'qa_audit_id' => $auditRecord->id,

                'changed_by' => $user->id,

                'action' => 'action_items_updated',

                'change_reason' => 'QA feedback / action items amended.',

                'old_values' => json_encode(['feedback' => $oldFeedback], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),

                'new_values' => json_encode(['feedback' => $newFeedback], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),

                'created_at' => now(),

            ]);

        });


        return redirect()


            ->route('qa.audit.result', $auditRecord->id)


            ->with('action_items_updated', 'Action Items were updated successfully. The change has been recorded in the amendment history.');


    }


    public function history(


        Request $request


    ): View {


        $user = $request->user();


        $teamIds = $user->accessibleTeamIds();


        if (empty($teamIds)) {


            abort(403);


        }


        /*


        |--------------------------------------------------------------------------


        | ACADEMIC YEARS


        |--------------------------------------------------------------------------


        */


        $academicYears = DB::table('academic_years')


            ->orderByDesc('start_date')


            ->get();


        $selectedAcademicYearId = $request->input(


            'academic_year',


            $academicYears->first()?->id


        );


        $selectedAcademicYear = $academicYears->firstWhere(


            'id',


            (int) $selectedAcademicYearId


        );


        if (! $selectedAcademicYear) {


            $selectedAcademicYear =


                $academicYears->first();


            $selectedAcademicYearId =


                $selectedAcademicYear?->id;


        }


        /*


        |--------------------------------------------------------------------------


        | FILTER VALUES


        |--------------------------------------------------------------------------


        */


        $selectedPeriod = $request->input(


            'period',


            'this_week'


        );


        $selectedTeamId = $request->input('team');


        $selectedCounsellorId =


            $request->input('counsellor');


        $selectedAuditType =


            $request->input(


                'audit_type',


                'all'


            );


        $selectedAqsStatus =


            $request->input(


                'aqs_status',


                'all'


            );


        /*


        |--------------------------------------------------------------------------


        | VALIDATE FILTER VALUES


        |--------------------------------------------------------------------------


        */


        $allowedPeriods = [


            'this_week',


            'last_7_days',


            'current_15_days',


            'custom',


        ];


        $allowedAuditTypes = [
            'all',
            'regular',
            'live',
            'extra',
        ];


        $allowedAqsStatuses = [


            'all',


            'green',


            'amber',


            'red',


        ];


        if (! in_array(


            $selectedPeriod,


            $allowedPeriods,


            true


        )) {


            $selectedPeriod = 'this_week';


        }


        if (! in_array(


            $selectedAuditType,


            $allowedAuditTypes,


            true


        )) {


            $selectedAuditType = 'all';


        }


        if (! in_array(


            $selectedAqsStatus,


            $allowedAqsStatuses,


            true


        )) {


            $selectedAqsStatus = 'all';


        }


        /*


        |--------------------------------------------------------------------------


        | PERIOD


        |--------------------------------------------------------------------------


        */


        $now = now();


        $periodStart = $now


            ->copy()


            ->startOfWeek();


        $periodEnd = $now


            ->copy()


            ->endOfWeek();


        if ($selectedPeriod === 'last_7_days') {


            $periodStart = $now


                ->copy()


                ->subDays(6)


                ->startOfDay();


            $periodEnd = $now


                ->copy()


                ->endOfDay();


        }


        if ($selectedPeriod === 'current_15_days') {


            $periodStart = $now


                ->copy()


                ->subDays(14)


                ->startOfDay();


            $periodEnd = $now


                ->copy()


                ->endOfDay();


        }


        if ($selectedPeriod === 'custom') {


            $customStart = $request->input('start_date');


            $customEnd = $request->input('end_date');


            if ($customStart && $customEnd) {


                try {


                    $periodStart = Carbon::parse(


                        $customStart


                    )->startOfDay();


                    $periodEnd = Carbon::parse(


                        $customEnd


                    )->endOfDay();


                } catch (\Throwable $e) {


                    $selectedPeriod = 'this_week';


                    $periodStart = $now


                        ->copy()


                        ->startOfWeek();


                    $periodEnd = $now


                        ->copy()


                        ->endOfWeek();


                }


            }


        }


        /*


        |--------------------------------------------------------------------------


        | CLAMP TO ACADEMIC YEAR


        |--------------------------------------------------------------------------


        */


        if ($selectedAcademicYear) {


            $academicStart = Carbon::parse(


                $selectedAcademicYear->start_date


            )->startOfDay();


            $academicEnd = Carbon::parse(


                $selectedAcademicYear->end_date


            )->endOfDay();


            if ($periodStart->lt($academicStart)) {


                $periodStart = $academicStart;


            }


            if ($periodEnd->gt($academicEnd)) {


                $periodEnd = $academicEnd;


            }


        }


        /*


        |--------------------------------------------------------------------------


        | HISTORY QUERY


        |--------------------------------------------------------------------------


        */


        $query = DB::table('qa_audits')


            ->join(


                'counsellors',


                'counsellors.id',


                '=',


                'qa_audits.counsellor_id'


            )


            ->join(


                'teams',


                'teams.id',


                '=',


                'qa_audits.team_id'


            )


            ->leftJoin(
                'users',
                'users.id',
                '=',
                'qa_audits.qa_user_id'
            )


            ->whereIn(


                'qa_audits.team_id',


                $teamIds


            )


            ->whereBetween(


                'qa_audits.audited_at',


                [


                    $periodStart,


                    $periodEnd,


                ]


            )


            ->select([


                'qa_audits.id',


                'qa_audits.counsellor_id',


                'qa_audits.team_id',


                'qa_audits.qa_user_id',


                'qa_audits.audit_type',


                'qa_audits.phone_number',


                'qa_audits.call_date',


                'qa_audits.audited_at',


                'qa_audits.aqs_percentage',


                'qa_audits.qa_status',


                'qa_audits.feedback',


                'counsellors.name as counsellor_name',


                'teams.name as team_name',


                DB::raw("COALESCE(users.name, 'Former QA user') as qa_name"),


            ]);


        /*


        |--------------------------------------------------------------------------


        | TEAM FILTER


        |--------------------------------------------------------------------------


        */


        if (


            $selectedTeamId !== null &&


            $selectedTeamId !== ''


        ) {


            if (! in_array(


                (int) $selectedTeamId,


                $teamIds,


                true


            )) {


                abort(403);


            }


            $query->where(


                'qa_audits.team_id',


                (int) $selectedTeamId


            );


        }


        /*


        |--------------------------------------------------------------------------


        | COUNSELLOR FILTER


        |--------------------------------------------------------------------------


        */


        if (


            $selectedCounsellorId !== null &&


            $selectedCounsellorId !== ''


        ) {


            $query->where(


                'qa_audits.counsellor_id',


                (int) $selectedCounsellorId


            );


        }


        /*


        |--------------------------------------------------------------------------


        | AUDIT TYPE FILTER


        |--------------------------------------------------------------------------


        */


        if ($selectedAuditType === 'live') {
            $query->where('qa_audits.audit_type', 'live');
        } elseif ($selectedAuditType === 'regular') {
            $query->where('qa_audits.audit_type', 'regular')
                ->whereNotExists(static function ($subquery) {
                    $subquery->selectRaw('1')
                        ->from('qa_extra_audit_requests as ear')
                        ->whereColumn('ear.completed_audit_id', 'qa_audits.id');
                });
        } elseif ($selectedAuditType === 'extra') {
            $query->whereExists(static function ($subquery) {
                $subquery->selectRaw('1')
                    ->from('qa_extra_audit_requests as ear')
                    ->whereColumn('ear.completed_audit_id', 'qa_audits.id');
            });
        }


        /*


        |--------------------------------------------------------------------------


        | AQS STATUS FILTER


        |--------------------------------------------------------------------------


        */


        if ($selectedAqsStatus !== 'all') {


            $query->where(


                'qa_audits.qa_status',


                $selectedAqsStatus


            );


        }


        /*


        |--------------------------------------------------------------------------


        | LOAD HISTORY


        |--------------------------------------------------------------------------


        */


        $audits = $query


            ->orderByDesc('qa_audits.audited_at')


            ->paginate(20)


            ->withQueryString();

        $pageAuditIds = $audits->getCollection()->pluck('id')->map(static fn ($id): int => (int) $id)->all();
        $extraAuditIdsOnPage = $pageAuditIds === [] ? [] : DB::table('qa_extra_audit_requests')
            ->whereNotNull('completed_audit_id')
            ->whereIn('completed_audit_id', $pageAuditIds)
            ->pluck('completed_audit_id')
            ->map(static fn ($id): int => (int) $id)
            ->all();
        $extraAuditLookupOnPage = array_fill_keys($extraAuditIdsOnPage, true);
        $audits->getCollection()->transform(static function ($audit) use ($extraAuditLookupOnPage) {
            $audit->display_audit_type = isset($extraAuditLookupOnPage[(int) $audit->id])
                ? 'extra'
                : (string) ($audit->audit_type ?? 'regular');
            return $audit;
        });


        /*


        |--------------------------------------------------------------------------


        | FILTER DROPDOWNS


        |--------------------------------------------------------------------------


        */


        $teams = DB::table('teams')
            ->whereIn('id', $teamIds)
            ->orderBy('name')
            ->get(['id', 'name']);


        $filterCounsellors = Counsellor::query()


            ->where(


                'is_active',


                true


            )


            ->whereNotIn(


                'name',


                [


                    'Total',


                    'Grand Total',


                ]


            )


            ->whereIn(


                'team_id',


                $teamIds


            )


            ->orderBy('name')


            ->get();


        return view(


            'qa.audit-history',


            [


                'audits' =>


                    $audits,


                'academicYears' =>


                    $academicYears,


                'teams' =>


                    $teams,


                'filterCounsellors' =>


                    $filterCounsellors,


                'selectedAcademicYearId' =>


                    $selectedAcademicYearId,


                'selectedPeriod' =>


                    $selectedPeriod,


                'selectedTeamId' =>


                    $selectedTeamId,


                'selectedCounsellorId' =>


                    $selectedCounsellorId,


                'selectedAuditType' =>


                    $selectedAuditType,


                'selectedAqsStatus' =>


                    $selectedAqsStatus,


            ]


        );


    }


                public function exportHistory(


        Request $request


    ) {


        $user = $request->user();


        $teamIds = $user->accessibleTeamIds();


        if (empty($teamIds)) {


            abort(403);


        }


        /*


        |--------------------------------------------------------------------------


        | ACADEMIC YEAR


        |--------------------------------------------------------------------------


        */


        $academicYears = DB::table('academic_years')


            ->orderByDesc('start_date')


            ->get();


        $selectedAcademicYearId = $request->input(


            'academic_year',


            $academicYears->first()?->id


        );


        $selectedAcademicYear =


            $academicYears->firstWhere(


                'id',


                (int) $selectedAcademicYearId


            );


        if (! $selectedAcademicYear) {


            $selectedAcademicYear =


                $academicYears->first();


        }


        /*


        |--------------------------------------------------------------------------


        | FILTER VALUES


        |--------------------------------------------------------------------------


        */


        $selectedPeriod = $request->input(


            'period',


            'this_week'


        );


        $selectedTeamId =


            $request->input('team');


        $selectedCounsellorId =


            $request->input('counsellor');


        $selectedAuditType =


            $request->input(


                'audit_type',


                'all'


            );


        $selectedAqsStatus =


            $request->input(


                'aqs_status',


                'all'


            );


        /*


        |--------------------------------------------------------------------------


        | VALIDATE FILTER VALUES


        |--------------------------------------------------------------------------


        */


        $allowedPeriods = [


            'this_week',


            'last_7_days',


            'current_15_days',


            'custom',


        ];


        $allowedAuditTypes = [
            'all',
            'regular',
            'live',
            'extra',
        ];


        $allowedAqsStatuses = [


            'all',


            'green',


            'amber',


            'red',


        ];


        if (! in_array(


            $selectedPeriod,


            $allowedPeriods,


            true


        )) {


            $selectedPeriod = 'this_week';


        }


        if (! in_array(


            $selectedAuditType,


            $allowedAuditTypes,


            true


        )) {


            $selectedAuditType = 'all';


        }


        if (! in_array(


            $selectedAqsStatus,


            $allowedAqsStatuses,


            true


        )) {


            $selectedAqsStatus = 'all';


        }


        /*


        |--------------------------------------------------------------------------


        | PERIOD


        |--------------------------------------------------------------------------


        */


        $now = now();


        $periodStart = $now


            ->copy()


            ->startOfWeek();


        $periodEnd = $now


            ->copy()


            ->endOfWeek();


        if ($selectedPeriod === 'last_7_days') {


            $periodStart = $now


                ->copy()


                ->subDays(6)


                ->startOfDay();


            $periodEnd = $now


                ->copy()


                ->endOfDay();


        }


        if ($selectedPeriod === 'current_15_days') {


            $periodStart = $now


                ->copy()


                ->subDays(14)


                ->startOfDay();


            $periodEnd = $now


                ->copy()


                ->endOfDay();


        }


        if ($selectedPeriod === 'custom') {


            $customStart =


                $request->input('start_date');


            $customEnd =


                $request->input('end_date');


            if (


                $customStart &&


                $customEnd


            ) {


                try {


                    $periodStart =


                        Carbon::parse(


                            $customStart


                        )->startOfDay();


                    $periodEnd =


                        Carbon::parse(


                            $customEnd


                        )->endOfDay();


                } catch (\Throwable $e) {


                    $selectedPeriod =


                        'this_week';


                    $periodStart =


                        $now


                            ->copy()


                            ->startOfWeek();


                    $periodEnd =


                        $now


                            ->copy()


                            ->endOfWeek();


                }


            }


        }


        /*


        |--------------------------------------------------------------------------


        | CLAMP TO ACADEMIC YEAR


        |--------------------------------------------------------------------------


        */


        if ($selectedAcademicYear) {


            $academicStart =


                Carbon::parse(


                    $selectedAcademicYear->start_date


                )->startOfDay();


            $academicEnd =


                Carbon::parse(


                    $selectedAcademicYear->end_date


                )->endOfDay();


            if ($periodStart->lt($academicStart)) {


                $periodStart = $academicStart;


            }


            if ($periodEnd->gt($academicEnd)) {


                $periodEnd = $academicEnd;


            }


        }


        /*


        |--------------------------------------------------------------------------


        | TEAM FILTER SECURITY


        |--------------------------------------------------------------------------


        */


        if (


            $selectedTeamId !== null &&


            $selectedTeamId !== ''


        ) {


            if (! in_array(


                (int) $selectedTeamId,


                $teamIds,


                true


            )) {


                abort(403);


            }


        }


        /*


        |--------------------------------------------------------------------------


        | EXPORT


        |--------------------------------------------------------------------------


        */


        $filename =


            'QA-Audit-History-' .


            now()->format('Y-m-d-His') .


            '.xlsx';


        return Excel::download(


            new QAAuditHistoryExport(


                $teamIds,


                $periodStart,


                $periodEnd,


                $selectedTeamId,


                $selectedCounsellorId,


                $selectedAuditType,


                $selectedAqsStatus


            ),


            $filename


        );


    }


}
