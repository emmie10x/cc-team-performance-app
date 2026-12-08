<?php

namespace App\Services;

use App\Models\AcademicYear;
use App\Models\Counsellor;
use App\Models\CounsellorTlAssignment;
use App\Models\CounsellorUnassignedBalance;
use App\Models\DailyApplicationCount;
use App\Models\PerformanceTarget;
use Carbon\Carbon;
use Illuminate\Support\Collection;

/**
 * Shared, month-attributed TL portfolio calculations for role dashboards.
 *
 * Membership is resolved only from counsellor_tl_assignments. Existing CC
 * team membership and team-scoped reporting are deliberately not changed.
 */
class TlPortfolioService
{
    /**
     * Build a TL's counsellor-level portfolio for an academic year, one month,
     * or a date range. Targets remain monthly values for each intersecting
     * month; achievement is limited to the requested dates and today's cutoff.
     *
     * @return array{
     *   summary: array{counsellors:int,target:float,achieved:float,gap:float,ahead:float,percentage:float},
     *   counsellors: Collection,
     *   period_from: string,
     *   period_to: string
     * }
     */
    public function forTl(
        int $tlUserId,
        AcademicYear $academicYear,
        ?string $monthKey = null,
        ?Carbon $rangeStart = null,
        ?Carbon $rangeEnd = null
    ): array {
        $now = Carbon::now(config('app.timezone', 'Asia/Kolkata'));
        $yearStart = Carbon::parse($academicYear->start_date)->startOfMonth();
        $yearEnd = Carbon::parse($academicYear->end_date)->endOfDay();

        $from = $rangeStart
            ? $rangeStart->copy()->startOfDay()
            : $yearStart->copy();
        $to = $rangeEnd
            ? $rangeEnd->copy()->endOfDay()
            : $yearEnd->copy();

        if ($monthKey !== null && $monthKey !== '') {
            try {
                $monthDate = Carbon::createFromFormat('Y-m', $monthKey)->startOfMonth();
                $from = $monthDate->copy();
                $to = $monthDate->copy()->endOfMonth()->endOfDay();
            } catch (\Throwable $e) {
                $from = $yearStart->copy();
                $to = $yearEnd->copy();
            }
        }

        if ($from->lt($yearStart)) {
            $from = $yearStart->copy();
        }
        if ($to->gt($yearEnd)) {
            $to = $yearEnd->copy();
        }

        if ($to->lt($from)) {
            return $this->emptyResult($from, $to);
        }

        $queryStart = $from->copy()->startOfMonth();
        $queryEnd = $to->copy()->endOfMonth();

        $assignmentRows = CounsellorTlAssignment::query()
            ->where('tl_user_id', $tlUserId)
            ->whereDate('effective_from', '<=', $queryEnd->toDateString())
            ->where(function ($query) use ($queryStart) {
                $query->whereNull('effective_to')
                    ->orWhereDate('effective_to', '>=', $queryStart->toDateString());
            })
            ->whereNull('cancelled_at')
            ->orderBy('effective_from')
            ->get();

        if ($assignmentRows->isEmpty()) {
            return $this->emptyResult($from, $to);
        }

        $targetRows = PerformanceTarget::query()
            ->where('academic_year_id', $academicYear->id)
            ->where('target_scope', 'monthly_counsellor')
            ->whereBetween('target_month', [
                $queryStart->toDateString(),
                $queryEnd->toDateString(),
            ])
            ->get(['id', 'counsellor_id', 'target_month', 'target']);

        $actualQueryEnd = $to->copy();
        if ($actualQueryEnd->gt($now)) {
            $actualQueryEnd = $now->copy();
        }

        $dailyRows = collect();
        if ($actualQueryEnd->gte($from)) {
            $dailyRows = DailyApplicationCount::query()
                ->whereBetween('application_date', [
                    $from->toDateString(),
                    $actualQueryEnd->toDateString(),
                ])
                ->get(['id', 'counsellor_id', 'application_date', 'application_count']);
        }

        $balances = CounsellorUnassignedBalance::query()
            ->with('allocations')
            ->where('academic_year_id', $academicYear->id)
            ->whereBetween('period_month', [
                $queryStart->toDateString(),
                $queryEnd->toDateString(),
            ])
            ->where('created_at', '<=', $now->toDateTimeString())
            ->get();

        $detailTotals = [];
        $uniqueCounsellors = [];
        $totalTarget = 0.0;
        $totalAchieved = 0.0;

        $cursor = $queryStart->copy();
        while ($cursor->lte($queryEnd)) {
            $monthStart = $cursor->copy()->startOfMonth();
            $monthEnd = $cursor->copy()->endOfMonth();
            $monthKeyValue = $monthStart->format('Y-m');

            $periodFrom = $from->gt($monthStart) ? $from->copy() : $monthStart->copy();
            $periodTo = $to->lt($monthEnd) ? $to->copy() : $monthEnd->copy()->endOfDay();
            $cutoff = $periodTo->copy();
            if ($cutoff->gt($now)) {
                $cutoff = $now->copy();
            }

            $monthAssignments = $assignmentRows->filter(function (CounsellorTlAssignment $assignment) use ($monthStart, $monthEnd) {
                $effectiveFrom = Carbon::parse($assignment->effective_from)->startOfDay();
                $effectiveTo = $assignment->effective_to
                    ? Carbon::parse($assignment->effective_to)->endOfDay()
                    : null;

                // Match the TL Performance page: a counsellor belongs to a
                // TL only when the assignment covers the complete reporting
                // month. Transfers are effective from the first day of the
                // following month, so overlapping mid-month records must not
                // credit the same month to two TLs.
                return $effectiveFrom->lte($monthStart)
                    && (!$effectiveTo || $effectiveTo->gte($monthEnd))
                    && $assignment->cancelled_at === null;
            });

            $counsellorIds = $monthAssignments
                ->pluck('counsellor_id')
                ->map(fn ($id) => (int) $id)
                ->unique()
                ->values();

            if ($counsellorIds->isEmpty()) {
                $cursor->addMonth();
                continue;
            }

            $counsellorLookup = $counsellorIds->flip();
            $monthTargets = $targetRows
                ->filter(fn ($target) => Carbon::parse($target->target_month)->format('Y-m') === $monthKeyValue)
                ->groupBy(fn ($target) => (int) $target->counsellor_id);

            $monthAchievements = $dailyRows
                ->filter(function ($row) use ($monthKeyValue, $periodFrom, $cutoff) {
                    $date = Carbon::parse($row->application_date);
                    return $date->format('Y-m') === $monthKeyValue
                        && $cutoff->gte($periodFrom)
                        && $date->gte($periodFrom)
                        && $date->lte($cutoff);
                })
                ->groupBy(fn ($row) => (int) $row->counsellor_id);

            $monthBalances = $balances->filter(function ($balance) use ($monthKeyValue, $cutoff, $periodFrom) {
                if (!$balance->created_at || $cutoff->lt($periodFrom)) {
                    return false;
                }

                return Carbon::parse($balance->period_month)->format('Y-m') === $monthKeyValue
                    && Carbon::parse($balance->created_at)->lte($cutoff);
            });

            $releasedTargets = [];
            $allocatedTargets = [];
            $releasedAchievements = [];
            $allocatedAchievements = [];

            foreach ($monthBalances as $balance) {
                $sourceId = (int) $balance->source_counsellor_id;
                $releasedAmount = (float) $balance->released_amount;

                if ($counsellorLookup->has($sourceId)) {
                    if ($balance->balance_type === CounsellorUnassignedBalance::TYPE_TARGET) {
                        $releasedTargets[$sourceId] = ($releasedTargets[$sourceId] ?? 0) + $releasedAmount;
                    } elseif ($balance->balance_type === CounsellorUnassignedBalance::TYPE_ACHIEVEMENT) {
                        $releasedAchievements[$sourceId] = ($releasedAchievements[$sourceId] ?? 0) + $releasedAmount;
                    }
                }

                foreach ($balance->allocations as $allocation) {
                    if (!$allocation->created_at || Carbon::parse($allocation->created_at)->gt($cutoff)) {
                        continue;
                    }

                    $destinationId = (int) $allocation->destination_counsellor_id;
                    if (!$counsellorLookup->has($destinationId)) {
                        continue;
                    }

                    $allocationAmount = (float) $allocation->amount;
                    if ($balance->balance_type === CounsellorUnassignedBalance::TYPE_TARGET) {
                        $allocatedTargets[$destinationId] = ($allocatedTargets[$destinationId] ?? 0) + $allocationAmount;
                    } elseif ($balance->balance_type === CounsellorUnassignedBalance::TYPE_ACHIEVEMENT) {
                        $allocatedAchievements[$destinationId] = ($allocatedAchievements[$destinationId] ?? 0) + $allocationAmount;
                    }
                }
            }

            foreach ($counsellorIds as $counsellorId) {
                $counsellorId = (int) $counsellorId;
                $baseTarget = (float) $monthTargets->get($counsellorId, collect())->sum('target');
                $baseAchieved = (float) $monthAchievements->get($counsellorId, collect())->sum('application_count');

                $target = max(0, $baseTarget
                    - (float) ($releasedTargets[$counsellorId] ?? 0)
                    + (float) ($allocatedTargets[$counsellorId] ?? 0));
                $achieved = max(0, $baseAchieved
                    - (float) ($releasedAchievements[$counsellorId] ?? 0)
                    + (float) ($allocatedAchievements[$counsellorId] ?? 0));

                $detailTotals[$counsellorId] ??= [
                    'target' => 0.0,
                    'achieved' => 0.0,
                    'months_assigned' => 0,
                ];
                $detailTotals[$counsellorId]['target'] += $target;
                $detailTotals[$counsellorId]['achieved'] += $achieved;
                $detailTotals[$counsellorId]['months_assigned']++;
                $uniqueCounsellors[$counsellorId] = true;

                $totalTarget += $target;
                $totalAchieved += $achieved;
            }

            $cursor->addMonth();
        }

        $counsellors = Counsellor::query()
            ->with('team:id,name')
            ->whereIn('id', array_keys($detailTotals))
            ->orderBy('name')
            ->get()
            ->map(function (Counsellor $counsellor) use ($detailTotals) {
                $row = $detailTotals[(int) $counsellor->id] ?? [
                    'target' => 0,
                    'achieved' => 0,
                    'months_assigned' => 0,
                ];
                $target = (float) $row['target'];
                $achieved = (float) $row['achieved'];

                return [
                    'id' => (int) $counsellor->id,
                    'name' => $counsellor->name,
                    'team' => $counsellor->team?->name ?? '—',
                    'is_active' => (bool) $counsellor->is_active,
                    'target' => $target,
                    'achieved' => $achieved,
                    'gap' => max(0, $target - $achieved),
                    'percentage' => $target > 0 ? round(($achieved / $target) * 100, 2) : 0,
                    'months_assigned' => (int) $row['months_assigned'],
                ];
            })
            ->sort(function (array $a, array $b) {
                return [$b['percentage'], $b['achieved'], $a['name']]
                    <=> [$a['percentage'], $a['achieved'], $b['name']];
            })
            ->values();

        $percentage = $totalTarget > 0 ? round(($totalAchieved / $totalTarget) * 100, 2) : 0.0;

        return [
            'summary' => [
                'counsellors' => count($uniqueCounsellors),
                'target' => $totalTarget,
                'achieved' => $totalAchieved,
                'gap' => max(0, $totalTarget - $totalAchieved),
                'ahead' => max(0, $totalAchieved - $totalTarget),
                'percentage' => $percentage,
            ],
            'counsellors' => $counsellors,
            'period_from' => $from->toDateString(),
            'period_to' => $to->toDateString(),
        ];
    }

    private function emptyResult(Carbon $from, Carbon $to): array
    {
        return [
            'summary' => [
                'counsellors' => 0,
                'target' => 0.0,
                'achieved' => 0.0,
                'gap' => 0.0,
                'ahead' => 0.0,
                'percentage' => 0.0,
            ],
            'counsellors' => collect(),
            'period_from' => $from->toDateString(),
            'period_to' => $to->toDateString(),
        ];
    }
}
