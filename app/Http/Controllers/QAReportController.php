<?php



namespace App\Http\Controllers;



use Carbon\Carbon;

use Illuminate\Http\Request;

use Illuminate\Support\Facades\DB;

use App\Exports\QAReportExport;

use Maatwebsite\Excel\Facades\Excel;



class QAReportController extends Controller

{

    /**

     * QA Weekly / 15-Day / Custom-Range Reports

     */

    public function index(Request $request)

    {

        $user = $request->user();
        $isSuperAdmin = $user->isSuperAdmin();

        // Include inactive teams in historical QA reporting. Access remains
        // constrained by the user's effective team scope.
        $teamIds = collect($user->accessibleTeamIds())
            ->map(fn ($id) => (int) $id)
            ->unique()
            ->values()
            ->all();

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

            $selectedAcademicYear = $academicYears->first();



            $selectedAcademicYearId =

                $selectedAcademicYear?->id;

        }



        /*

        |--------------------------------------------------------------------------

        | REPORT TYPE

        |--------------------------------------------------------------------------

        */



        $reportType = $request->input(

            'report_type',

            'weekly'

        );



        if (! in_array(

            $reportType,

            [

                'weekly',

                '15_day',

                'custom',

            ],

            true

        )) {

            $reportType = 'weekly';

        }



        $customStartInput = trim((string) $request->input('start_date', ''));

        $customEndInput = trim((string) $request->input('end_date', ''));

        $customRangeMessage = null;

        $customRangeHasValidDates = false;



        /*

        |--------------------------------------------------------------------------

        | PERIOD

        |--------------------------------------------------------------------------

        */



        $now = now();



        if ($reportType === '15_day') {



            $periodStart = $now

                ->copy()

                ->subDays(14)

                ->startOfDay();



            $periodEnd = $now

                ->copy()

                ->endOfDay();



            $reportLabel = '15-Day Report';



        } elseif ($reportType === 'custom') {



            $reportLabel = 'Custom Range';



            // Use a safe placeholder period until a valid range is supplied.

            $periodStart = $now->copy()->startOfWeek();

            $periodEnd = $now->copy()->endOfWeek();



            if ($customStartInput === '' || $customEndInput === '') {

                $customRangeMessage = 'Choose both a start date and an end date, then apply filters.';

            } else {

                try {

                    $customStart = Carbon::createFromFormat('!Y-m-d', $customStartInput);

                    $customEnd = Carbon::createFromFormat('!Y-m-d', $customEndInput);



                    $datesAreExact = $customStart instanceof Carbon

                        && $customEnd instanceof Carbon

                        && $customStart->format('Y-m-d') === $customStartInput

                        && $customEnd->format('Y-m-d') === $customEndInput;



                    if (! $datesAreExact) {

                        $customRangeMessage = 'The custom dates are invalid. Please choose valid dates.';

                    } elseif ($customEnd->lt($customStart)) {

                        $customRangeMessage = 'End Date cannot be earlier than Start Date.';

                    } else {

                        $periodStart = $customStart->startOfDay();

                        $periodEnd = $customEnd->endOfDay();

                        $customRangeHasValidDates = true;

                    }

                } catch (\Throwable $e) {

                    $customRangeMessage = 'The custom dates are invalid. Please choose valid dates.';

                }

            }



        } else {



            $periodStart = $now

                ->copy()

                ->startOfWeek();



            $periodEnd = $now

                ->copy()

                ->endOfWeek();



            $reportLabel = 'Weekly Report';

        }



        /*

        |--------------------------------------------------------------------------

        | CLAMP TO ACADEMIC YEAR

        |--------------------------------------------------------------------------

        */



        $reportPeriodActive = $reportType !== 'custom' || $customRangeHasValidDates;



