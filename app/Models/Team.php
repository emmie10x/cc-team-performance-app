<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Team extends Model
{
    protected $fillable = [
        'name',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function counsellors(): HasMany
    {
        return $this->hasMany(Counsellor::class);
    }

    public function performanceTargets(): HasMany
    {
        return $this->hasMany(
            PerformanceTarget::class
        );
    }

    /**
     * Users who have access to this team.
     *
     * Used for Admin/TL, MIS and QA users.
     */
    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class);
    }

    /**
 * Daily application counts recorded for this team.
 */
public function dailyApplicationCounts(): HasMany
{
    return $this->hasMany(
        DailyApplicationCount::class,
        'team_id'
    );
}
}