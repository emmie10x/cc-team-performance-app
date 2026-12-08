<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class QAAuditParameter extends Model
{
    protected $table = 'qa_audit_parameters';

    protected $fillable = [
        'qa_audit_id',
        'parameter_code',
        'parameter_name',
        'rating',
        'detailed_reason',
    ];

    public function audit(): BelongsTo
    {
        return $this->belongsTo(
            QAAudit::class,
            'qa_audit_id'
        );
    }
}