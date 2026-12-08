<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PrivateConversation extends Model
{
    protected $fillable = [
        'counsellor_user_id',
        'admin_user_id',
        'last_message_at',
        'counsellor_last_read_at',
        'admin_last_read_at',
        'counsellor_starred_at',
        'admin_starred_at',
    ];

    protected function casts(): array
    {
        return [
            'last_message_at' => 'datetime',
            'counsellor_last_read_at' => 'datetime',
            'admin_last_read_at' => 'datetime',
            'counsellor_starred_at' => 'datetime',
            'admin_starred_at' => 'datetime',
        ];
    }

    public function counsellorUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'counsellor_user_id');
    }

    public function administrator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'admin_user_id');
    }

    public function messages(): HasMany
    {
        return $this->hasMany(PrivateMessage::class, 'conversation_id');
    }
}
