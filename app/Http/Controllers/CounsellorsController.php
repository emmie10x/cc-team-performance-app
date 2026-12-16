<?php

namespace App\Http\Controllers;

use App\Models\AcademicYear;

use App\Models\Counsellor;

use App\Models\DailyApplicationCount;

use App\Models\PerformanceRecord;

use App\Models\PerformanceTarget;

use App\Models\Team;

use App\Models\UploadBatch;

use Carbon\Carbon;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

use Illuminate\Support\Facades\DB;

use App\Services\CounsellorOffboardingService;

use App\Exports\CounsellorsPerformanceExport;

use Maatwebsite\Excel\Facades\Excel;

class CounsellorsController extends Controller

{

    public function index(Request $request)

    {
        $user = $request->user();
        abort_unless($user && $user->canAccessPermission('counsellors.view'), 403);

        $accessibleTeamIds = $user->isSuperAdmin()
            ? null
            : collect($user->accessibleTeamIds())->map(fn ($id) => (int) $id)->unique()->values()->all();

        /*

        |--------------------------------------------------------------------------

        | 1. BASE FILTER DATA

        |--------------------------------------------------------------------------

        */

        $academicYears = AcademicYear::query()

            ->orderByDesc('start_date')

            ->get();

        $teamsQuery = Team::query()->orderBy('name');
        if ($accessibleTeamIds !== null) {
            $teamsQuery->whereIn('id', $accessibleTeamIds);
        }
        $teams = $teamsQuery->get();

        /*

        |--------------------------------------------------------------------------

        | 2. READ FILTERS

        |--------------------------------------------------------------------------

        */

$selectedAcademicYearId = $request->input('academic_year');

$selectedMonth = $request->input('month', 'overall');

$selectedTeamId = $request->input('team');

$selectedCounsellorId = $request->input('counsellor');

// Consolidation is independent from the main Month filter. The default is
// Last 4 Months; a full academic year is available only when explicitly chosen.
$selectedConsolidationPeriod = (string) $request->input('consolidation_period', '4');

if (!in_array($selectedConsolidationPeriod, ['3', '4', '6', 'custom', 'full_year'], true)) {
    $selectedConsolidationPeriod = '4';
}

$selectedConsolidationMonths = in_array($selectedConsolidationPeriod, ['3', '4', '6'], true)
    ? (int) $selectedConsolidationPeriod
    : 4;

$requestedConsolidationFrom = trim((string) $request->input('consolidation_from', ''));
$requestedConsolidationTo = trim((string) $request->input('consolidation_to', ''));

$selectedCounsellorStatus = $request->input(

    'counsellor_status',

    'active'

);

if (!in_array($selectedCounsellorStatus, [

    'active',

    'inactive',

    'all',

], true)) {

    $selectedCounsellorStatus = 'active';

}

// Performance zone filter: based on achievement percentage.

$selectedPerformanceZone = strtolower(

    (string) $request->input('performance_zone', 'all')

);

if (! in_array(

    $selectedPerformanceZone,

    ['all', 'green', 'amber', 'red', 'no_data'],

    true

)) {

    $selectedPerformanceZone = 'all';

}

        /*

        |--------------------------------------------------------------------------

        | 3. RESOLVE ACADEMIC YEAR

        |--------------------------------------------------------------------------

        |

        | If no academic year is selected, use the latest academic year that

        | actually contains performance data.

        |

        */

        $academicYear = null;

        if ($selectedAcademicYearId) {

            $academicYear = $academicYears->firstWhere(

                'id',

                (int) $selectedAcademicYearId

            );

        }

        if (!$academicYear) {

            // Default to the latest configured academic year, even when

            // performance data has not been uploaded for it yet.

            $academicYear = $academicYears->first();

        }

        /*

        |--------------------------------------------------------------------------

        | 4. AVAILABLE MONTHS

        |--------------------------------------------------------------------------

        |

        | Month is dependent on Academic Year.

        |

        */

        $availableMonths = collect();

        if ($academicYear) {

            $monthCursor = Carbon::parse(

                $academicYear->start_date

            )->startOfMonth();

            $monthEnd = Carbon::parse(

                $academicYear->end_date

            )->startOfMonth();

            while ($monthCursor->lte($monthEnd)) {

                $availableMonths->push(

                    $monthCursor->format('Y-m')

                );

                $monthCursor->addMonth();

            }

        }

        /*

        |--------------------------------------------------------------------------

        | 5. VALIDATE MONTH

        |--------------------------------------------------------------------------

        */

        if (

            $selectedMonth !== 'overall' &&

            !$availableMonths->contains($selectedMonth)

        ) {

            $selectedMonth = 'overall';

        }

        /*
|--------------------------------------------------------------------------
| CONSOLIDATION REPORTING WINDOW
|--------------------------------------------------------------------------
|
| Options: Last 3 / 4 / 6 Months, Custom Range, Full Academic Year.
| Overall in the main Month filter defaults to the current month within
| the selected academic year; it does not automatically mean 12 months.
| All windows are clamped to the academic-year dates (October–September).
|
*/
$academicYearStartMonth = $academicYear
    ? Carbon::parse($academicYear->start_date)->startOfMonth()
    : null;
$academicYearEndMonth = $academicYear
    ? Carbon::parse($academicYear->end_date)->startOfMonth()
    : null;

$parseConsolidationMonth = static function (?string $value): ?Carbon {
    if (!$value || !preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $value)) {
        return null;
    }

    try {
        return Carbon::createFromFormat('!Y-m', $value)->startOfMonth();
    } catch (\Throwable $exception) {
        return null;
    }
};

$referenceMonth = null;
if ($academicYearStartMonth && $academicYearEndMonth) {
    if ($selectedMonth === 'overall') {
        $referenceMonth = Carbon::now()->startOfMonth();
    } else {
        $referenceMonth = $parseConsolidationMonth($selectedMonth);
    }

    if ($referenceMonth) {
        $referenceMonth = $referenceMonth->copy()->min($academicYearEndMonth);
        if ($referenceMonth->lt($academicYearStartMonth)) {
            $referenceMonth = null;
        }
    }
}

// The Last 4 Months window is also used as a sensible initial value when a
// user switches to Custom Range for the first time.
$defaultWindowStart = null;
$defaultWindowEnd = $referenceMonth ? $referenceMonth->copy() : null;
if ($defaultWindowEnd && $academicYearStartMonth) {
    $candidateStart = $defaultWindowEnd->copy()
        ->subMonths(3)
        ->startOfMonth();
    $defaultWindowStart = $candidateStart->lt($academicYearStartMonth)
        ? $academicYearStartMonth->copy()
        : $candidateStart;
}

$consolidationStartMonth = null;
$consolidationEndMonth = null;
$consolidationMonthsIncluded = 0;
$consolidationMode = 'rolling';

if ($selectedConsolidationPeriod === 'full_year') {
    $consolidationMode = 'academic_year';
    if ($academicYearStartMonth && $academicYearEndMonth) {
        $consolidationStartMonth = $academicYearStartMonth->copy();
        $consolidationEndMonth = $academicYearEndMonth->copy();
    }
} elseif ($selectedConsolidationPeriod === 'custom') {
    $consolidationMode = 'custom';

    $customStart = $parseConsolidationMonth($requestedConsolidationFrom) ?? $defaultWindowStart;
    $customEnd = $parseConsolidationMonth($requestedConsolidationTo) ?? $defaultWindowEnd;

    if ($customStart && $customEnd && $academicYearStartMonth && $academicYearEndMonth) {
        $customStart = $customStart->copy()->max($academicYearStartMonth);
        $customEnd = $customEnd->copy()->min($academicYearEndMonth);

        if ($customStart->lte($customEnd)) {
            $consolidationStartMonth = $customStart;
            $consolidationEndMonth = $customEnd;
        } else {
            // Invalid/reversed/out-of-year range: fall back to the latest
            // available Last 4 Months window rather than showing misleading data.
            $consolidationStartMonth = $defaultWindowStart?->copy();
            $consolidationEndMonth = $defaultWindowEnd?->copy();
        }
    }
} else {
    $consolidationMode = 'rolling';
    if ($referenceMonth && $academicYearStartMonth) {
        $consolidationEndMonth = $referenceMonth->copy();
        $candidateStart = $consolidationEndMonth->copy()
            ->subMonths($selectedConsolidationMonths - 1)
            ->startOfMonth();
        $consolidationStartMonth = $candidateStart->lt($academicYearStartMonth)
            ? $academicYearStartMonth->copy()
            : $candidateStart;
    }
}

if ($consolidationStartMonth && $consolidationEndMonth) {
    $consolidationMonthsIncluded = $consolidationStartMonth->diffInMonths($consolidationEndMonth) + 1;
}

$selectedConsolidationCustomFrom = $consolidationStartMonth
    ? $consolidationStartMonth->format('Y-m')
    : ($defaultWindowStart?->format('Y-m') ?? '');
$selectedConsolidationCustomTo = $consolidationEndMonth
    ? $consolidationEndMonth->format('Y-m')
    : ($defaultWindowEnd?->format('Y-m') ?? '');

$academicYearPeriodLabel = ($academicYearStartMonth && $academicYearEndMonth)
    ? $academicYearStartMonth->format('M Y') . ' – ' . $academicYearEndMonth->format('M Y')
    : null;

if ($consolidationMode === 'academic_year') {
    $consolidationWindowDescription = 'Full October–September academic year. Select this option when you need the complete 12-month view.';
} elseif ($consolidationMode === 'custom') {
    $consolidationWindowDescription = 'Custom reporting range within the selected academic year.';
} else {
    $consolidationWindowDescription = 'Recent ' . $selectedConsolidationMonths . '-month window ending at the selected reporting month, limited to the selected academic year.';
}

