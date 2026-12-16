<?php

namespace App\Http\Controllers;

use App\Models\AcademicYear;
use App\Models\Counsellor;
use App\Models\QAAudit;
use App\Models\Team;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB;

class QADashboardController extends Controller
{
    /**
     * QA Dashboard.
     */
    public function index(Request $request): View
    {
        $user = $request->user();

        /*
        |--------------------------------------------------------------------------
        | QA TEAM ACCESS
        |--------------------------------------------------------------------------
        */

        $teamIds = $user->accessibleTeamIds();
        abort_unless(
            $user->isSuperAdmin() || $teamIds !== [],
            403,
            'No CC teams are assigned to your account. Ask Super Admin to assign your permitted teams in User Management.'
        );

        $teams = Team::query()
            ->whereIn('id', $teamIds)
            ->orderBy('name')
            ->get();


        /*
        |--------------------------------------------------------------------------
        | ACADEMIC YEARS
        |--------------------------------------------------------------------------
        */

        $academicYears = AcademicYear::query()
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

        if (!$selectedAcademicYear) {
            $selectedAcademicYear = $academicYears->first();

            $selectedAcademicYearId =
                $selectedAcademicYear?->id;
        }


        /*
        |--------------------------------------------------------------------------
        | FILTER VALUES
        |--------------------------------------------------------------------------
        */

        $selectedTeamId = $request->input('team');

        $selectedCounsellorId = $request->input(
            'counsellor'
        );

        $selectedPeriod = $request->input(
            'period',
            'this_week'
        );

        $selectedAqsStatus = $request->input(
            'aqs_status',
            'all'
        );

        $selectedAuditType = $request->input(
            'audit_type',
            'all'
        );

        $selectedCoverage = $request->input(
            'coverage',
            'pending'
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

        $allowedAqsStatuses = [
            'all',
            'green',
            'amber',
            'red',
        ];

        $allowedAuditTypes = [
            'all',
            'regular',
            'live',
        ];

        $allowedCoverage = [
            'all',
            'audited',
            'pending',
        ];

        if (!in_array(
            $selectedPeriod,
            $allowedPeriods,
            true
        )) {
            $selectedPeriod = 'this_week';
        }

        if (!in_array(
            $selectedAqsStatus,
            $allowedAqsStatuses,
            true
        )) {
            $selectedAqsStatus = 'all';
        }

        if (!in_array(
            $selectedAuditType,
            $allowedAuditTypes,
            true
        )) {
            $selectedAuditType = 'all';
        }

        if (!in_array(
            $selectedCoverage,
            $allowedCoverage,
            true
        )) {
            $selectedCoverage = 'pending';
        }


        /*
        |--------------------------------------------------------------------------
        | VALIDATE TEAM FILTER
        |--------------------------------------------------------------------------
        */

        if (
            $selectedTeamId !== null
            &&
            $selectedTeamId !== ''
            &&
            !in_array(
                (int) $selectedTeamId,
                $teamIds,
                true
            )
        ) {
            $selectedTeamId = null;
        }


        /*
        |--------------------------------------------------------------------------
        | AUDIT PERIOD
        |--------------------------------------------------------------------------
        */

        $periodStart = null;
        $periodEnd = null;

        switch ($selectedPeriod) {

            case 'last_7_days':

                $periodStart = now()
                    ->subDays(6)
                    ->startOfDay();

                $periodEnd = now()
                    ->endOfDay();

                break;


            case 'current_15_days':

                $periodStart = now()
                    ->subDays(14)
                    ->startOfDay();

                $periodEnd = now()
                    ->endOfDay();

                break;


            case 'custom':

                try {

                    $periodStart = Carbon::parse(
                        $request->input('start_date')
                    )->startOfDay();

                    $periodEnd = Carbon::parse(
                        $request->input('end_date')
                    )->endOfDay();

                } catch (\Throwable $e) {

                    $selectedPeriod = 'this_week';

                    $periodStart = now()
                        ->startOfWeek()
                        ->startOfDay();

                    $periodEnd = now()
                        ->endOfWeek()
                        ->endOfDay();
                }

                break;


            case 'this_week':
            default:

                $periodStart = now()
                    ->startOfWeek()
                    ->startOfDay();

                $periodEnd = now()
                    ->endOfWeek()
                    ->endOfDay();

                break;
        }


        /*
        |--------------------------------------------------------------------------
        | LIMIT PERIOD TO SELECTED ACADEMIC YEAR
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
        | BASE AUDIT QUERY
        |--------------------------------------------------------------------------
        */

        $auditsQuery = QAAudit::query()
            ->whereIn(
                'team_id',
                $teamIds
            )
            ->whereBetween(
                'audited_at',
                [
                    $periodStart,
                    $periodEnd,
                ]
            );

if ($selectedAcademicYear) {

    $auditsQuery->whereBetween(
        'audited_at',
        [
            Carbon::parse(
                $selectedAcademicYear->start_date
            )->startOfDay(),

            Carbon::parse(
                $selectedAcademicYear->end_date
            )->endOfDay(),
        ]
    );
}
        /*
        |--------------------------------------------------------------------------
        | TEAM FILTER
        |--------------------------------------------------------------------------
        */

        if (
            $selectedTeamId !== null
            &&
            $selectedTeamId !== ''
        ) {

            $auditsQuery->where(
                'team_id',
                (int) $selectedTeamId
            );
        }


        /*
        |--------------------------------------------------------------------------
        | COUNSELLOR FILTER
        |--------------------------------------------------------------------------
        */

      


        /*
        |--------------------------------------------------------------------------
        | AUDIT TYPE FILTER
        |--------------------------------------------------------------------------
        */
        
        
        if ($selectedAuditType !== 'all') {

    $auditsQuery->where(
        'audit_type',
        $selectedAuditType
    );
}

       


        /*
        |--------------------------------------------------------------------------
        | LOAD AUDITS
        |--------------------------------------------------------------------------
        */

        $audits = $auditsQuery
            ->orderByDesc('audited_at')
            ->get();


        /*
        |--------------------------------------------------------------------------
        | GROUP AUDITS BY COUNSELLOR
        |--------------------------------------------------------------------------
        */

        $auditsByCounsellor = $audits
            ->groupBy('counsellor_id');


        /*
        |--------------------------------------------------------------------------
        | CURRENT COUNSELLORS
        |--------------------------------------------------------------------------
        */

        $counsellorsQuery = Counsellor::query()
            ->with('team')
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
            );


        if (!empty($teamIds)) {

            $counsellorsQuery->whereIn(
                'team_id',
                $teamIds
            );

        } else {

            $counsellorsQuery->whereRaw(
                '1 = 0'
            );
        }


        /*
        |--------------------------------------------------------------------------
        | TEAM FILTER
        |--------------------------------------------------------------------------
        */

        if (
            $selectedTeamId !== null
            &&
            $selectedTeamId !== ''
        ) {

            $counsellorsQuery->where(
                'team_id',
                (int) $selectedTeamId
            );
        }


        /*
        |--------------------------------------------------------------------------
        | COUNSELLOR FILTER
        |--------------------------------------------------------------------------
        */

        if (
            $selectedCounsellorId !== null
            &&
            $selectedCounsellorId !== ''
        ) {

            $counsellorsQuery->where(
                'id',
                (int) $selectedCounsellorId
            );
        }


        $allCounsellors = $counsellorsQuery
            ->orderBy('name')
            ->get();

        /*
        |--------------------------------------------------------------------------
        | LATEST QA RESPONSE FROM COUNSELLORS
        |--------------------------------------------------------------------------
        |
        | Keeps the latest response from each visible counsellor so QA can see
        | whether the counsellor is coming or currently on a call.
        |
        */

        $counsellorIds = $allCounsellors
            ->pluck('id')
            ->map(fn ($id) => (int) $id)
            ->all();

        $counsellorQaResponses = collect();

        if (! empty($counsellorIds)) {
            $counsellorQaResponses = DB::table('qa_notifications')
                ->select(
                    'id',
                    'counsellor_id',
                    'type',
                    'status',
                    'sent_at',
                    'response_status',
                    'responded_at',
                    'responded_by'
                )
                ->whereIn('counsellor_id', $counsellorIds)
                // The QA dashboard must show the latest LIVE audit request,
                // even if it is still awaiting a response. Do not let an older
                // answered request (or a regular QA notification) override it.
                ->where('type', 'live_audit')
                ->orderByDesc('sent_at')
                ->orderByDesc('id')
                ->get()
                ->groupBy('counsellor_id')
                ->map(fn ($rows) => $rows->first());
        }

        /*
        |--------------------------------------------------------------------------
        | APPLY AUDIT COVERAGE + AQS FILTERS
        |--------------------------------------------------------------------------
        */

       $counsellors = $allCounsellors
    ->filter(
        function ($counsellor) use (
            $auditsByCounsellor,
            $selectedCoverage,
            $selectedAqsStatus,
            $selectedAuditType
        ) {

            $counsellorAudits =
                $auditsByCounsellor->get(
                    $counsellor->id,
                    collect()
                );


            /*
            |--------------------------------------------------------------------------
            | APPLY AUDIT TYPE
            |--------------------------------------------------------------------------
            */

            if ($selectedAuditType !== 'all') {

                $counsellorAudits =
                    $counsellorAudits->where(
                        'audit_type',
                        $selectedAuditType
                    );

            }


            $hasAudit =
                $counsellorAudits->isNotEmpty();


            /*
            |--------------------------------------------------------------------------
            | COVERAGE
            |--------------------------------------------------------------------------
            */

            if (
                $selectedCoverage === 'audited'
                &&
                !$hasAudit
            ) {
                return false;
            }

            if (
                $selectedCoverage === 'pending'
                &&
                $hasAudit
            ) {
                return false;
            }


            /*
            |--------------------------------------------------------------------------
            | AQS STATUS
            |--------------------------------------------------------------------------
            */

            if ($selectedAqsStatus !== 'all') {

                if (!$hasAudit) {
                    return false;
                }

                $latestAudit =
                    $counsellorAudits
                        ->sortByDesc('audited_at')
                        ->first();

                if (
                    $latestAudit->qa_status
                    !==
                    $selectedAqsStatus
                ) {
                    return false;
                }
            }


            return true;
        }
    )
    ->values();
        
        
        /*
|--------------------------------------------------------------------------
| COUNSELLOR AUDIT STATISTICS
|--------------------------------------------------------------------------
*/

$counsellorAuditStats = $counsellors
    ->mapWithKeys(
        function ($counsellor) use (
            $auditsByCounsellor,
            $counsellorQaResponses
        ) {

            $counsellorAudits =
                $auditsByCounsellor->get(
                    $counsellor->id,
                    collect()
                );

            $latestAudit =
                $counsellorAudits
                    ->sortByDesc('audited_at')
                    ->first();

           return [
    $counsellor->id => [
        'audit_count' =>
            $counsellorAudits->count(),

        'latest_aqs' =>
            $latestAudit?->aqs_percentage,

        'status' =>
            $latestAudit?->qa_status,

        'last_audit' =>
            $latestAudit?->audited_at,

        'latest_audit_id' =>
            $latestAudit?->id,

        'qa_response_status' =>
            $counsellorQaResponses
                ->get($counsellor->id)
                ?->response_status,

        'qa_response_at' =>
            $counsellorQaResponses
                ->get($counsellor->id)
                ?->responded_at,

        'qa_response_notification_id' =>
            $counsellorQaResponses
                ->get($counsellor->id)
                ?->id,

        'live_audit_requested_at' =>
            $counsellorQaResponses
                ->get($counsellor->id)
                ?->sent_at,

        'live_audit_notification_status' =>
            $counsellorQaResponses
                ->get($counsellor->id)
                ?->status,
    ],
];
        }
    );


/*
|--------------------------------------------------------------------------
| QA KPI SUMMARY
|--------------------------------------------------------------------------
*/

$auditsToday = $audits
    ->filter(
        function ($audit) {

            return $audit->audited_at
                &&
                Carbon::parse(
                    $audit->audited_at
                )->isToday();
        }
    )
    ->count();


$auditsInPeriod = $audits->count();


$auditsPassed = $audits
    ->where(
        'qa_status',
        'green'
    )
    ->count();


$averageAqs = $audits
    ->whereNotNull(
        'aqs_percentage'
    )
    ->avg(
        'aqs_percentage'
    );


$averageAqs =
    $averageAqs !== null
        ? round(
            (float) $averageAqs,
            1
        )
        : null;


$auditPeriodLabel = match ($selectedPeriod) {

    'last_7_days' =>
        'Last 7 Days',

    'current_15_days' =>
        'Current 15 Days',

    'custom' =>
        'Custom Range',

    default =>
        'This Week',
};

        /*
        |--------------------------------------------------------------------------
        | FILTER COUNSELLORS
        |--------------------------------------------------------------------------
        |
        | This controls the Counsellor dropdown.
        |
        */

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

        /*
        |--------------------------------------------------------------------------
        | VIEW
        |--------------------------------------------------------------------------
        */

      return view(
    'qa.dashboard',
    [
        'counsellors' =>
            $counsellors,

        'counsellorCount' =>
            $counsellors->count(),

        'counsellorAuditStats' =>
            $counsellorAuditStats,

        'auditsToday' =>
            $auditsToday,

        'auditsInPeriod' =>
            $auditsInPeriod,

        'auditsPassed' =>
            $auditsPassed,

        'averageAqs' =>
            $averageAqs,

        'auditPeriodLabel' =>
            $auditPeriodLabel,

        'filterCounsellors' =>
            $filterCounsellors,

        'academicYears' =>
            $academicYears,

        'teams' =>
            $teams,

        'selectedAcademicYearId' =>
            $selectedAcademicYearId,

        'selectedTeamId' =>
            $selectedTeamId,

        'selectedCounsellorId' =>
            $selectedCounsellorId,

        'selectedPeriod' =>
            $selectedPeriod,

        'selectedAqsStatus' =>
            $selectedAqsStatus,

        'selectedAuditType' =>
            $selectedAuditType,

        'selectedCoverage' =>
            $selectedCoverage,
    ]
);
    }
}