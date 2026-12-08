<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserLoginDailyActivity extends Model
{
    protected $table = 'user_login_daily_activity';

    protected $fillable = [
        'login_session_id',
        'user_id',
        'activity_date',
        'active_seconds',
        'idle_seconds',
    ];

    protected function casts(): array
    {
        return [
            'login_session_id' => 'integer',
            'user_id' => 'integer',
            'activity_date' => 'date',
            'active_seconds' => 'integer',
            'idle_seconds' => 'integer',
        ];
    }

    public function loginSession(): BelongsTo
    {
        return $this->belongsTo(UserLoginSession::class, 'login_session_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
