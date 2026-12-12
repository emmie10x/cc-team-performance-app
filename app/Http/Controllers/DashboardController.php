<?php

namespace App\Http\Controllers;

use App\Models\AcademicYear;
use App\Models\Counsellor;
use App\Models\DailyApplicationCount;
use App\Models\UnassignedDailyApplicationCount;
use App\Models\PerformanceRecord;
use App\Models\PerformanceTarget;
use App\Models\Team;
use App\Models\UploadBatch;
use App\Models\CounsellorUnassignedBalance;
use App\Services\TlPortfolioService;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        /*
        |--------------------------------------------------------------------------
        | CURRENT USER / TEAM SCOPE
        |--------------------------------------------------------------------------
        */

        $user = $request->user();

        $accessibleTeamIds = $user
            ? $user->accessibleTeamIds()
            : [];

        /*
        |--------------------------------------------------------------------------
        | SELECTED FILTERS
        |--------------------------------------------------------------------------
        */

        $selectedAcademicYear =
            $request->input('academic_year');

        $selectedMonth =
            $request->input('month');

        $selectedTeam =
            $request->input('team');

        $selectedCounsellor =
    $request->input('counsellor');

$selectedFromDate =
    $request->input('from_date');

$selectedToDate =
    $request->input('to_date');

$isCustomDateRange =
    $selectedMonth === 'custom';

$customFromDate = null;
$customToDate = null;