        /*

        |--------------------------------------------------------------------------

        | 6. CURRENT ROSTER

        |--------------------------------------------------------------------------

        |

        | The latest successful monthly upload defines the current roster.

        |

        */

        $latestRosterUpload = UploadBatch::query()

        ->where('status', 'completed')

        ->where('upload_frequency', 'monthly')

        ->orderByDesc('reporting_date')

        ->orderByDesc('uploaded_at')

        ->orderByDesc('id')

        ->first();

        $currentRosterIds = collect();

        if ($latestRosterUpload) {

            $currentRosterIds = PerformanceRecord::query()

                ->where(

                    'upload_batch_id',

                    $latestRosterUpload->id

                )

                ->whereNotNull('counsellor_id')

                ->whereHas('counsellor', function ($query) use ($accessibleTeamIds) {
                    $query->whereNotIn('name', [

                        'Total',

                        'Grand Total',
                    ]);
                    if ($accessibleTeamIds !== null) {
                        $query->whereIn('team_id', $accessibleTeamIds);
                    }
                })

                ->pluck('counsellor_id')

                ->unique()

                ->values();

        }

        /*

        |--------------------------------------------------------------------------

        | 7. AVAILABLE TEAMS

        |--------------------------------------------------------------------------

        |

        | Team is dependent on Academic Year + Month.

        |

        */

        $availableTeamIds = Counsellor::query()

            ->where('is_active', true)

            ->whereNotNull('team_id')

            ->whereNotIn('name', [
                'Total',
                'Grand Total',
            ])
            ->when($accessibleTeamIds !== null, fn ($query) => $query->whereIn('team_id', $accessibleTeamIds))
            ->distinct()

            ->pluck('team_id')

            ->values();

        $availableTeams = $teams

            ->whereIn('id', $availableTeamIds)

            ->sortBy('name')

            ->values();

        /*

        |--------------------------------------------------------------------------

        | 8. VALIDATE TEAM

        |--------------------------------------------------------------------------

        */

        if (

            $selectedTeamId &&

            !$availableTeams->contains(

                'id',

                (int) $selectedTeamId

            )

        ) {

            $selectedTeamId = null;

        }

