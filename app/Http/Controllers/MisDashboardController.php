<?php



namespace App\Http\Controllers;



use App\Models\AcademicYear;

use App\Models\Counsellor;

use App\Models\DailyApplicationCount;
use App\Models\UnassignedDailyApplicationCount;

use App\Models\PerformanceTarget;

use App\Models\Team;

use Carbon\Carbon;

use Illuminate\Http\Request;

use Illuminate\View\View;

use Symfony\Component\HttpFoundation\BinaryFileResponse;

use Symfony\Component\HttpFoundation\RedirectResponse;

use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;

use Maatwebsite\Excel\Facades\Excel;

use App\Exports\MISApplicationTeamwiseReportExport;



class MisDashboardController extends Controller

{

    /**

     * Download MIS application data as an Excel report.

     *

     * Supported report types:

     * - date   : one calendar day

     * - month  : one calendar month

     * - custom : inclusive custom date range

     *

     * The export is restricted to teams the MIS user can access.

     */

    public function export(Request $request): BinaryFileResponse|RedirectResponse

    {

        $user = $request->user();



        $accessibleTeamIds = collect(

            $user->accessibleTeamIds()

        )

            ->map(fn ($id) => (int) $id)

            ->values()

            ->all();



        $validated = $request->validate([

            'report_type' => [

                'required',

                Rule::in([

                    'date',

                    'month',

                    'custom',

                ]),

            ],



            'report_date' => [

                'nullable',

                'date_format:Y-m-d',

                'required_if:report_type,date',

            ],



            'report_month' => [

                'nullable',

                'date_format:Y-m',

                'required_if:report_type,month',

            ],



            'start_date' => [

                'nullable',

                'date_format:Y-m-d',

                'required_if:report_type,custom',

            ],



            'end_date' => [

                'nullable',

                'date_format:Y-m-d',

                'required_if:report_type,custom',

            ],



            'team_id' => [

                'nullable',

                'integer',

            ],

        ]);



        $selectedTeamId = !empty($validated['team_id'])

            ? (int) $validated['team_id']

            : null;



        if (

            $selectedTeamId !== null &&

            !in_array(

                $selectedTeamId,

                $accessibleTeamIds,

                true

            )

        ) {

            abort(

                403,

                'You do not have access to this team.'

            );

        }



        switch ($validated['report_type']) {

            case 'date':

                $periodStart = Carbon::createFromFormat(

                    'Y-m-d',

                    $validated['report_date']

                )->startOfDay();



                $periodEnd = $periodStart

                    ->copy()

                    ->endOfDay();



                $filename = sprintf(

                    'MIS-Teamwise-Daily-%s.xlsx',

                    $periodStart->format('Y-m-d')

                );



                break;



            case 'month':

                $periodStart = Carbon::createFromFormat(

                    'Y-m',

                    $validated['report_month']

                )->startOfMonth();



                $periodEnd = $periodStart

                    ->copy()

                    ->endOfMonth();



                $filename = sprintf(

                    'MIS-Teamwise-Monthly-%s.xlsx',

                    $periodStart->format('Y-m')

                );



                break;



            case 'custom':

                $periodStart = Carbon::createFromFormat(

                    'Y-m-d',

                    $validated['start_date']

                )->startOfDay();



                $periodEnd = Carbon::createFromFormat(

                    'Y-m-d',

                    $validated['end_date']

                )->endOfDay();



                if ($periodEnd->lt($periodStart)) {

                    return back()

                        ->withErrors([

                            'end_date' =>

                                'End date must be on or after the start date.',

                        ])

                        ->withInput();

                }



                if ($periodStart->diffInDays($periodEnd) > 366) {

                    return back()

                        ->withErrors([

                            'end_date' =>

                                'Custom MIS reports are limited to 367 calendar days.',

                        ])

                        ->withInput();

                }



                $filename = sprintf(

                    'MIS-Teamwise-Custom-%s-to-%s.xlsx',

                    $periodStart->format('Y-m-d'),

                    $periodEnd->format('Y-m-d')

                );



                break;



            default:

                abort(422, 'Invalid MIS report type.');

        }



        return Excel::download(

            new MISApplicationTeamwiseReportExport(

                $accessibleTeamIds,

                $periodStart,

                $periodEnd,

                $selectedTeamId

            ),

            $filename

        );

    }