$today = now()->startOfDay();
        /*
        |--------------------------------------------------------------------------
        | VALIDATE SELECTED TEAM AGAINST USER SCOPE
        |--------------------------------------------------------------------------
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
        | SELECTED ACADEMIC YEAR
        |--------------------------------------------------------------------------
        |
        | If nothing is selected, default to the latest academic year.
        | The academicYears query above is already ordered by start_date DESC,
        | so the first record is the latest configured academic year.
        |
        */

        $academicYearRecord = null;

        if ($selectedAcademicYear) {

            $academicYearRecord =
                $academicYears->firstWhere(
                    'id',
                    (int) $selectedAcademicYear
                );
        }

        if (!$academicYearRecord) {

            $academicYearRecord =
                $academicYears->first();

            $selectedAcademicYear =
                $academicYearRecord?->id;
        }

        $todayEnd =
            $today->copy()->endOfDay();

        /*
        |--------------------------------------------------------------------------
        | CUSTOM DATE RANGE
        |--------------------------------------------------------------------------
        |
        | Custom dates are always kept inside the selected academic year and
        | never allowed beyond today. Invalid ranges fall back to Overall.
        |
        */

        if ($isCustomDateRange) {

            try {

                $customFromDate =
                    Carbon::createFromFormat(
                        'Y-m-d',
                        (string) $selectedFromDate
                    )->startOfDay();

                $customToDate =
                    Carbon::createFromFormat(
                        'Y-m-d',
                        (string) $selectedToDate
                    )->endOfDay();

            } catch (\Throwable $e) {

                $customFromDate = null;
                $customToDate = null;
                $isCustomDateRange = false;
                $selectedMonth = 'overall';
            }

            if (
                $isCustomDateRange
                &&
                $academicYearRecord
                &&
                $customFromDate
                &&
                $customToDate
            ) {

                $academicYearStart =
                    Carbon::parse(
                        $academicYearRecord->start_date
                    )->startOfDay();

                $academicYearEnd =
                    Carbon::parse(
                        $academicYearRecord->end_date
                    )->endOfDay();

                $allowedEnd =
                    $academicYearEnd->lte($todayEnd)
                        ? $academicYearEnd->copy()
                        : $todayEnd->copy();

                if ($customFromDate->lt($academicYearStart)) {
                    $customFromDate =
                        $academicYearStart->copy();
                }

                if ($customToDate->gt($allowedEnd)) {
                    $customToDate =
                        $allowedEnd->copy();
                }

                if ($customFromDate->gt($customToDate)) {
                    $customFromDate = null;
                    $customToDate = null;
                    $isCustomDateRange = false;
                    $selectedMonth = 'overall';
                } else {
                    // Keep the date inputs aligned with the effective range after
                    // the selected academic-year and current-date limits are applied.
                    $selectedFromDate = $customFromDate->toDateString();
                    $selectedToDate = $customToDate->toDateString();
                }
            }
        }

        /*
        |--------------------------------------------------------------------------
        | ACTIVE CC TEAMS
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
        | CURRENT ROSTER
        |--------------------------------------------------------------------------
        |
        | Latest completed monthly upload represents the current roster.
        |
        */

        $latestRosterUpload = UploadBatch::query()
            ->where(
                'status',
                'completed'
            )
            ->where(
                'upload_frequency',
                'monthly'
            )
            ->orderByDesc('reporting_date')
            ->orderByDesc('uploaded_at')
            ->orderByDesc('id')
            ->first();

        $currentRosterIds = collect();

        if (
            $latestRosterUpload
            && $accessibleTeamIds !== []
        ) {

            $currentRosterIds =
                PerformanceRecord::query()
                    ->where(
                        'upload_batch_id',
                        $latestRosterUpload->id
                    )
                    ->whereIn(
                        'team_id',
                        $accessibleTeamIds
                    )
                    ->whereNotNull(
                        'counsellor_id'
                    )
                    ->whereHas(
                        'counsellor',
                        function ($query) {

                            $query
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
                        }
                    )
                    ->pluck(
                        'counsellor_id'
                    )
                    ->unique()
                    ->values();
        }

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

        if ($accessibleTeamIds !== []) {

            $counsellorsQuery->whereIn(
                'team_id',
                $accessibleTeamIds
            );

        } else {

            $counsellorsQuery->whereRaw('1 = 0');
        }

   

        $counsellors = $counsellorsQuery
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
            ->orderBy('name')
            ->get();

        /*
        |--------------------------------------------------------------------------
        | ALL ACCESSIBLE COUNSELLORS FOR THE FILTER UI
        |--------------------------------------------------------------------------
        |
        | Keep the performance collection filtered by the selected team, but
        | expose the full accessible counsellor roster to the Blade so the
        | Team -> Counsellor dropdown can switch teams instantly in-browser.
        |
        */

        $allCounsellors = Counsellor::query()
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
            )
            ->whereIn(
                'team_id',
                $accessibleTeamIds
            )
            ->orderBy('name')
            ->get();

        /*
        |--------------------------------------------------------------------------
        | VALIDATE COUNSELLOR FILTER
        |--------------------------------------------------------------------------
        */

        if (
            $selectedCounsellor
            &&
            !$counsellors->contains(
                'id',
                (int) $selectedCounsellor
            )
        ) {

            $selectedCounsellor = null;
        }

        /*
        |--------------------------------------------------------------------------
        | AVAILABLE MONTHS
        |--------------------------------------------------------------------------
        |
        | IMPORTANT:
        |
        | Months now come from BOTH:
        |
        | 1. uploaded performance data
        | 2. management monthly targets
        |
        | This allows a manager to assign a future target before MIS
        | uploads actual performance.
        |
        */

        $availableMonthKeys = collect();

        if ($academicYearRecord) {

            /*
            | Performance months
            */

            if ($accessibleTeamIds !== []) {

                $performanceMonthKeys =
                    PerformanceRecord::query()
                        ->whereIn(
                            'team_id',
                            $accessibleTeamIds
                        )
                        ->whereDate(
                            'reporting_date',
                            '>=',
                            $academicYearRecord->start_date
                        )
                        ->whereDate(
                            'reporting_date',
                            '<=',
                            $academicYearRecord->end_date
                        )
                        ->selectRaw(
                            "DATE_FORMAT(reporting_date, '%Y-%m') as month"
                        )
                        ->distinct()
                        ->pluck('month');

                $availableMonthKeys =
                    $availableMonthKeys->merge(
                        $performanceMonthKeys
                    );
            }
            
                            $dailyApplicationMonthKeys =
                    DailyApplicationCount::query()
                        ->whereIn(
                            'team_id',
                            $accessibleTeamIds
                        )
                        ->whereDate(
                            'application_date',
                            '>=',
                            $academicYearRecord->start_date
                        )
                        ->whereDate(
                            'application_date',
                            '<=',
                            $academicYearRecord->end_date
                        )
                        ->selectRaw(
                            "DATE_FORMAT(application_date, '%Y-%m') as month"
                        )
                        ->distinct()
                        ->pluck('month');

                $availableMonthKeys =
                    $availableMonthKeys->merge(
                        $dailyApplicationMonthKeys
                    );

            /*
            | Management target months
            */

            if ($accessibleTeamIds !== []) {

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
            | When a team/counsellor filter is applied, make sure months
            | relevant to that exact selection are also available.
            */

            if ($selectedTeam) {

                $teamPerformanceMonths =
                    PerformanceRecord::query()
                        ->where(
                            'team_id',
                            $selectedTeam
                        )
                        ->whereDate(
                            'reporting_date',
                            '>=',
                            $academicYearRecord->start_date
                        )
                        ->whereDate(
                            'reporting_date',
                            '<=',
                            $academicYearRecord->end_date
                        )
                        ->selectRaw(
                            "DATE_FORMAT(reporting_date, '%Y-%m') as month"
                        )
                        ->distinct()
                        ->pluck('month');

                $availableMonthKeys =
                    $availableMonthKeys->merge(
                        $teamPerformanceMonths
                    );

                $teamTargetMonths =
                    PerformanceTarget::query()
                        ->where(
                            'academic_year_id',
                            $academicYearRecord->id
                        )
                        ->where(
                            'target_scope',
                            'monthly_counsellor'
                        )
                        ->where(
                            'team_id',
                            $selectedTeam
                        )
                        ->selectRaw(
                            "DATE_FORMAT(target_month, '%Y-%m') as month"
                        )
                        ->distinct()
                        ->pluck('month');

                $availableMonthKeys =
                    $availableMonthKeys->merge(
                        $teamTargetMonths
                    );
            }

            if ($selectedCounsellor) {

                $counsellorPerformanceMonths =
                    PerformanceRecord::query()
                        ->where(
                            'counsellor_id',
                            $selectedCounsellor
                        )
                        ->where(
                            'academic_year_id',
                            $academicYearRecord->id
                        )
                        ->selectRaw(
                            "DATE_FORMAT(reporting_date, '%Y-%m') as month"
                        )
                        ->distinct()
                        ->pluck('month');

                $availableMonthKeys =
                    $availableMonthKeys->merge(
                        $counsellorPerformanceMonths
                    );

                $counsellorTargetMonths =
                    PerformanceTarget::query()
                        ->where(
                            'academic_year_id',
                            $academicYearRecord->id
                        )
                        ->where(
                            'target_scope',
                            'monthly_counsellor'
                        )
                        ->where(
                            'counsellor_id',
                            $selectedCounsellor
                        )
                        ->selectRaw(
                            "DATE_FORMAT(target_month, '%Y-%m') as month"
                        )
                        ->distinct()
                        ->pluck('month');

                $availableMonthKeys =
                    $availableMonthKeys->merge(
                        $counsellorTargetMonths
                    );
            }

            $availableMonths =
                $availableMonthKeys
                    ->unique()
                    ->sortDesc()
                    ->values();

        } else {

            $availableMonths =
                collect();
        }

        /*
        |--------------------------------------------------------------------------
        | VALIDATE SELECTED MONTH
        |--------------------------------------------------------------------------
        |
        | "overall" remains the academic-year view.
        |
        */

        /*
        |--------------------------------------------------------------------------
        | DEFAULT MONTH
        |--------------------------------------------------------------------------
        |
        | Do not default to the latest configured target month.
        |
        | When future monthly targets have already been assigned, the latest
        | available month can be several months ahead of the current date
        | (for example September 2027 while today is October 2026).
        |
        | When no explicit month is selected, use the current calendar month
        | when it falls inside the selected academic year. This keeps the
        | dashboard aligned with the current operating period.
        |
        | "overall" remains the academic-year view when explicitly selected.
        |
        */

        if (
            $selectedMonth === null
            || $selectedMonth === ''
        ) {

            $currentMonthKey =
                $today->format('Y-m');

            $academicYearContainsToday =
                $academicYearRecord
                &&
                $today->copy()
                    ->startOfMonth()
                    ->betweenIncluded(
                        $academicYearRecord->start_date->copy()->startOfMonth(),
                        $academicYearRecord->end_date->copy()->startOfMonth()
                    );

            if ($academicYearContainsToday) {

                $selectedMonth =
                    $currentMonthKey;

            } elseif (
                $availableMonths->isNotEmpty()
            ) {

                $selectedMonth =
                    'overall';

            } else {

                $selectedMonth =
                    'overall';
            }

        } elseif (
            $selectedMonth === 'custom'
            &&
            $isCustomDateRange
        ) {

            // Keep explicit custom date-range view.

        } elseif (
            $selectedMonth === 'overall'
        ) {

            // Keep explicit academic-year view.

        } elseif (
            $availableMonths->contains(
                $selectedMonth
            )
        ) {

            // Keep explicit month selection.

        } else {

            $selectedMonth =
                'overall';
        }

        /*
        |--------------------------------------------------------------------------
        | PERFORMANCE RECORDS
        |--------------------------------------------------------------------------
        |
        | Actual application achievement is sourced from
        | daily_application_counts. The PerformanceRecord model remains
        | available for roster/history operations elsewhere in the controller.
        |
        */
/*
|--------------------------------------------------------------------------
| ACTUAL APPLICATION RECORDS
|--------------------------------------------------------------------------
|
| Actual application achievement comes from
| daily_application_counts, which is the same source used by MIS.
|
*/

$recordsQuery = DailyApplicationCount::query()
    ->with([
        'team',
        'counsellor',
    ]);

/*
|--------------------------------------------------------------------------
| TEAM AUTHORIZATION
|--------------------------------------------------------------------------
*/

if ($accessibleTeamIds !== []) {

    $recordsQuery->whereIn(
        'team_id',
        $accessibleTeamIds
    );

} else {

    $recordsQuery->whereRaw('1 = 0');
}

/*
|--------------------------------------------------------------------------
| ACADEMIC YEAR
|--------------------------------------------------------------------------
*/

if (
    $selectedAcademicYear
    && $academicYearRecord
) {

    $recordsQuery
        ->whereDate(
            'application_date',
            '>=',
            $academicYearRecord->start_date
        )
        ->whereDate(
            'application_date',
            '<=',
            $academicYearRecord->end_date
        );
}

/*
|--------------------------------------------------------------------------
| MONTH
|--------------------------------------------------------------------------
*/

if (
    $isCustomDateRange
    &&
    $customFromDate
    &&
    $customToDate
) {

    $recordsQuery->whereBetween(
        'application_date',
        [
            $customFromDate->toDateString(),
            $customToDate->toDateString(),
        ]
    );

} elseif (
    $selectedMonth
    &&
    $selectedMonth !== 'overall'
) {

    try {

        $applicationMonth =
            Carbon::createFromFormat(
                'Y-m',
                $selectedMonth
            );

        $recordsQuery
            ->whereDate(
                'application_date',
                '>=',
                $applicationMonth
                    ->copy()
                    ->startOfMonth()
                    ->toDateString()
            )
            ->whereDate(
                'application_date',
                '<=',
                $applicationMonth
                    ->copy()
                    ->endOfMonth()
                    ->toDateString()
            );

    } catch (\Throwable $e) {

        $recordsQuery->whereRaw('1 = 0');
    }
}

/*
|--------------------------------------------------------------------------
| TEAM
|--------------------------------------------------------------------------
*/

if ($selectedTeam) {

    $recordsQuery->where(
        'team_id',
        $selectedTeam
    );
}

/*
|--------------------------------------------------------------------------
| COUNSELLOR
|--------------------------------------------------------------------------
*/

if ($selectedCounsellor) {

    $recordsQuery->where(
        'counsellor_id',
        $selectedCounsellor
    );
}

/*
|--------------------------------------------------------------------------
| ACTUAL RECORDS
|--------------------------------------------------------------------------
|
| Keep the existing dashboard record shape:
| one monthly row per counsellor/team.
|
*/

$records =
    $recordsQuery
        ->select([
            'counsellor_id',
            'team_id',
        ])
        ->selectRaw(
            "DATE_FORMAT(application_date, '%Y-%m-01') as reporting_date"
        )
        ->selectRaw(
            'SUM(application_count) as achieved'
        )
        ->groupBy(
            'counsellor_id',
            'team_id',
            'reporting_date'
        )
        ->get();

        /*
        |--------------------------------------------------------------------------
        | COUNSELLOR TARGETS FOR INDIVIDUAL PERFORMANCE
        |--------------------------------------------------------------------------
        |
        | Counsellor-level sections always use monthly_counsellor targets.
        | On the annual view, the counsellor target is the sum of their monthly
        | targets across the selected academic year.
        |
        */

        $counsellorTargetQuery =
            PerformanceTarget::query()
                ->where(
                    'target_scope',
                    'monthly_counsellor'
                )
                ->when(
                    $selectedAcademicYear,
                    function ($query) use (
                        $selectedAcademicYear
                    ) {

                        $query->where(
                            'academic_year_id',
                            $selectedAcademicYear
                        );
                    }
                );

        if ($accessibleTeamIds !== []) {

            $counsellorTargetQuery->whereIn(
                'team_id',
                $accessibleTeamIds
            );

        } else {

            $counsellorTargetQuery->whereRaw(
                '1 = 0'
            );
        }

        if (
            $isCustomDateRange
            &&
            $customFromDate
            &&
            $customToDate
        ) {

            $counsellorTargetQuery->whereBetween(
                'target_month',
                [
                    $customFromDate
                        ->copy()
                        ->startOfMonth()
                        ->toDateString(),
                    $customToDate
                        ->copy()
                        ->startOfMonth()
                        ->toDateString(),
                ]
            );

        } elseif (
            $selectedMonth
            &&
            $selectedMonth !== 'overall'
        ) {

            try {

                $counsellorTargetMonth =
                    Carbon::createFromFormat(
                        'Y-m',
                        $selectedMonth
                    )->startOfMonth();

                $counsellorTargetQuery->whereDate(
                    'target_month',
                    $counsellorTargetMonth
                );

            } catch (\Throwable $e) {

                $counsellorTargetQuery->whereRaw(
                    '1 = 0'
                );
            }
        }

        if ($selectedTeam) {

            $counsellorTargetQuery->where(
                'team_id',
                $selectedTeam
            );
        }

        if ($selectedCounsellor) {

            $counsellorTargetQuery->where(
                'counsellor_id',
                $selectedCounsellor
            );
        }

        $counsellorTargets =
            $counsellorTargetQuery->get();

        /*
        |--------------------------------------------------------------------------
        | UNASSIGNED BALANCE TRANSFER ADJUSTMENTS
        |--------------------------------------------------------------------------
        |
        | Original target and daily application records remain unchanged.
        | For operational reporting:
        |
        | - Deduct the full released amount from the source counsellor/team.
        | - Credit only allocations actually assigned to a recipient.
        | - Keep target and achievement pools separate.
        |
        | Allocations are stored at month level. For custom date ranges,
        | only fully covered calendar months are adjusted because an
        | allocation cannot be assigned accurately to an individual day.
        |
        */

        $accessibleTeamLookup = collect($accessibleTeamIds)
            ->map(function ($teamId) {
                return (int) $teamId;
            })
            ->flip();

        $teamIsInDashboardScope = function ($teamId) use (
            $accessibleTeamLookup,
            $selectedTeam
        ): bool {
            $teamId = (int) $teamId;

            return $teamId > 0
                && $accessibleTeamLookup->has($teamId)
                && (
                    !$selectedTeam
                    || $teamId === (int) $selectedTeam
                );
        };

        $buildAllocationAdjustmentMaps = function (
            $balances,
            Carbon $periodStart,
            Carbon $periodEnd,
            bool $respectCustomDateRange = false
        ) use (
            $teamIsInDashboardScope,
            $selectedCounsellor,
            $isCustomDateRange,
            $customFromDate,
            $customToDate
        ): array {
            $maps = [
                'released_target_counsellor' => [],
                'allocated_target_counsellor' => [],
                'released_target_team' => [],
                'allocated_target_team' => [],
                'released_target_month' => [],
                'allocated_target_month' => [],

                'released_achievement_counsellor' => [],
                'allocated_achievement_counsellor' => [],
                'released_achievement_team' => [],
                'allocated_achievement_team' => [],
                'released_achievement_month' => [],
                'allocated_achievement_month' => [],
            ];

            $addAmount = function (
                array &$map,
                $key,
                float $amount
            ): void {
                $key = (string) $key;
                $map[$key] = (float) ($map[$key] ?? 0) + $amount;
            };

            foreach ($balances as $balance) {
                $period = Carbon::parse($balance->period_month)->startOfMonth();
                $periodKey = $period->format('Y-m');

                if (
                    $period->lt($periodStart->copy()->startOfMonth())
                    || $period->gt($periodEnd->copy()->startOfMonth())
                ) {
                    continue;
                }

                if (
                    $respectCustomDateRange
                    && $isCustomDateRange
                    && $customFromDate
                    && $customToDate
                ) {
                    $calendarMonthEnd = $period->copy()->endOfMonth();

                    // Monthly transfers are not split across partial custom ranges.
                    if (
                        $customFromDate->gt($period)
                        || $customToDate->lt($calendarMonthEnd)
                    ) {
                        continue;
                    }
                }

                $sourceTeamId = (int) $balance->source_team_id;
                $sourceCounsellorId = (int) $balance->source_counsellor_id;

                $sourceIsInScope =
                    $teamIsInDashboardScope($sourceTeamId)
                    && (
                        !$selectedCounsellor
                        || $sourceCounsellorId === (int) $selectedCounsellor
                    );

                if ($sourceIsInScope) {
                    if ($balance->balance_type === CounsellorUnassignedBalance::TYPE_TARGET) {
                        $addAmount(
                            $maps['released_target_counsellor'],
                            $sourceCounsellorId,
                            (float) $balance->released_amount
                        );

                        $addAmount(
                            $maps['released_target_team'],
                            $sourceTeamId,
                            (float) $balance->released_amount
                        );

                        $addAmount(
                            $maps['released_target_month'],
                            $periodKey,
                            (float) $balance->released_amount
                        );
                    } elseif ($balance->balance_type === CounsellorUnassignedBalance::TYPE_ACHIEVEMENT) {
                        $addAmount(
                            $maps['released_achievement_counsellor'],
                            $sourceCounsellorId,
                            (float) $balance->released_amount
                        );

                        $addAmount(
                            $maps['released_achievement_team'],
                            $sourceTeamId,
                            (float) $balance->released_amount
                        );

                        $addAmount(
                            $maps['released_achievement_month'],
                            $periodKey,
                            (float) $balance->released_amount
                        );
                    }
                }

                foreach ($balance->allocations as $allocation) {
                    $destinationTeamId = (int) $allocation->destination_team_id;
                    $destinationCounsellorId = (int) $allocation->destination_counsellor_id;

                    $destinationIsInScope =
                        $teamIsInDashboardScope($destinationTeamId)
                        && (
                            !$selectedCounsellor
                            || $destinationCounsellorId === (int) $selectedCounsellor
                        );

                    if (!$destinationIsInScope) {
                        continue;
                    }

                    $amount = (float) $allocation->amount;

                    if ($balance->balance_type === CounsellorUnassignedBalance::TYPE_TARGET) {
                        $addAmount(
                            $maps['allocated_target_counsellor'],
                            $destinationCounsellorId,
                            $amount
                        );

                        $addAmount(
                            $maps['allocated_target_team'],
                            $destinationTeamId,
                            $amount
                        );

                        $addAmount(
                            $maps['allocated_target_month'],
                            $periodKey,
                            $amount
                        );
                    } elseif ($balance->balance_type === CounsellorUnassignedBalance::TYPE_ACHIEVEMENT) {
                        $addAmount(
                            $maps['allocated_achievement_counsellor'],
                            $destinationCounsellorId,
                            $amount
                        );

                        $addAmount(
                            $maps['allocated_achievement_team'],
                            $destinationTeamId,
                            $amount
                        );

                        $addAmount(
                            $maps['allocated_achievement_month'],
                            $periodKey,
                            $amount
                        );
                    }
                }
            }

            return $maps;
        };

        $yearStartMonth = $academicYearRecord
            ? Carbon::parse($academicYearRecord->start_date)->startOfMonth()
            : null;

        $yearEndMonth = $academicYearRecord
            ? Carbon::parse($academicYearRecord->end_date)->startOfMonth()
            : null;

        $selectedPeriodStart = $yearStartMonth?->copy();
        $selectedPeriodEnd = $yearEndMonth?->copy();

        if (
            $isCustomDateRange
            && $customFromDate
            && $customToDate
        ) {
            $selectedPeriodStart = $customFromDate->copy()->startOfMonth();
            $selectedPeriodEnd = $customToDate->copy()->startOfMonth();
        } elseif (
            $selectedMonth
            && $selectedMonth !== 'overall'
        ) {
            try {
                $selectedPeriodStart = Carbon::createFromFormat(
                    'Y-m',
                    $selectedMonth
                )->startOfMonth();

                $selectedPeriodEnd = $selectedPeriodStart->copy();
            } catch (\Throwable $e) {
                $selectedPeriodStart = null;
                $selectedPeriodEnd = null;
            }
        }

        $yearAllocationAdjustments = [];
        $selectedAllocationAdjustments = [];

        /*
         * Keep dashboard snapshots stable. A release or allocation is only
         * reflected once its database event existed by the selected report
         * cutoff. For an overall academic-year view, cap at the earlier of
         * today and the academic-year end. For a selected month/custom range,
         * cap at the earlier of today and that period's end.
         */
        $allocationAsOf = now()->endOfDay();

        if ($academicYearRecord) {
            $academicYearCutoff = Carbon::parse($academicYearRecord->end_date)->endOfDay();
            if ($academicYearCutoff->lt($allocationAsOf)) {
                $allocationAsOf = $academicYearCutoff;
            }
        }

        if ($isCustomDateRange && $customToDate) {
            $selectedCutoff = $customToDate->copy()->endOfDay();
            if ($selectedCutoff->lt($allocationAsOf)) {
                $allocationAsOf = $selectedCutoff;
            }
        } elseif ($selectedMonth && $selectedMonth !== 'overall') {
            try {
                $selectedCutoff = Carbon::createFromFormat('Y-m', $selectedMonth)
                    ->endOfMonth()
                    ->endOfDay();
                if ($selectedCutoff->lt($allocationAsOf)) {
                    $allocationAsOf = $selectedCutoff;
                }
            } catch (\Throwable $exception) {
                // Filter validation above normally prevents this; retain the
                // safe current/academic-year cutoff if a malformed value slips through.
            }
        }

        $allocationCutoff = $allocationAsOf->toDateTimeString();

        if (
            $academicYearRecord
            && $accessibleTeamIds !== []
            && $yearStartMonth
            && $yearEndMonth
        ) {
            $allocationBalances = CounsellorUnassignedBalance::query()
                ->with([
                    'allocations' => function ($query) use ($allocationCutoff) {
                        $query->where('created_at', '<=', $allocationCutoff);
                    },
                ])
                ->where('created_at', '<=', $allocationCutoff)
                ->where('academic_year_id', $academicYearRecord->id)
                ->whereBetween(
                    'period_month',
                    [
                        $yearStartMonth->toDateString(),
                        $yearEndMonth->toDateString(),
                    ]
                )
                ->where(function ($query) use ($accessibleTeamIds) {
                    $query
                        ->whereIn('source_team_id', $accessibleTeamIds)
                        ->orWhereHas('allocations', function ($allocationQuery) use ($accessibleTeamIds) {
                            $allocationQuery->whereIn(
                                'destination_team_id',
                                $accessibleTeamIds
                            );
                        });
                })
                ->get();

            $yearAllocationAdjustments =
                $buildAllocationAdjustmentMaps(
                    $allocationBalances,
                    $yearStartMonth,
                    $yearEndMonth,
                    false
                );

            if (
                $selectedPeriodStart
                && $selectedPeriodEnd
            ) {
                $selectedAllocationAdjustments =
                    $buildAllocationAdjustmentMaps(
                        $allocationBalances,
                        $selectedPeriodStart,
                        $selectedPeriodEnd,
                        true
                    );
            }
        }

        /*
        |--------------------------------------------------------------------------
        | SUPER ADMIN DAILY PERFORMANCE + TEAM TARGET PACE
        |--------------------------------------------------------------------------
        |
        | Daily targets are the selected month's monthly_counsellor target
        | distributed across Monday-Saturday working days (Sundays excluded).
        | Daily achievement comes only from daily_application_counts.application_count.
        | Incentive counts are deliberately excluded.
        |
        | Team pace is calculated as of the selected daily date. Month-level
        | unassigned target / achievement releases and allocations are included
        | only when their database event existed by that date.
        |
        */

        $dailyPerformance = [
            'date' => null,
            'date_min' => null,
            'date_max' => null,
            'month_label' => null,
            'daily_target' => 0,
            'daily_target_per_working_day' => 0,
            'daily_achieved' => null,
            'daily_gap' => null,
            'daily_percentage' => null,
            'daily_entries_found' => false,
            'monthly_target' => 0,
            'monthly_achieved_to_date' => 0,
            'month_working_days' => 0,
            'elapsed_working_days' => 0,
            'remaining_working_days' => 0,
            'is_working_day' => null,
            'month_not_started' => false,
        ];

        $dailyTeamPace = collect();

        if ($user && $user->isSuperAdmin() && $academicYearRecord) {
            $dailyMonthStart = null;
            $dailyMonthEnd = null;
            $dailyDate = null;
            $dailyDateMin = null;
            $dailyDateMax = null;

            // The daily panel always refers to one calendar month. On an
            // Overall Academic Year view, use the current date when it falls
            // inside the selected academic year (or the AY end for a past AY).
            if ($isCustomDateRange && $customFromDate && $customToDate) {
                $dailyMonthStart = $customToDate->copy()->startOfMonth();
                $dailyMonthEnd = $dailyMonthStart->copy()->endOfMonth();
                $dailyDateMin = $customFromDate->copy()->startOfDay();
                if ($dailyDateMin->lt($dailyMonthStart)) {
                    $dailyDateMin = $dailyMonthStart->copy();
                }
                $dailyDateMax = $customToDate->copy()->startOfDay();
            } elseif ($selectedMonth && $selectedMonth !== 'overall' && $selectedMonth !== 'custom') {
                try {
                    $dailyMonthStart = Carbon::createFromFormat('Y-m', (string) $selectedMonth)->startOfMonth();
                    $dailyMonthEnd = $dailyMonthStart->copy()->endOfMonth();
                    $dailyDateMin = $dailyMonthStart->copy();
                    $dailyDateMax = $dailyMonthEnd->copy();
                } catch (\Throwable $e) {
                    $dailyMonthStart = null;
                    $dailyMonthEnd = null;
                }
            } else {
                $academicYearStartForDaily = Carbon::parse($academicYearRecord->start_date)->startOfDay();
                $academicYearEndForDaily = Carbon::parse($academicYearRecord->end_date)->endOfDay();
                $todayForDaily = now()->startOfDay();

                if ($todayForDaily->lt($academicYearStartForDaily)) {
                    // Future academic year: show the first month's planned pace.
                    $dailyMonthStart = $academicYearStartForDaily->copy()->startOfMonth();
                    $dailyMonthEnd = $dailyMonthStart->copy()->endOfMonth();
                } else {
                    $dailyReferenceDate = $todayForDaily->gt($academicYearEndForDaily)
                        ? $academicYearEndForDaily->copy()->startOfDay()
                        : $todayForDaily->copy();
                    $dailyMonthStart = $dailyReferenceDate->copy()->startOfMonth();
                    $dailyMonthEnd = $dailyMonthStart->copy()->endOfMonth();
                    $dailyDate = $dailyReferenceDate->copy();
                    $dailyDateMin = $dailyMonthStart->copy();
                    $dailyDateMax = $dailyMonthEnd->copy();
                }
            }

            if ($dailyMonthStart && $dailyMonthEnd) {
                $todayForDaily = now()->startOfDay();
                if ($dailyDateMax && $dailyDateMax->gt($todayForDaily)) {
                    $dailyDateMax = $todayForDaily->copy();
                }

                // Custom ranges constrain the available as-of date, while
                // monthly-to-date achievement still starts on the first day
                // of the month because the target being completed is monthly.
                $requestedDailyDate = trim((string) $request->input('daily_date', ''));
                if ($requestedDailyDate !== '' && $dailyDateMin && $dailyDateMax && $dailyDateMin->lte($dailyDateMax)) {
                    try {
                        $candidateDailyDate = Carbon::createFromFormat('Y-m-d', $requestedDailyDate)->startOfDay();
                        if ($candidateDailyDate->betweenIncluded($dailyDateMin, $dailyDateMax)) {
                            $dailyDate = $candidateDailyDate;
                        }
                    } catch (\Throwable $e) {
                        // Invalid user input falls back to the safe default below.
                    }
                }

                if (!$dailyDate && $dailyDateMin && $dailyDateMax && $dailyDateMin->lte($dailyDateMax)) {
                    // Default to today for the current month, or the last
                    // available date for a completed historical month.
                    $dailyDate = $dailyDateMax->copy();
                }

                $countWorkingDays = static function (Carbon $from, Carbon $to): int {
                    if ($from->gt($to)) {
                        return 0;
                    }

                    $count = 0;
                    $cursor = $from->copy()->startOfDay();
                    $last = $to->copy()->startOfDay();

                    while ($cursor->lte($last)) {
                        if ($cursor->dayOfWeek !== Carbon::SUNDAY) {
                            $count++;
                        }
                        $cursor->addDay();
                    }

                    return $count;
                };

                $monthWorkingDays = $countWorkingDays($dailyMonthStart, $dailyMonthEnd);
                $elapsedWorkingDays = $dailyDate
                    ? $countWorkingDays($dailyMonthStart, $dailyDate)
                    : 0;
                $remainingWorkingDays = $dailyDate
                    ? $countWorkingDays($dailyDate->copy()->addDay(), $dailyMonthEnd)
                    : $monthWorkingDays;

                $dailyCutoff = ($dailyDate ?: now())->copy()->endOfDay()->toDateTimeString();

                // Load only this month's unassigned balance events that were
                // already recorded as of the selected daily date.
                $dailyAllocationBalances = collect();
                if ($accessibleTeamIds !== []) {
                    $dailyAllocationBalances = CounsellorUnassignedBalance::query()
                        ->with([
                            'allocations' => function ($query) use ($dailyCutoff) {
                                $query->where('created_at', '<=', $dailyCutoff);
                            },
                        ])
                        ->where('created_at', '<=', $dailyCutoff)
                        ->where('academic_year_id', $academicYearRecord->id)
                        ->whereBetween(
                            'period_month',
                            [
                                $dailyMonthStart->toDateString(),
                                $dailyMonthEnd->toDateString(),
                            ]
                        )
                        ->where(function ($query) use ($accessibleTeamIds) {
                            $query
                                ->whereIn('source_team_id', $accessibleTeamIds)
                                ->orWhereHas('allocations', function ($allocationQuery) use ($accessibleTeamIds) {
                                    $allocationQuery->whereIn('destination_team_id', $accessibleTeamIds);
                                });
                        })
                        ->get();
                }

                $dailyAllocationAdjustments = $accessibleTeamIds !== []
                    ? $buildAllocationAdjustmentMaps(
                        $dailyAllocationBalances,
                        $dailyMonthStart,
                        $dailyMonthStart,
                        false
                    )
                    : [];

                // Monthly counsellor targets for the month containing the
                // selected date, regardless of whether the main dashboard
                // Month filter is set to one month or Overall Academic Year.
                $dailyTargetQuery = PerformanceTarget::query()
                    ->where('academic_year_id', $academicYearRecord->id)
                    ->where('target_scope', 'monthly_counsellor')
                    ->whereDate('target_month', $dailyMonthStart->toDateString());

                if ($accessibleTeamIds !== []) {
                    $dailyTargetQuery->whereIn('team_id', $accessibleTeamIds);
                } else {
                    $dailyTargetQuery->whereRaw('1 = 0');
                }

                if ($selectedTeam) {
                    $dailyTargetQuery->where('team_id', $selectedTeam);
                }

                if ($selectedCounsellor) {
                    $dailyTargetQuery->where('counsellor_id', $selectedCounsellor);
                }

                $dailyTargetByTeam = $dailyTargetQuery
                    ->get(['team_id', 'target'])
                    ->groupBy('team_id')
                    ->map(function ($rows) {
                        return (float) $rows->sum('target');
                    });

                // Actual monthly-to-date achievement from the same source as
                // MIS and the existing dashboard. Incentive counts are not used.
                $dailyMonthAchievementByTeam = collect();
                if ($dailyDate && $accessibleTeamIds !== []) {
                    $dailyMonthAchievementByTeam = DailyApplicationCount::query()
                        ->whereIn('team_id', $accessibleTeamIds)
                        ->whereBetween(
                            'application_date',
                            [
                                $dailyMonthStart->toDateString(),
                                $dailyDate->toDateString(),
                            ]
                        )
                        ->when($selectedTeam, function ($query) use ($selectedTeam) {
                            $query->where('team_id', $selectedTeam);
                        })
                        ->when($selectedCounsellor, function ($query) use ($selectedCounsellor) {
                            $query->where('counsellor_id', $selectedCounsellor);
                        })
                        ->selectRaw('team_id, SUM(application_count) as achieved')
                        ->groupBy('team_id')
                        ->get()
                        ->keyBy('team_id');
                }

                // Unassigned counts are team-level actual applications. Include them
                // in Super Admin team pace only when the dashboard is not filtered
                // to one counsellor; otherwise they must not inflate an individual's pace.
                $dailyMonthUnassignedByTeam = collect();
                $dailyDayUnassignedByTeam = collect();
                $selectedDailyUnassignedTeamId = $selectedTeam ? (int) $selectedTeam : null;
                if ($selectedDailyUnassignedTeamId === null && $selectedCounsellor) {
                    $selectedDailyCounsellor = $counsellors->firstWhere('id', (int) $selectedCounsellor);
                    $selectedDailyUnassignedTeamId = $selectedDailyCounsellor
                        ? (int) $selectedDailyCounsellor->team_id
                        : null;
                }

                if ($dailyDate && $accessibleTeamIds !== []) {
                    $dailyMonthUnassignedByTeam = UnassignedDailyApplicationCount::query()
                        ->whereIn('team_id', $accessibleTeamIds)
                        ->whereBetween('application_date', [
                            $dailyMonthStart->toDateString(),
                            $dailyDate->toDateString(),
                        ])
                        ->when($selectedDailyUnassignedTeamId, function ($query) use ($selectedDailyUnassignedTeamId) {
                            $query->where('team_id', $selectedDailyUnassignedTeamId);
                        })
                        ->selectRaw('team_id, SUM(daily_applications) as total')
                        ->groupBy('team_id')
                        ->get()
                        ->mapWithKeys(fn ($row) => [(int) $row->team_id => (int) $row->total]);

                    $dailyDayUnassignedByTeam = UnassignedDailyApplicationCount::query()
                        ->whereIn('team_id', $accessibleTeamIds)
                        ->whereDate('application_date', $dailyDate->toDateString())
                        ->when($selectedDailyUnassignedTeamId, function ($query) use ($selectedDailyUnassignedTeamId) {
                            $query->where('team_id', $selectedDailyUnassignedTeamId);
                        })
                        ->selectRaw('team_id, SUM(daily_applications) as total')
                        ->groupBy('team_id')
                        ->get()
                        ->mapWithKeys(fn ($row) => [(int) $row->team_id => (int) $row->total]);
                }

                // Selected-day attributed applications. Unassigned team counts
                // are added separately below so they are never assigned to a counsellor.
                $dailyDayRows = collect();
                if ($dailyDate && $accessibleTeamIds !== []) {
                    $dailyDayRows = DailyApplicationCount::query()
                        ->whereIn('team_id', $accessibleTeamIds)
                        ->whereDate('application_date', $dailyDate->toDateString())
                        ->when($selectedTeam, function ($query) use ($selectedTeam) {
                            $query->where('team_id', $selectedTeam);
                        })
                        ->when($selectedCounsellor, function ($query) use ($selectedCounsellor) {
                            $query->where('counsellor_id', $selectedCounsellor);
                        })
                        ->get(['application_count']);
                }

                $releasedTargetByTeam = $dailyAllocationAdjustments['released_target_team'] ?? [];
                $allocatedTargetByTeam = $dailyAllocationAdjustments['allocated_target_team'] ?? [];
                $releasedAchievementByTeam = $dailyAllocationAdjustments['released_achievement_team'] ?? [];
                $allocatedAchievementByTeam = $dailyAllocationAdjustments['allocated_achievement_team'] ?? [];

                $dailyTeamIds = collect($dailyTargetByTeam->keys())
                    ->merge($dailyMonthAchievementByTeam->keys())
                    ->merge($dailyMonthUnassignedByTeam->keys())
                    ->merge(array_keys($releasedTargetByTeam))
                    ->merge(array_keys($allocatedTargetByTeam))
                    ->merge(array_keys($releasedAchievementByTeam))
                    ->merge(array_keys($allocatedAchievementByTeam))
                    ->map(function ($teamId) {
                        return (int) $teamId;
                    })
                    ->filter(function ($teamId) {
                        return $teamId > 0;
                    })
                    ->unique()
                    ->values();

                $dailyTeamNames = $dailyTeamIds->isNotEmpty()
                    ? Team::query()->whereIn('id', $dailyTeamIds->all())->pluck('name', 'id')
                    : collect();

                foreach ($dailyTeamIds as $teamId) {
                    $baseTarget = (float) ($dailyTargetByTeam[$teamId] ?? 0);
                    $adjustedTarget = max(
                        0,
                        $baseTarget
                            - (float) ($releasedTargetByTeam[$teamId] ?? 0)
                            + (float) ($allocatedTargetByTeam[$teamId] ?? 0)
                    );

                    $baseAchievement = (float) ($dailyMonthAchievementByTeam[$teamId]->achieved ?? 0);
                    $unassignedAchievement = (float) ($dailyMonthUnassignedByTeam[$teamId] ?? 0);
                    $adjustedAssignedAchievement = max(
                        0,
                        $baseAchievement
                            - (float) ($releasedAchievementByTeam[$teamId] ?? 0)
                            + (float) ($allocatedAchievementByTeam[$teamId] ?? 0)
                    );
                    // Unassigned applications remain a separate team-level
                    // reference and do not contribute to counsellor achievement.
                    $adjustedAchievement = $adjustedAssignedAchievement;

                    $remainingTarget = max($adjustedTarget - $adjustedAchievement, 0);
                    $actualAveragePerDay = $elapsedWorkingDays > 0
                        ? ($adjustedAchievement / $elapsedWorkingDays)
                        : null;
                    $requiredAveragePerDay = $remainingWorkingDays > 0
                        ? ($remainingTarget / $remainingWorkingDays)
                        : null;

                    if ($adjustedTarget <= 0) {
                        $paceStatus = 'No target';
                        $paceStatusClass = 'muted';
                    } elseif ($remainingTarget <= 0) {
                        $paceStatus = 'Target completed';
                        $paceStatusClass = 'good';
                    } elseif (!$dailyDate) {
                        $paceStatus = 'Month not started';
                        $paceStatusClass = 'muted';
                    } elseif ($remainingWorkingDays <= 0) {
                        $paceStatus = 'No working days left';
                        $paceStatusClass = 'danger';
                    } elseif ($actualAveragePerDay !== null && $requiredAveragePerDay !== null && abs($actualAveragePerDay - $requiredAveragePerDay) <= 0.05) {
                        $paceStatus = 'On track';
                        $paceStatusClass = 'good';
                    } elseif ($actualAveragePerDay !== null && $requiredAveragePerDay !== null && $actualAveragePerDay > $requiredAveragePerDay) {
                        $paceStatus = 'Ahead of pace';
                        $paceStatusClass = 'good';
                    } else {
                        $paceStatus = 'Needs acceleration';
                        $paceStatusClass = 'warning';
                    }

                    $dailyTeamPace->push([
                        'team_id' => (int) $teamId,
                        'team' => $dailyTeamNames[$teamId] ?? 'Unknown team',
                        'monthly_target' => round($adjustedTarget, 2),
                        'achieved_to_date' => round($adjustedAchievement, 2),
                        'unassigned_achieved_to_date' => round($unassignedAchievement, 2),
                        'remaining_target' => round($remainingTarget, 2),
                        'actual_average_per_day' => $actualAveragePerDay !== null ? round($actualAveragePerDay, 2) : null,
                        'required_average_per_day' => $requiredAveragePerDay !== null ? round($requiredAveragePerDay, 2) : null,
                        'remaining_working_days' => $remainingWorkingDays,
                        'status' => $paceStatus,
                        'status_class' => $paceStatusClass,
                    ]);
                }

                $dailyTeamPace = $dailyTeamPace
                    ->sortBy('team')
                    ->values();

                $dailyMonthlyTarget = (float) $dailyTeamPace->sum('monthly_target');
                $dailyMonthlyAchievedToDate = (float) $dailyTeamPace->sum('achieved_to_date');
                $dailyTargetPerWorkingDay = $monthWorkingDays > 0
                    ? ($dailyMonthlyTarget / $monthWorkingDays)
                    : 0;

                $dailyIsWorkingDay = $dailyDate
                    ? $dailyDate->dayOfWeek !== Carbon::SUNDAY
                    : null;
                $dailyTargetForSelectedDay = $dailyDate && !$dailyIsWorkingDay
                    ? 0
                    : $dailyTargetPerWorkingDay;

                $dailyUnassignedForSelectedDate = (int) $dailyDayUnassignedByTeam->sum();
                $dailyUnassignedIncludedForSelectedDate = 0;
                $dailyDayEntriesFound = $dailyDayRows->isNotEmpty();
                $dailyDayAchieved = $dailyDate
                    ? (float) $dailyDayRows->sum('application_count')
                    : null;
                $dailyDayGap = $dailyDate && $dailyDayEntriesFound
                    ? max($dailyTargetForSelectedDay - $dailyDayAchieved, 0)
                    : null;
                $dailyDayPercentage = $dailyDate && $dailyDayEntriesFound && $dailyTargetForSelectedDay > 0
                    ? round(($dailyDayAchieved / $dailyTargetForSelectedDay) * 100, 1)
                    : null;

                $dailyPerformance = [
                    'date' => $dailyDate?->toDateString(),
                    'date_min' => $dailyDateMin?->toDateString(),
                    'date_max' => $dailyDateMax?->toDateString(),
                    'month_label' => $dailyMonthStart->format('F Y'),
                    'daily_target' => round($dailyTargetForSelectedDay, 2),
                    'daily_target_per_working_day' => round($dailyTargetPerWorkingDay, 2),
                    'daily_achieved' => $dailyDayAchieved !== null ? round($dailyDayAchieved, 2) : null,
                    'daily_unassigned' => $dailyUnassignedForSelectedDate,
                    'daily_unassigned_included' => $dailyUnassignedIncludedForSelectedDate,
                    'daily_gap' => $dailyDayGap !== null ? round($dailyDayGap, 2) : null,
                    'daily_percentage' => $dailyDayPercentage,
                    'daily_entries_found' => $dailyDayEntriesFound,
                    'monthly_target' => round($dailyMonthlyTarget, 2),
                    'monthly_achieved_to_date' => round($dailyMonthlyAchievedToDate, 2),
                    'monthly_unassigned_to_date' => (int) $dailyMonthUnassignedByTeam->sum(),
                    'monthly_unassigned_included_to_date' => 0,
                    'month_working_days' => $monthWorkingDays,
                    'elapsed_working_days' => $elapsedWorkingDays,
                    'remaining_working_days' => $remainingWorkingDays,
                    'is_working_day' => $dailyIsWorkingDay,
                    'month_not_started' => !$dailyDate,
                ];
            }
        }

        /*
        |--------------------------------------------------------------------------
        | KPI - COUNSELLORS
        |--------------------------------------------------------------------------
        |
        | Current active roster count, respecting filters.
        |
        */

        $counsellorCount =
            $counsellors->count();

        /*
        |--------------------------------------------------------------------------
        | COUNSELLOR TARGET MAP
        |--------------------------------------------------------------------------
        |
        | Used by:
        |
        | - Counsellor performance
        | - Performance Health
        | - Top Counsellors
        |
        */

        $counsellorTargetMap =
            $counsellorTargets
                ->groupBy('counsellor_id')
                ->map(function (
                    $targets
                ) {
                    return (float) $targets->sum('target');
                });

        $targetAdjustmentCounsellorIds = collect(array_keys(
            $selectedAllocationAdjustments['released_target_counsellor'] ?? []
        ))
            ->merge(array_keys(
                $selectedAllocationAdjustments['allocated_target_counsellor'] ?? []
            ))
            ->unique();

        foreach ($targetAdjustmentCounsellorIds as $counsellorId) {
            $released = (float) (
                $selectedAllocationAdjustments['released_target_counsellor'][$counsellorId] ?? 0
            );
            $allocated = (float) (
                $selectedAllocationAdjustments['allocated_target_counsellor'][$counsellorId] ?? 0
            );

            $counsellorTargetMap->put(
                (int) $counsellorId,
                max(
                    0,
                    (float) ($counsellorTargetMap[$counsellorId] ?? 0)
                        - $released
                        + $allocated
                )
            );
        }

        /*
        |--------------------------------------------------------------------------
        | COUNSELLOR PERFORMANCE
        |--------------------------------------------------------------------------
        |
        | Actual achievement comes from daily_application_counts.
        | Official target comes from performance_targets.
        |
        */

        $counsellorPerformance =
            collect();

        /*
        |--------------------------------------------------------------------------
        | BUILD COUNSELLOR PERFORMANCE FROM CURRENT ROSTER
        |--------------------------------------------------------------------------
        |
        | Start with the current counsellor roster, not with performance_records.
        |
        | This ensures a counsellor who has an assigned target but no reported
        | actuals is still represented in the dashboard.
        |
        | Data states:
        |
        | - target > 0 + actual exists:
        |       calculate real achievement percentage.
        |
        | - target > 0 + no actual:
        |       keep the counsellor visible, but mark has_actual_data = false.
        |
        | - target <= 0:
        |       keep the counsellor visible as Grey / Unknown.
        |
        */

        foreach (
            $counsellors as $counsellor
        ) {

            $counsellorRecords =
                $records
                    ->where(
                        'counsellor_id',
                        $counsellor->id
                    );

            $target =
                (float) (
                    $counsellorTargetMap[
                        $counsellor->id
                    ] ?? 0
                );

            $allocatedAchievement =
                (float) (
                    $selectedAllocationAdjustments['allocated_achievement_counsellor'][$counsellor->id] ?? 0
                );

            $releasedAchievement =
                (float) (
                    $selectedAllocationAdjustments['released_achievement_counsellor'][$counsellor->id] ?? 0
                );

            $hasActualData =
                $counsellorRecords->isNotEmpty()
                || $allocatedAchievement > 0;

            $achieved = max(
                0,
                (float) $counsellorRecords->sum('achieved')
                    - $releasedAchievement
                    + $allocatedAchievement
            );

            $percentage =
                $target > 0 && $hasActualData
                    ? round(
                        (
                            $achieved
                            / $target
                        ) * 100,
                        2
                    )
                    : 0;

            $performanceState =
                !$hasActualData && $target > 0
                    ? 'not_reported'
                    : ($target <= 0
                        ? 'no_target'
                        : ($percentage >= 90
                            ? 'green'
                            : ($percentage >= 60
                                ? 'amber'
                                : 'red')));

            $performanceStatusLabel =
                match ($performanceState) {
                    'green' => 'Green',
                    'amber' => 'Amber',
                    'red' => 'Red',
                    'not_reported' => 'Not Reported',
                    default => 'No Target',
                };

            $firstRecord =
                $counsellorRecords->first()
                    ? clone $counsellorRecords->first()
                    : null;

            if ($firstRecord) {

                $firstRecord->target =
                    $target;

                $firstRecord->achieved =
                    $achieved;

                $firstRecord->calculated_percentage =
                    $percentage;

                $firstRecord->has_actual_data =
                    $hasActualData;

                $firstRecord->performance_state =
                    $performanceState;

                $firstRecord->performance_status_label =
                    $performanceStatusLabel;

                $counsellorPerformance->push(
                    $firstRecord
                );

            } else {

                $counsellorPerformance->push(
                    (object) [

                        'target' =>
                            $target,

                        'achieved' =>
                            $achieved,

                        'calculated_percentage' =>
                            $percentage,

                        'has_actual_data' =>
                            $hasActualData,

                        'performance_state' =>
                            $performanceState,

                        'performance_status_label' =>
                            $performanceStatusLabel,

                        'counsellor' =>
                            $counsellor,

                        'team' =>
                            $counsellor->team,
                    ]
                );
            }
        }

        // Make the headline KPIs use the same current counsellor rows,
        // monthly target source and release/allocation adjustments as the
        // Counsellors Performance overview. Team-level unassigned applications
        // are added later to organisation/Admin achieved totals only; they are
        // never credited to a specific counsellor.
        $totalTarget = (float) $counsellorPerformance->sum('target');
        $totalAchieved = (float) $counsellorPerformance->sum('achieved');
        $targetGap = max($totalTarget - $totalAchieved, 0);
        $achievementPercentage = $totalTarget > 0
            ? round(($totalAchieved / $totalTarget) * 100, 2)
            : 0;
        $overallApplicationPercentage = $achievementPercentage;
        $remainingOverallApplicationPercentage = max(100 - $overallApplicationPercentage, 0);

        /*
        |--------------------------------------------------------------------------
        | STATUS GROUPS
        |--------------------------------------------------------------------------
        |
        | No-target counsellors are NOT considered At Risk.
        | They belong to the Grey / Unknown state.
        |
        */

        $topPerformers =
            $counsellorPerformance
                ->filter(function (
                    $record
                ) {

                    return $record->has_actual_data
                        && $record->target > 0
                        && $record->calculated_percentage >= 90;
                })
                ->sortByDesc(
                    'calculated_percentage'
                )
                ->values();

        $needsImprovement =
            $counsellorPerformance
                ->filter(function (
                    $record
                ) {

                    return $record->has_actual_data
                        && $record->target > 0
                        && $record->calculated_percentage >= 60
                        && $record->calculated_percentage < 90;
                })
                ->sortBy(
                    'calculated_percentage'
                )
                ->values();

        $atRiskCounsellors =
            $counsellorPerformance
                ->filter(function (
                    $record
                ) {

                    return $record->has_actual_data
                        && $record->target > 0
                        && $record->calculated_percentage < 60;
                })
                ->sortBy(
                    'calculated_percentage'
                )
                ->values();

        /*
        |--------------------------------------------------------------------------
        | KPI - AT RISK
        |--------------------------------------------------------------------------
        */

        $atRiskCount =
            $atRiskCounsellors->count();

        /*
        |--------------------------------------------------------------------------
        | PERFORMANCE HEALTH
        |--------------------------------------------------------------------------
        |
        | CURRENT COUNSELLORS ONLY.
        |
        | This section uses the current roster, but the target still comes
        | from official management targets.
        |
        */

        $currentCounsellorPerformance =
            collect();

        if (
            $counsellors->isNotEmpty()
        ) {

            $currentRecords =
                $records
                    ->whereIn(
                        'counsellor_id',
                        $counsellors
                            ->pluck('id')
                    );

            foreach (
                $counsellors
                as $counsellor
            ) {

                $counsellorRecords =
                    $currentRecords
                        ->where(
                            'counsellor_id',
                            $counsellor->id
                        );

                $target =
                    (float) (
                        $counsellorTargetMap[
                            $counsellor->id
                        ] ?? 0
                    );

                $allocatedAchievement =
                    (float) (
                        $selectedAllocationAdjustments['allocated_achievement_counsellor'][$counsellor->id] ?? 0
                    );

                $releasedAchievement =
                    (float) (
                        $selectedAllocationAdjustments['released_achievement_counsellor'][$counsellor->id] ?? 0
                    );

                $hasActualData =
                    $counsellorRecords->isNotEmpty()
                    || $allocatedAchievement > 0;

                $achieved = max(
                    0,
                    (float) $counsellorRecords->sum('achieved')
                        - $releasedAchievement
                        + $allocatedAchievement
                );

                $percentage =
                    $target > 0 && $hasActualData
                        ? round(
                            (
                                $achieved
                                / $target
                            ) * 100,
                            2
                        )
                        : 0;

                $performanceState =
                    !$hasActualData && $target > 0
                        ? 'not_reported'
                        : ($target <= 0
                            ? 'no_target'
                            : ($percentage >= 90
                                ? 'green'
                                : ($percentage >= 60
                                    ? 'amber'
                                    : 'red')));

                $performanceStatusLabel =
                    match ($performanceState) {
                        'green' => 'Green',
                        'amber' => 'Amber',
                        'red' => 'Red',
                        'not_reported' => 'Not Reported',
                        default => 'No Target',
                    };

                $firstRecord =
                    $counsellorRecords->first()
                        ? clone $counsellorRecords->first()
                        : null;

                if ($firstRecord) {

                    $firstRecord->target =
                        $target;

                    $firstRecord->achieved =
                        $achieved;

                    $firstRecord->calculated_percentage =
                        $percentage;

                    $firstRecord->has_actual_data =
                        $hasActualData;

                    $firstRecord->performance_state =
                        $performanceState;

                    $firstRecord->performance_status_label =
                        $performanceStatusLabel;

                    $currentCounsellorPerformance
                        ->push(
                            $firstRecord
                        );

                } else {

                    $currentCounsellorPerformance
                        ->push(
                            (object) [
                                'target' =>
                                    $target,

                                'achieved' =>
                                    $achieved,

                                'calculated_percentage' =>
                                    $percentage,

                                'has_actual_data' =>
                                    $hasActualData,

                                'performance_state' =>
                                    $performanceState,

                                'performance_status_label' =>
                                    $performanceStatusLabel,

                                'counsellor' =>
                                    $counsellor,

                                'team' =>
                                    $counsellor->team,
                            ]
                        );
                }
            }
        }

        /*
        |--------------------------------------------------------------------------
        | PERFORMANCE HEALTH COUNTS
        |--------------------------------------------------------------------------
        */

        $performanceHealthGreen =
            $currentCounsellorPerformance
                ->filter(function (
                    $record
                ) {

                    return $record->has_actual_data
                        && $record->target > 0
                        && $record->calculated_percentage >= 90;
                })
                ->count();

        $performanceHealthAmber =
            $currentCounsellorPerformance
                ->filter(function (
                    $record
                ) {

                    return $record->has_actual_data
                        && $record->target > 0
                        && $record->calculated_percentage >= 60
                        && $record->calculated_percentage < 90;
                })
                ->count();

        $performanceHealthRed =
            $currentCounsellorPerformance
                ->filter(function (
                    $record
                ) {

                    return $record->has_actual_data
                        && $record->target > 0
                        && $record->calculated_percentage < 60;
                })
                ->count();

        $performanceHealthNotReported =
            $currentCounsellorPerformance
                ->where(
                    'performance_state',
                    'not_reported'
                )
                ->count();

        $performanceHealthNoTarget =
            $currentCounsellorPerformance
                ->where(
                    'performance_state',
                    'no_target'
                )
                ->count();

        $performanceHealthUnknown =
            $performanceHealthNotReported
            +
            $performanceHealthNoTarget;

        /*
        |--------------------------------------------------------------------------
        | TOP COUNSELLORS
        |--------------------------------------------------------------------------
        */

        $topCounsellors =
            $counsellorPerformance
                ->filter(function (
                    $record
                ) {

                    return $record->has_actual_data
                        && $record->target > 0;
                })
                ->sortByDesc(
                    'calculated_percentage'
                )
                ->take(10)
                ->values();

        /*
        |--------------------------------------------------------------------------
        | TEAM PERFORMANCE
        |--------------------------------------------------------------------------
        |
        | Team target = sum of monthly counsellor targets for the selected
        | academic year / month and filter scope. Released targets are deducted
        | and allocated targets are credited using the same balance adjustments
        | as the Counsellors Performance page.
        |
        | Actual achievement always comes from daily_application_counts.
        |
        */

        // Team summaries follow the same monthly counsellor target basis.
        $teamTargetScope = 'monthly_counsellor';

        $teamTargetQuery =
            PerformanceTarget::query()
                ->where(
                    'target_scope',
                    $teamTargetScope
                )
                ->when(
                    $selectedAcademicYear,
                    function ($query) use (
                        $selectedAcademicYear
                    ) {

                        $query->where(
                            'academic_year_id',
                            $selectedAcademicYear
                        );
                    }
                );

        if ($accessibleTeamIds !== []) {

            $teamTargetQuery
                ->whereIn(
                    'team_id',
                    $accessibleTeamIds
                );

        } else {

            $teamTargetQuery
                ->whereRaw(
                    '1 = 0'
                );
        }

        if (
            $teamTargetScope === 'monthly_counsellor'
            &&
            $isCustomDateRange
            &&
            $customFromDate
            &&
            $customToDate
        ) {

            $teamTargetQuery
                ->whereBetween(
                    'target_month',
                    [
                        $customFromDate
                            ->copy()
                            ->startOfMonth()
                            ->toDateString(),
                        $customToDate
                            ->copy()
                            ->startOfMonth()
                            ->toDateString(),
                    ]
                );

        } elseif (
            $teamTargetScope === 'monthly_counsellor'
            &&
            $selectedMonth
            &&
            $selectedMonth !== 'overall'
        ) {

            try {

                $teamTargetMonth =
                    Carbon::createFromFormat(
                        'Y-m',
                        $selectedMonth
                    )->startOfMonth();

                $teamTargetQuery
                    ->whereDate(
                        'target_month',
                        $teamTargetMonth
                    );

            } catch (\Throwable $e) {

                $teamTargetQuery
                    ->whereRaw(
                        '1 = 0'
                    );
            }
        }

        if ($selectedTeam) {

            $teamTargetQuery
                ->where(
                    'team_id',
                    $selectedTeam
                );
        }

        if (
            $teamTargetScope === 'monthly_counsellor'
            &&
            $selectedCounsellor
        ) {

            $teamTargetQuery
                ->where(
                    'counsellor_id',
                    $selectedCounsellor
                );
        }

        $teamTargets =
            $teamTargetQuery->get();

        $teamTargetMap =
            $teamTargets
                ->groupBy('team_id')
                ->map(function ($targets) {
                    return (float) $targets->sum('target');
                });

        if ($teamTargetScope === 'monthly_counsellor') {
            $targetAdjustmentTeamIds = collect(array_keys(
                $selectedAllocationAdjustments['released_target_team'] ?? []
            ))
                ->merge(array_keys(
                    $selectedAllocationAdjustments['allocated_target_team'] ?? []
                ))
                ->unique();

            foreach ($targetAdjustmentTeamIds as $teamId) {
                $released = (float) (
                    $selectedAllocationAdjustments['released_target_team'][$teamId] ?? 0
                );
                $allocated = (float) (
                    $selectedAllocationAdjustments['allocated_target_team'][$teamId] ?? 0
                );

                $teamTargetMap->put(
                    (int) $teamId,
                    max(
                        0,
                        (float) ($teamTargetMap[$teamId] ?? 0)
                            - $released
                            + $allocated
                    )
                );
            }
        }

        /*
        |--------------------------------------------------------------------------
        | SUPER ADMIN - UNASSIGNED APPLICATION VOLUME
        |--------------------------------------------------------------------------
        |
        | These are actual application counts attributed to a CC Team, not
        | to an individual counsellor. They are displayed separately and are
        | included in organisation/Admin achieved totals and team pace only
        | when the view is not filtered to one counsellor.
        |
        */

        $isSuperAdminDashboard = $user && $user->isSuperAdmin();
        $isAdminDashboard = $user && $user->isAdmin();
        $canViewUnassignedTeamApplications = $isSuperAdminDashboard || $isAdminDashboard;
        $unassignedApplicationsByTeam = collect();
        $unassignedApplicationsTotal = 0;

        if (
            $canViewUnassignedTeamApplications
            && $academicYearRecord
            && $accessibleTeamIds !== []
        ) {
            $unassignedScopeStart = Carbon::parse($academicYearRecord->start_date)->startOfDay();
            $unassignedScopeEnd = Carbon::parse($academicYearRecord->end_date)->endOfDay();

            if (
                $isCustomDateRange
                && $customFromDate
                && $customToDate
            ) {
                $unassignedScopeStart = $customFromDate->copy()->startOfDay();
                $unassignedScopeEnd = $customToDate->copy()->endOfDay();
            } elseif ($selectedMonth && $selectedMonth !== 'overall') {
                try {
                    $selectedUnassignedMonth = Carbon::createFromFormat('Y-m', (string) $selectedMonth);
                    $monthStart = $selectedUnassignedMonth->copy()->startOfMonth();
                    $monthEnd = $selectedUnassignedMonth->copy()->endOfMonth();

                    if ($monthStart->gt($unassignedScopeStart)) {
                        $unassignedScopeStart = $monthStart;
                    }
                    if ($monthEnd->lt($unassignedScopeEnd)) {
                        $unassignedScopeEnd = $monthEnd;
                    }
                } catch (\Throwable $e) {
                    $unassignedScopeStart = null;
                    $unassignedScopeEnd = null;
                }
            }

            // Do not count future-dated MIS entries as achieved applications.
            if ($unassignedScopeEnd && $unassignedScopeEnd->gt($today->copy()->endOfDay())) {
                $unassignedScopeEnd = $today->copy()->endOfDay();
            }

            if (
                $unassignedScopeStart
                && $unassignedScopeEnd
                && $unassignedScopeStart->lte($unassignedScopeEnd)
            ) {
                $unassignedQuery = UnassignedDailyApplicationCount::query()
                    ->whereIn('team_id', $accessibleTeamIds)
                    ->whereBetween('application_date', [
                        $unassignedScopeStart->toDateString(),
                        $unassignedScopeEnd->toDateString(),
                    ]);

                // When a counsellor is selected without an explicit team
                // filter, keep this team-level metric scoped to that
                // counsellor's CC Team (never to the individual counsellor).
                $unassignedTeamScopeId = $selectedTeam ? (int) $selectedTeam : null;
                if ($unassignedTeamScopeId === null && $selectedCounsellor) {
                    $selectedCounsellorRecord = $counsellors->firstWhere(
                        'id',
                        (int) $selectedCounsellor
                    );
                    $unassignedTeamScopeId = $selectedCounsellorRecord
                        ? (int) $selectedCounsellorRecord->team_id
                        : null;
                }

                if ($unassignedTeamScopeId !== null) {
                    $unassignedQuery->where('team_id', $unassignedTeamScopeId);
                }

                $unassignedApplicationsByTeam = $unassignedQuery
                    ->selectRaw('team_id, SUM(daily_applications) as total')
                    ->groupBy('team_id')
                    ->get()
                    ->mapWithKeys(function ($row) {
                        return [(int) $row->team_id => (int) $row->total];
                    });

                $unassignedApplicationsTotal = (int) $unassignedApplicationsByTeam->sum();
            }
        }

        // Team-level unassigned application counts contribute to organisation
        // and Admin/TL achieved totals, but are never attributed to one counsellor.
        $assignedCounsellorAchievedForSummary = (float) $totalAchieved;
        $unassignedApplicationsIncludedInAchievement =
            $canViewUnassignedTeamApplications && !$selectedCounsellor;
        $unassignedApplicationsIncludedTotal = $unassignedApplicationsIncludedInAchievement
            ? (float) $unassignedApplicationsTotal
            : 0.0;
        $totalAchieved = max(
            0,
            $assignedCounsellorAchievedForSummary + $unassignedApplicationsIncludedTotal
        );
        $targetGap = max($totalTarget - $totalAchieved, 0);
        $achievementPercentage = $totalTarget > 0
            ? round(($totalAchieved / $totalTarget) * 100, 2)
            : 0;
        $overallApplicationPercentage = $achievementPercentage;
        $remainingOverallApplicationPercentage = max(100 - $overallApplicationPercentage, 0);

        $teamPerformance =
            $records
                ->groupBy(
                    'team_id'
                )
                ->map(
                    function (
                        $teamRecords,
                        $teamId
                    ) use (
                        $teamTargetMap,
                        $selectedAllocationAdjustments,
                        $unassignedApplicationsByTeam,
                        $selectedCounsellor,
                        $canViewUnassignedTeamApplications
                    ) {

                        $target =
                            (float) (
                                $teamTargetMap[
                                    $teamId
                                ] ?? 0
                            );

                        $allocatedAchievement =
                            (float) (
                                $selectedAllocationAdjustments['allocated_achievement_team'][$teamId] ?? 0
                            );

                        $releasedAchievement =
                            (float) (
                                $selectedAllocationAdjustments['released_achievement_team'][$teamId] ?? 0
                            );

                        $assignedAchieved = max(
                            0,
                            (float) $teamRecords->sum('achieved')
                                - $releasedAchievement
                                + $allocatedAchievement
                        );
                        $unassignedApplications = (int) ($unassignedApplicationsByTeam[$teamId] ?? 0);
                        $includeUnassignedForTeam = $canViewUnassignedTeamApplications && !$selectedCounsellor;
                        $achieved = $assignedAchieved + ($includeUnassignedForTeam ? $unassignedApplications : 0);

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

                        $firstRecord =
                            $teamRecords->first();

                        return [
                            'team_id' =>
                                (int) $teamId,

                            'team' =>
                                $firstRecord
                                    ?->team
                                    ?->name
                                    ?? Team::find(
                                        $teamId
                                    )?->name
                                    ?? 'Unknown',

                            'target' =>
                                $target,

                            'achieved' =>
                                $achieved,

                            'percentage' =>
                                $percentage,

                            'has_actual_data' =>
                                $teamRecords->isNotEmpty() || $allocatedAchievement > 0
                                    || ($includeUnassignedForTeam && $unassignedApplications > 0),

                            'counsellors' =>
                                $teamRecords
                                    ->pluck(
                                        'counsellor_id'
                                    )
                                    ->unique()
                                    ->count(),

                            'unassigned_applications' =>
                                $unassignedApplications,
                            'unassigned_included_in_achieved' => $includeUnassignedForTeam,
                        ];
                    }
                )
                ->values();

        /*
        |--------------------------------------------------------------------------
        | INCLUDE TEAMS THAT HAVE TARGETS BUT NO ACTUAL PERFORMANCE
        |--------------------------------------------------------------------------
        |
        | This is important for future/current planned months.
        |
        */

        $teamIdsToInclude = collect($teamTargetMap->keys())
            ->merge(array_keys(
                $selectedAllocationAdjustments['released_achievement_team'] ?? []
            ))
            ->merge(array_keys(
                $selectedAllocationAdjustments['allocated_achievement_team'] ?? []
            ))
            ->merge($unassignedApplicationsByTeam->keys())
            ->unique();

        foreach ($teamIdsToInclude as $teamId) {
            $target = (float) ($teamTargetMap[$teamId] ?? 0);

            if (
                $teamPerformance->contains(
                    'team_id',
                    (int) $teamId
                )
            ) {
                continue;
            }

            $teamModel =
                Team::find($teamId);

            if (!$teamModel) {
                continue;
            }

            $teamCounsellorCount =
                PerformanceTarget::query()
                    ->where(
                        'target_scope',
                        'monthly_counsellor'
                    )
                    ->where(
                        'academic_year_id',
                        $selectedAcademicYear
                    )
                    ->where(
                        'team_id',
                        $teamId
                    )
                    ->when(
                        $isCustomDateRange
                            && $customFromDate
                            && $customToDate,
                        function (
                            $query
                        ) use (
                            $customFromDate,
                            $customToDate
                        ) {

                            $query->whereBetween(
                                'target_month',
                                [
                                    $customFromDate
                                        ->copy()
                                        ->startOfMonth()
                                        ->toDateString(),
                                    $customToDate
                                        ->copy()
                                        ->startOfMonth()
                                        ->toDateString(),
                                ]
                            );
                        }
                    )
                    ->when(
                        !$isCustomDateRange
                            && $selectedMonth
                            && $selectedMonth !== 'overall',
                        function (
                            $query
                        ) use (
                            $selectedMonth
                        ) {

                            try {

                                $month =
                                    Carbon::createFromFormat(
                                        'Y-m',
                                        $selectedMonth
                                    )->startOfMonth();

                                $query->whereDate(
                                    'target_month',
                                    $month
                                );

                            } catch (
                                \Throwable $e
                            ) {

                                $query->whereRaw(
                                    '1 = 0'
                                );
                            }
                        }
                    )
                    ->distinct(
                        'counsellor_id'
                    )
                    ->count(
                        'counsellor_id'
                    );

            $adjustedTeamAchievement = max(
                0,
                (float) (
                    $selectedAllocationAdjustments['allocated_achievement_team'][$teamId] ?? 0
                )
                    - (float) (
                        $selectedAllocationAdjustments['released_achievement_team'][$teamId] ?? 0
                    )
            );

            $unassignedForTeam = (int) ($unassignedApplicationsByTeam[$teamId] ?? 0);
            $includeUnassignedForTeam = $canViewUnassignedTeamApplications && !$selectedCounsellor;
            $teamAchievedForOverview = $adjustedTeamAchievement
                + ($includeUnassignedForTeam ? $unassignedForTeam : 0);
            $teamPercentage = $target > 0
                ? round(($teamAchievedForOverview / $target) * 100, 2)
                : 0;

            $teamPerformance->push(
                [
                    'team_id' =>
                        (int) $teamId,

                    'team' =>
                        $teamModel->name,

                    'target' =>
                        (float) $target,

                    'achieved' =>
                        $teamAchievedForOverview,

                    'percentage' =>
                        $teamPercentage,

                    'has_actual_data' =>
                        $teamAchievedForOverview > 0
                            || ($includeUnassignedForTeam && $unassignedForTeam > 0),

                    'counsellors' =>
                        $teamCounsellorCount,

                    'unassigned_applications' =>
                        $unassignedForTeam,
                    'unassigned_included_in_achieved' => $includeUnassignedForTeam,
                ]
            );
        }

        if ($selectedTeam) {
            $teamPerformance =
                $teamPerformance
                    ->where(
                        'team_id',
                        (int) $selectedTeam
                    )
                    ->values();
        }

        $teamPerformance =
            $teamPerformance
                ->sortByDesc(
                    'percentage'
                )
                ->values();

        /*
        |--------------------------------------------------------------------------
        | ACADEMIC YEAR PERFORMANCE CHART
        |--------------------------------------------------------------------------
        |
        | Every month is:
        |
        | Official monthly target
        | +
        | Actual achieved
        |
        | October -> September.
        |
        */

        $academicYearPerformance =
            collect();

        if (
            $academicYearRecord
            && $accessibleTeamIds !== []
        ) {

            $chartStart =
                Carbon::parse(
                    $academicYearRecord->start_date
                )->startOfMonth();

            $chartEnd =
                Carbon::parse(
                    $academicYearRecord->end_date
                )->startOfMonth();

            /*
            | Chart actuals
            */

            /*
|--------------------------------------------------------------------------
| Chart actuals
|--------------------------------------------------------------------------
|
| Same application source as MIS.
|
*/

$chartRecords =
    DailyApplicationCount::query()
        ->whereIn(
            'team_id',
            $accessibleTeamIds
        )
        ->when(
            $isCustomDateRange
                && $customFromDate
                && $customToDate,
            function (
                $query
            ) use (
                $customFromDate,
                $customToDate
            ) {

                $query->whereBetween(
                    'application_date',
                    [
                        $customFromDate->toDateString(),
                        $customToDate->toDateString(),
                    ]
                );
            }
        )
        ->when(
            !$isCustomDateRange,
            function (
                $query
            ) use (
                $academicYearRecord,
                $today
            ) {

                $query
                    ->whereDate(
                        'application_date',
                        '>=',
                        $academicYearRecord->start_date
                    )
                    ->whereDate(
                        'application_date',
                        '<=',
                        min(
                            $academicYearRecord->end_date,
                            $today
                        )
                    );
            }
        )
        ->when(
            $selectedTeam,
            function (
                $query
            ) use (
                $selectedTeam
            ) {

                $query->where(
                    'team_id',
                    $selectedTeam
                );
            }
        )
        ->when(
            $selectedCounsellor,
            function (
                $query
            ) use (
                $selectedCounsellor
            ) {

                $query->where(
                    'counsellor_id',
                    $selectedCounsellor
                );
            }
        )
        ->selectRaw(
            "DATE_FORMAT(application_date, '%Y-%m') as month"
        )
        ->selectRaw(
            'SUM(application_count) as achieved'
        )
        ->groupBy(
            'month'
        )
        ->get()
        ->groupBy(
            'month'
        );


            // Team-level unassigned applications appear in the organisation
            // trend, but are not assigned to a specific counsellor.
            $chartUnassignedByMonth = collect();
            if ($canViewUnassignedTeamApplications && !$selectedCounsellor) {
                $chartUnassignedQuery = UnassignedDailyApplicationCount::query()
                    ->whereIn('team_id', $accessibleTeamIds);

                if ($isCustomDateRange && $customFromDate && $customToDate) {
                    $chartUnassignedQuery->whereBetween('application_date', [
                        $customFromDate->toDateString(),
                        $customToDate->toDateString(),
                    ]);
                } else {
                    $chartUnassignedQuery
                        ->whereDate('application_date', '>=', $academicYearRecord->start_date)
                        ->whereDate('application_date', '<=', min($academicYearRecord->end_date, $today));
                }

                if ($selectedTeam) {
                    $chartUnassignedQuery->where('team_id', $selectedTeam);
                }

                $chartUnassignedByMonth = $chartUnassignedQuery
                    ->selectRaw("DATE_FORMAT(application_date, '%Y-%m') as month, SUM(daily_applications) as total")
                    ->groupBy('month')
                    ->get()
                    ->mapWithKeys(fn ($row) => [(string) $row->month => (int) $row->total]);
            }

            /*
            | Chart targets
            */

            $chartTargets =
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
                    ->when(
                        $selectedTeam,
                        function (
                            $query
                        ) use (
                            $selectedTeam
                        ) {

                            $query->where(
                                'team_id',
                                $selectedTeam
                            );
                        }
                    )
                    ->when(
                        $selectedCounsellor,
                        function (
                            $query
                        ) use (
                            $selectedCounsellor
                        ) {

                            $query->where(
                                'counsellor_id',
                                $selectedCounsellor
                            );
                        }
                    )
                    ->get()
                    ->groupBy(
                        function (
                            $target
                        ) {

                            return Carbon::parse(
                                $target->target_month
                            )->format(
                                'Y-m'
                            );
                        }
                    );

            /*
            | Always produce exactly 12 academic-year months.
            */

            for (
                $monthIndex = 0;
                $monthIndex < 12;
                $monthIndex++
            ) {

                $date =
                    $chartStart
                        ->copy()
                        ->addMonths(
                            $monthIndex
                        );

                $monthKey =
                    $date->format('Y-m');

                $monthRecords =
                    $chartRecords->get(
                        $monthKey,
                        collect()
                    );

                $monthTargets =
                    $chartTargets->get(
                        $monthKey,
                        collect()
                    );

                $target = max(
                    0,
                    (float) $monthTargets->sum('target')
                        - (float) (
                            $yearAllocationAdjustments['released_target_month'][$monthKey] ?? 0
                        )
                        + (float) (
                            $yearAllocationAdjustments['allocated_target_month'][$monthKey] ?? 0
                        )
                );

                $chartAchievementAdjustments = $isCustomDateRange
                    ? $selectedAllocationAdjustments
                    : $yearAllocationAdjustments;

                $assignedMonthAchieved = max(
                    0,
                    (float) $monthRecords->sum('achieved')
                        - (float) (
                            $chartAchievementAdjustments['released_achievement_month'][$monthKey] ?? 0
                        )
                        + (float) (
                            $chartAchievementAdjustments['allocated_achievement_month'][$monthKey] ?? 0
                        )
                );
                $unassignedMonthAchieved = (float) ($chartUnassignedByMonth[$monthKey] ?? 0);
                $achieved = $assignedMonthAchieved + $unassignedMonthAchieved;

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

                $academicYearPerformance
                    ->push(
                        [
                            'month' =>
                                $date->format(
                                    'M'
                                ),

                            'month_key' =>
                                $monthKey,

                            'target' =>
                                $target,

                            'achieved' =>
                                $achieved,

                            'percentage' =>
                                $percentage,
                        ]
                    );
            }
        }

        /*
        |--------------------------------------------------------------------------
        | SUPER ADMIN DASHBOARD GAUGE
        |--------------------------------------------------------------------------
        |
        | Same 0–120 speedometer behavior used by the Counsellor Dashboard.
        | The gauge follows the current dashboard filters, while official
        | targets still come only from performance_targets.
        |
        */

        $dashboardGaugeTarget =
            $totalTarget;

        $dashboardGaugeAchieved =
            $totalAchieved;

        $dashboardGaugeRemaining =
            $targetGap;

        $dashboardGaugeHasActualData = $counsellorPerformance->contains(
            fn ($record) => (bool) ($record->has_actual_data ?? false)
        ) || $unassignedApplicationsIncludedTotal > 0;

        $dashboardGaugePercentage =
            $achievementPercentage;

        if ($dashboardGaugeTarget <= 0) {

            $dashboardGaugeClass = 'none';

            $dashboardGaugeStatus =
                'Target Not Configured';

        } elseif (!$dashboardGaugeHasActualData) {

            $dashboardGaugeClass = 'none';

            $dashboardGaugeStatus =
                'Not Reported';

        } elseif ($dashboardGaugePercentage >= 110) {

            $dashboardGaugeClass = 'over';

            $dashboardGaugeStatus =
                'Over Target';

        } elseif ($dashboardGaugePercentage >= 90) {

            $dashboardGaugeClass = 'green';

            $dashboardGaugeStatus =
                'Target Achieved';

        } elseif ($dashboardGaugePercentage >= 60) {

            $dashboardGaugeClass = 'amber';

            $dashboardGaugeStatus =
                'Approaching Target';

        } else {

            $dashboardGaugeClass = 'red';

            $dashboardGaugeStatus =
                'Behind Target';
        }

        $dashboardGaugeCaption =
            $isCustomDateRange
                ? (
                    ($customFromDate?->format('d M Y') ?? '')
                    . ' → ' .
                    ($customToDate?->format('d M Y') ?? '')
                )
                : (
                    $selectedMonth === 'overall'
                        ? ($academicYearRecord?->name ?? 'Academic Year')
                        : ($selectedMonth
                            ? Carbon::createFromFormat(
                                'Y-m',
                                $selectedMonth
                            )->format('F Y')
                            : 'Current Selection')
                );

        /*
        |--------------------------------------------------------------------------
        | TL ASSIGNED PORTFOLIO
        |--------------------------------------------------------------------------
        |
        | This is deliberately separate from accessibleTeamIds() and the
        | existing program / CC Team dashboard calculations. Only Admin / TL
        | accounts receive this portfolio summary.
        |
        */

        $tlPortfolio = null;
        $tlPortfolioPeriodLabel = null;

        $currentRole = $user?->role instanceof \BackedEnum
            ? $user->role->value
            : strtolower(trim((string) ($user?->role ?? '')));

        if ($user && $currentRole === 'admin' && $academicYearRecord) {
            $portfolioMonthKey = null;
            $portfolioRangeStart = null;
            $portfolioRangeEnd = null;

            if (
                $isCustomDateRange
                && $selectedFromDate
                && $selectedToDate
            ) {
                $portfolioRangeStart = Carbon::parse($selectedFromDate)->startOfDay();
                $portfolioRangeEnd = Carbon::parse($selectedToDate)->endOfDay();
                $tlPortfolioPeriodLabel =
                    $portfolioRangeStart->format('d M Y')
                    . ' – '
                    . $portfolioRangeEnd->format('d M Y')
                    . ' · monthly target attribution';
            } elseif (
                $selectedMonth
                && $selectedMonth !== 'overall'
                && $selectedMonth !== 'custom'
            ) {
                $portfolioMonthKey = (string) $selectedMonth;
                try {
                    $tlPortfolioPeriodLabel = Carbon::createFromFormat(
                        'Y-m',
                        $portfolioMonthKey
                    )->format('F Y');
                } catch (\Throwable $e) {
                    $portfolioMonthKey = null;
                    $tlPortfolioPeriodLabel = $academicYearRecord->name . ' · Overall';
                }
            } else {
                $tlPortfolioPeriodLabel = $academicYearRecord->name . ' · Overall';
            }

            $tlPortfolio = app(TlPortfolioService::class)->forTl(
                (int) $user->id,
                $academicYearRecord,
                $portfolioMonthKey,
                $portfolioRangeStart,
                $portfolioRangeEnd
            );
        }

        /*
        |--------------------------------------------------------------------------
        | RETURN VIEW
        |--------------------------------------------------------------------------
        */

        return view(
            'dashboard',
            compact(
                'selectedAcademicYear',
                'selectedMonth',
                'selectedTeam',
                'selectedCounsellor',
                'selectedFromDate',
                'selectedToDate',
                'isCustomDateRange',

                'academicYears',
                'availableMonths',

                'teams',
                'counsellors',
                'allCounsellors',

                'counsellorCount',
                'totalTarget',
                'totalAchieved',
                'targetGap',
                'achievementPercentage',

                'overallApplicationPercentage',
                'remainingOverallApplicationPercentage',

                'atRiskCount',

                'performanceHealthGreen',
                'performanceHealthAmber',
                'performanceHealthRed',
                'performanceHealthNotReported',
                'performanceHealthNoTarget',
                'performanceHealthUnknown',

                'teamPerformance',
                'topCounsellors',

                'topPerformers',
                'needsImprovement',
                'atRiskCounsellors',

                'academicYearPerformance',

                'dashboardGaugeTarget',
                'dashboardGaugeAchieved',
                'dashboardGaugeRemaining',
                'dashboardGaugePercentage',
                'dashboardGaugeClass',
                'dashboardGaugeStatus',
                'dashboardGaugeCaption',
                'dashboardGaugeHasActualData',

                'latestRosterUpload',
                'currentRosterIds',
                'tlPortfolio',
                'tlPortfolioPeriodLabel',
                'dailyPerformance',
                'dailyTeamPace',
                'isSuperAdminDashboard',
                'isAdminDashboard',
                'canViewUnassignedTeamApplications',
                'unassignedApplicationsTotal',
                'unassignedApplicationsIncludedTotal',
                'unassignedApplicationsIncludedInAchievement',
                'assignedCounsellorAchievedForSummary'
            )
        );
    }
}	