        /*

        |--------------------------------------------------------------------------

        | 9. CURRENT COUNSELLORS

        |--------------------------------------------------------------------------

        |

        | These are the people who should appear in the current counsellor

        | roster table.

        |

        */

$counsellorsQuery = Counsellor::query()
    ->with('team')
    ->when($accessibleTeamIds !== null, fn ($query) => $query->whereIn('team_id', $accessibleTeamIds))
    ->whereNotIn('name', [

        'Total',

        'Grand Total',

    ]);

/*

|--------------------------------------------------------------------------

| COUNSELLOR STATUS

|--------------------------------------------------------------------------

|

| Active:

|   Current uploaded roster + active counsellors.

|

| Inactive:

|   Any counsellor explicitly marked inactive.

|   Historical counsellors remain findable.

|

| All:

|   Active current roster + inactive counsellors.

|

|--------------------------------------------------------------------------

*/

if ($selectedCounsellorStatus === 'active') {

    $counsellorsQuery->where('is_active', true);

    if ($currentRosterIds->isNotEmpty()) {

        $counsellorsQuery->whereIn(

            'id',

            $currentRosterIds

        );

    }

} elseif ($selectedCounsellorStatus === 'inactive') {

    $counsellorsQuery->where(

        'is_active',

        false

    );

} else {

    $counsellorsQuery->where(function ($query) use (

        $latestRosterUpload,

        $currentRosterIds

    ) {

        $query

            ->where('is_active', false)

            ->orWhere(function ($activeQuery) use (

                $latestRosterUpload,

                $currentRosterIds

            ) {

                $activeQuery->where(

                    'is_active',

                    true

                );

                if ($currentRosterIds->isNotEmpty()) {

                    $activeQuery->whereIn(

                        'id',

                        $currentRosterIds

                    );

                }

            });

    });

}

if ($selectedTeamId) {

    $counsellorsQuery->where(

        'team_id',

        $selectedTeamId

    );

}

$counsellors = $counsellorsQuery

    ->orderBy('name')

    ->get();

    /*

        |--------------------------------------------------------------------------

        | 10. FILTER-AVAILABLE COUNSELLORS

        |--------------------------------------------------------------------------

        |

        | This list controls the Counsellor filter.

        |

        | A counsellor must belong to the current roster and have matching

        | performance data for the selected Academic Year / Month / Team.

        |

        */

        $filterCounsellorsQuery = Counsellor::query()
            ->with('team')
            ->when($accessibleTeamIds !== null, fn ($query) => $query->whereIn('team_id', $accessibleTeamIds))
            ->whereNotIn('name', [

                'Total',

                'Grand Total',

            ]);

        if ($selectedTeamId) {

            $filterCounsellorsQuery->where(

                'team_id',

                $selectedTeamId

            );

        }

        if ($selectedCounsellorStatus === 'active') {

            $filterCounsellorsQuery->where(

                'is_active',

                true

            );

            if ($currentRosterIds->isNotEmpty()) {

                $filterCounsellorsQuery->whereIn(

                    'id',

                    $currentRosterIds

                );

            }

        } elseif ($selectedCounsellorStatus === 'inactive') {

            $filterCounsellorsQuery->where(

                'is_active',

                false

            );

        }

        $filterCounsellors = $filterCounsellorsQuery

            ->orderBy('name')

            ->get();

        /*

        |--------------------------------------------------------------------------

        | 11. VALIDATE SELECTED COUNSELLOR

        |--------------------------------------------------------------------------

        */

        $selectedCounsellor = null;

        if ($selectedCounsellorId) {

            $selectedCounsellor = $filterCounsellors->firstWhere(

                'id',

                (int) $selectedCounsellorId

            );

            /*

            | If the selected counsellor is invalid for the current filters,

            | clear the selection.

            */

            if (!$selectedCounsellor) {

                $selectedCounsellorId = null;

            }

        }

        /*

        |--------------------------------------------------------------------------

        | 11A. ALLOCATION ADJUSTMENTS

        |--------------------------------------------------------------------------

        |

        | Released amounts leave the original counsellor's operational

        | performance. Only amounts actually allocated are credited to a

        | destination counsellor. Unallocated amounts stay in the source-team

        | unassigned pool and are not credited to anyone.

        |

        | Target and achievement adjustments remain separate. The original

        | PerformanceTarget and DailyApplicationCount rows are never changed.

        |

        */

        $targetReleasedByCounsellorMonth = [];

        $achievementReleasedByCounsellorMonth = [];

        $targetAllocatedByCounsellorMonth = [];

        $achievementAllocatedByCounsellorMonth = [];

        if ($academicYear) {

            $allocationPeriodStart = Carbon::parse(

                $academicYear->start_date

            )->startOfMonth()->toDateString();

            $allocationPeriodEnd = Carbon::parse(

                $academicYear->end_date

            )->startOfMonth()->toDateString();

            // Historical month/year views must not include releases or

            // allocations that happened after the period being reviewed.

            $allocationAsOf = now()->endOfDay();

            $academicYearCutoff = Carbon::parse($academicYear->end_date)->endOfDay();

            if ($academicYearCutoff->lt($allocationAsOf)) {

                $allocationAsOf = $academicYearCutoff;

            }

            if ($selectedMonth !== 'overall') {

                try {

                    $monthCutoff = Carbon::createFromFormat('Y-m', $selectedMonth)

                        ->endOfMonth()

                        ->endOfDay();

                    if ($monthCutoff->lt($allocationAsOf)) {

                        $allocationAsOf = $monthCutoff;

                    }

                } catch (\Throwable $exception) {

                    // Invalid month values are normalised to "overall" above.

                }

            }

            $allocationCutoff = $allocationAsOf->toDateTimeString();

            $releasedBalanceQuery = DB::table('counsellor_unassigned_balances')

                ->where('created_at', '<=', $allocationCutoff)

                ->where('academic_year_id', $academicYear->id)

                ->whereBetween('period_month', [

                    $allocationPeriodStart,

                    $allocationPeriodEnd,

                ]);

            if ($selectedTeamId) {

                $releasedBalanceQuery->where('source_team_id', $selectedTeamId);

            }

            $releasedBalanceRows = $releasedBalanceQuery->get([

                'source_counsellor_id',

                'period_month',

                'balance_type',

                'released_amount',

            ]);

            foreach ($releasedBalanceRows as $balanceRow) {

                $sourceCounsellorId = (int) $balanceRow->source_counsellor_id;

                $monthKey = Carbon::parse($balanceRow->period_month)->format('Y-m');

                $amount = (float) $balanceRow->released_amount;

                if ($balanceRow->balance_type === 'target') {

                    $targetReleasedByCounsellorMonth[$sourceCounsellorId][$monthKey] =

                        ($targetReleasedByCounsellorMonth[$sourceCounsellorId][$monthKey] ?? 0)

                        + $amount;

                } elseif ($balanceRow->balance_type === 'achievement') {

                    $achievementReleasedByCounsellorMonth[$sourceCounsellorId][$monthKey] =

                        ($achievementReleasedByCounsellorMonth[$sourceCounsellorId][$monthKey] ?? 0)

                        + $amount;

                }

            }

            $allocationRowsQuery = DB::table('counsellor_unassigned_allocations as a')

                ->join(

                    'counsellor_unassigned_balances as b',

                    'b.id',

                    '=',

                    'a.balance_id'

                )

                ->where('b.academic_year_id', $academicYear->id)

                ->whereBetween('b.period_month', [

                    $allocationPeriodStart,

                    $allocationPeriodEnd,

                ])

                ->where('b.created_at', '<=', $allocationCutoff)

                ->where('a.created_at', '<=', $allocationCutoff);

            if ($selectedTeamId) {

                // Team filters follow the destination-team snapshot stored at allocation time.

                $allocationRowsQuery->where('a.destination_team_id', $selectedTeamId);

            }

            $allocationRows = $allocationRowsQuery->get([

                'a.destination_counsellor_id',

                'a.amount',

                'b.period_month',

                'b.balance_type',

            ]);

            foreach ($allocationRows as $allocationRow) {

                $destinationCounsellorId = (int) $allocationRow->destination_counsellor_id;

                $monthKey = Carbon::parse($allocationRow->period_month)->format('Y-m');

                $amount = (float) $allocationRow->amount;

                if ($allocationRow->balance_type === 'target') {

                    $targetAllocatedByCounsellorMonth[$destinationCounsellorId][$monthKey] =

                        ($targetAllocatedByCounsellorMonth[$destinationCounsellorId][$monthKey] ?? 0)

                        + $amount;

                } elseif ($allocationRow->balance_type === 'achievement') {

                    $achievementAllocatedByCounsellorMonth[$destinationCounsellorId][$monthKey] =

                        ($achievementAllocatedByCounsellorMonth[$destinationCounsellorId][$monthKey] ?? 0)

                        + $amount;

                }

            }

        }

