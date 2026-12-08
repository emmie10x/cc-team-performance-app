<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PerformanceTargetRevision extends Model
{
    protected $fillable = [
        'performance_target_id',
        'old_target',
        'new_target',
        'changed_by',
        'reason',
    ];

    protected $casts = [
        'old_target' => 'integer',
        'new_target' => 'integer',
    ];

    public function performanceTarget(): BelongsTo
    {
        return $this->belongsTo(
            PerformanceTarget::class,
            'performance_target_id'
        );
    }

    public function changedBy(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'changed_by'
        );
    }
}