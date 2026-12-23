<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CareReminder extends Model
{
    protected $fillable = [
        'user_id',
        'burn_scan_id',
        'title',
        'description',
        'type',
        'frequency_label',
        'next_due_at',
        'is_active',
        'doses',
        'last_completed_at',
    ];

    protected function casts(): array
    {
        return [
            'next_due_at' => 'datetime',
            'last_completed_at' => 'datetime',
            'is_active' => 'boolean',
            'doses' => 'array',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function burnScan(): BelongsTo
    {
        return $this->belongsTo(BurnScan::class);
    }

    public function logs(): HasMany
    {
        return $this->hasMany(ReminderLog::class);
    }
}