        if ($selectedAcademicYear) {

            $academicStart = Carbon::parse(

                $selectedAcademicYear->start_date

            )->startOfDay();



            $academicEnd = Carbon::parse(

                $selectedAcademicYear->end_date

            )->endOfDay();



            if ($reportPeriodActive) {

                if ($periodEnd->lt($academicStart)) {

                    $reportPeriodActive = false;

                    $periodStart = $academicStart->copy();

                    $periodEnd = $academicStart->copy();



                    if ($reportType === 'custom') {

                        $customRangeMessage = 'The selected date range is outside the selected academic year.';

                    }

                } elseif ($periodStart->gt($academicEnd)) {

                    $reportPeriodActive = false;

                    $periodStart = $academicEnd->copy();

                    $periodEnd = $academicEnd->copy();



                    if ($reportType === 'custom') {

                        $customRangeMessage = 'The selected date range is outside the selected academic year.';

                    }

                } else {

                    if ($periodStart->lt($academicStart)) {

                        $periodStart = $academicStart->copy();

                    }



                    if ($periodEnd->gt($academicEnd)) {

                        $periodEnd = $academicEnd->copy();

                    }



                    // Reflect any academic-year clipping in the date inputs.

                    if ($reportType === 'custom') {

                        $customStartInput = $periodStart->format('Y-m-d');

                        $customEndInput = $periodEnd->format('Y-m-d');

                    }

                }

            }

        }



        /*

        |--------------------------------------------------------------------------

        | FILTER VALUES

        |--------------------------------------------------------------------------

        */



        $selectedTeamId = $request->input('team');



        $selectedCounsellorId =

            $request->input('counsellor');



        /*

        |--------------------------------------------------------------------------

        | TEAM SECURITY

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

        | AUDIT QUERY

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

                'qa_audits.audited_at',

                'qa_audits.aqs_percentage',

                'qa_audits.qa_status',

                'qa_audits.feedback',



                'counsellors.name as counsellor_name',

                'teams.name as team_name',

                DB::raw("COALESCE(users.name, 'Former QA user') as qa_name"),

            ])

            ->orderByDesc(

                'qa_audits.audited_at'

            );



        /*

        |--------------------------------------------------------------------------

        | TEAM FILTER

        |--------------------------------------------------------------------------

        */



        if (

            $selectedTeamId !== null &&

            $selectedTeamId !== ''

        ) {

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

        | LOAD AUDITS

        |--------------------------------------------------------------------------

        */



        $audits = $reportPeriodActive

    ? $query->get()

    : collect();

        if ($audits->isNotEmpty()) {
            $extraAuditIds = DB::table('qa_extra_audit_requests')
                ->whereNotNull('completed_audit_id')
                ->whereIn('completed_audit_id', $audits->pluck('id')->all())
                ->pluck('completed_audit_id')
                ->map(static fn ($id): int => (int) $id)
                ->all();
            $extraAuditLookup = array_fill_keys($extraAuditIds, true);
            foreach ($audits as $audit) {
                $audit->display_audit_type = isset($extraAuditLookup[(int) $audit->id])
                    ? 'extra'
                    : (string) ($audit->audit_type ?? 'regular');
            }
        }



        /*

        |--------------------------------------------------------------------------

        | CONSOLIDATE BY COUNSELLOR

        |--------------------------------------------------------------------------

        */



        $reports = $audits

            ->groupBy('counsellor_id')

            ->map(function ($counsellorAudits) {



                $firstAudit =

                    $counsellorAudits->first();



                $averageAqs =

                    $counsellorAudits

                        ->whereNotNull(

                            'aqs_percentage'

                        )

                        ->avg(

                            'aqs_percentage'

                        );



                return [

                    'counsellor_id' =>

                        $firstAudit->counsellor_id,



                    'counsellor_name' =>

                        $firstAudit->counsellor_name,



                    'team_id' =>

                        $firstAudit->team_id,



                    'team_name' =>

                        $firstAudit->team_name,



                    'total_audits' =>

                        $counsellorAudits->count(),



                    'green_count' =>

                        $counsellorAudits

                            ->where(

                                'qa_status',

                                'green'

                            )

                            ->count(),



                    'amber_count' =>

                        $counsellorAudits

                            ->where(

                                'qa_status',

                                'amber'

                            )

                            ->count(),



                    'red_count' =>

                        $counsellorAudits

                            ->where(

                                'qa_status',

                                'red'

                            )

                            ->count(),



                    'average_aqs' =>

                        $averageAqs !== null

                            ? round(

                                (float) $averageAqs,

                                1

                            )

                            : null,



                    'audits' =>

                        $counsellorAudits

                            ->sortByDesc(

                                'audited_at'

                            )

                            ->values(),

                ];

            })

            ->sortBy(

                'counsellor_name'

            )

            ->values();



        /*

        |--------------------------------------------------------------------------

        | REPORT SUMMARY

        |--------------------------------------------------------------------------

        */



        $totalAudits = $audits->count();



        $greenAudits = $audits

            ->where(

                'qa_status',

                'green'

            )

            ->count();



        $amberAudits = $audits

            ->where(

                'qa_status',

                'amber'

            )

            ->count();



        $redAudits = $audits

            ->where(

                'qa_status',

                'red'

            )

            ->count();



        $overallAverageAqs =

            $audits

                ->whereNotNull(

                    'aqs_percentage'

                )

                ->avg(

                    'aqs_percentage'

                );



        $overallAverageAqs =

            $overallAverageAqs !== null

                ? round(

                    (float) $overallAverageAqs,

                    1

                )

                : null;



        /*

        |--------------------------------------------------------------------------

        | FILTER DROPDOWNS

        |--------------------------------------------------------------------------

        */



        $teams = DB::table('teams')
            ->whereIn('id', $teamIds)
            ->orderBy('name')
            ->get();



        $filterCounsellorsQuery = DB::table(

    'counsellors'

)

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

    );



if (

    $selectedTeamId !== null &&

    $selectedTeamId !== ''

) {

    $filterCounsellorsQuery->where(

        'team_id',

        (int) $selectedTeamId

    );

}



$filterCounsellors = $filterCounsellorsQuery

