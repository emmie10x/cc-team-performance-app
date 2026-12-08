<?php

namespace App\Services;

use App\Models\AcademicYear;
use App\Models\Counsellor;
use App\Models\CounsellorUnassignedBalance;
use App\Models\DailyApplicationCount;
use App\Models\PerformanceTarget;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CounsellorUnassignedBalanceReleaseService
{
    /**
     * Release the full individual monthly target for the current and
     * future academic years, the counsellor's recorded achievements in
     * the current academic year, and any eligible balances previously
     * allocated to this counsellor, into separate team-owned balances.
     *
     * Original PerformanceTarget and DailyApplicationCount rows are never
     * modified or deleted. The offboarding service deactivates the profile
     * and linked login accounts in the same outer transaction.
     */
    public function releaseForOffboarding(
        int $counsellorId,
        User $actor,
        ?string $reason = null
    ): array {
        if ($reason !== null && mb_strlen($reason) > 2000) {
            throw ValidationException::withMessages([
                'reason' => 'The release reason cannot exceed 2000 characters.',
            ]);
        }

        return DB::transaction(function () use ($counsellorId, $actor, $reason) {
            $counsellor = Counsellor::query()
                ->lockForUpdate()
                ->findOrFail($counsellorId);

            if (!$counsellor->is_active) {
                throw ValidationException::withMessages([
                    'counsellor' => 'This counsellor is already inactive.',
                ]);
            }

            $alreadyReleased = CounsellorUnassignedBalance::query()
                ->where('source_counsellor_id', $counsellor->id)
                ->exists();

            if ($alreadyReleased) {
                throw ValidationException::withMessages([
                    'counsellor' => 'Released balances already exist for this counsellor. Review the existing release history before proceeding.',
                ]);
            }

            $today = Carbon::now(config('app.timezone', 'Asia/Kolkata'))->startOfDay();

            $academicYears = AcademicYear::query()
                ->orderBy('start_date')
                ->get();

            $currentYearMatches = $academicYears->filter(function ($academicYear) use ($today) {
                $start = Carbon::parse($academicYear->start_date)->startOfDay();
                $end = Carbon::parse($academicYear->end_date)->endOfDay();

                return $today->greaterThanOrEqualTo($start)
                    && $today->lessThanOrEqualTo($end);
            })->values();

            if ($currentYearMatches->count() !== 1) {
                throw ValidationException::withMessages([
                    'counsellor' => $currentYearMatches->isEmpty()
                        ? 'No configured academic year contains today. Offboarding was cancelled. Configure the current academic year first.'
                        : 'More than one configured academic year contains today. Offboarding was cancelled because the academic-year dates overlap.',
                ]);
            }

            $currentAcademicYear = $currentYearMatches->first();
            $currentYearStart = Carbon::parse($currentAcademicYear->start_date)->startOfDay();
            $currentYearEnd = Carbon::parse($currentAcademicYear->end_date)->endOfDay();

            $academicYearsById = $academicYears->keyBy('id');

            // Current and future academic-year targets are released in full.
            // Completed academic-year targets remain historical records.
            $eligibleAcademicYearIds = $academicYears
                ->filter(function ($academicYear) use ($currentYearStart) {
                    return Carbon::parse($academicYear->start_date)
                        ->startOfDay()
                        ->greaterThanOrEqualTo($currentYearStart);
                })
                ->pluck('id')
                ->all();

            $targets = PerformanceTarget::query()
                ->where('counsellor_id', $counsellor->id)
                ->where('target_scope', 'monthly_counsellor')
                ->whereIn('academic_year_id', $eligibleAcademicYearIds)
                ->orderBy('academic_year_id')
                ->orderBy('target_month')
                ->lockForUpdate()
                ->get();

            // Only current-academic-year achievements are released. Earlier
            // academic-year achievements remain part of historical reporting.
            $dailyRows = DailyApplicationCount::query()
                ->where('counsellor_id', $counsellor->id)
                ->whereBetween('application_date', [
                    $currentYearStart->toDateString(),
                    $today->toDateString(),
                ])
                ->orderBy('application_date')
                ->lockForUpdate()
                ->get();

            $monthlyActuals = [];
            $achievementGroups = [];

            foreach ($dailyRows as $dailyRow) {
                $applicationDate = Carbon::parse($dailyRow->application_date)->startOfDay();

                if (!$dailyRow->team_id) {
                    throw ValidationException::withMessages([
                        'counsellor' => sprintf(
                            'An application record dated %s has no source team. Offboarding was cancelled.',
                            $applicationDate->toDateString()
                        ),
                    ]);
                }

                $applicationCount = (int) $dailyRow->application_count;

                if ($applicationCount < 0) {
                    throw ValidationException::withMessages([
                        'counsellor' => sprintf(
                            'An application record dated %s contains a negative count. Offboarding was cancelled.',
                            $applicationDate->toDateString()
                        ),
                    ]);
                }

                $periodMonth = $applicationDate->copy()->startOfMonth()->toDateString();
                $academicMonthKey = $currentAcademicYear->id . '|' . $periodMonth;
                $teamGroupKey = $academicMonthKey . '|' . $dailyRow->team_id;

                $monthlyActuals[$academicMonthKey] =
                    ($monthlyActuals[$academicMonthKey] ?? 0) + $applicationCount;

                if ($applicationCount === 0) {
                    continue;
                }

                if (!isset($achievementGroups[$teamGroupKey])) {
                    $achievementGroups[$teamGroupKey] = [
                        'academic_year_id' => $currentAcademicYear->id,
                        'source_team_id' => (int) $dailyRow->team_id,
                        'period_month' => $periodMonth,
                        'amount' => 0,
                    ];
                }

                $achievementGroups[$teamGroupKey]['amount'] += $applicationCount;
            }

            // The balance table has a unique key on academic year, source team,
            // source counsellor, month, and balance type. Therefore original
            // targets and previously received target allocations must be
            // combined before inserting, whenever they share that key.
            $targetReleaseGroups = [];
            $achievementReleaseGroups = [];
            $createdBalanceIds = [];
            $releasedTargetTotal = 0;
            $releasedAchievementTotal = 0;

            // Collect original eligible monthly targets by the unique balance key.
            foreach ($targets as $target) {
                $academicYear = $academicYearsById->get($target->academic_year_id);

                if (!$academicYear) {
                    throw ValidationException::withMessages([
                        'counsellor' => 'A monthly target references an academic year that could not be found. Offboarding was cancelled.',
                    ]);
                }

                if (empty($target->target_month)) {
                    throw ValidationException::withMessages([
                        'counsellor' => 'A monthly counsellor target has no target month. Offboarding was cancelled.',
                    ]);
                }

                try {
                    $periodMonth = Carbon::parse($target->target_month)->startOfMonth();
                } catch (\Throwable $exception) {
                    throw ValidationException::withMessages([
                        'counsellor' => 'A monthly counsellor target has an invalid target month. Offboarding was cancelled.',
                    ]);
                }

                $academicYearStart = Carbon::parse($academicYear->start_date)->startOfMonth();
                $academicYearEnd = Carbon::parse($academicYear->end_date)->startOfMonth();

                if ($periodMonth->lt($academicYearStart) || $periodMonth->gt($academicYearEnd)) {
                    throw ValidationException::withMessages([
                        'counsellor' => sprintf(
                            'Target month %s does not belong to academic year %s. Offboarding was cancelled.',
                            $periodMonth->format('F Y'),
                            $academicYear->name
                        ),
                    ]);
                }

                if (!$target->team_id) {
                    throw ValidationException::withMessages([
                        'counsellor' => 'A monthly target has no source team. Offboarding was cancelled.',
                    ]);
                }

                $targetAmount = (int) $target->target;

                if ($targetAmount < 0) {
                    throw ValidationException::withMessages([
                        'counsellor' => sprintf(
                            'The target for %s contains a negative amount. Offboarding was cancelled.',
                            $periodMonth->format('F Y')
                        ),
                    ]);
                }

                if ($targetAmount === 0) {
                    continue;
                }

                $periodMonthValue = $periodMonth->toDateString();
                $academicYearId = (int) $academicYear->id;
                $sourceTeamId = (int) $target->team_id;
                $groupKey = implode('|', [$academicYearId, $sourceTeamId, $periodMonthValue]);

                if (!isset($targetReleaseGroups[$groupKey])) {
                    $academicMonthKey = $academicYearId . '|' . $periodMonthValue;
                    $targetReleaseGroups[$groupKey] = [
                        'academic_year_id' => $academicYearId,
                        'source_team_id' => $sourceTeamId,
                        'period_month' => $periodMonthValue,
                        'amount' => 0,
                        'achievement_at_release' => (int) ($monthlyActuals[$academicMonthKey] ?? 0),
                        'release_details' => [],
                    ];
                }

                $targetReleaseGroups[$groupKey]['amount'] += $targetAmount;
                $targetReleaseGroups[$groupKey]['release_details'][] = 'Original monthly counsellor target';
                $releasedTargetTotal += $targetAmount;
            }

            // Collect recorded daily achievements by the same unique balance key.
            foreach ($achievementGroups as $group) {
                $achievementAmount = (int) $group['amount'];

                if ($achievementAmount <= 0) {
                    continue;
                }

                $academicYearId = (int) $group['academic_year_id'];
                $sourceTeamId = (int) $group['source_team_id'];
                $periodMonthValue = Carbon::parse($group['period_month'])->startOfMonth()->toDateString();
                $groupKey = implode('|', [$academicYearId, $sourceTeamId, $periodMonthValue]);

                if (!isset($achievementReleaseGroups[$groupKey])) {
                    $achievementReleaseGroups[$groupKey] = [
                        'academic_year_id' => $academicYearId,
                        'source_team_id' => $sourceTeamId,
                        'period_month' => $periodMonthValue,
                        'amount' => 0,
                        'release_details' => [],
                    ];
                }

                $achievementReleaseGroups[$groupKey]['amount'] += $achievementAmount;
                $achievementReleaseGroups[$groupKey]['release_details'][] = 'Recorded daily application achievements';
                $releasedAchievementTotal += $achievementAmount;
            }

            /*
             * Return target allocations previously received by this counsellor.
             * Add them to the matching target group rather than inserting a
             * second row with the same unique key.
             */
            $receivedTargetAllocations = DB::table('counsellor_unassigned_allocations as allocations')
                ->join(
                    'counsellor_unassigned_balances as balances',
                    'balances.id',
                    '=',
                    'allocations.balance_id'
                )
                ->where('allocations.destination_counsellor_id', $counsellor->id)
                ->where('balances.balance_type', CounsellorUnassignedBalance::TYPE_TARGET)
                ->whereIn('balances.academic_year_id', $eligibleAcademicYearIds)
                ->orderBy('allocations.id')
                ->get([
                    'allocations.id as allocation_id',
                    'allocations.balance_id',
                    'allocations.destination_team_id',
                    'allocations.amount',
                    'balances.academic_year_id',
                    'balances.period_month',
                ]);

            foreach ($receivedTargetAllocations as $allocation) {
                $allocationAmount = (int) $allocation->amount;

                if ($allocationAmount <= 0) {
                    continue;
                }

                $academicYear = $academicYearsById->get((int) $allocation->academic_year_id);

                if (!$academicYear) {
                    throw ValidationException::withMessages([
                        'counsellor' => sprintf(
                            'Received target allocation #%d references an academic year that could not be found. Offboarding was cancelled.',
                            (int) $allocation->allocation_id
                        ),
                    ]);
                }

                try {
                    $periodMonth = Carbon::parse($allocation->period_month)->startOfMonth();
                } catch (\Throwable $exception) {
                    throw ValidationException::withMessages([
                        'counsellor' => sprintf(
                            'Received target allocation #%d has an invalid target month. Offboarding was cancelled.',
                            (int) $allocation->allocation_id
                        ),
                    ]);
                }

                $academicYearStart = Carbon::parse($academicYear->start_date)->startOfMonth();
                $academicYearEnd = Carbon::parse($academicYear->end_date)->startOfMonth();

                if ($periodMonth->lt($academicYearStart) || $periodMonth->gt($academicYearEnd)) {
                    throw ValidationException::withMessages([
                        'counsellor' => sprintf(
                            'Received target allocation #%d has a month outside academic year %s. Offboarding was cancelled.',
                            (int) $allocation->allocation_id,
                            $academicYear->name
                        ),
                    ]);
                }

                $destinationTeamId = (int) $allocation->destination_team_id;

                if ($destinationTeamId <= 0) {
                    throw ValidationException::withMessages([
                        'counsellor' => sprintf(
                            'Received target allocation #%d has no destination team. Offboarding was cancelled.',
                            (int) $allocation->allocation_id
                        ),
                    ]);
                }

                $periodMonthValue = $periodMonth->toDateString();
                $academicYearId = (int) $academicYear->id;
                $groupKey = implode('|', [$academicYearId, $destinationTeamId, $periodMonthValue]);
                $academicMonthKey = $academicYearId . '|' . $periodMonthValue;

                if (!isset($targetReleaseGroups[$groupKey])) {
                    $targetReleaseGroups[$groupKey] = [
                        'academic_year_id' => $academicYearId,
                        'source_team_id' => $destinationTeamId,
                        'period_month' => $periodMonthValue,
                        'amount' => 0,
                        'achievement_at_release' => (int) ($monthlyActuals[$academicMonthKey] ?? 0),
                        'release_details' => [],
                    ];
                }

                $targetReleaseGroups[$groupKey]['amount'] += $allocationAmount;
                $targetReleaseGroups[$groupKey]['release_details'][] = sprintf(
                    'Returned received target allocation #%d from original balance #%d',
                    (int) $allocation->allocation_id,
                    (int) $allocation->balance_id
                );
                $releasedTargetTotal += $allocationAmount;
            }

            /*
             * Return eligible received achievement allocations. Merge them
             * with recorded daily achievements whenever the unique key matches.
             */
            $receivedAchievementAllocations = DB::table('counsellor_unassigned_allocations as allocations')
                ->join(
                    'counsellor_unassigned_balances as balances',
                    'balances.id',
                    '=',
                    'allocations.balance_id'
                )
                ->where('allocations.destination_counsellor_id', $counsellor->id)
                ->where('balances.balance_type', CounsellorUnassignedBalance::TYPE_ACHIEVEMENT)
                ->where('balances.academic_year_id', $currentAcademicYear->id)
                ->whereBetween('balances.period_month', [
                    $currentYearStart->toDateString(),
                    $today->toDateString(),
                ])
                ->orderBy('allocations.id')
                ->get([
                    'allocations.id as allocation_id',
                    'allocations.balance_id',
                    'allocations.destination_team_id',
                    'allocations.amount',
                    'balances.academic_year_id',
                    'balances.period_month',
                ]);

            foreach ($receivedAchievementAllocations as $allocation) {
                $allocationAmount = (int) $allocation->amount;

                if ($allocationAmount <= 0) {
                    continue;
                }

                $periodMonth = Carbon::parse($allocation->period_month)->startOfMonth();
                $destinationTeamId = (int) $allocation->destination_team_id;

                if ($destinationTeamId <= 0) {
                    throw ValidationException::withMessages([
                        'counsellor' => sprintf(
                            'Received achievement allocation #%d has no destination team. Offboarding was cancelled.',
                            (int) $allocation->allocation_id
                        ),
                    ]);
                }

                if (
                    $periodMonth->lt($currentYearStart->copy()->startOfMonth())
                    || $periodMonth->gt($today->copy()->startOfMonth())
                ) {
                    throw ValidationException::withMessages([
                        'counsellor' => sprintf(
                            'Received achievement allocation #%d has a month outside the releasable current academic year. Offboarding was cancelled.',
                            (int) $allocation->allocation_id
                        ),
                    ]);
                }

                $academicYearId = (int) $currentAcademicYear->id;
                $periodMonthValue = $periodMonth->toDateString();
                $groupKey = implode('|', [$academicYearId, $destinationTeamId, $periodMonthValue]);

                if (!isset($achievementReleaseGroups[$groupKey])) {
                    $achievementReleaseGroups[$groupKey] = [
                        'academic_year_id' => $academicYearId,
                        'source_team_id' => $destinationTeamId,
                        'period_month' => $periodMonthValue,
                        'amount' => 0,
                        'release_details' => [],
                    ];
                }

                $achievementReleaseGroups[$groupKey]['amount'] += $allocationAmount;
                $achievementReleaseGroups[$groupKey]['release_details'][] = sprintf(
                    'Returned received achievement allocation #%d from original balance #%d',
                    (int) $allocation->allocation_id,
                    (int) $allocation->balance_id
                );
                $releasedAchievementTotal += $allocationAmount;
            }

            // Insert one balance per unique key, with original and received
            // amounts combined. The original allocation rows remain untouched.
            foreach ($targetReleaseGroups as $group) {
                $reasonParts = [];

                if ($reason !== null && trim($reason) !== '') {
                    $reasonParts[] = 'Offboarding reason: ' . trim($reason);
                }

                $reasonParts = array_merge($reasonParts, $group['release_details']);

                $balance = CounsellorUnassignedBalance::create([
                    'academic_year_id' => $group['academic_year_id'],
                    'source_team_id' => $group['source_team_id'],
                    'source_counsellor_id' => $counsellor->id,
                    'period_month' => $group['period_month'],
                    'balance_type' => CounsellorUnassignedBalance::TYPE_TARGET,
                    'source_amount' => $group['amount'],
                    'achievement_at_release' => $group['achievement_at_release'],
                    'released_amount' => $group['amount'],
                    'released_by' => $actor->id,
                    'release_reason' => mb_substr(implode(' | ', $reasonParts), 0, 2000),
                ]);

                $createdBalanceIds[] = $balance->id;
            }

            foreach ($achievementReleaseGroups as $group) {
                $reasonParts = [];

                if ($reason !== null && trim($reason) !== '') {
                    $reasonParts[] = 'Offboarding reason: ' . trim($reason);
                }

                $reasonParts = array_merge($reasonParts, $group['release_details']);

                $balance = CounsellorUnassignedBalance::create([
                    'academic_year_id' => $group['academic_year_id'],
                    'source_team_id' => $group['source_team_id'],
                    'source_counsellor_id' => $counsellor->id,
                    'period_month' => $group['period_month'],
                    'balance_type' => CounsellorUnassignedBalance::TYPE_ACHIEVEMENT,
                    'source_amount' => $group['amount'],
                    'achievement_at_release' => null,
                    'released_amount' => $group['amount'],
                    'released_by' => $actor->id,
                    'release_reason' => mb_substr(implode(' | ', $reasonParts), 0, 2000),
                ]);

                $createdBalanceIds[] = $balance->id;
            }

            return [
                'counsellor_id' => $counsellor->id,
                'counsellor_name' => $counsellor->name,
                'academic_year_id' => $currentAcademicYear->id,
                'academic_year_name' => $currentAcademicYear->name,
                'balances_created' => count($createdBalanceIds),
                'balance_ids' => $createdBalanceIds,
                'released_target' => $releasedTargetTotal,
                'released_achievement' => $releasedAchievementTotal,
            ];
        }, 3);
    }
}
