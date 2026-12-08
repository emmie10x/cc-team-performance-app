<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DailyApplicationCount extends Model
{
    use HasFactory;

    protected $fillable = [
        'counsellor_id',
        'team_id',
        'application_date',
        'application_count',
        'incentive_application_count',
        'entered_by',
    ];

    protected $casts = [
        'application_date' => 'date',
        'application_count' => 'integer',
        'incentive_application_count' => 'integer',
    ];

    /** Counsellor whose applications were recorded. */
    public function counsellor(): BelongsTo
    {
        return $this->belongsTo(Counsellor::class);
    }

    /** Team associated with this daily entry. */
    public function team(): BelongsTo
    {
        return $this->belongsTo(Team::class);
    }

    /** MIS/user who entered or updated the count. */
    public function enteredBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'entered_by');
    }
}
