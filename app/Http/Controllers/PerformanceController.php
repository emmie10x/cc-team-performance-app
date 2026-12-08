<?php

namespace App\Http\Controllers;

use App\Models\AcademicYear;

use App\Models\Counsellor;

use App\Models\DailyApplicationCount;

use App\Models\Team;

use Carbon\Carbon;

use Illuminate\Http\Request;

use App\Models\PerformanceTarget;

class PerformanceController extends Controller

{

    public function index(Request $request)

    {

        /*

        |--------------------------------------------------------------------------

        | CURRENT USER / TEAM SCOPE

        |--------------------------------------------------------------------------

        |

        | Super Admin:

        |     All teams.

        |

        | Admin / TL / MIS:

        |     Assigned teams only.

        |

        | The scope is applied to every incentive-related query.

        |

        */

        $user = $request->user();

        // Normalize IDs so strict comparisons and whereIn filters behave
        // consistently regardless of whether the user model returns strings
        // or integers.
        $accessibleTeamIds = collect($user?->accessibleTeamIds() ?? [])
            ->map(fn ($id) => (int) $id)
            ->filter(fn (int $id) => $id > 0)
            ->unique()
            ->values()
            ->all();

        // Super Admin is not restricted by assigned-team membership. The
        // daily-entry controller follows the same rule; without this branch,
        // an empty accessibleTeamIds() result would hide every team and
        // counsellor on Incentive Intelligence.
        if ($user && $user->isSuperAdmin()) {
            $accessibleTeamIds = Team::query()
                ->pluck('id')
                ->map(fn ($id) => (int) $id)
                ->all();
        }

        /*

        |--------------------------------------------------------------------------

        | FILTERS

        |--------------------------------------------------------------------------

        */

        $selectedAcademicYear = $request->input('academic_year');

        $selectedMonth = $request->input('month');

        $selectedTeam = $request->input('team');

        $selectedCounsellor = $request->input('counsellor');

        /*

        |--------------------------------------------------------------------------

        | VALIDATE SELECTED TEAM

        |--------------------------------------------------------------------------

        |

        | Prevent manual URL manipulation from selecting another team's data.

        |

        */

        if (

            $selectedTeam !== null

            && $selectedTeam !== ''

            && !in_array(

                (int) $selectedTeam,

                $accessibleTeamIds,

                true

            )

        ) {

            $selectedTeam = null;

        }

        /*

        |--------------------------------------------------------------------------

        | ACADEMIC YEARS

        |--------------------------------------------------------------------------

        */

        $academicYears = AcademicYear::query()

            ->orderByDesc('start_date')

            ->get();

        /*

        |--------------------------------------------------------------------------

        | TEAMS

        |--------------------------------------------------------------------------

        */

        $teamsQuery = Team::query()

            ->where('is_active', true)

            ->orderBy('name');

        if ($accessibleTeamIds !== []) {

            $teamsQuery->whereIn(

                'id',

                $accessibleTeamIds

            );

        } else {

            $teamsQuery->whereRaw('1 = 0');

        }

        $teams = $teamsQuery->get();

        /*

        |--------------------------------------------------------------------------

        | RESOLVE ACADEMIC YEAR

        |--------------------------------------------------------------------------

        |

        | When no academic year is supplied, use the latest configured

        | academic year, even if incentive entries are the only actuals.

        |

        */

        $academicYearRecord = null;

        if ($selectedAcademicYear) {

            $academicYearRecord = $academicYears->firstWhere(

                'id',

                (int) $selectedAcademicYear

            );

        }

        if (!$academicYearRecord) {

            // Use the latest configured academic year even before incentive
            // entries have been entered for that year.
            $academicYearRecord = $academicYears->first();

            $selectedAcademicYear = $academicYearRecord?->id;

        }

        /*

        |--------------------------------------------------------------------------

        | AVAILABLE MONTHS

        |--------------------------------------------------------------------------

        |

        | Incentives are calculated month by month.

        |

        | The month list comes from official monthly targets and saved

        | incentive-eligible application entries.

        |

        */
/*

|--------------------------------------------------------------------------

| AVAILABLE MONTHS

|--------------------------------------------------------------------------

|

| Incentives can be viewed for months having either official monthly

| counsellor targets or saved incentive-eligible application entries.

|

*/

$availableMonthKeys = collect();

/*

|--------------------------------------------------------------------------

| Management target months

|--------------------------------------------------------------------------

*/

if ($academicYearRecord && $accessibleTeamIds !== []) {

    $targetMonthKeys =

        PerformanceTarget::query()

            ->where(

                'academic_year_id',

                $academicYearRecord->id

            )

            ->where(

                'target_scope',

                'monthly_counsellor'

            )

            ->whereIn(

                'team_id',

                $accessibleTeamIds

            )

            ->whereDate(

                'target_month',

                '>=',

                $academicYearRecord->start_date

            )

            ->whereDate(

                'target_month',

                '<=',

                $academicYearRecord->end_date

            )

            ->selectRaw(

                "DATE_FORMAT(target_month, '%Y-%m') as month"

            )

            ->distinct()

            ->pluck('month');

    $availableMonthKeys =

        $availableMonthKeys->merge(

            $targetMonthKeys

        );

}

/*

|--------------------------------------------------------------------------

| Incentive application entry months

|--------------------------------------------------------------------------

|

| A month with saved incentive-eligible applications must be selectable

| even when its official target has not been configured yet. The saved

| count remains visible; no payout is generated without an official target.

|

*/

if ($academicYearRecord && $accessibleTeamIds !== []) {

    $incentiveEntryMonthKeys = DailyApplicationCount::query()

        ->whereDate('application_date', '>=', $academicYearRecord->start_date)

        ->whereDate('application_date', '<=', $academicYearRecord->end_date)

        ->whereIn('team_id', $accessibleTeamIds)

        ->where('incentive_application_count', '>', 0)

        ->when(

            $selectedTeam,

            function ($query) use ($selectedTeam) {

                $query->where('team_id', $selectedTeam);

            }

        )

        ->selectRaw("DATE_FORMAT(application_date, '%Y-%m') as month")

        ->distinct()

        ->pluck('month');



    $availableMonthKeys = $availableMonthKeys->merge(

        $incentiveEntryMonthKeys

    );

}

/*

|--------------------------------------------------------------------------

| Final month list

|--------------------------------------------------------------------------

*/

$availableMonths =

    $availableMonthKeys

        ->unique()

        ->sortDesc()

        ->values();

        /*

        |--------------------------------------------------------------------------

        | SELECTED MONTH

        |--------------------------------------------------------------------------

        |

        | "overall" is a special incentive view.

        |

        | Incentives remain monthly by rule, so the overall view consolidates

        | the monthly incentive results instead of applying one slab to the

        | entire academic year.

        |

        */

        if (!$selectedMonth) {

            $selectedMonth =

                $availableMonths->first();

        } elseif (

            $selectedMonth !== 'overall'

            && !$availableMonths->contains($selectedMonth)

        ) {

            $selectedMonth =

                $availableMonths->first();

        }

                /*
        |--------------------------------------------------------------------------
        | CURRENT COUNSELLORS
        |--------------------------------------------------------------------------
        |
        | Current incentive recipients are taken from the counsellor master
        | table. Only active profiles in the user's permitted teams are shown.
        | Historical incentive entries remain stored and may still contribute
        | to the team total for the month in which they were earned.
        |
        */

        $counsellorsQuery = Counsellor::query()
            ->with('team')
            ->where('is_active', true)
            ->whereNotIn('name', ['Total', 'Grand Total']);

        if ($accessibleTeamIds !== []) {
            $counsellorsQuery->whereIn('team_id', $accessibleTeamIds);
        } else {
            $counsellorsQuery->whereRaw('1 = 0');
        }

        if ($selectedTeam) {
            $counsellorsQuery->where('team_id', $selectedTeam);
        }

        $counsellors = $counsellorsQuery
            ->orderBy('name')
            ->get();

/*

        |--------------------------------------------------------------------------

        | SELECTED COUNSELLOR

        |--------------------------------------------------------------------------

        */

        $selectedCounsellor = null;

        $selectedCounsellorId =

            $request->input('counsellor');

        if ($selectedCounsellorId) {

            $selectedCounsellor =

                $counsellors->firstWhere(

                    'id',

                    (int) $selectedCounsellorId

                );

            /*

            |--------------------------------------------------------------------------

            | Prevent manual selection of another counsellor.

            |--------------------------------------------------------------------------

            */

            if (!$selectedCounsellor) {

                $selectedCounsellorId = null;

            }

        }

        /*

        |--------------------------------------------------------------------------

        | INCENTIVE TARGET CONFIGURATION

        |--------------------------------------------------------------------------

        |

        | Source: Application Incentive Playbook

        |

        | Slab-1 = 100% base target

        | Slab-2 = 110% base target

        |

        | All six configured teams remain here because these are the

        | organization-wide incentive rules.

        |

        | Visibility is controlled below by accessibleTeamIds().

        |

        */

                /*

        |--------------------------------------------------------------------------

        | INCENTIVE RATE CONFIGURATION

        |--------------------------------------------------------------------------

        |

        | Slab-1 = base payout

        | Slab-2 = premium payout

        |

        */

        $incentiveRates = [

            'Engineering' => [

                'slab_1' => 125,

                'slab_2' => 150,

            ],

            'Management' => [

                'slab_1' => 150,

                'slab_2' => 175,

            ],

            'Law' => [

                'slab_1' => 150,

                'slab_2' => 175,

            ],

            'Media' => [

                'slab_1' => 150,

                'slab_2' => 175,

            ],

            'Design' => [

                'slab_1' => 200,

                'slab_2' => 250,

            ],

            'Inbound' => [

                'slab_1' => 150,

                'slab_2' => 175,

            ],

        ];

        /*

        |--------------------------------------------------------------------------

        | SELECTED MONTH INFORMATION

        |--------------------------------------------------------------------------

        */

        $selectedMonthDate = null;

        if (

            $selectedMonth

            && $selectedMonth !== 'overall'

        ) {

            try {

                $selectedMonthDate =

                    Carbon::createFromFormat(

                        'Y-m',

                        $selectedMonth

                    );

            } catch (\Throwable $e) {

                $selectedMonthDate = null;

            }

        }

        $selectedMonthName =

            $selectedMonthDate?->format('F');

        $selectedMonthLabel =

            $selectedMonthDate

                ? $selectedMonthDate->format('F Y')

                : 'No month selected';

        /*

|--------------------------------------------------------------------------

| INCENTIVE PERFORMANCE

|--------------------------------------------------------------------------

|

| Monthly view:

|     Calculate one month's team slab and counsellor payout.

|

| Overall academic-year view:

|     Calculate each month independently and SUM the monthly

|     counsellor payouts.

|

| A single academic-year slab is never applied to the full year.

|

*/

$teamIncentivePerformance = collect();

$counsellorIncentives = collect();

/*

|--------------------------------------------------------------------------

| RELEVANT MONTHS

|--------------------------------------------------------------------------

*/

$incentiveMonths = collect();

if ($academicYearRecord) {

    if (

        $selectedMonth

        && $selectedMonth !== 'overall'

        && $selectedMonthDate

    ) {

        $incentiveMonths->push(

            $selectedMonthDate->copy()->startOfMonth()

        );

    } else {

        $academicYearStart =

            Carbon::parse(

                $academicYearRecord->start_date

            )->startOfMonth();

        for (

            $monthIndex = 0;

            $monthIndex < 12;

            $monthIndex++

        ) {

            $incentiveMonths->push(

                $academicYearStart

                    ->copy()

                    ->addMonths($monthIndex)

            );

        }

    }

}

/*

|--------------------------------------------------------------------------

| OFFICIAL TARGETS FOR ALL RELEVANT MONTHS

|--------------------------------------------------------------------------

*/

$allIncentiveTargets =

    PerformanceTarget::query()

        ->where(

            'academic_year_id',

            $academicYearRecord?->id

        )

        ->where(

            'target_scope',

            'monthly_counsellor'

        )

        ->when(

            $accessibleTeamIds !== [],

            function ($query) use (

                $accessibleTeamIds

            ) {

                $query->whereIn(

                    'team_id',

                    $accessibleTeamIds

                );

            },

            function ($query) {

                $query->whereRaw(

                    '1 = 0'

                );

            }

        )

        ->when(

            $selectedTeam,

            function ($query) use (

                $selectedTeam

            ) {

                $query->where(

                    'team_id',

                    $selectedTeam

                );

            }

        )

        ->get();

/*
|--------------------------------------------------------------------------
| INCENTIVE-ELIGIBLE APPLICATION COUNTS
|--------------------------------------------------------------------------
|
| Both team qualification and individual payouts use incentive_application_count.
| Regular application_count and imported performance actuals are not used here.
|
*/

/*

|--------------------------------------------------------------------------

| COUNSELLOR INCENTIVE-ELIGIBLE APPLICATION COUNTS

|--------------------------------------------------------------------------

|

| Individual payouts and team slab qualification both use the separate MIS

| field incentive_application_count in daily_application_counts.

|

*/



$allIncentiveApplicationCounts = collect();



if ($academicYearRecord && $accessibleTeamIds !== []) {



    $incentiveApplicationCountsQuery = DailyApplicationCount::query()

        ->whereDate('application_date', '>=', $academicYearRecord->start_date)

        ->whereDate('application_date', '<=', $academicYearRecord->end_date)

        ->whereIn('team_id', $accessibleTeamIds);



    if ($selectedTeam) {

        $incentiveApplicationCountsQuery->where('team_id', $selectedTeam);

    }



    if ($selectedCounsellorId) {

        $incentiveApplicationCountsQuery->where('counsellor_id', $selectedCounsellorId);

    }



    $allIncentiveApplicationCounts = $incentiveApplicationCountsQuery

        ->select('counsellor_id')

        ->selectRaw("DATE_FORMAT(application_date, '%Y-%m') as month")

        ->selectRaw('SUM(incentive_application_count) as applications')

        ->groupBy('counsellor_id', 'month')

        ->get()

        ->keyBy(function ($record) {

            return (int) $record->counsellor_id . '|' . $record->month;

        });

}



// Team achievement for incentive qualification comes from the sum of
// incentive-eligible applications entered by MIS, rather than the imported monthly performance snapshot.
// Do not apply the counsellor filter here: team qualification must always
// include every counsellor's incentive entries for the selected team/month.
$allTeamIncentiveApplicationCounts = collect();

if ($academicYearRecord && $accessibleTeamIds !== []) {

    $teamIncentiveCountsQuery = DailyApplicationCount::query()
        ->whereDate('application_date', '>=', $academicYearRecord->start_date)
        ->whereDate('application_date', '<=', $academicYearRecord->end_date)
        ->whereIn('team_id', $accessibleTeamIds)
        ->where('incentive_application_count', '>', 0);

    if ($selectedTeam) {
        $teamIncentiveCountsQuery->where('team_id', $selectedTeam);
    }

    $allTeamIncentiveApplicationCounts = $teamIncentiveCountsQuery
        ->select('team_id')
        ->selectRaw("DATE_FORMAT(application_date, '%Y-%m') as month")
        ->selectRaw('SUM(incentive_application_count) as applications')
        ->groupBy('team_id', 'month')
        ->get()
        ->keyBy(function ($record) {
            return (int) $record->team_id . '|' . $record->month;
        });
}


/*

|--------------------------------------------------------------------------

| TEAM MONTHLY CALCULATION

|--------------------------------------------------------------------------

*/

$teamMonthlyResults = collect();

foreach (

    $incentiveMonths as $incentiveMonth

) {

    $monthKey =

        $incentiveMonth->format('Y-m');

    $monthTargets =

        $allIncentiveTargets

            ->filter(

                function ($target) use (

                    $monthKey

                ) {

                    return Carbon::parse(

                        $target->target_month

                    )->format('Y-m') === $monthKey;

                }

            );

    $monthTeamIncentiveCounts = $allTeamIncentiveApplicationCounts
        ->filter(function ($record) use ($monthKey) {
            return $record->month === $monthKey;
        });

    $teamsForMonth =
        $teams->filter(
            function ($team) use (
                $monthTargets,
                $monthTeamIncentiveCounts
            ) {
                return $monthTargets->contains('team_id', $team->id)
                    || $monthTeamIncentiveCounts->contains(
                        function ($record) use ($team) {
                            return (int) $record->team_id === (int) $team->id;
                        }
                    );
            }
        );

    foreach (

        $teamsForMonth as $team

    ) {

        $target =

            (float) $monthTargets

                ->where(

                    'team_id',

                    $team->id

                )

                ->sum('target');

        $teamIncentiveCountKey = (int) $team->id . '|' . $monthKey;
        $teamIncentiveCountRecord = $allTeamIncentiveApplicationCounts->get(
            $teamIncentiveCountKey
        );
        $achieved = (float) ($teamIncentiveCountRecord->applications ?? 0);

        $achievementPercentage =

            $target > 0

                ? round(

                    (

                        $achieved

                        / $target

                    ) * 100,

                    2

                )

                : 0;

        $premiumTarget =

            round(

                $target * 1.10,

                2

            );

        if ($target <= 0) {

            $slab = 'none';

        } elseif (

            $achieved >= $premiumTarget

        ) {

            $slab = 'slab_2';

        } elseif (

            $achieved >= $target

        ) {

            $slab = 'slab_1';

        } else {

            $slab = 'none';

        }

        $teamMonthlyResults->push([

            'month' =>

                $monthKey,

            'team_id' =>

                (int) $team->id,

            'team' =>

                $team->name,

            'target' =>

                $target,

            'premium_target' =>

                $premiumTarget,

            'achieved' =>

                $achieved,

            'percentage' =>

                $achievementPercentage,

            'slab' =>

                $slab,

        ]);

    }

}

/*

|--------------------------------------------------------------------------

| TEAM DISPLAY

|--------------------------------------------------------------------------

|

| Monthly:

|     Show the selected month's team result.

|

| Overall:

|     Show consolidated target / achievement.

|     Slab is only informational because actual payout was

|     calculated month-by-month below.

|

*/

if (

    $selectedMonth

    && $selectedMonth !== 'overall'

) {

    $teamIncentivePerformance =

        $teamMonthlyResults

            ->filter(

                function ($row) use (

                    $selectedMonth

                ) {

                    return $row['month'] ===

                        $selectedMonth;

                }

            )

            ->map(

                function ($row) {

                    return [

                        'team_id' =>

                            $row['team_id'],

                        'team' =>

                            $row['team'],

                        'target' =>

                            $row['target'],

                        'premium_target' =>

                            $row['premium_target'],

                        'achieved' =>

                            $row['achieved'],

                        'percentage' =>

                            $row['percentage'],

                        'slab' =>

                            $row['slab'],

                        'counsellors' =>

                            0,

                    ];

                }

            )

            ->values();

} else {

    $teamIncentivePerformance =

        $teamMonthlyResults

            ->groupBy('team_id')

            ->map(

                function ($rows) {

                    $target =

                        (float) $rows->sum(

                            'target'

                        );

                    $achieved =

                        (float) $rows->sum(

                            'achieved'

                        );

                    $percentage =

                        $target > 0

                            ? round(

                                (

                                    $achieved

                                    / $target

                                ) * 100,

                                2

                            )

                            : 0;

                    return [

                        'team_id' =>

                            $rows->first()[

                                'team_id'

                            ],

                        'team' =>

                            $rows->first()[

                                'team'

                            ],

                        'target' =>

                            $target,

                        'premium_target' =>

                            round(

                                $target * 1.10,

                                2

                            ),

                        'achieved' =>

                            $achieved,

                        'percentage' =>

                            $percentage,

                        /*

                        |--------------------------------------------------------------------------

                        | Overall display only.

                        | Payout itself is calculated month-by-month.

                        |--------------------------------------------------------------------------

                        */

                        'slab' =>

    $rows->contains(

        'slab',

        'slab_2'

    )

        ? 'slab_2'

        : (

            $rows->contains(

                'slab',

                'slab_1'

            )

                ? 'slab_1'

                : 'none'

        ),

                        'counsellors' =>

                            0,

                    ];

                }

            )

            ->values();

}

/*

|--------------------------------------------------------------------------

| COUNSELLOR INCENTIVES

|--------------------------------------------------------------------------

|

| Current roster only.

|

| Monthly:

|     Use the selected month's team slab.

|

| Overall:

|     Calculate every academic-year month independently and

|     sum the counsellor's monthly incentive.

|

*/

$counsellorIncentives =

    $counsellors

        ->map(

            function ($counsellor) use (

                $teamMonthlyResults,

                $allIncentiveApplicationCounts,

                $incentiveRates,

                $selectedMonth,

                $incentiveMonths

            ) {

                $teamName =

                    $counsellor->team?->name

                    ?? 'Unknown';

                $totalApplications = 0;

                $totalIncentive = 0;

                $hasTeamTarget = false;

                $monthlyRows = collect();

                foreach (

                    $incentiveMonths as $incentiveMonth

                ) {

                    $monthKey =

                        $incentiveMonth->format(

                            'Y-m'

                        );

                    $incentiveCountKey =

                        (int) $counsellor->id . '|' . $monthKey;

                    $incentiveCountRecord =

                        $allIncentiveApplicationCounts->get(

                            $incentiveCountKey

                        );

                    $applications =

                        (float) ($incentiveCountRecord->applications ?? 0);



                    // Always show the incentive application count, even when

                    // team qualification data for this month is not uploaded.

                    $totalApplications += $applications;



                    $teamMonth =

                        $teamMonthlyResults

                            ->first(

                                function ($row) use (

                                    $teamName,

                                    $monthKey

                                ) {

                                    return

                                        $row['team']

                                            === $teamName

                                        &&

                                        $row['month']

                                            === $monthKey;

                                }

                            );

                    if (!$teamMonth) {

                        $monthlyRows->push([

                            'month' => $monthKey,

                            'applications' => $applications,

                            'team_percentage' => 0,

                            'team_slab' => 'none',

                            'rate' => 0,

                            'incentive' => 0,

                        ]);



                        continue;

                    }



                    if ((float) ($teamMonth['target'] ?? 0) > 0) {

                        $hasTeamTarget = true;

                    }



                    $teamSlab =

                        $teamMonth['slab'];

                    $teamPercentage =

                        (float) $teamMonth[

                            'percentage'

                        ];

                    $rate = 0;

                    if (

                        isset(

                            $incentiveRates[

                                $teamName

                            ]

                        )

                    ) {

                        $rate =

                            match (

                                $teamSlab

                            ) {

                                'slab_2' =>

                                    $incentiveRates[

                                        $teamName

                                    ]['slab_2'],

                                'slab_1' =>

                                    $incentiveRates[

                                        $teamName

                                    ]['slab_1'],

                                default =>

                                    0,

                            };

                    }

                    $monthlyIncentive =

                        round(

                            $applications * $rate,

                            2

                        );

                    $totalIncentive +=

                        $monthlyIncentive;

                    $monthlyRows->push([

                        'month' =>

                            $monthKey,

                        'applications' =>

                            $applications,

                        'team_percentage' =>

                            $teamPercentage,

                        'team_slab' =>

                            $teamSlab,

                        'rate' =>

                            $rate,

                        'incentive' =>

                            $monthlyIncentive,

                    ]);

                }

                /*

|--------------------------------------------------------------------------

| DISPLAY VALUES

|--------------------------------------------------------------------------

|

| Monthly view:

|     Show the selected month's team percentage and slab.

|

| Overall view:

|     Do not display a single monthly percentage/slab as though it

|     represents the entire academic year.

|

*/

if (

    $selectedMonth

    && $selectedMonth !== 'overall'

) {

    $displayRow =

        $monthlyRows

            ->firstWhere(

                'month',

                $selectedMonth

            );

    $teamPercentage =

        (float) (

            $displayRow[

                'team_percentage'

            ] ?? 0

        );

    $teamSlab =

        $displayRow[

            'team_slab'

        ] ?? 'none';

} else {

    $displayRow = null;

    $teamPercentage = null;

    $teamSlab = 'overall';

}

                /*

                |--------------------------------------------------------------------------

                | Overall status

                |--------------------------------------------------------------------------

                */

                if ($totalIncentive > 0) {

                    $status = 'Eligible';

                } elseif ($hasTeamTarget) {

                    $status = 'Not Eligible';

                } else {

                    $status = 'No Target';

                }

                /*

                |--------------------------------------------------------------------------

                | Rate display

                |--------------------------------------------------------------------------

                */

                $displayRate =

                    $selectedMonth === 'overall'

                        ? null

                        : (float) (

                            $displayRow['rate']

                            ?? 0

                        );

                return [

                    'counsellor_id' =>

                        $counsellor->id,

                    'counsellor' =>

                        $counsellor->name,

                    'team' =>

                        $teamName,

                    'applications' =>

                        $selectedMonth === 'overall'

                            ? $totalApplications

                            : (float) (

                                $displayRow[

                                    'applications'

                                ] ?? 0

                            ),

                    'team_percentage' =>

                        $teamPercentage,

                    'team_slab' =>

                        $teamSlab,

                    'status' =>

                        $status,

                    'rate' =>

                        $displayRate,

                    'incentive' =>

                        $totalIncentive,

                ];

            }

        )

        ->sortByDesc(

            'incentive'

        )

        ->values();

        /*

        |--------------------------------------------------------------------------

        | INCENTIVE SUMMARY

        |--------------------------------------------------------------------------

        */

        $teamsConfigured =

            $teamIncentivePerformance->count();

        $teamsTargetMet =

            $teamIncentivePerformance

                ->filter(

                    function ($team) {

                        return $team['slab']

                            !== 'none';

                    }

                )

                ->count();

        $teamsPremium =

            $teamIncentivePerformance

                ->filter(

                    function ($team) {

                        return $team['slab']

                            === 'slab_2';

                    }

                )

                ->count();

        $counsellorsEligible =

            $counsellorIncentives

                ->filter(

                    function ($row) {

                        return $row['incentive'] > 0;

                    }

                )

                ->count();

        $totalIncentive =

            $counsellorIncentives

                ->sum('incentive');

        /*

        |--------------------------------------------------------------------------

        | CURRENT ROSTER COUNT

        |--------------------------------------------------------------------------

        */

        $currentCounsellorCount =

            $counsellors->count();

        /*

        |--------------------------------------------------------------------------

        | RETURN VIEW

        |--------------------------------------------------------------------------

        */

        return view(

            'performance',

            compact(

                'academicYears',

                'teams',

                'counsellors',

                'selectedAcademicYear',

                'selectedMonth',

                'selectedTeam',

                'selectedCounsellor',

                'academicYearRecord',

                'availableMonths',

                'selectedMonthDate',

                'selectedMonthName',

                'selectedMonthLabel',

                'currentCounsellorCount',

                'incentiveRates',

                'teamIncentivePerformance',

                'counsellorIncentives',

                'teamsConfigured',

                'teamsTargetMet',

                'teamsPremium',

                'counsellorsEligible',

                'totalIncentive'

            )

        );

    }

}