    /**

     * MIS Executive Dashboard.

     */

    public function index(Request $request): View

    {

        $user = $request->user();



        /*

        |--------------------------------------------------------------------------

        | USER TEAM ACCESS

        |--------------------------------------------------------------------------

        */



        $accessibleTeamIds = $user->accessibleTeamIds();



        /*

        |--------------------------------------------------------------------------

        | SELECTED DATE

        |--------------------------------------------------------------------------

        */



        $selectedDate = $request->input(

            'date',

            now()->toDateString()

        );



        try {

            $selectedDate = Carbon::createFromFormat(

                'Y-m-d',

                $selectedDate

            )->toDateString();

        } catch (\Throwable $e) {

            $selectedDate = now()->toDateString();

        }



        $selectedDateCarbon = Carbon::parse($selectedDate);



        /*

        |--------------------------------------------------------------------------

        | SELECTED TEAM

        |--------------------------------------------------------------------------

        */



        $selectedTeamId = $request->filled('team_id')

            ? (int) $request->input('team_id')

            : null;



        /*

        |--------------------------------------------------------------------------

        | AVAILABLE TEAMS

        |--------------------------------------------------------------------------

        */



        $teamsQuery = Team::query()

            ->where('is_active', true)

            ->orderBy('name');



        if (!$user->isSuperAdmin()) {

            $teamsQuery->whereIn(

                'id',

                $accessibleTeamIds

            );

        }



        $teams = $teamsQuery->get();



        /*

        |--------------------------------------------------------------------------

        | TEAM VALIDATION

        |--------------------------------------------------------------------------

        */



        if (

            $selectedTeamId !== null

            && !$user->isSuperAdmin()

            && !in_array(

                $selectedTeamId,

                $accessibleTeamIds,

                true

            )

        ) {

            $selectedTeamId = null;

        }



        /*

        |--------------------------------------------------------------------------

        | RESOLVE ACADEMIC YEAR FOR SELECTED DATE

        |--------------------------------------------------------------------------

        |

        | The selected date determines the academic year.

        |

        | Example:

        | 15 Sep 2026 belongs to 2026-27.

        |

        */



        $academicYear = AcademicYear::query()

            ->whereDate(

                'start_date',

                '<=',

                $selectedDate

            )

            ->whereDate(

                'end_date',

                '>=',

                $selectedDate

            )

            ->first();



        /*

        |--------------------------------------------------------------------------

        | CURRENT MONTH

        |--------------------------------------------------------------------------

        */



        $selectedMonth = $selectedDateCarbon

    ->copy()

    ->startOfMonth();



$monthKey = $selectedMonth->toDateString();



        /*

        |--------------------------------------------------------------------------

        | DAILY ENTRIES FOR SELECTED DATE

        |--------------------------------------------------------------------------

        */



        $dailyEntriesQuery = DailyApplicationCount::query()

            ->with([

                'counsellor:id,name,email,agency_name,team_id',

                'team:id,name',

            ])

            ->whereDate(

                'application_date',

                $selectedDate

            );



        if (!$user->isSuperAdmin()) {

            $dailyEntriesQuery->whereIn(

                'team_id',

                $accessibleTeamIds

            );

        }



        if ($selectedTeamId !== null) {

            $dailyEntriesQuery->where(

                'team_id',

                $selectedTeamId

            );

        }



        $dailyEntries = $dailyEntriesQuery

            ->orderByDesc('application_count')

            ->get();



        /*

        |--------------------------------------------------------------------------

        | CURRENT ACTIVE COUNSELLORS

        |--------------------------------------------------------------------------

        */



        $counsellorsQuery = Counsellor::query()

            ->where('is_active', true)

            ->orderBy('name');



        if (!$user->isSuperAdmin()) {

            $counsellorsQuery->whereIn(

                'team_id',

                $accessibleTeamIds

            );

        }



        if ($selectedTeamId !== null) {

            $counsellorsQuery->where(

                'team_id',

                $selectedTeamId

            );

        }



        $counsellors = $counsellorsQuery->get();



        /*

        |--------------------------------------------------------------------------

        | ENTRY LOOKUP

        |--------------------------------------------------------------------------

        */



        $entryLookup = $dailyEntries

            ->keyBy('counsellor_id');



        /*

        |--------------------------------------------------------------------------

        | DAILY KPI TOTALS

        |--------------------------------------------------------------------------

        */



        $unassignedDailyQuery = UnassignedDailyApplicationCount::query()
            ->whereDate('application_date', $selectedDate)
            ->whereIn('team_id', $accessibleTeamIds)
            ->when(
                $selectedTeamId !== null,
                fn ($query) => $query->where('team_id', $selectedTeamId)
            );

        $unassignedDailyByTeam = $unassignedDailyQuery
            ->get(['team_id', 'daily_applications'])
            ->groupBy('team_id')
            ->map(fn ($rows) => (int) $rows->sum('daily_applications'));

        // Operational actuals include unassigned applications. Counsellor-level
        // metrics and target achievement calculations below remain unchanged.
        $unassignedDailyTotal = (int) $unassignedDailyByTeam->sum();
        $dailyTotal = (int) $dailyEntries->sum('application_count') + $unassignedDailyTotal;



        $enteredCount = $dailyEntries

            ->pluck('counsellor_id')

            ->unique()

            ->count();



        $counsellorCount = $counsellors->count();



        $pendingCount = max(

            $counsellorCount - $enteredCount,

            0

        );



        /*

        |--------------------------------------------------------------------------

        | TARGET TEAM SCOPE

        |--------------------------------------------------------------------------

        */



        $targetTeamIds = $selectedTeamId !== null

            ? [$selectedTeamId]

            : (

                $user->isSuperAdmin()

                    ? Team::query()

                        ->where('is_active', true)

                        ->pluck('id')

                        ->map(fn ($id) => (int) $id)

                        ->all()

                    : $accessibleTeamIds

            );

        $targetTeamIds = collect($targetTeamIds)
            ->map(fn ($id) => (int) $id)
            ->unique()
            ->values()
            ->all();


        // Achievement queries include every team for Super Admin, but only
        // the MIS user's accessible teams otherwise. Keep the adjustment
        // scope identical to the underlying daily-achievement query.
        $achievementTeamIds = $selectedTeamId !== null
            ? [$selectedTeamId]
            : (
                $user->isSuperAdmin()
                    ? Team::query()->pluck('id')->map(fn ($id) => (int) $id)->all()
                    : $targetTeamIds
            );



        /*

        |--------------------------------------------------------------------------

        | YEARLY TEAM TARGET

        |--------------------------------------------------------------------------

        |

        | Management assigns a seasonal / academic-year team target.

        |

        | target_scope = season_team

        |

        */



        $yearlyTarget = 0;



        if ($academicYear && $targetTeamIds !== []) {

            $yearlyTarget = (int) PerformanceTarget::query()

                ->where(

                    'academic_year_id',

                    $academicYear->id

                )

                ->where(

                    'target_scope',

                    'season_team'

                )

                ->whereNull('counsellor_id')

                ->whereNull('target_month')

                ->whereIn(

                    'team_id',

                    $targetTeamIds

                )

                ->sum('target');

        }



        /*

        |--------------------------------------------------------------------------

        | MONTHLY COUNSELLOR TARGET

        |--------------------------------------------------------------------------

        |

        | Monthly operational target is the SUM of all counsellor

        | targets assigned for the current month.

        |

        */



        $monthlyTarget = 0;



        if ($academicYear && $targetTeamIds !== []) {

            $monthlyTarget = (int) PerformanceTarget::query()

                ->where(

                    'academic_year_id',

                    $academicYear->id

                )

                ->where(

                    'target_scope',

                    'monthly_counsellor'

                )

                ->where(

                    'target_month',

                    $monthKey

                )

                ->whereIn(

                    'team_id',

                    $targetTeamIds

                )

                ->sum('target');


            // Deduct targets released from source teams and add allocations
            // credited to recipient teams for this reporting month.
            $monthlyTargetAdjustments = $this->unassignedBalanceTeamAdjustments(
                'target',
                $selectedMonth,
                $selectedMonth,
                $selectedDateCarbon,
                $targetTeamIds
            );

            $monthlyTarget = (int) $monthlyTarget
                - (int) $monthlyTargetAdjustments['released']->sum()
                + (int) $monthlyTargetAdjustments['allocated']->sum();
        }



        /*

        |--------------------------------------------------------------------------

        | MONTHLY ACHIEVEMENT

        |--------------------------------------------------------------------------

        |

        | From the first day of the selected month through the selected date.

        |

        */



        $monthlyAchievedQuery = DailyApplicationCount::query()

            ->whereBetween(

                'application_date',

                [

                    $selectedMonth->toDateString(),

                    $selectedDateCarbon

                        ->copy()

                        ->endOfDay()

                        ->toDateString(),

                ]

            );



        if (!$user->isSuperAdmin()) {

            $monthlyAchievedQuery->whereIn(

                'team_id',

                $accessibleTeamIds

            );

        }



        if ($selectedTeamId !== null) {

            $monthlyAchievedQuery->where(

                'team_id',

                $selectedTeamId

            );

        }



        $monthlyAchieved = (int) $monthlyAchievedQuery

            ->sum('application_count');


        $monthlyAchievementAdjustments = $this->unassignedBalanceTeamAdjustments(
            'achievement',
            $selectedMonth,
            $selectedMonth,
            $selectedDateCarbon,
            $achievementTeamIds
        );

        $monthlyAchieved = (int) $monthlyAchieved
            - (int) $monthlyAchievementAdjustments['released']->sum()
            + (int) $monthlyAchievementAdjustments['allocated']->sum();



        /*

        |--------------------------------------------------------------------------

        | YEARLY ACHIEVEMENT

        |--------------------------------------------------------------------------

        |

        | From academic-year start through the selected date.

        |

        */



        $yearlyAchieved = 0;



        if ($academicYear) {

            $yearlyAchievedQuery = DailyApplicationCount::query()

                ->whereBetween(

                    'application_date',

                    [

                        Carbon::parse(

                            $academicYear->start_date

                        )->toDateString(),



                        $selectedDateCarbon

                            ->copy()

                            ->endOfDay()

                            ->toDateString(),

                    ]

                );



            if (!$user->isSuperAdmin()) {

                $yearlyAchievedQuery->whereIn(

                    'team_id',

                    $accessibleTeamIds

                );

            }



            if ($selectedTeamId !== null) {

                $yearlyAchievedQuery->where(

                    'team_id',

                    $selectedTeamId

                );

            }



            $yearlyAchieved = (int) $yearlyAchievedQuery

                ->sum('application_count');


            $yearlyAchievementAdjustments = $this->unassignedBalanceTeamAdjustments(
                'achievement',
                Carbon::parse($academicYear->start_date),
                $selectedDateCarbon,
                $selectedDateCarbon,
                $achievementTeamIds
            );

            $yearlyAchieved = (int) $yearlyAchieved
                - (int) $yearlyAchievementAdjustments['released']->sum()
                + (int) $yearlyAchievementAdjustments['allocated']->sum();

        }



        /*

        |--------------------------------------------------------------------------

        | ACHIEVEMENT PERCENTAGES

        |--------------------------------------------------------------------------

        */



        $monthlyAchievementPercentage =

            $monthlyTarget > 0

                ? round(

                    (

                        $monthlyAchieved /

                        $monthlyTarget

                    ) * 100,

                    2

                )

                : 0;



        $yearlyAchievementPercentage =

            $yearlyTarget > 0

                ? round(

                    (

                        $yearlyAchieved /

                        $yearlyTarget

                    ) * 100,

                    2

                )

                : 0;



        /*

        |--------------------------------------------------------------------------

        | KPI TARGET STATUS

        |--------------------------------------------------------------------------

        */



        $monthlyTargetConfigured =

            $monthlyTarget > 0;



        $yearlyTargetConfigured =

            $yearlyTarget > 0;



        /*

        |--------------------------------------------------------------------------

        | ACADEMIC-YEAR APPLICATION TOTALS BY TEAM

        |--------------------------------------------------------------------------

        |

        | This chart is intentionally independent of the selected daily date.

        | It shows each accessible team's application count for the academic

        | year, through today (or through the academic-year end if it has ended).

        | The daily Team Summary below continues to reflect the selected date.

        |

        */



        $teamAcademicYearTotals = collect();



        if ($academicYear) {

            $teamChartStart = Carbon::parse(

                $academicYear->start_date

            )->startOfDay();



            $teamChartEnd = Carbon::parse(

                $academicYear->end_date

            )->startOfDay();



            $teamChartToday = Carbon::today();



            if ($teamChartEnd->gt($teamChartToday)) {

                $teamChartEnd = $teamChartToday->copy();

            }



            if ($teamChartEnd->gte($teamChartStart)) {

                $teamApplicationsQuery = DailyApplicationCount::query()

                    ->whereBetween(

                        'application_date',

                        [

                            $teamChartStart->toDateString(),

                            $teamChartEnd->toDateString(),

                        ]

                    );



                if (!$user->isSuperAdmin()) {

                    $teamApplicationsQuery->whereIn(

                        'team_id',

                        $accessibleTeamIds

                    );

                }



                if ($selectedTeamId !== null) {

                    $teamApplicationsQuery->where(

                        'team_id',

                        $selectedTeamId

                    );

                }



                $teamAcademicYearTotals = $teamApplicationsQuery

                    ->selectRaw(

                        'team_id, SUM(application_count) as application_total'

                    )

                    ->groupBy('team_id')

                    ->pluck('application_total', 'team_id');


                $teamChartScopeIds = $selectedTeamId !== null
                    ? [$selectedTeamId]
                    : $teams->pluck('id')->map(fn ($id) => (int) $id)->all();

                $teamChartAchievementAdjustments = $this->unassignedBalanceTeamAdjustments(
                    'achievement',
                    $teamChartStart,
                    $teamChartEnd,
                    $teamChartEnd,
                    $teamChartScopeIds
                );

                foreach ($teamChartScopeIds as $teamId) {
                    $baseTotal = (int) (
                        $teamAcademicYearTotals->get($teamId)
                        ?? $teamAcademicYearTotals->get((string) $teamId)
                        ?? 0
                    );

                    $releasedFromTeam = (int) $teamChartAchievementAdjustments['released']->get($teamId, 0);
                    $allocatedToTeam = (int) $teamChartAchievementAdjustments['allocated']->get($teamId, 0);

                    $teamAcademicYearTotals->put(
                        $teamId,
                        $baseTotal - $releasedFromTeam + $allocatedToTeam
                    );
                }

                // Add unassigned applications only to the team-level actual-volume
                // chart, after counsellor achievement adjustments. They are not
                // credited to any counsellor or TL target achievement.
                $unassignedAcademicYearByTeam = UnassignedDailyApplicationCount::query()
                    ->whereBetween('application_date', [
                        $teamChartStart->toDateString(),
                        $teamChartEnd->toDateString(),
                    ])
                    ->whereIn('team_id', $teamChartScopeIds)
                    ->selectRaw('team_id, SUM(daily_applications) as total')
                    ->groupBy('team_id')
                    ->pluck('total', 'team_id');

                foreach ($teamChartScopeIds as $teamId) {
                    $assignedAndAdjusted = (int) (
                        $teamAcademicYearTotals->get($teamId)
                        ?? $teamAcademicYearTotals->get((string) $teamId)
                        ?? 0
                    );
                    $unassignedForTeam = (int) (
                        $unassignedAcademicYearByTeam->get($teamId)
                        ?? $unassignedAcademicYearByTeam->get((string) $teamId)
                        ?? 0
                    );
                    $teamAcademicYearTotals->put($teamId, $assignedAndAdjusted + $unassignedForTeam);
                }

            }

        }



        $teamAcademicYearTeams = $selectedTeamId !== null

            ? $teams->where('id', $selectedTeamId)

            : $teams;



        $teamAcademicYearSummary = $teamAcademicYearTeams

            ->map(function ($team) use ($teamAcademicYearTotals) {

                return [

                    'team_id' => (int) $team->id,

                    'team_name' => $team->name,

                    'application_total' => (int) (

                        $teamAcademicYearTotals->get($team->id)

                        ?? $teamAcademicYearTotals->get((string) $team->id)

                        ?? 0

                    ),

                ];

            })

            ->sortByDesc('application_total')

            ->values();



        /*

        |--------------------------------------------------------------------------

        | TEAM SUMMARY

        |--------------------------------------------------------------------------

        */



        $teamSummary = $counsellors

            ->groupBy('team_id')

            ->map(function ($teamCounsellors, $teamId) use (

                $entryLookup,

                $teams,

                $unassignedDailyByTeam

            ) {

                $teamTotal = $teamCounsellors->sum(

                    function ($counsellor) use (

                        $entryLookup

                    ) {

                        return (int) (

                            $entryLookup->get(

                                $counsellor->id

                            )?->application_count ?? 0

                        );

                    }

                );



                $entered = $teamCounsellors

                    ->filter(

                        function ($counsellor) use (

                            $entryLookup

                        ) {

                            return $entryLookup->has(

                                $counsellor->id

                            );

                        }

                    )

                    ->count();



                $unassignedForTeam = (int) (
                    $unassignedDailyByTeam->get((int) $teamId)
                    ?? $unassignedDailyByTeam->get((string) $teamId)
                    ?? 0
                );

                return [

                    'team_id' => (int) $teamId,



                    'team_name' => $teams

                        ->firstWhere(

                            'id',

                            (int) $teamId

                        )?->name ?? 'Unknown Team',



                    'counsellor_count' =>

                        $teamCounsellors->count(),



                    'entered_count' =>

                        $entered,



                    'pending_count' =>

                        max(

                            $teamCounsellors->count()

                                - $entered,

                            0

                        ),



                    'application_total' =>

                        $teamTotal + $unassignedForTeam,

                    'unassigned_application_total' => $unassignedForTeam,

                ];

            })

            ->sortByDesc('application_total')

            ->values();

        foreach ($unassignedDailyByTeam as $teamId => $unassignedForTeam) {
            $teamId = (int) $teamId;
            if ($teamSummary->contains(fn ($row) => (int) $row['team_id'] === $teamId)) {
                continue;
            }

            $teamSummary->push([
                'team_id' => $teamId,
                'team_name' => $teams->firstWhere('id', $teamId)?->name ?? 'Unknown Team',
                'counsellor_count' => 0,
                'entered_count' => 0,
                'pending_count' => 0,
                'application_total' => (int) $unassignedForTeam,
                'unassigned_application_total' => (int) $unassignedForTeam,
            ]);
        }

        $teamSummary = $teamSummary
            ->sortByDesc('application_total')
            ->values();



        /*

        |--------------------------------------------------------------------------

        | TOP COUNSELLORS

        |--------------------------------------------------------------------------

        */



        $topCounsellors = $counsellors

            ->map(

                function ($counsellor) use (

                    $entryLookup,

                    $teams

                ) {

                    $entry = $entryLookup->get(

                        $counsellor->id

                    );



                    return [

                        'id' =>

                            $counsellor->id,



                        'team_id' =>

                            (int) $counsellor->team_id,



                        'name' =>

                            $counsellor->name,



                        'agency_name' =>

                            $counsellor->agency_name,



                        'team_name' =>

                            $teams->firstWhere(

                                'id',

                                $counsellor->team_id

                            )?->name

                                ?? 'Unknown Team',



                        'application_count' =>

                            (int) (

                                $entry?->application_count

                                ?? 0

                            ),



                        'entered' =>

                            $entry !== null,

                    ];

                }

            )

            ->sortByDesc('application_count')

            ->values()

            ->take(10)

            ->values();



        /*

        |--------------------------------------------------------------------------

        | LAST 7 DAYS

        |--------------------------------------------------------------------------

        */



        $sevenDaysStart = $selectedDateCarbon

            ->copy()

            ->subDays(6)

            ->startOfDay();



        $sevenDaysEnd = $selectedDateCarbon

            ->copy()

            ->endOfDay();



        $recentDailyQuery = DailyApplicationCount::query()

            ->whereBetween(

                'application_date',

                [

                    $sevenDaysStart->toDateString(),

                    $sevenDaysEnd->toDateString(),

                ]

            );



        if (!$user->isSuperAdmin()) {

            $recentDailyQuery->whereIn(

                'team_id',

                $accessibleTeamIds

            );

        }



        if ($selectedTeamId !== null) {

            $recentDailyQuery->where(

                'team_id',

                $selectedTeamId

            );

        }



        $recentDailyTotals = $recentDailyQuery

            ->selectRaw(

                'application_date, SUM(application_count) as total'

            )

            ->groupBy('application_date')

            ->orderBy('application_date')

            ->get();

        $recentUnassignedQuery = UnassignedDailyApplicationCount::query()
            ->whereBetween('application_date', [
                $sevenDaysStart->toDateString(),
                $sevenDaysEnd->toDateString(),
            ])
            ->whereIn('team_id', $accessibleTeamIds);

        if ($selectedTeamId !== null) {
            $recentUnassignedQuery->where('team_id', $selectedTeamId);
        }

        $recentUnassignedByDate = $recentUnassignedQuery
            ->selectRaw('application_date, SUM(daily_applications) as total')
            ->groupBy('application_date')
            ->pluck('total', 'application_date');

        $recentRowsByDate = $recentDailyTotals->keyBy(function ($row) {
            return Carbon::parse($row->application_date)->toDateString();
        });

        foreach ($recentUnassignedByDate as $date => $unassignedForDate) {
            $dateKey = Carbon::parse($date)->toDateString();
            if (!$recentRowsByDate->has($dateKey)) {
                $recentRowsByDate->put($dateKey, (object) [
                    'application_date' => $dateKey,
                    'total' => 0,
                ]);
            }
            $row = $recentRowsByDate->get($dateKey);
            $row->total = (int) $row->total + (int) $unassignedForDate;
        }

        $recentDailyTotals = $recentRowsByDate
            ->sortKeys()
            ->values();



        /*

        |--------------------------------------------------------------------------

        | RETURN VIEW

        |--------------------------------------------------------------------------

        */



        return view(

            'dashboard.mis',

            compact(

                'teams',

                'counsellors',

                'dailyEntries',

                'entryLookup',

                'teamSummary',

                'teamAcademicYearSummary',

                'topCounsellors',

                'recentDailyTotals',

                'selectedDate',

                'selectedTeamId',

                'dailyTotal',

                'enteredCount',

                'pendingCount',

                'counsellorCount',

                'academicYear',

                'monthKey',

                'monthlyTarget',

                'monthlyAchieved',

                'monthlyAchievementPercentage',

                'yearlyTarget',

                'yearlyAchieved',

                'yearlyAchievementPercentage',

                'monthlyTargetConfigured',

                'yearlyTargetConfigured'

            )

        );

    }