    ->orderBy('name')

    ->get();



        if (

    $selectedCounsellorId !== null &&

    $selectedCounsellorId !== ''

) {



    $selectedCounsellorExists =

        $filterCounsellors->contains(

            function ($counsellor) use (

                $selectedCounsellorId

            ) {

                return (int) $counsellor->id ===

                    (int) $selectedCounsellorId;

            }

        );



    if (! $selectedCounsellorExists) {

        $selectedCounsellorId = null;

    }

}



        /*

        |--------------------------------------------------------------------------

        | VIEW

        |--------------------------------------------------------------------------

        */

if ($request->boolean('export')) {



    $academicYearName =

        $selectedAcademicYear?->name

        ?? '—';



    $filename =

        'QA-' .

        str_replace(

            ' ',

            '-',

            $reportType

        ) .

        '-Report-' .

        now()->format('Y-m-d-His') .

        '.xlsx';



    return Excel::download(

        new QAReportExport(

            $reports,

            $audits,

            $reportLabel,

            $periodStart,

            $periodEnd,

            $academicYearName,

            $totalAudits,

            $greenAudits,

            $amberAudits,

            $redAudits,

            $overallAverageAqs

        ),

        $filename

    );

}

        return view(

            'qa.reports',

            [

                'reports' =>

                    $reports,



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



                'selectedTeamId' =>

                    $selectedTeamId,



                'selectedCounsellorId' =>

                    $selectedCounsellorId,



                'reportType' =>

                    $reportType,



                'reportLabel' =>

                    $reportLabel,



                'customStartInput' =>

                    $customStartInput,



                'customEndInput' =>

                    $customEndInput,



                'customRangeMessage' =>

                    $customRangeMessage,



                'periodStart' =>

                    $periodStart,



                'periodEnd' =>

                    $periodEnd,

                'reportPeriodActive' =>

    $reportPeriodActive,



                'totalAudits' =>

                    $totalAudits,



                'greenAudits' =>

                    $greenAudits,



                'amberAudits' =>

                    $amberAudits,



                'redAudits' =>

                    $redAudits,



                'overallAverageAqs' =>

                    $overallAverageAqs,

                'isSuperAdmin' => $isSuperAdmin,

            ]

        );

    }

}