        // Sum an adjustment for one month, or for the full selected academic year.

        $sumMonthlyAdjustments = static function (

            array $adjustments,

            int $counsellorId,

            ?string $monthKey = null

        ): float {

            $counsellorMonths = $adjustments[$counsellorId] ?? [];

            if ($monthKey !== null) {

                return (float) ($counsellorMonths[$monthKey] ?? 0);

            }

            return (float) array_sum($counsellorMonths);

        };

        $selectedAdjustmentMonth = $selectedMonth === 'overall'

            ? null

            : $selectedMonth;

        /*

        |--------------------------------------------------------------------------

        | 11A. OFFICIAL COUNSELLER TARGETS

        |--------------------------------------------------------------------------

        |

        | Counsellor targets are managed in performance_targets.

        | PerformanceRecord::target is not the source of truth anymore.

        |

        | For a specific month, use that month's monthly counsellor targets.

        | For Overall, consolidate all monthly counsellor targets in the

        | selected academic year per counsellor.

        |

        */

        $counsellorTargetsQuery = PerformanceTarget::query()

            ->where('target_scope', 'monthly_counsellor');

        if ($academicYear) {

            $counsellorTargetsQuery->where(

                'academic_year_id',

                $academicYear->id

            );

        } else {

            $counsellorTargetsQuery->whereRaw('1 = 0');

        }

        if ($selectedTeamId) {

            $counsellorTargetsQuery->where(

                'team_id',

                $selectedTeamId

            );

        }

        if ($selectedMonth !== 'overall') {

            $counsellorTargetsQuery->whereDate(

                'target_month',

                Carbon::createFromFormat(

                    'Y-m',

                    $selectedMonth

                )->startOfMonth()

            );

        }

        $counsellorTargetRecords = $counsellorTargetsQuery

            ->get();

        $counsellorTargetMap = $counsellorTargetRecords

            ->groupBy('counsellor_id')

            ->map(function ($targets) {

                return (float) $targets->sum('target');

            });

        $targetAdjustmentCounsellorIds = collect(array_keys($targetReleasedByCounsellorMonth))

            ->merge(array_keys($targetAllocatedByCounsellorMonth))

            ->unique();

        foreach ($targetAdjustmentCounsellorIds as $targetCounsellorId) {

            $targetCounsellorId = (int) $targetCounsellorId;

            $originalTarget = (float) $counsellorTargetMap->get($targetCounsellorId, 0);

            $releasedTarget = $sumMonthlyAdjustments(

                $targetReleasedByCounsellorMonth,

                $targetCounsellorId,

                $selectedAdjustmentMonth

            );

            $allocatedTarget = $sumMonthlyAdjustments(

                $targetAllocatedByCounsellorMonth,

                $targetCounsellorId,

                $selectedAdjustmentMonth

            );

            $counsellorTargetMap->put(

                $targetCounsellorId,

                $originalTarget - $releasedTarget + $allocatedTarget

            );

        }

        /*

        |--------------------------------------------------------------------------

        | SELECTED COUNSELLOR TARGET BY MONTH

        |--------------------------------------------------------------------------

        |

        | Consolidated performance must see the counsellor's complete

        | academic-year target history, even when the page itself has a

        | specific month selected.

        |

        */

        $selectedCounsellorTargetRecords = collect();

        if ($selectedCounsellorId) {

            $selectedCounsellorTargetQuery = PerformanceTarget::query()

                ->where(

                    'target_scope',

                    'monthly_counsellor'

                )

                ->where(

                    'counsellor_id',

                    $selectedCounsellorId

                );

            if ($academicYear) {

                $selectedCounsellorTargetQuery->where(

                    'academic_year_id',

                    $academicYear->id

                );

            } else {

                $selectedCounsellorTargetQuery->whereRaw(

                    '1 = 0'

                );

            }

            if ($selectedTeamId) {

                $selectedCounsellorTargetQuery->where(

                    'team_id',

                    $selectedTeamId

                );

            }

            $selectedCounsellorTargetRecords =

                $selectedCounsellorTargetQuery->get();

        }

        $selectedCounsellorTargetByMonth =

            $selectedCounsellorTargetRecords

