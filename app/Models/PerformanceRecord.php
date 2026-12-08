<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PerformanceRecord extends Model
{
    protected $fillable = [
        'academic_year_id',
        'team_id',
        'counsellor_id',
        'upload_batch_id',
        'reporting_date',
        'target',
        'target_90',
        'achieved',
        'pending',
        'achievement_percentage',
        'feedback',
        'total_applications',
        'paid_applications',
    ];

    protected $casts = [
        'reporting_date' => 'date',
        'target' => 'integer',
        'target_90' => 'decimal:2',
        'achieved' => 'integer',
        'pending' => 'integer',
        'achievement_percentage' => 'decimal:2',
        'total_applications' => 'integer',
        'paid_applications' => 'integer',
    ];

    public function academicYear(): BelongsTo
    {
        return $this->belongsTo(AcademicYear::class);
    }

    public function team(): BelongsTo
    {
        return $this->belongsTo(Team::class);
    }

    public function counsellor(): BelongsTo
    {
        return $this->belongsTo(Counsellor::class);
    }

    public function uploadBatch(): BelongsTo
    {
        return $this->belongsTo(UploadBatch::class);
    }

    
}
