<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Hospital extends Model
{
    protected $fillable = [
        'name',
        'governorate',
        'address',
        'phone',
        'hotline',
        'type',
        'has_tissue_bank',
        'is_24_7',
        'latitude',
        'longitude',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'has_tissue_bank' => 'boolean',
            'is_24_7' => 'boolean',
            'is_active' => 'boolean',
            'latitude' => 'float',
            'longitude' => 'float',
        ];
    }
}
