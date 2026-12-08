<?php

namespace App\Services;

use App\Models\Counsellor;
use App\Models\User;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CounsellorOffboardingService
{
    protected CounsellorUnassignedBalanceReleaseService $releaseService;

    public function __construct(
        CounsellorUnassignedBalanceReleaseService $releaseService
    ) {
        $this->releaseService = $releaseService;
    }

    /**
     * Offboard a counsellor safely.
     *
     * This operation:
     * 1. Releases eligible monthly targets.
     * 2. Releases recorded application achievements.
     * 3. Deactivates the counsellor profile.
     * 4. Disables linked login accounts.
     *
     * Everything is performed atomically.
     */
    public function offboard(
        Counsellor $counsellor,
        User $actor,
        ?string $reason = null
    ): array {

        /*
         * Only Super Admin can perform offboarding.
         */
        if (!$actor->isSuperAdmin()) {
            throw new AuthorizationException(
                'Only Super Admin can offboard a counsellor.'
            );
        }

        return DB::transaction(function () use (
            $counsellor,
            $actor,
            $reason
        ) {

            /*
             * Lock the counsellor profile.
             */
            $lockedCounsellor = Counsellor::query()
                ->lockForUpdate()
                ->findOrFail($counsellor->id);

            if (!$lockedCounsellor->is_active) {
                throw ValidationException::withMessages([
                    'counsellor' => 'This counsellor is already inactive.',
                ]);
            }

            /*
             * Find and lock all linked login accounts.
             */
            $linkedUsers = User::query()
                ->where('counsellor_id', $lockedCounsellor->id)
                ->lockForUpdate()
                ->get();

            /*
             * Prevent an actor from disabling their own login
             * through a linked counsellor profile.
             */
            if ($linkedUsers->contains(
                fn (User $linkedUser) => $linkedUser->is($actor)
            )) {
                throw ValidationException::withMessages([
                    'counsellor' => 'You cannot offboard your own linked account.',
                ]);
            }

            /*
             * Release targets and achievements first.
             *
             * This service uses a nested transaction on the
             * same database connection. Failure will roll back
             * the complete offboarding operation.
             */
            $releaseSummary = $this->releaseService
                ->releaseForOffboarding(
                    $lockedCounsellor->id,
                    $actor,
                    $reason
                );

            /*
             * Deactivate the original counsellor profile.
             * Historical records remain untouched.
             */
            $lockedCounsellor->update([
                'is_active' => false,
            ]);

            /*
             * Disable every linked login account.
             * Do not delete login records or counsellor history.
             */
            $disabledLoginCount = User::query()
                ->where('counsellor_id', $lockedCounsellor->id)
                ->where('is_active', true)
                ->update([
                    'is_active' => false,
                ]);

            /*
             * Return a summary for the controller.
             */
            return array_merge(
                $releaseSummary,
                [
                    'counsellor_id' => $lockedCounsellor->id,

                    'counsellor_name' => $lockedCounsellor->name,

                    'disabled_login_count' => $disabledLoginCount,

                    'offboarded_at' => now()->toDateTimeString(),
                ]
            );

        }, 3);
    }
}
