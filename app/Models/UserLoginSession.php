<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class UserLoginSession extends Model
{
    protected $table = 'user_login_sessions';

    protected $fillable = [
        'user_id',
        'user_name',
        'user_email',
        'user_role',
        'session_key_hash',
        'ip_address',
        'user_agent',
        'browser_name',
        'device_type',
        'login_at',
        'last_seen_at',
        'last_activity_at',
        'logout_at',
        'ended_at',
        'session_status',
        'end_reason',
    ];

    protected function casts(): array
    {
        return [
            'user_id' => 'integer',
            'login_at' => 'datetime',
            'last_seen_at' => 'datetime',
            'last_activity_at' => 'datetime',
            'logout_at' => 'datetime',
            'ended_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function dailyActivities(): HasMany
    {
        return $this->hasMany(UserLoginDailyActivity::class, 'login_session_id');
    }

    public function isActive(): bool
    {
        return $this->session_status === 'active';
    }

    public function isIdle(): bool
    {
        return $this->session_status === 'idle';
    }
}
