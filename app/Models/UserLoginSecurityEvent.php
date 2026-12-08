<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserLoginSecurityEvent extends Model
{
    protected $table = 'user_login_security_events';

    protected $fillable = [
        'user_id',
        'attempted_email',
        'ip_address',
        'user_agent',
        'event_type',
        'attempted_at',
    ];

    protected function casts(): array
    {
        return [
            'user_id' => 'integer',
            'attempted_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
