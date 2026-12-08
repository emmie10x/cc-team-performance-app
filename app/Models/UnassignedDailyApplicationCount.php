<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Daily application volume received by a CC Team but not attributed to
 * any individual counsellor. These counts are operational totals only;
 * they are never counsellor/TL achievement or incentive credit.
 */
class UnassignedDailyApplicationCount extends Model
{
    protected $table = 'daily_unassigned_application_counts';

    protected $fillable = [
        'application_date',
        'team_id',
        'daily_applications',
        'entered_by',
        'updated_by',
    ];

    protected $casts = [
        'application_date' => 'date',
        'team_id' => 'integer',
        'daily_applications' => 'integer',
        'entered_by' => 'integer',
        'updated_by' => 'integer',
    ];

    public function team(): BelongsTo
    {
        return $this->belongsTo(Team::class, 'team_id');
    }

    public function enteredBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'entered_by');
    }

    public function updatedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
