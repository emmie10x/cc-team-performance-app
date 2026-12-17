<?php

namespace App\Services;

use App\Models\Counsellor;
use App\Models\CounsellorUnassignedAllocation;
use App\Models\CounsellorUnassignedBalance;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\Auth\Access\AuthorizationException;

class CounsellorUnassignedAllocationService
{
    /**
     * Allocate part or all of an unassigned balance
     * to an active counsellor.
     *
     * The balance row is locked during the transaction
     * to prevent concurrent requests from overspending it.
     */
    public function allocate(
        int $balanceId,
        int $destinationCounsellorId,
        int $amount,
        User $actor,
        ?string $notes = null
    ): CounsellorUnassignedAllocation {

        // Allocation remains restricted to the existing MIS system role
        // (and Super Admin bypass). A functional MIS dashboard grant alone
        // must never delegate this sensitive write operation.
        if (!$actor->canAccessPermission('unassigned_balances.allocate')) {
            throw new AuthorizationException(
                'You do not have permission to allocate unassigned balances.'
            );
        }

        if ($amount <= 0) {
            throw ValidationException::withMessages([
                'amount' => 'Allocation amount must be greater than zero.',
            ]);
        }

        if ($notes !== null && mb_strlen($notes) > 2000) {
            throw ValidationException::withMessages([
                'notes' => 'Allocation notes cannot exceed 2000 characters.',
            ]);
        }

        return DB::transaction(function () use (
            $balanceId,
            $destinationCounsellorId,
            $amount,
            $actor,
            $notes
        ) {

            /*
             * Lock the balance row.
             *
             * Any other allocation transaction for this same
             * balance must wait until this transaction finishes.
             */
            $balance = CounsellorUnassignedBalance::query()
                ->lockForUpdate()
                ->findOrFail($balanceId);

            // MIS users may act only on source teams assigned to their account.
            // Super Admin bypasses this check through hasTeamAccess().
            if (!$actor->hasTeamAccess((int) $balance->source_team_id)) {
                throw new AuthorizationException(
                    'You do not have access to this source team balance.'
                );
            }

            /*
             * Validate balance type.
             */
            if (!in_array($balance->balance_type, [
                CounsellorUnassignedBalance::TYPE_TARGET,
                CounsellorUnassignedBalance::TYPE_ACHIEVEMENT,
            ], true)) {
                throw ValidationException::withMessages([
                    'balance' => 'This balance has an invalid type.',
                ]);
            }

            /*
             * Lock the receiving counsellor record.
             */
            $counsellor = Counsellor::query()
                ->lockForUpdate()
                ->findOrFail($destinationCounsellorId);

            /*
             * Inactive counsellors cannot receive allocations.
             */
            if (!$counsellor->is_active) {
                throw ValidationException::withMessages([
                    'counsellor_id' => 'You can only allocate balances to active counsellors.',
                ]);
            }

            /*
             * Use the counsellor's actual current team.
             * Do not accept a team ID from the browser.
             */
            if (!$counsellor->team_id) {
                throw ValidationException::withMessages([
                    'counsellor_id' => 'The selected counsellor does not have an assigned team.',
                ]);
            }

            if (!$actor->hasTeamAccess((int) $counsellor->team_id)) {
                throw new AuthorizationException(
                    'You do not have access to the destination counsellor team.'
                );
            }

            /*
             * Calculate how much has already been allocated.
             */
            $alreadyAllocated = (int) $balance->allocations()
                ->sum('amount');

            /*
             * Calculate the remaining available balance.
             */
            $availableAmount = max(
                0,
                (int) $balance->released_amount - $alreadyAllocated
            );

            /*
             * Reject allocations exceeding the available balance.
             */
            if ($amount > $availableAmount) {
                throw ValidationException::withMessages([
                    'amount' => sprintf(
                        'Only %s applications are available for allocation.',
                        number_format($availableAmount)
                    ),
                ]);
            }

            /*
             * Create the allocation history record.
             *
             * The balance's released_amount is never modified.
             * Its remaining amount is calculated using the
             * total of its allocation records.
             */
            return CounsellorUnassignedAllocation::create([
                'balance_id' => $balance->id,

                'destination_counsellor_id' => $counsellor->id,

                'destination_team_id' => $counsellor->team_id,

                'amount' => $amount,

                'allocated_by' => $actor->id,

                'notes' => $notes,
            ]);

        }, 3);
    }
}
