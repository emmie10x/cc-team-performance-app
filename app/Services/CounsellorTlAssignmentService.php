<?php

namespace App\Services;

use App\Models\Counsellor;
use App\Models\CounsellorTlAssignment;
use App\Models\DailyApplicationCount;
use App\Models\PerformanceTarget;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CounsellorTlAssignmentService
{
    public const MODE_NEXT_MONTH = 'next_month';
    public const MODE_IMMEDIATE = 'immediate';

    public function assignForNextMonth(
        int $counsellorId,
        int $tlUserId,
        User $actor,
        ?string $notes = null
    ): CounsellorTlAssignment {
        return $this->assign(
            $counsellorId,
            $tlUserId,
            $actor,
            self::MODE_NEXT_MONTH,
            $notes
        );
    }

    public function assignImmediately(
        int $counsellorId,
        int $tlUserId,
        User $actor,
        ?string $notes = null
    ): CounsellorTlAssignment {
        return $this->assign(
            $counsellorId,
            $tlUserId,
            $actor,
            self::MODE_IMMEDIATE,
            $notes
        );
    }

    /**
     * Assign or transfer one active counsellor using one of the two
     * month-attribution modes. All changes are recorded in assignment history.
     */
    public function assign(
        int $counsellorId,
        int $tlUserId,
        User $actor,
        string $mode,
        ?string $notes = null
    ): CounsellorTlAssignment {
        $this->assertSuperAdmin($actor);
        $this->validateModeAndNotes($mode, $notes);

        return DB::transaction(function () use ($counsellorId, $tlUserId, $actor, $mode, $notes) {
            return $this->assignLocked($counsellorId, $tlUserId, $actor, $mode, $notes);
        }, 3);
    }

    /**
     * Assign or transfer several counsellors to one Admin / TL account.
     *
     * The operation is atomic: if any selected counsellor is invalid or cannot
     * be assigned, the entire bulk operation rolls back and no partial handover
     * is left behind.
     *
     * @return array{count:int, immediate_count:int, scheduled_count:int, tl:User}
     */
    public function assignMany(
        array $counsellorIds,
        int $tlUserId,
        User $actor,
        string $mode,
        ?string $notes = null
    ): array {
        $this->assertSuperAdmin($actor);
        $this->validateModeAndNotes($mode, $notes);

        $ids = collect($counsellorIds)
            ->map(fn ($id) => (int) $id)
            ->filter(fn (int $id) => $id > 0)
            ->unique()
            ->sort()
            ->values();

        if ($ids->isEmpty()) {
            throw ValidationException::withMessages([
                'counsellor_ids' => 'Select at least one active counsellor.',
            ]);
        }

        return DB::transaction(function () use ($ids, $tlUserId, $actor, $mode, $notes) {
            $targetTl = $this->lockActiveTl($tlUserId);
            $immediateCount = 0;
            $scheduledCount = 0;

            foreach ($ids as $counsellorId) {
                $this->assignLocked(
                    (int) $counsellorId,
                    (int) $targetTl->id,
                    $actor,
                    $mode,
                    $notes
                );

                if ($mode === self::MODE_IMMEDIATE) {
                    $immediateCount++;
                } else {
                    $scheduledCount++;
                }
            }

            return [
                'count' => $ids->count(),
                'immediate_count' => $immediateCount,
                'scheduled_count' => $scheduledCount,
                'tl' => $targetTl,
                'mode' => $mode,
            ];
        }, 3);
    }

    /**
     * Transfer every active counsellor currently or prospectively attached to
     * an outgoing TL. This is intended for a TL's departure from the company.
     * The source account may already be inactive; the receiving TL must be active.
     */
    public function transferPortfolio(
        int $fromTlUserId,
        int $toTlUserId,
        User $actor,
        string $mode,
        ?string $notes = null
    ): array {
        $this->assertSuperAdmin($actor);
        $this->validateModeAndNotes($mode, $notes);

        if ($fromTlUserId === $toTlUserId) {
            throw ValidationException::withMessages([
                'from_tl_user_id' => 'Choose two different TL accounts for a portfolio transfer.',
            ]);
        }

        return DB::transaction(function () use ($fromTlUserId, $toTlUserId, $actor, $mode, $notes) {
            $sourceTl = User::query()->lockForUpdate()->findOrFail($fromTlUserId);
            $targetTl = $this->lockActiveTl($toTlUserId);

            $now = Carbon::now(config('app.timezone', 'Asia/Kolkata'));
            $today = $now->toDateString();
            $currentMonthStart = $now->copy()->startOfMonth()->toDateString();
            $currentMonthEnd = $now->copy()->endOfMonth()->toDateString();

            $counsellorIds = DB::table('counsellor_tl_assignments as assignments')
                ->join('counsellors', 'counsellors.id', '=', 'assignments.counsellor_id')
                ->where('assignments.tl_user_id', $sourceTl->id)
                ->where('counsellors.is_active', true)
                ->whereNull('assignments.cancelled_at')
                ->where(function ($query) use ($today, $currentMonthStart, $currentMonthEnd) {
                    $query->where(function ($month) use ($currentMonthStart, $currentMonthEnd) {
                        $month->whereDate('assignments.effective_from', '<=', $currentMonthEnd)
                            ->where(function ($end) use ($currentMonthStart) {
                                $end->whereNull('assignments.effective_to')
                                    ->orWhereDate('assignments.effective_to', '>=', $currentMonthStart);
                            });
                    })->orWhereDate('assignments.effective_from', '>', $today);
                })
                ->distinct()
                ->orderBy('assignments.counsellor_id')
                ->pluck('assignments.counsellor_id')
                ->map(fn ($id) => (int) $id)
                ->values();

            $currentMonthAttributedIds = DB::table('counsellor_tl_assignments')
                ->where('tl_user_id', $sourceTl->id)
                ->whereNull('cancelled_at')
                ->whereDate('effective_from', '<=', $currentMonthEnd)
                ->where(function ($query) use ($currentMonthStart) {
                    $query->whereNull('effective_to')
                        ->orWhereDate('effective_to', '>=', $currentMonthStart);
                })
                ->distinct()
                ->pluck('counsellor_id')
                ->map(fn ($id) => (int) $id)
                ->flip();

            if ($counsellorIds->isEmpty()) {
                throw ValidationException::withMessages([
                    'from_tl_user_id' => 'This TL has no active counsellor portfolio or upcoming assignments to transfer.',
                ]);
            }

            $transferred = 0;
            $immediateCount = 0;
            $scheduledCount = 0;
            foreach ($counsellorIds as $counsellorId) {
                $counsellorId = (int) $counsellorId;

                // For a bulk immediate handover, only move the current month
                // immediately when the outgoing TL actually owns that month's
                // attribution. Counsellors only scheduled for a future month
                // remain scheduled for next month; another TL keeps their current month.
                $counsellorMode = $mode;
                if ($mode === self::MODE_IMMEDIATE && !$currentMonthAttributedIds->has($counsellorId)) {
                    $counsellorMode = self::MODE_NEXT_MONTH;
                }

                $this->assignLocked(
                    $counsellorId,
                    (int) $targetTl->id,
                    $actor,
                    $counsellorMode,
                    $notes,
                    (int) $sourceTl->id
                );

                $transferred++;
                if ($counsellorMode === self::MODE_IMMEDIATE) {
                    $immediateCount++;
                } else {
                    $scheduledCount++;
                }
            }

            return [
                'from_tl' => $sourceTl,
                'to_tl' => $targetTl,
                'count' => $transferred,
                'immediate_count' => $immediateCount,
                'scheduled_count' => $scheduledCount,
                'mode' => $mode,
            ];
        }, 3);
    }

    /**
     * End/cancel the counsellor's open TL assignment during offboarding.
     * Scheduled mode keeps the current month with the existing TL; an
     * assignment that has not started is cancelled instead.
     */
    public function endForOffboarding(int $counsellorId, User $actor): void
    {
        DB::transaction(function () use ($counsellorId, $actor) {
            $assignment = CounsellorTlAssignment::query()
                ->where('counsellor_id', $counsellorId)
                ->whereNull('effective_to')
                ->whereNull('cancelled_at')
                ->lockForUpdate()
                ->orderByDesc('effective_from')
                ->first();

            if (!$assignment) {
                return;
            }

            $now = Carbon::now(config('app.timezone', 'Asia/Kolkata'));
            $currentMonthEnd = $now->copy()->endOfMonth()->toDateString();
            $effectiveFrom = Carbon::parse($assignment->effective_from)->startOfDay();

            if ($effectiveFrom->greaterThan($now->copy()->endOfMonth()->startOfDay())) {
                $assignment->cancelled_at = $now;
                $assignment->cancelled_by = $actor->id;
                $assignment->cancellation_reason = 'Counsellor was offboarded before this assignment became effective.';
                $assignment->save();
                return;
            }

            $assignment->effective_to = $currentMonthEnd;
            $assignment->ended_by = $actor->id;
            $assignment->save();
        }, 3);
    }

    private function assignLocked(
        int $counsellorId,
        int $tlUserId,
        User $actor,
        string $mode,
        ?string $notes,
        ?int $sourceTlUserId = null
    ): CounsellorTlAssignment {
        $counsellor = Counsellor::query()
            ->lockForUpdate()
            ->findOrFail($counsellorId);

        if (!$counsellor->is_active) {
            throw ValidationException::withMessages([
                'counsellor_id' => "{$counsellor->name} is inactive and cannot be transferred.",
            ]);
        }

        $targetTl = $this->lockActiveTl($tlUserId);
        $now = Carbon::now(config('app.timezone', 'Asia/Kolkata'));

        $rows = CounsellorTlAssignment::query()
            ->where('counsellor_id', $counsellor->id)
            ->orderBy('effective_from')
            ->orderBy('id')
            ->lockForUpdate()
            ->get();

        if ($mode === self::MODE_IMMEDIATE) {
            return $this->applyImmediate($counsellor, $targetTl, $actor, $notes, $rows, $now, $sourceTlUserId);
        }

        return $this->applyNextMonth($counsellor, $targetTl, $actor, $notes, $rows, $now, $sourceTlUserId);
    }

    private function applyNextMonth(
        Counsellor $counsellor,
        User $targetTl,
        User $actor,
        ?string $notes,
        Collection $rows,
        Carbon $now,
        ?int $sourceTlUserId
    ): CounsellorTlAssignment {
        $today = $now->toDateString();
        $nextMonthStart = $now->copy()->startOfMonth()->addMonth()->startOfMonth();
        $nextMonthEndPreviousDay = $nextMonthStart->copy()->subDay();

        $activeRows = $rows->filter(function (CounsellorTlAssignment $row) use ($today) {
            if ($row->cancelled_at) {
                return false;
            }
            $from = Carbon::parse($row->effective_from)->toDateString();
            $to = $row->effective_to ? Carbon::parse($row->effective_to)->toDateString() : null;
            return $from <= $today && (!$to || $to >= $today);
        });

        $pendingRows = $rows->filter(function (CounsellorTlAssignment $row) use ($nextMonthStart) {
            return !$row->cancelled_at
                && Carbon::parse($row->effective_from)->startOfDay()->gte($nextMonthStart);
        })->sortBy('effective_from')->values();

        $current = $activeRows->sortByDesc('effective_from')->first();
        $pending = $pendingRows->first();
        $currentMonthOwner = $rows->filter(function (CounsellorTlAssignment $row) use ($now) {
            if ($row->cancelled_at) {
                return false;
            }
            $from = Carbon::parse($row->effective_from)->startOfDay();
            $to = $row->effective_to ? Carbon::parse($row->effective_to)->endOfDay() : null;
            return $from->lte($now->copy()->endOfMonth())
                && (!$to || $to->gte($now->copy()->startOfMonth()));
        })->sortByDesc('effective_from')->first();
        $sourceForNote = $sourceTlUserId ?? ($current?->tl_user_id ?? $currentMonthOwner?->tl_user_id);

        $currentContinuesIntoNextMonth = $current
            && (!$current->effective_to
                || Carbon::parse($current->effective_to)->toDateString() >= $nextMonthStart->toDateString());

        if (
            $current
            && (int) $current->tl_user_id === (int) $targetTl->id
            && !$pending
            && $currentContinuesIntoNextMonth
        ) {
            return $current->load(['counsellor.team', 'tl']);
        }

        // If a future assignment already exists, edit that pending row rather
        // than creating a second open row. This also replaces any old schedule.
        if ($pending) {
            $pending->effective_from = $this->availableEffectiveDate(
                $counsellor->id,
                $nextMonthStart,
                $nextMonthStart->copy()->endOfMonth(),
                $rows,
                (int) $pending->id
            )->toDateString();
            $pending->tl_user_id = $targetTl->id;
            $pending->effective_to = null;
            $pending->cancelled_at = null;
            $pending->cancelled_by = null;
            $pending->cancellation_reason = null;
            $pending->assigned_by = $actor->id;
            $pending->notes = $this->combineNotes(
                $pending->notes,
                $this->transferNote($sourceForNote, $targetTl, $now, self::MODE_NEXT_MONTH, $notes)
            );
            $pending->save();

            foreach ($rows as $extraPending) {
                if (
                    !$extraPending->cancelled_at
                    && (int) $extraPending->id !== (int) $pending->id
                    && Carbon::parse($extraPending->effective_from)->startOfDay()->gt($now->copy()->startOfDay())
                ) {
                    $this->cancelAssignment($extraPending, $actor, $now, 'Replaced by a newer scheduled TL transfer.');
                }
            }

            foreach ($activeRows as $activeRow) {
                if (Carbon::parse($activeRow->effective_from)->startOfDay()->lt($nextMonthStart)) {
                    $activeRow->effective_to = $nextMonthEndPreviousDay->toDateString();
                    $activeRow->ended_by = $actor->id;
                    $activeRow->save();
                }
            }

            return $pending->fresh(['counsellor.team', 'tl']);
        }

        // Remove any unusual pending row inside the current month before
        // creating a clean next-month schedule.
        foreach ($rows as $row) {
            if (
                !$row->cancelled_at
                && Carbon::parse($row->effective_from)->startOfDay()->gt($now->copy()->startOfDay())
                && Carbon::parse($row->effective_from)->startOfDay()->lt($nextMonthStart)
            ) {
                $this->cancelAssignment($row, $actor, $now, 'Superseded by a scheduled first-of-next-month TL transfer.');
            }
        }

        // The current owner remains responsible through the final day of this month.
        foreach ($activeRows as $activeRow) {
            if ((int) $activeRow->tl_user_id === (int) $targetTl->id) {
                continue;
            }
            $activeRow->effective_to = $nextMonthEndPreviousDay->toDateString();
            $activeRow->ended_by = $actor->id;
            $activeRow->save();
        }

        $effectiveFrom = $this->availableEffectiveDate(
            $counsellor->id,
            $nextMonthStart,
            $nextMonthStart->copy()->endOfMonth(),
            $rows
        );

        return CounsellorTlAssignment::create([
            'counsellor_id' => $counsellor->id,
            'tl_user_id' => $targetTl->id,
            'effective_from' => $effectiveFrom->toDateString(),
            'effective_to' => null,
            'assigned_by' => $actor->id,
            'notes' => $this->transferNote($sourceForNote, $targetTl, $now, self::MODE_NEXT_MONTH, $notes),
        ])->load(['counsellor.team', 'tl']);
    }

    private function applyImmediate(
        Counsellor $counsellor,
        User $targetTl,
        User $actor,
        ?string $notes,
        Collection $rows,
        Carbon $now,
        ?int $sourceTlUserId
    ): CounsellorTlAssignment {
        $monthStart = $now->copy()->startOfMonth();
        $monthEnd = $now->copy()->endOfMonth();
        $previousMonthEnd = $monthStart->copy()->subDay();
        $today = $now->toDateString();

        $monthRows = $rows->filter(function (CounsellorTlAssignment $row) use ($monthStart, $monthEnd) {
            if ($row->cancelled_at) {
                return false;
            }
            $from = Carbon::parse($row->effective_from)->startOfDay();
            $to = $row->effective_to ? Carbon::parse($row->effective_to)->endOfDay() : null;
            return $from->lte($monthEnd) && (!$to || $to->gte($monthStart));
        });

        // Capture the outgoing owner before reattributing historical rows.
        $sourceForNote = $sourceTlUserId
            ?? $monthRows->sortByDesc('effective_from')->first()?->tl_user_id
            ?? $rows->filter(fn (CounsellorTlAssignment $row) => !$row->cancelled_at)
                ->sortByDesc('effective_from')
                ->first()?->tl_user_id;

        /*
         * Immediate means a complete retroactive portfolio handover:
         * every non-cancelled historical assignment interval is attributed
         * to the receiving TL. The application and target rows themselves
         * remain untouched; TL reports resolve ownership through this table.
         */
        $previousTlIds = $rows
            ->filter(fn (CounsellorTlAssignment $row) => !$row->cancelled_at)
            ->pluck('tl_user_id')
            ->map(fn ($id) => (int) $id)
            ->unique()
            ->reject(fn (int $id) => $id === (int) $targetTl->id)
            ->values();

        $previousTlNames = $previousTlIds->isNotEmpty()
            ? User::query()->whereIn('id', $previousTlIds)->pluck('name', 'id')
            : collect();

        foreach ($rows as $historyRow) {
            if ($historyRow->cancelled_at) {
                continue;
            }

            $oldTlId = (int) $historyRow->tl_user_id;
            if ($oldTlId === (int) $targetTl->id) {
                continue;
            }

            $oldTlName = $previousTlNames->get($oldTlId, 'Previous TL');
            $auditNote = sprintf(
                'Immediate retroactive transfer on %s: historical target and achievement attribution reassigned from %s (user #%d) to %s (user #%d) by %s.',
                $now->format('d M Y'),
                $oldTlName,
                $oldTlId,
                $targetTl->name,
                $targetTl->id,
                $actor->name
            );

            $historyRow->tl_user_id = $targetTl->id;
            $historyRow->notes = $this->appendAuditNote($historyRow->notes, $auditNote);
            $historyRow->save();
        }

        // Some old application/target months may predate the first assignment
        // row, or there may be gaps in assignment history. Add a closed
        // historical coverage row from the first recorded performance month
        // through the end of last month so every stored target/achievement
        // month is included exactly once in the receiving TL's portfolio.
        $firstTargetMonth = PerformanceTarget::query()
            ->where('counsellor_id', $counsellor->id)
            ->where('target_scope', 'monthly_counsellor')
            ->where('target', '>', 0)
            ->min('target_month');

        $firstAchievementDate = DailyApplicationCount::query()
            ->where('counsellor_id', $counsellor->id)
            ->where('application_count', '>', 0)
            ->min('application_date');

        $historyStartCandidates = collect([$firstTargetMonth, $firstAchievementDate])
            ->filter()
            ->map(fn ($date) => Carbon::parse($date)->startOfMonth())
            ->sortBy(fn (Carbon $date) => $date->timestamp)
            ->values();

        $historicalStart = $historyStartCandidates->first();

        if ($historicalStart && $historicalStart->lt($monthStart)) {
            $historicalStartDate = $historicalStart->toDateString();
            $coverageRow = $rows->first(function (CounsellorTlAssignment $row) use ($historicalStartDate) {
                return Carbon::parse($row->effective_from)->toDateString() === $historicalStartDate;
            });

            $coverageNote = sprintf(
                'Retroactive history coverage created by immediate transfer on %s: all recorded monthly targets and applications from %s are attributed to %s.',
                $now->format('d M Y'),
                $historicalStart->format('d M Y'),
                $targetTl->name
            );

            if ($coverageRow) {
                if ($coverageRow->cancelled_at) {
                    $priorCancellation = trim((string) $coverageRow->cancellation_reason);
                    if ($priorCancellation !== '') {
                        $coverageNote .= ' Previous cancellation: ' . $priorCancellation;
                    }
                    $coverageRow->cancelled_at = null;
                    $coverageRow->cancelled_by = null;
                    $coverageRow->cancellation_reason = null;
                }

                $coverageRow->tl_user_id = $targetTl->id;
                $coverageRow->effective_to = $previousMonthEnd->toDateString();
                $coverageRow->notes = $this->appendAuditNote($coverageRow->notes, $coverageNote);
                $coverageRow->save();
            } else {
                CounsellorTlAssignment::create([
                    'counsellor_id' => $counsellor->id,
                    'tl_user_id' => $targetTl->id,
                    'effective_from' => $historicalStartDate,
                    'effective_to' => $previousMonthEnd->toDateString(),
                    'assigned_by' => $actor->id,
                    'notes' => $coverageNote,
                ]);
            }
        }

        // Reuse the current-month row when one already exists. All historical
        // intervals have already been reassigned to the incoming TL above;
        // the current-month row is then opened for the complete month.
        $reuse = $monthRows
            ->filter(function (CounsellorTlAssignment $row) use ($monthStart, $today) {
                $effectiveFrom = Carbon::parse($row->effective_from)->startOfDay();

                return $effectiveFrom->gte($monthStart)
                    && $effectiveFrom->toDateString() <= $today;
            })
            ->sortByDesc('effective_from')
            ->first();
        // Remove any not-yet-effective schedule before re-opening the current
        // assignment; the generated unique key permits only one open row.
        foreach ($rows as $row) {
            if ($row->cancelled_at || ($reuse && (int) $row->id === (int) $reuse->id)) {
                continue;
            }

            $from = Carbon::parse($row->effective_from)->startOfDay();
            if ($from->gte($monthStart)) {
                $this->cancelAssignment(
                    $row,
                    $actor,
                    $now,
                    'Cancelled by an immediate TL transfer for the complete reporting month.'
                );
            } elseif ($from->lt($monthStart)) {
                $to = $row->effective_to ? Carbon::parse($row->effective_to)->endOfDay() : null;
                if (!$to || $to->gte($monthStart)) {
                    $row->effective_to = $previousMonthEnd->toDateString();
                    $row->ended_by = $actor->id;
                    $row->save();
                }
            }
        }

        if ($reuse) {
            $oldTlId = (int) $reuse->tl_user_id;
            $reuse->tl_user_id = $targetTl->id;
            $reuse->effective_to = null;
            $reuse->assigned_by = $actor->id;
            $reuse->ended_by = null;
            $reuse->notes = $this->combineNotes(
                $reuse->notes,
                $this->transferNote($sourceForNote ?? $oldTlId, $targetTl, $now, self::MODE_IMMEDIATE, $notes)
            );
            $reuse->save();

            return $reuse->fresh(['counsellor.team', 'tl']);
        }

        $effectiveFrom = $this->availableEffectiveDate(
            $counsellor->id,
            $monthStart,
            $monthEnd,
            $rows
        );

        return CounsellorTlAssignment::create([
            'counsellor_id' => $counsellor->id,
            'tl_user_id' => $targetTl->id,
            'effective_from' => $effectiveFrom->toDateString(),
            'effective_to' => null,
            'assigned_by' => $actor->id,
            'notes' => $this->transferNote($sourceForNote, $targetTl, $now, self::MODE_IMMEDIATE, $notes),
        ])->load(['counsellor.team', 'tl']);
    }

    private function lockActiveTl(int $tlUserId): User
    {
        $tl = User::query()
            ->where('role', 'admin')
            ->where('is_active', true)
            ->lockForUpdate()
            ->find($tlUserId);

        if (!$tl) {
            throw ValidationException::withMessages([
                'tl_user_id' => 'Select an active Admin / TL account.',
            ]);
        }

        return $tl;
    }

    private function availableEffectiveDate(
        int $counsellorId,
        Carbon $preferred,
        Carbon $limit,
        Collection $lockedRows,
        ?int $ignoreAssignmentId = null
    ): Carbon {
        $occupied = $lockedRows
            ->where('counsellor_id', $counsellorId)
            ->reject(fn (CounsellorTlAssignment $row) => $ignoreAssignmentId !== null && (int) $row->id === $ignoreAssignmentId)
            ->map(fn (CounsellorTlAssignment $row) => Carbon::parse($row->effective_from)->toDateString())
            ->flip();

        $date = $preferred->copy()->startOfDay();
        while ($date->lte($limit)) {
            if (!$occupied->has($date->toDateString())) {
                return $date;
            }
            $date->addDay();
        }

        throw ValidationException::withMessages([
            'counsellor_id' => 'No unused effective date remains in the selected month. Review this counsellor\'s assignment history.',
        ]);
    }

    private function cancelAssignment(
        CounsellorTlAssignment $assignment,
        User $actor,
        Carbon $now,
        string $reason
    ): void {
        $assignment->cancelled_at = $now;
        $assignment->cancelled_by = $actor->id;
        $assignment->cancellation_reason = $reason;
        $assignment->save();
    }

    private function transferNote(
        ?int $sourceTlUserId,
        User $targetTl,
        Carbon $now,
        string $mode,
        ?string $notes
    ): string {
        $sourceName = $sourceTlUserId
            ? (User::query()->whereKey($sourceTlUserId)->value('name') ?? 'Previous TL')
            : 'Unassigned portfolio';

        $effectiveLabel = $mode === self::MODE_IMMEDIATE
            ? $now->copy()->startOfMonth()->format('d M Y')
            : $now->copy()->startOfMonth()->addMonth()->startOfMonth()->format('d M Y');

        $requestedLabel = $now->format('d M Y');
        $automatic = $mode === self::MODE_IMMEDIATE
            ? "Immediate retroactive portfolio transfer requested {$requestedLabel} from {$sourceName} to {$targetTl->name}; all recorded historical targets and achievements plus the complete current month are attributed to the receiving TL from {$effectiveLabel}."
            : "Scheduled portfolio transfer requested {$requestedLabel} from {$sourceName} to {$targetTl->name}; effective {$effectiveLabel}.";

        return $this->combineNotes($automatic, $notes);
    }

    private function combineNotes(?string $existing, ?string $additional): ?string
    {
        $parts = array_values(array_filter([
            trim((string) $existing),
            trim((string) $additional),
        ], fn (string $value) => $value !== ''));

        if (!$parts) {
            return null;
        }

        return mb_substr(implode("\n", $parts), 0, 2000);
    }

    /**
     * Append a recent audit entry while staying inside the notes column limit.
     * Keep the newest transfer event if older free-form notes exceed the limit.
     */
    private function appendAuditNote(?string $existing, string $additional): string
    {
        $parts = array_values(array_filter([
            trim((string) $existing),
            trim($additional),
        ], fn (string $value) => $value !== ''));

        $combined = implode("\n", $parts);

        return mb_strlen($combined) > 2000
            ? mb_substr($combined, -2000)
            : $combined;
    }

    private function validateModeAndNotes(string $mode, ?string $notes): void
    {
        if (!in_array($mode, [self::MODE_NEXT_MONTH, self::MODE_IMMEDIATE], true)) {
            throw ValidationException::withMessages([
                'transfer_mode' => 'Choose either scheduled next-month transfer or immediate retroactive full-history transfer.',
            ]);
        }

        if ($notes !== null && mb_strlen($notes) > 2000) {
            throw ValidationException::withMessages([
                'notes' => 'Assignment notes cannot exceed 2000 characters.',
            ]);
        }
    }

    private function assertSuperAdmin(User $actor): void
    {
        if (!$actor->isSuperAdmin()) {
            throw new AuthorizationException('Only Super Admin can manage TL assignments.');
        }
    }
}
