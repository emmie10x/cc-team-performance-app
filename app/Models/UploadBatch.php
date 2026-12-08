<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class UploadBatch extends Model
{
    protected $fillable = [
        'file_name',
        'file_path',
        'reporting_date',
        'upload_frequency',
        'records_count',
        'status',
        'error_message',
        'uploaded_at',
    ];

    protected $casts = [
        'reporting_date' => 'date',
        'uploaded_at' => 'datetime',
    ];

    public function performanceRecords(): HasMany
    {
        return $this->hasMany(PerformanceRecord::class);
    }
}
