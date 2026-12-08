<?php

namespace App\Http\Controllers;

use App\Models\AcademicYear;
use App\Models\Counsellor;
use App\Models\DailyApplicationCount;
use App\Models\PerformanceTarget;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class TeamPerformanceController extends Controller
{
    /**
     * Counsellor-only team performance view.
     *
     * Shows team-level performance and the logged-in counsellor's standing
     * without exposing individual team-member details.
     */
    public function index(Request $request): View
    {
        $user = $request->user();

        $counsellor = Counsellor::query()
            ->with('team')
            ->whereKey($user->counsellor_id)
            ->where('is_active', true)
            ->first();

        if (!$counsellor || !$counsellor->team_id) {
            abort(403, 'Your account is not linked to an active CC team.');
        }

        $academicYears = AcademicYear::query()
            ->orderByDesc('start_date')
            ->get();

        $selectedAcademicYear = $request->input('academic_year');

        $academicYear = null;

        if ($selectedAcademicYear !== null && $selectedAcademicYear !== '') {
            $academicYear = $academicYears->firstWhere(
                'id',
                (int) $selectedAcademicYear
            );
        }

        if (!$academicYear) {
            $academicYear = $academicYears->first();
        }

        if (!$academicYear) {
            abort(404, 'No academic year is configured yet.');
        }

        $selectedAcademicYear = $academicYear->id;

        $periodOptions = collect([
            [
                'value' => 'overall',
                'label' => 'Overall Academic Year',
            ],
        ]);

        $academicYearStart = Carbon::parse($academicYear->start_date)
            ->startOfMonth();

        $academicYearEnd = Carbon::parse($academicYear->end_date)
            ->startOfMonth();

        for ($cursor = $academicYearStart->copy(); $cursor->lte($academicYearEnd); $cursor->addMonth()) {
            $periodOptions->push([
                'value' => $cursor->format('Y-m'),
                'label' => $cursor->format('F Y'),
            ]);
        }

        $selectedPeriod = $request->input('period', 'overall');

        if (!$periodOptions->contains('value', $selectedPeriod)) {
            $selectedPeriod = 'overall';
        }

        $today = now()->startOfDay();

        $activeCounsellors = Counsellor::query()
            ->where('team_id', $counsellor->team_id)
            ->where('is_active', true)
            ->whereNotIn('name', [
                'Total',
                'Grand Total',
            ])
            ->orderBy('name')
            ->get(['id', 'name']);

        $activeCounsellorIds = $activeCounsellors
            ->pluck('id')
            ->values();

        /*
         * ---------------------------------------------------------------
         * SELECTED PERIOD WINDOW
         * ---------------------------------------------------------------
         */
        if ($selectedPeriod === 'overall') {
            $periodStart = $academicYearStart->copy()->startOfMonth();
            $periodEnd = Carbon::parse($academicYear->end_date)->endOfDay();

            $actualEnd = $periodEnd->copy()->min(now()->endOfDay());

            $teamTarget = (int) PerformanceTarget::query()
                ->where('academic_year_id', $academicYear->id)
                ->where('team_id', $counsellor->team_id)
                ->where('target_scope', 'season_team')
                ->whereNull('counsellor_id')
                ->whereNull('target_month')
                ->sum('target');

            $individualTargets = PerformanceTarget::query()
                ->where('academic_year_id', $academicYear->id)
                ->where('team_id', $counsellor->team_id)
                ->where('target_scope', 'monthly_counsellor')
                ->whereIn('counsellor_id', $activeCounsellorIds)
                ->selectRaw('counsellor_id, SUM(target) as target')
                ->groupBy('counsellor_id')
                ->pluck('target', 'counsellor_id');

            $teamActuals = DailyApplicationCount::query()
                ->whereIn('counsellor_id', $activeCounsellorIds)
                ->whereBetween('application_date', [
                    Carbon::parse($academicYear->start_date)->toDateString(),
                    $actualEnd->toDateString(),
                ])
                ->selectRaw('counsellor_id, SUM(application_count) as achieved')
                ->groupBy('counsellor_id')
                ->pluck('achieved', 'counsellor_id');

            $periodLabel = 'Overall Academic Year';
            $teamTargetSource = 'Seasonal team target';
        } else {
            $periodStart = Carbon::createFromFormat('Y-m', $selectedPeriod)
                ->startOfMonth();

            $periodEnd = $periodStart->copy()->endOfMonth();
            $actualEnd = $periodEnd->copy()->min(now()->endOfDay());

            // The selected month must belong to the chosen academic year.
            if (
                $periodStart->lt($academicYearStart)
                || $periodStart->gt($academicYearEnd)
            ) {
                $selectedPeriod = 'overall';
                $periodStart = $academicYearStart->copy();
                $periodEnd = Carbon::parse($academicYear->end_date)->endOfDay();
                $actualEnd = $periodEnd->copy()->min(now()->endOfDay());

                $teamTarget = (int) PerformanceTarget::query()
                    ->where('academic_year_id', $academicYear->id)
                    ->where('team_id', $counsellor->team_id)
                    ->where('target_scope', 'season_team')
                    ->whereNull('counsellor_id')
                    ->whereNull('target_month')
                    ->sum('target');

                $individualTargets = PerformanceTarget::query()
                    ->where('academic_year_id', $academicYear->id)
                    ->where('team_id', $counsellor->team_id)
                    ->where('target_scope', 'monthly_counsellor')
                    ->whereIn('counsellor_id', $activeCounsellorIds)
                    ->selectRaw('counsellor_id, SUM(target) as target')
                    ->groupBy('counsellor_id')
                    ->pluck('target', 'counsellor_id');

                $teamActuals = DailyApplicationCount::query()
                    ->whereIn('counsellor_id', $activeCounsellorIds)
                    ->whereBetween('application_date', [
                        Carbon::parse($academicYear->start_date)->toDateString(),
                        $actualEnd->toDateString(),
                    ])
                    ->selectRaw('counsellor_id, SUM(application_count) as achieved')
                    ->groupBy('counsellor_id')
                    ->pluck('achieved', 'counsellor_id');

                $periodLabel = 'Overall Academic Year';
                $teamTargetSource = 'Seasonal team target';
            } else {
                $teamTarget = (int) PerformanceTarget::query()
                    ->where('academic_year_id', $academicYear->id)
                    ->where('team_id', $counsellor->team_id)
                    ->where('target_scope', 'monthly_counsellor')
                    ->whereIn('counsellor_id', $activeCounsellorIds)
                    ->whereDate('target_month', $periodStart->toDateString())
                    ->sum('target');

                $individualTargets = PerformanceTarget::query()
                    ->where('academic_year_id', $academicYear->id)
                    ->where('team_id', $counsellor->team_id)
                    ->where('target_scope', 'monthly_counsellor')
                    ->whereIn('counsellor_id', $activeCounsellorIds)
                    ->whereDate('target_month', $periodStart->toDateString())
                    ->pluck('target', 'counsellor_id');

                $teamActuals = DailyApplicationCount::query()
                    ->whereIn('counsellor_id', $activeCounsellorIds)
                    ->whereBetween('application_date', [
                        $periodStart->toDateString(),
                        $actualEnd->toDateString(),
                    ])
                    ->selectRaw('counsellor_id, SUM(application_count) as achieved')
                    ->groupBy('counsellor_id')
                    ->pluck('achieved', 'counsellor_id');

                $periodLabel = $periodStart->format('F Y');
                $teamTargetSource = 'Sum of assigned counsellor monthly targets';
            }
        }

        $teamAchieved = (int) $teamActuals->sum();

        $teamPercentage = $teamTarget > 0
            ? round(($teamAchieved / $teamTarget) * 100, 1)
            : 0;

        $teamRemaining = max($teamTarget - $teamAchieved, 0);

        /*
         * ---------------------------------------------------------------
         * PRIVATE STANDING CALCULATION
         * ---------------------------------------------------------------
         * We calculate every active team member internally, but expose
         * only the logged-in counsellor's own position.
         */
        $standingRows = collect();

        foreach ($activeCounsellorIds as $counsellorId) {
            $target = (int) ($individualTargets[$counsellorId] ?? 0);
            $achieved = (int) ($teamActuals[$counsellorId] ?? 0);

            if ($target <= 0) {
                continue;
            }

            $percentage = round(($achieved / $target) * 100, 2);

            $standingRows->push([
                'id' => (int) $counsellorId,
                'percentage' => $percentage,
            ]);
        }

        $standingRows = $standingRows
            ->sort(function (array $a, array $b) {
                if ($a['percentage'] === $b['percentage']) {
                    return $a['id'] <=> $b['id'];
                }

                return $a['percentage'] < $b['percentage'] ? 1 : -1;
            })
            ->values();

        $rankedTeamCount = $standingRows->count();

        $myRowIndex = $standingRows->search(function (array $row) use ($counsellor) {
            return $row['id'] === (int) $counsellor->id;
        });

        $myTarget = (int) ($individualTargets[$counsellor->id] ?? 0);
        $myAchieved = (int) ($teamActuals[$counsellor->id] ?? 0);

        $myPercentage = $myTarget > 0
            ? round(($myAchieved / $myTarget) * 100, 1)
            : 0;

        $myRank = $myRowIndex === false
            ? null
            : $myRowIndex + 1;

        $teamAveragePercentage = $rankedTeamCount > 0
            ? round(
                $standingRows->avg('percentage'),
                1
            )
            : 0;

        $differenceFromTeamAverage = round(
            $myPercentage - $teamAveragePercentage,
            1
        );

        $standingStatus = match (true) {
            $myRank === null => 'Target pending',
            $myRank === 1 => 'Leading the team',
            $differenceFromTeamAverage > 0 => 'Above team average',
            $differenceFromTeamAverage < 0 => 'Below team average',
            default => 'At team average',
        };

        /*
         * ---------------------------------------------------------------
         * ACADEMIC-YEAR TEAM TREND
         * ---------------------------------------------------------------
         */
        $teamTrend = collect(range(0, 11))
            ->map(function (int $offset) use (
                $academicYearStart,
                $academicYear,
                $counsellor,
                $activeCounsellorIds,
                $today
            ) {
                $month = $academicYearStart->copy()->addMonths($offset);
                $monthKey = $month->format('Y-m');

                $target = (int) PerformanceTarget::query()
                    ->where('academic_year_id', $academicYear->id)
                    ->where('team_id', $counsellor->team_id)
                    ->where('target_scope', 'monthly_counsellor')
                    ->whereIn('counsellor_id', $activeCounsellorIds)
                    ->whereDate('target_month', $month->toDateString())
                    ->sum('target');

                $monthEnd = $month->copy()->endOfMonth();
                $actualEnd = $monthEnd->copy()->min($today->copy()->endOfDay());

                $achieved = 0;

                if ($month->startOfMonth()->lte($actualEnd)) {
                    $achieved = (int) DailyApplicationCount::query()
                        ->whereIn('counsellor_id', $activeCounsellorIds)
                        ->whereBetween('application_date', [
                            $month->toDateString(),
                            $actualEnd->toDateString(),
                        ])
                        ->sum('application_count');
                }

                return [
                    'month' => $month->format('M'),
                    'month_key' => $monthKey,
                    'target' => $target,
                    'achieved' => $achieved,
                    'percentage' => $target > 0
                        ? round(($achieved / $target) * 100, 1)
                        : null,
                ];
            });

        $statusClass = $teamTarget <= 0
            ? 'none'
            : (
                $teamPercentage >= 110
                    ? 'over'
                    : (
                        $teamPercentage >= 90
                            ? 'green'
                            : (
                                $teamPercentage >= 60
                                    ? 'amber'
                                    : 'red'
                            )
                    )
            );

        /*
         * ---------------------------------------------------------------
         * TEAM MEMBER PERFORMANCE SNAPSHOT
         * ---------------------------------------------------------------
         * The Blade deliberately shows names + performance only.
         * Target/achievement are the values for the selected reporting
         * period, using each active counsellor's assigned target.
         */
        $teamMembers = $activeCounsellors
            ->map(function ($member) use (
                $individualTargets,
                $teamActuals
            ) {
                $target = (int) ($individualTargets[$member->id] ?? 0);
                $achieved = (int) ($teamActuals[$member->id] ?? 0);

                if ($target <= 0) {
                    return [
                        'id' => (int) $member->id,
                        'name' => $member->name,
                        'target' => 0,
                        'achieved' => $achieved,
                        'percentage' => null,
                        'status' => 'Target Pending',
                        'statusClass' => 'none',
                    ];
                }

                $percentage = round(
                    ($achieved / $target) * 100,
                    1
                );

                if ($percentage >= 90) {
                    $status = 'Target Achieved';
                    $statusClass = 'good';
                } elseif ($percentage >= 60) {
                    $status = 'Approaching';
                    $statusClass = 'amber';
                } else {
                    $status = 'At Risk';
                    $statusClass = 'risk';
                }

                return [
                    'id' => (int) $member->id,
                    'name' => $member->name,
                    'target' => $target,
                    'achieved' => $achieved,
                    'percentage' => $percentage,
                    'status' => $status,
                    'statusClass' => $statusClass,
                ];
            })
            ->sortByDesc(function (array $row) {
                return $row['percentage'] ?? -1;
            })
            ->values();

        /*
         * ---------------------------------------------------------------
         * TEAM INCENTIVE STATUS
         * ---------------------------------------------------------------
         * Base eligibility starts at 100%; premium starts at 110%.
         * These are presentation variables consumed by the team
         * performance Blade.
         */
        if ($teamTarget <= 0) {
            $teamIncentiveClass = 'none';
            $teamIncentiveLabel = 'Target Pending';
            $teamIncentiveSlab = 'none';
            $teamIncentiveEligible = false;
        } elseif ($teamPercentage >= 110) {
            $teamIncentiveClass = 'premium';
            $teamIncentiveLabel = 'Premium';
            $teamIncentiveSlab = 'slab_2';
            $teamIncentiveEligible = true;
        } elseif ($teamPercentage >= 100) {
            $teamIncentiveClass = 'base';
            $teamIncentiveLabel = 'Base';
            $teamIncentiveSlab = 'slab_1';
            $teamIncentiveEligible = true;
        } else {
            $teamIncentiveClass = 'none';
            $teamIncentiveLabel = 'Not Eligible';
            $teamIncentiveSlab = 'none';
            $teamIncentiveEligible = false;
        }

        // Compatibility alias for the current Team Performance Blade.
        $teamIncentiveStatus = $teamIncentiveLabel;

        $myStatusClass = $myTarget <= 0
            ? 'none'
            : (
                $myPercentage >= 110
                    ? 'over'
                    : (
                        $myPercentage >= 90
                            ? 'green'
                            : (
                                $myPercentage >= 60
                                    ? 'amber'
                                    : 'red'
                            )
                    )
            );

        return view('team-performance', [
            'counsellor' => $counsellor,
            'team' => $counsellor->team,
            'academicYears' => $academicYears,
            'academicYear' => $academicYear,
            'selectedAcademicYear' => $selectedAcademicYear,
            'periodOptions' => $periodOptions,
            'selectedPeriod' => $selectedPeriod,
            'periodLabel' => $periodLabel,
            'teamTargetSource' => $teamTargetSource,
            'teamTarget' => $teamTarget,
            'teamAchieved' => $teamAchieved,
            'teamPercentage' => $teamPercentage,
            'teamRemaining' => $teamRemaining,
            'statusClass' => $statusClass,
            'teamIncentiveClass' => $teamIncentiveClass,
            'teamIncentiveLabel' => $teamIncentiveLabel,
            'teamIncentiveSlab' => $teamIncentiveSlab,
            'teamIncentiveEligible' => $teamIncentiveEligible,
            'teamIncentiveStatus' => $teamIncentiveStatus,
            'teamMembers' => $teamMembers,
            'activeTeamCount' => $activeCounsellorIds->count(),
            'rankedTeamCount' => $rankedTeamCount,
            'myTarget' => $myTarget,
            'myAchieved' => $myAchieved,
            'myPercentage' => $myPercentage,
            'myRank' => $myRank,
            'teamAveragePercentage' => $teamAveragePercentage,
            'differenceFromTeamAverage' => $differenceFromTeamAverage,
            'standingStatus' => $standingStatus,
            'myStatusClass' => $myStatusClass,
            'teamTrend' => $teamTrend,
        ]);
    }
}