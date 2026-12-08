<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CounsellorUnassignedBalance extends Model
{
    protected $table = 'counsellor_unassigned_balances';

    public const TYPE_TARGET = 'target';

    public const TYPE_ACHIEVEMENT = 'achievement';

    protected $fillable = [
        'academic_year_id',
        'source_team_id',
        'source_counsellor_id',
        'period_month',
        'balance_type',
        'source_amount',
        'achievement_at_release',
        'released_amount',
        'released_by',
        'release_reason',
    ];

    protected $casts = [
        'period_month' => 'date',
        'source_amount' => 'integer',
        'achievement_at_release' => 'integer',
        'released_amount' => 'integer',
    ];

    public function academicYear(): BelongsTo
    {
        return $this->belongsTo(AcademicYear::class);
    }

    public function sourceTeam(): BelongsTo
    {
        return $this->belongsTo(Team::class, 'source_team_id');
    }

    public function sourceCounsellor(): BelongsTo
    {
        return $this->belongsTo(Counsellor::class, 'source_counsellor_id');
    }

    public function releasedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'released_by');
    }

    public function allocations(): HasMany
    {
        return $this->hasMany(
            CounsellorUnassignedAllocation::class,
            'balance_id'
        );
    }

    /**
     * Total amount allocated from this released balance.
     */
    public function allocatedAmount(): int
    {
        return (int) $this->allocations()->sum('amount');
    }

    /**
     * Amount still available for allocation.
     */
    public function availableAmount(): int
    {
        return max(
            0,
            (int) $this->released_amount - $this->allocatedAmount()
        );
    }
}
