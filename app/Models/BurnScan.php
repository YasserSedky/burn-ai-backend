<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BurnScan extends Model
{
    protected $fillable = [
        'user_id',
        'case_title',
        'burn_cause',
        'body_location',
        'image_path',
        'burn_degree',
        'burn_degree_label',
        'estimated_depth',
        'tbsa_percentage',
        'scarring_risk',
        'confidence_score',
        'healing_progress',
        'infection_signs',
        'is_critical',
        'status',
        'ai_summary',
        'reassurance_note',
        'first_aid_steps',
        'warnings',
        'doctor_notes',
        'reviewed_by',
        'reviewed_at',
    ];

    protected $appends = ['image_url'];

    protected function casts(): array
    {
        return [
            'tbsa_percentage' => 'float',
            'confidence_score' => 'integer',
            'healing_progress' => 'integer',
            'infection_signs' => 'boolean',
            'is_critical' => 'boolean',
            'first_aid_steps' => 'array',
            'warnings' => 'array',
            'reviewed_at' => 'datetime',
        ];
    }

    public function getImageUrlAttribute(): ?string
    {
        if (! $this->image_path) {
            return null;
        }
        if (str_starts_with($this->image_path, 'http')) {
            return $this->image_path;
        }

        return asset('storage/'.$this->image_path);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function consultations(): HasMany
    {
        return $this->hasMany(Consultation::class);
    }
}