    /**
     * Return released and allocated unassigned balances grouped by team.
     *
     * Released amounts are deducted from their original source team.
     * Allocations are credited to the destination team recorded at allocation
     * time. The selected reporting date is used as an as-of cutoff so historical
     * reports do not include releases or allocations that had not happened yet.
     *
     * Daily application rows and seasonal team targets are never modified.
     */
    private function unassignedBalanceTeamAdjustments(
        string $balanceType,
        Carbon $periodStart,
        Carbon $periodEnd,
        Carbon $asOf,
        array $teamIds
    ): array {
        $teamIds = array_values(array_unique(array_map('intval', $teamIds)));

        if ($teamIds === []) {
            return [
                'released' => collect(),
                'allocated' => collect(),
            ];
        }

        $startMonth = $periodStart->copy()->startOfMonth()->toDateString();
        $endMonth = $periodEnd->copy()->startOfMonth()->toDateString();

        if ($endMonth < $startMonth) {
            return [
                'released' => collect(),
                'allocated' => collect(),
            ];
        }

        $cutoff = $asOf->copy()->endOfDay()->toDateTimeString();

        $releasedBySourceTeam = DB::table('counsellor_unassigned_balances as b')
            ->where('b.balance_type', $balanceType)
            ->whereBetween('b.period_month', [$startMonth, $endMonth])
            ->where('b.created_at', '<=', $cutoff)
            ->whereIn('b.source_team_id', $teamIds)
            ->selectRaw('b.source_team_id as team_id, SUM(b.released_amount) as total')
            ->groupBy('b.source_team_id')
            ->pluck('total', 'team_id')
            ->map(fn ($amount) => (int) $amount);

        $allocatedByDestinationTeam = DB::table('counsellor_unassigned_allocations as a')
            ->join('counsellor_unassigned_balances as b', 'b.id', '=', 'a.balance_id')
            ->where('b.balance_type', $balanceType)
            ->whereBetween('b.period_month', [$startMonth, $endMonth])
            ->where('b.created_at', '<=', $cutoff)
            ->where('a.created_at', '<=', $cutoff)
            ->whereIn('a.destination_team_id', $teamIds)
            ->selectRaw('a.destination_team_id as team_id, SUM(a.amount) as total')
            ->groupBy('a.destination_team_id')
            ->pluck('total', 'team_id')
            ->map(fn ($amount) => (int) $amount);

        return [
            'released' => $releasedBySourceTeam,
            'allocated' => $allocatedByDestinationTeam,
        ];
    }

}