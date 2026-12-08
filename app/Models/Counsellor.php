<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Counsellor extends Model
{
    protected $fillable = [
        'name',
        'agency_name',
        'doj',
        'email',
        'acknowledgment',
        'team_id',
        'is_active',
    ];

    protected $casts = [
        'doj' => 'date',
        'is_active' => 'boolean',
    ];

    public function team(): BelongsTo
    {
        return $this->belongsTo(Team::class);
    }

    /**
     * All login accounts linked to this counsellor.
     */
    public function users(): HasMany
    {
        return $this->hasMany(User::class, 'counsellor_id');
    }

    public function performanceTargets(): HasMany
    {
        return $this->hasMany(PerformanceTarget::class);
    }

    public function performanceRecords(): HasMany
    {
        return $this->hasMany(
            PerformanceRecord::class,
            'counsellor_id'
        );
    }

    public function paidApplicationRecords(): HasMany
    {
        return $this->hasMany(PaidApplicationRecord::class);
    }

    /**
     * Daily application counts recorded for this counsellor.
     */
    public function dailyApplicationCounts(): HasMany
    {
        return $this->hasMany(
            DailyApplicationCount::class,
            'counsellor_id'
        );
    }
}