                ->groupBy(function ($target) {

                    return Carbon::parse(

                        $target->target_month

                    )->format('Y-m');

                })

                ->map(function ($targets) {

                    return (float) $targets->sum('target');

                });

        if ($selectedCounsellorId) {

            $selectedTargetCounsellorId = (int) $selectedCounsellorId;

            $selectedTargetMonthKeys = collect($selectedCounsellorTargetByMonth->keys())

                ->merge(array_keys(

                    $targetReleasedByCounsellorMonth[$selectedTargetCounsellorId] ?? []

                ))

                ->merge(array_keys(

                    $targetAllocatedByCounsellorMonth[$selectedTargetCounsellorId] ?? []

                ))

                ->unique();

            foreach ($selectedTargetMonthKeys as $monthKey) {

                $originalTarget = (float) $selectedCounsellorTargetByMonth->get($monthKey, 0);

                $releasedTarget = $sumMonthlyAdjustments(

                    $targetReleasedByCounsellorMonth,

                    $selectedTargetCounsellorId,

                    (string) $monthKey

                );

                $allocatedTarget = $sumMonthlyAdjustments(

                    $targetAllocatedByCounsellorMonth,

                    $selectedTargetCounsellorId,

                    (string) $monthKey

                );

                $selectedCounsellorTargetByMonth->put(

                    $monthKey,

                    $originalTarget - $releasedTarget + $allocatedTarget

                );

            }

        }

        /*

        |--------------------------------------------------------------------------

        | CONSOLIDATED PERFORMANCE — LAST 3 OR 4 MONTHS

        |--------------------------------------------------------------------------

        */

$consolidatedPerformance = collect();
$consolidatedTarget = 0;
$consolidatedAchieved = 0;
$consolidatedPending = 0;
$consolidatedApplications = 0;
$consolidatedAchievementPercentage = 0;
$consolidatedAverageMonthlyPercentage = 0;
$consolidationStartMonthLabel = null;
$consolidationEndMonthLabel = null;

if ($selectedCounsellor && $consolidationStartMonth && $consolidationEndMonth) {
    $consolidatedRecordsQuery = DailyApplicationCount::query()
        ->with(['team', 'counsellor'])
        ->where('counsellor_id', $selectedCounsellor->id)
        ->whereBetween('application_date', [
            $consolidationStartMonth->toDateString(),
            $consolidationEndMonth->copy()->endOfMonth()->toDateString(),
        ])
        ->whereHas('counsellor', function ($query) {
            $query->whereNotIn('name', ['Total', 'Grand Total']);
        });

    if ($academicYear) {
        $consolidatedRecordsQuery
            ->whereDate('application_date', '>=', $academicYear->start_date)
            ->whereDate('application_date', '<=', $academicYear->end_date);
    }

    if ($selectedTeamId) {
        $consolidatedRecordsQuery->where('team_id', $selectedTeamId);
    }

    $consolidatedRecords = $consolidatedRecordsQuery
        ->orderBy('application_date')
        ->get();

    $consolidatedRecordsByMonth = $consolidatedRecords->groupBy(function ($record) {
        return Carbon::parse($record->application_date)->format('Y-m');
    });

    // Build every month in the selected window, even when no application row
    // exists for that month. This keeps target-only months visible as zero achievement.
    $consolidationMonthKeys = collect();
    $monthCursor = $consolidationStartMonth->copy()->startOfMonth();
    $monthLimit = $consolidationEndMonth->copy()->startOfMonth();

    while ($monthCursor->lte($monthLimit)) {
        $consolidationMonthKeys->push($monthCursor->format('Y-m'));
        $monthCursor->addMonth();
    }

    $consolidatedPerformance = $consolidationMonthKeys
        ->map(function ($monthKey) use (
            $consolidatedRecordsByMonth,
            $selectedCounsellorTargetByMonth,
            $selectedCounsellor,
            $sumMonthlyAdjustments,
            $achievementReleasedByCounsellorMonth,
            $achievementAllocatedByCounsellorMonth
        ) {
            $monthRecords = $consolidatedRecordsByMonth->get($monthKey, collect());
            $monthDate = Carbon::createFromFormat('Y-m', $monthKey)->startOfMonth();
            $target = (float) ($selectedCounsellorTargetByMonth->get($monthKey, 0));
            $originalAchieved = (float) $monthRecords->sum('application_count');

            $releasedAchievement = $sumMonthlyAdjustments(
                $achievementReleasedByCounsellorMonth,
                (int) $selectedCounsellor->id,
                $monthKey
            );
            $allocatedAchievement = $sumMonthlyAdjustments(
                $achievementAllocatedByCounsellorMonth,
                (int) $selectedCounsellor->id,
                $monthKey
            );

            $achieved = max(0, $originalAchieved - $releasedAchievement + $allocatedAchievement);
            $pending = max($target - $achieved, 0);
            $percentage = $target > 0 ? round(($achieved / $target) * 100, 1) : 0;

            if ($percentage >= 90) {
                $status = 'Top';
            } elseif ($percentage >= 60) {
                $status = 'Needs Improvement';
            } elseif ($target > 0) {
                $status = 'At Risk';
            } else {
                $status = 'No Data';
            }

            return [
                'month_key' => $monthKey,
                'month' => $monthDate->format('F Y'),
                'target' => $target,
                'target_90' => round($target * 0.90, 2),
                'achieved' => $achieved,
                'pending' => $pending,
                'applications' => $achieved,
                'achievement_percentage' => $percentage,
                'status' => $status,
            ];
        })
        ->values();

    $consolidatedTarget = (float) $consolidatedPerformance->sum('target');
    $consolidatedAchieved = (float) $consolidatedPerformance->sum('achieved');
    $consolidatedPending = (float) $consolidatedPerformance->sum('pending');
    $consolidatedApplications = (float) $consolidatedPerformance->sum('applications');
    $consolidatedAchievementPercentage = $consolidatedTarget > 0
        ? round(($consolidatedAchieved / $consolidatedTarget) * 100, 1)
        : 0;

    $monthsWithTarget = $consolidatedPerformance->filter(function ($row) {
        return $row['target'] > 0;
    });
    $consolidatedAverageMonthlyPercentage = $monthsWithTarget->isNotEmpty()
        ? round($monthsWithTarget->avg('achievement_percentage'), 1)
        : 0;

    $consolidationStartMonthLabel = $consolidationStartMonth->format('M Y');
    $consolidationEndMonthLabel = $consolidationEndMonth->format('M Y');
}

