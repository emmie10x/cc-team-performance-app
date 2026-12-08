<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class QAAudit extends Model
{
    protected $table = 'qa_audits';

    protected $fillable = [
        'counsellor_id',
        'team_id',
        'qa_user_id',
        'audit_type',
        'audited_at',
        'aqs_percentage',
        'qa_status',
        'feedback',
    ];

    protected $casts = [
        'audited_at' => 'datetime',
        'aqs_percentage' => 'integer',
    ];

    public function counsellor(): BelongsTo
    {
        return $this->belongsTo(
            Counsellor::class,
            'counsellor_id'
        );
    }

    public function team(): BelongsTo
    {
        return $this->belongsTo(
            Team::class,
            'team_id'
        );
    }

    public function qaUser(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'qa_user_id'
        );
    }

    public function parameters(): HasMany
    {
        return $this->hasMany(
            QAAuditParameter::class,
            'qa_audit_id'
        );
    }
}