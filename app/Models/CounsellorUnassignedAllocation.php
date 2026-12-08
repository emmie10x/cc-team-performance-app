<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CounsellorUnassignedAllocation extends Model
{
    protected $table = 'counsellor_unassigned_allocations';

    protected $fillable = [
        'balance_id',
        'destination_counsellor_id',
        'destination_team_id',
        'amount',
        'allocated_by',
        'notes',
    ];

    protected $casts = [
        'amount' => 'integer',
    ];

    /**
     * Original released balance from which this amount was allocated.
     */
    public function balance(): BelongsTo
    {
        return $this->belongsTo(
            CounsellorUnassignedBalance::class,
            'balance_id'
        );
    }

    /**
     * Counsellor receiving the allocation.
     */
    public function destinationCounsellor(): BelongsTo
    {
        return $this->belongsTo(
            Counsellor::class,
            'destination_counsellor_id'
        );
    }

    /**
     * Team receiving the allocation.
     */
    public function destinationTeam(): BelongsTo
    {
        return $this->belongsTo(
            Team::class,
            'destination_team_id'
        );
    }

    /**
     * User who performed the allocation.
     */
    public function allocatedBy(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'allocated_by'
        );
    }
}