        /*

        |--------------------------------------------------------------------------

        | 12. PERFORMANCE QUERY

        |--------------------------------------------------------------------------

        |

        | Historical performance is intentionally NOT restricted to the

        | current roster.

        |

        */

        $performanceQuery = DailyApplicationCount::query()

    ->with([

        'counsellor',

        'team',

    ])

            ->whereHas('counsellor', function ($query) {

                $query->whereNotIn('name', [

                    'Total',

                    'Grand Total',

                ]);

            });

        if ($academicYear) {

    $performanceQuery

        ->whereDate(

            'application_date',

            '>=',

            $academicYear->start_date

        )

        ->whereDate(

            'application_date',

            '<=',

            $academicYear->end_date

        );

}

        if ($selectedMonth !== 'overall') {

    $performanceMonth =

        Carbon::createFromFormat(

            'Y-m',

            $selectedMonth

        );

    $performanceQuery

        ->whereDate(

            'application_date',

            '>=',

            $performanceMonth

                ->copy()

                ->startOfMonth()

                ->toDateString()

        )

        ->whereDate(

            'application_date',

            '<=',

            $performanceMonth

                ->copy()

                ->endOfMonth()

                ->toDateString()

        );

}

        if ($selectedTeamId) {

            $performanceQuery->where(

                'team_id',

                $selectedTeamId

            );

        }

        if ($selectedCounsellor) {

            $performanceQuery->where(

                'counsellor_id',

                $selectedCounsellor->id

            );

        } else {

            // The detailed performance collection is only used when one

            // counsellor is selected. Keep it empty on the roster overview;

            // its calculation callback depends on a selected counsellor ID.

            $performanceQuery->whereRaw('1 = 0');

        }

        $records = $performanceQuery

    ->orderByDesc('application_date')

    ->get();

        /*

        |--------------------------------------------------------------------------

        | 13. SELECTED COUNSELLOR PERFORMANCE

        |--------------------------------------------------------------------------

        */

        $performance = $records

    ->groupBy(function ($record) {

        return Carbon::parse(

            $record->application_date

        )->format('Y-m');

    })

            ->map(function ($monthRecords) use (

                $selectedCounsellorTargetByMonth,

                $selectedCounsellor,

                $sumMonthlyAdjustments,

                $achievementReleasedByCounsellorMonth,

                $achievementAllocatedByCounsellorMonth

            ) {

                $monthKey = Carbon::parse(

    $monthRecords->first()->application_date

)->format('Y-m');

                $target = (float) (

                    $selectedCounsellorTargetByMonth[$monthKey] ?? 0

                );

                $originalAchieved = (float) $monthRecords->sum('application_count');

                $releasedAchievement = $sumMonthlyAdjustments(

                    $achievementReleasedByCounsellorMonth,

                    (int) $selectedCounsellor->id,

                    $monthKey

                );

                $allocatedAchievement = $sumMonthlyAdjustments(

                    $achievementAllocatedByCounsellorMonth,

                    (int) $selectedCounsellor->id,

                    $monthKey

                );

                $achieved = max(

                    0,

                    $originalAchieved - $releasedAchievement + $allocatedAchievement

                );

                $pending = max(

                    $target - $achieved,

                    0

                );

                $percentage = $target > 0

                    ? round(

                        ($achieved / $target) * 100,

                        1

                    )

                    : 0;

                /*

                | Business rule:

                | total_applications = paid_applications = achieved

                */

                $applications = $achieved;

                if ($percentage >= 90) {

                    $status = 'Top';

                } elseif ($percentage >= 60) {

                    $status = 'Needs Improvement';

                } else {

                    $status = 'At Risk';

                }

                $latestRecord = $monthRecords

    ->sortByDesc('application_date')

    ->first();

                return [

                    'month' => Carbon::parse(

    $latestRecord->application_date

)->format('F Y'),

'reporting_date' =>

    $latestRecord->application_date,

                    'target' =>

                        $target,

                    'target_90' =>

                        round($target * 0.90, 2),

                    'achieved' =>

                        $achieved,

                    'pending' =>

                        $pending,

                    'applications' =>

                        $applications,

                    'achievement_percentage' =>

                        $percentage,

                    'status' =>

                        $status,

                ];

            })

            ->sortByDesc('reporting_date')

            ->values();

        /*

        |--------------------------------------------------------------------------

        | 14. SELECTED COUNSELLOR SUMMARY

        |--------------------------------------------------------------------------

        */

        $totalTarget = (float) $performance->sum('target');

        $totalAchieved = (float) $performance->sum('achieved');

        $totalPending = (float) $performance->sum('pending');

        $totalApplications = (float) $performance->sum('applications');

        $achievementPercentage = $totalTarget > 0

            ? round(

                ($totalAchieved / $totalTarget) * 100,

                1

            )

            : 0;

        /*

        |--------------------------------------------------------------------------

        | 15. CURRENT COUNSELLOR TABLE PERFORMANCE

        |--------------------------------------------------------------------------

        |

        | IMPORTANT:

        | We start from the CURRENT counsellor roster.

        |

        | Therefore a current counsellor with no record for the selected

        | period is still visible in the table with zero performance.

        |

        */

        $tableQuery = DailyApplicationCount::query()

    ->whereNotNull('counsellor_id')

    ->whereHas('counsellor', function ($query) {

        $query->whereNotIn('name', [

            'Total',

            'Grand Total',

        ]);

    });

        if ($academicYear) {

    $tableQuery

        ->whereDate(

            'application_date',

            '>=',

            $academicYear->start_date

        )

        ->whereDate(

            'application_date',

            '<=',

            $academicYear->end_date

        );

}

        if ($selectedMonth !== 'overall') {

    $tableMonth =

        Carbon::createFromFormat(

            'Y-m',

            $selectedMonth

        );

    $tableQuery

        ->whereDate(

            'application_date',

            '>=',

            $tableMonth

                ->copy()

                ->startOfMonth()

                ->toDateString()

        )

        ->whereDate(

            'application_date',

            '<=',

            $tableMonth

                ->copy()

                ->endOfMonth()

                ->toDateString()

        );

}

