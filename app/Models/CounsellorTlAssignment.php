<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CounsellorTlAssignment extends Model
{
    protected $table = 'counsellor_tl_assignments';

    protected $fillable = [
        'counsellor_id',
        'tl_user_id',
        'effective_from',
        'effective_to',
        'assigned_by',
        'ended_by',
        'cancelled_at',
        'cancelled_by',
        'cancellation_reason',
        'notes',
    ];

    protected $casts = [
        'effective_from' => 'date',
        'effective_to' => 'date',
        'cancelled_at' => 'datetime',
    ];

    public function counsellor(): BelongsTo
    {
        return $this->belongsTo(Counsellor::class, 'counsellor_id');
    }

    /**
     * Backwards-compatible TL relationship used by assignment services/views.
     */
    public function tl(): BelongsTo
    {
        return $this->belongsTo(User::class, 'tl_user_id');
    }

    /**
     * Explicit alias used by the TL performance controller.
     */
    public function tlUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'tl_user_id');
    }

    public function assignedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_by');
    }

    public function endedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'ended_by');
    }

    public function cancelledBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'cancelled_by');
    }
}
