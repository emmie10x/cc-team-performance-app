<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AssistanceRequestAttachment extends Model
{
    protected $table = 'admin_assistance_attachments';

    protected $fillable = [
        'assistance_request_id',
        'uploaded_by_user_id',
        'original_name',
        'stored_path',
        'mime_type',
        'size_bytes',
        'expires_at',
    ];

    protected function casts(): array
    {
        return [
            'size_bytes' => 'integer',
            'expires_at' => 'datetime',
        ];
    }

    public function assistanceRequest(): BelongsTo
    {
        return $this->belongsTo(AssistanceRequest::class, 'assistance_request_id');
    }

    public function uploadedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by_user_id');
    }

    public function isExpired(): bool
    {
        return ! $this->expires_at || $this->expires_at->lessThanOrEqualTo(now());
    }
}