        if ($selectedTeamId) {

            $tableQuery->where(

                'team_id',

                $selectedTeamId

            );

        }

        if ($currentRosterIds->isNotEmpty()) {

            $tableQuery->whereIn(

                'counsellor_id',

                $currentRosterIds

            );

        }

        $tableRecords = $tableQuery

            ->with([

                'counsellor',

                'team',

            ])

            ->get();

        $recordsByCounsellor = $tableRecords

            ->groupBy('counsellor_id');

        /*

        |--------------------------------------------------------------------------

        | 16. BUILD CURRENT COUNSELLOR TABLE

        |--------------------------------------------------------------------------

        */

        $counsellorRows = $counsellors

            ->map(function ($counsellor) use (

                $recordsByCounsellor,

                $counsellorTargetMap,

                $sumMonthlyAdjustments,

                $achievementReleasedByCounsellorMonth,

                $achievementAllocatedByCounsellorMonth,

                $selectedAdjustmentMonth

            ) {

                $counsellorRecords =

                    $recordsByCounsellor->get(

                        $counsellor->id,

                        collect()

                    );

                $target = (float) (

                    $counsellorTargetMap[$counsellor->id] ?? 0

                );

                $originalAchieved = (float) $counsellorRecords->sum(

                    'application_count'

                );

                $releasedAchievement = $sumMonthlyAdjustments(

                    $achievementReleasedByCounsellorMonth,

                    (int) $counsellor->id,

                    $selectedAdjustmentMonth

                );

                $allocatedAchievement = $sumMonthlyAdjustments(

                    $achievementAllocatedByCounsellorMonth,

                    (int) $counsellor->id,

                    $selectedAdjustmentMonth

                );

                $achieved = max(

                    0,

                    $originalAchieved - $releasedAchievement + $allocatedAchievement

                );

                $pending = max(

                    $target - $achieved,

                    0

                );

                $percentage = $target > 0

                    ? round(

                        ($achieved / $target) * 100,

                        1

                    )

                    : 0;

                /*

                | Business rule:

                | Applications = Achieved.

                */

                $applications = $achieved;

                if ($percentage >= 90) {

                    $status = 'Top';

                } elseif ($percentage >= 60) {

                    $status = 'Needs Improvement';

                } elseif ($target > 0) {

                    $status = 'At Risk';

                } else {

                    $status = 'No Data';

                }

                return [

                    'counsellor' =>

                        $counsellor,

                    'team' =>

                        $counsellor->team,

                    'target' =>

                        $target,

                    'achieved' =>

                        $achieved,

                    'pending' =>

                        $pending,

                    'applications' =>

                        $applications,

                    'percentage' =>

                        $percentage,

                    'status' =>

                        $status,

                ];

            })

            ->sortBy([

                [

                    'percentage',

                    'desc',

                ],

                [

                    'counsellor.name',

                    'asc',

                ],

            ])

            ->values();

        /*

|--------------------------------------------------------------------------

| 17. SELECTED COUNSELLOR RANK + ZONE

|--------------------------------------------------------------------------

|

| Rank is calculated from the current counsellor roster and the

| currently selected reporting period.

|

| Zone:

|     Green = 90%+

|     Amber = 60%–89.99%

|     Red   = below 60%

|

*/

$selectedCounsellorRank = null;

$selectedCounsellorZone = null;

$selectedCounsellorPercentage = null;

if ($selectedCounsellor) {

    $selectedCounsellorIndex =

        $counsellorRows->search(

            function ($row) use (

                $selectedCounsellor

            ) {

                return (int)

                    $row['counsellor']->id

                    === (int)

                    $selectedCounsellor->id;

            }

        );

    if (

        $selectedCounsellorIndex !== false

    ) {

        $selectedCounsellorRank =

            $selectedCounsellorIndex + 1;

        $selectedCounsellorPercentage =

            (float)

            $counsellorRows[

                $selectedCounsellorIndex

            ]['percentage'];

        if (

            $selectedCounsellorPercentage >= 90

        ) {

            $selectedCounsellorZone =

                'Green';

        } elseif (

            $selectedCounsellorPercentage >= 60

        ) {

            $selectedCounsellorZone =

                'Amber';

        } else {

            $selectedCounsellorZone =

                'Red';

        }

    }

}

// Filter the displayed roster without changing performance calculations.

if ($selectedPerformanceZone !== 'all') {

    $counsellorRows = $counsellorRows->filter(

        function ($row) use ($selectedPerformanceZone) {

            $percentage = (float) ($row['percentage'] ?? 0);

            $zone = ($row['status'] ?? null) === 'No Data'

    ? 'no_data'

    : (

        $percentage >= 90

            ? 'green'

            : ($percentage >= 60 ? 'amber' : 'red')

    );

            return $zone === $selectedPerformanceZone;

        }

    );

}

$counsellorRows = $counsellorRows->values();

// Grand total applications for the counsellors currently displayed.

$tableApplicationsGrandTotal = (int) $counsellorRows->sum('applications');

        /*

        |--------------------------------------------------------------------------

        | 17. TABLE SUMMARY

        |--------------------------------------------------------------------------

        */

        $tableCounsellorCount =

            $counsellorRows->count();

        $topCount =

            $counsellorRows

                ->where('status', 'Top')

                ->count();

        $improvementCount =

            $counsellorRows

                ->where('status', 'Needs Improvement')

                ->count();

        $riskCount =

            $counsellorRows

                ->where('status', 'At Risk')

                ->count();

        /*

        |--------------------------------------------------------------------------

        | 18. RETURN NEW COUNSELLORS VIEW

        |--------------------------------------------------------------------------

        */

