<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PerformanceTarget extends Model
{
    protected $fillable = [
        'academic_year_id',
        'team_id',
        'counsellor_id',
        'target_scope',
        'target_month',
        'target',
        'status',
        'set_by',
        'notes',
    ];

    protected $casts = [
        'target_month' => 'date',
        'target' => 'integer',
    ];

    public function academicYear(): BelongsTo
    {
        return $this->belongsTo(
            AcademicYear::class
        );
    }

    public function team(): BelongsTo
    {
        return $this->belongsTo(
            Team::class
        );
    }

    public function counsellor(): BelongsTo
    {
        return $this->belongsTo(
            Counsellor::class
        );
    }

    public function setBy(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'set_by'
        );
    }

    public function revisions(): HasMany
    {
        return $this->hasMany(
            PerformanceTargetRevision::class,
            'performance_target_id'
        )->latest();
    }
}