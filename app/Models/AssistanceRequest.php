<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AssistanceRequest extends Model
{
    protected $table = 'admin_assistance_requests';

    protected $fillable = [
        'requester_user_id',
        'requester_name',
        'requester_role',
        'recipient_user_id',
        'recipient_name',
        'recipient_role',
        'subject',
        'issue',
        'status',
        'acknowledged_at',
        'contacted_at',
        'resolved_at',
    ];

    protected function casts(): array
    {
        return [
            'acknowledged_at' => 'datetime',
            'contacted_at' => 'datetime',
            'resolved_at' => 'datetime',
        ];
    }

    public function requester(): BelongsTo
    {
        return $this->belongsTo(User::class, 'requester_user_id');
    }

    public function recipient(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recipient_user_id');
    }
}