        if ($request->routeIs('counsellors.export')) {

            $periodLabel = $selectedMonth === 'overall'
                ? 'Overall Academic Year'
                : Carbon::createFromFormat('Y-m', $selectedMonth)->format('F Y');

            $teamLabel = $selectedTeamId
                ? ($availableTeams->firstWhere('id', (int) $selectedTeamId)?->name ?? 'All CC Teams')
                : 'All CC Teams';

            $zoneLabel = match ($selectedPerformanceZone) {
                'green' => 'Green (90%+)',
                'amber' => 'Amber (60%–89.9%)',
                'red' => 'Red (Below 60%)',
                'no_data' => 'No Data',
                default => 'All Zones',
            };

            $rosterLabel = match ($selectedCounsellorStatus) {
                'inactive' => 'Inactive Counsellors',
                'all' => 'All Counsellors',
                default => 'Active Counsellors',
            };

            $filters = [
                'academic_year' => $academicYear?->name ?? 'Not selected',
                'period' => $periodLabel,
                'cc_team' => $teamLabel,
                'counsellor' => $selectedCounsellor?->name ?? 'All Counsellors',
                'roster' => $rosterLabel,
                'performance_zone' => $zoneLabel,
                'generated_at' => now()->format('d M Y, h:i A'),
            ];

            $fileName = 'counsellors-performance-' . now()->format('Ymd-His') . '.xlsx';

            return Excel::download(
                new CounsellorsPerformanceExport($counsellorRows->values()->all(), $filters),
                $fileName
            );
        }

        return view(

            'counsellors',

            [

                'academicYears' =>

                    $academicYears,

                'teams' =>

                    $teams,

                'availableTeams' =>

                    $availableTeams,

                'academicYear' =>

                    $academicYear,

                'selectedAcademicYearId' =>

                    $academicYear?->id,

                'selectedMonth' =>

                    $selectedMonth,

                'selectedTeamId' =>

                    $selectedTeamId,

                'selectedCounsellorStatus' =>

                    $selectedCounsellorStatus,

                'selectedPerformanceZone' =>

                    $selectedPerformanceZone,

                'selectedCounsellorId' =>

                    $selectedCounsellorId,

                'selectedCounsellor' =>

                    $selectedCounsellor,

                'counsellors' =>

                    $counsellors,
'filterCounsellors' =>

                    $filterCounsellors,

                'availableMonths' =>

                    $availableMonths,

                'performance' =>

                    $performance,

                'totalTarget' =>

                    $totalTarget,

                'totalAchieved' =>

                    $totalAchieved,

                'totalPending' =>

                    $totalPending,

                'totalApplications' =>

                    $totalApplications,

                'achievementPercentage' =>

                    $achievementPercentage,

                'counsellorRows' =>

                    $counsellorRows,

                'tableApplicationsGrandTotal' =>

                    $tableApplicationsGrandTotal,

                'tableCounsellorCount' =>

                    $tableCounsellorCount,

                'topCount' =>

                    $topCount,

                'improvementCount' =>

                    $improvementCount,

                'riskCount' =>

                    $riskCount,

                'latestRosterUpload' =>

                    $latestRosterUpload,

                'currentRosterIds' =>

                    $currentRosterIds,

                'selectedConsolidationMonths' =>

                    $selectedConsolidationMonths,

                'selectedConsolidationPeriod' =>

                    $selectedConsolidationPeriod,

                'selectedConsolidationCustomFrom' =>

                    $selectedConsolidationCustomFrom,

                'selectedConsolidationCustomTo' =>

                    $selectedConsolidationCustomTo,

                'consolidationStartMonthLabel' =>

                    $consolidationStartMonthLabel,

                'consolidationEndMonthLabel' =>

                    $consolidationEndMonthLabel,

                'consolidationMonthsIncluded' =>

                    $consolidationMonthsIncluded,

                'consolidationMode' =>

                    $consolidationMode,

                'academicYearPeriodLabel' =>

                    $academicYearPeriodLabel,

                'consolidationWindowDescription' =>

                    $consolidationWindowDescription,

                'consolidatedPerformance' =>

                    $consolidatedPerformance,

                'consolidatedTarget' =>

                    $consolidatedTarget,

                'consolidatedAchieved' =>

                    $consolidatedAchieved,

                'consolidatedPending' =>

                    $consolidatedPending,

                'consolidatedApplications' =>

                    $consolidatedApplications,

                'consolidatedAchievementPercentage' =>

                    $consolidatedAchievementPercentage,

                'consolidatedAverageMonthlyPercentage' =>

                    $consolidatedAverageMonthlyPercentage,

                'selectedCounsellorRank' =>

                    $selectedCounsellorRank,

                'selectedCounsellorZone' =>

                    $selectedCounsellorZone,

                'selectedCounsellorPercentage' =>

                    $selectedCounsellorPercentage,

            ]

        );

    }

        /**
     * Backward-compatible aliases for the old counsellors Call to Desk routes.
     * The feature UI and actual implementation now live in Support Centre.
     */
    public function sendDeskCall(Request $request, Counsellor $counsellor): \Illuminate\Http\RedirectResponse
    {
        return app(\App\Http\Controllers\CallToDeskController::class)->sendDeskCall($request, $counsellor);
    }

    public function sendBulkDeskCall(Request $request): \Illuminate\Http\RedirectResponse
    {
        return app(\App\Http\Controllers\CallToDeskController::class)->sendBulkDeskCall($request);
    }

    public function deskCallStatuses(Request $request): JsonResponse
    {
        return app(\App\Http\Controllers\CallToDeskController::class)->deskCallStatuses($request);
    }

public function offboard(

    Request $request,

    \App\Models\Counsellor $counsellor,

    CounsellorOffboardingService $offboardingService

): \Illuminate\Http\RedirectResponse {

    $validated = $request->validate([

        'reason' => [

            'nullable',

            'string',

            'max:2000',

        ],

    ]);

    $actor = $request->user();

    abort_unless(

        $actor instanceof \App\Models\User,

        403

    );

    $summary = $offboardingService->offboard(

        $counsellor,

        $actor,

        $validated['reason'] ?? null

    );

    $message = sprintf(

        '%s has been successfully offboarded. Released target: %s; released applications: %s; linked logins disabled: %s.',

        $summary['counsellor_name'],

        number_format($summary['released_target']),

        number_format($summary['released_achievement']),

        number_format($summary['disabled_login_count'])

    );

    return redirect()

    ->route('users')

    ->with('success', $message);

}

/**

 * Direct counsellor status toggling is disabled.

 *

 * Deactivation must use the controlled offboarding workflow.

 */

public function toggleStatus(

    \App\Models\Counsellor $counsellor

): \Illuminate\Http\RedirectResponse {

    abort(

        403,

        'Direct counsellor status changes are disabled. Use the Super Admin offboarding workflow.'

    );

}

}
