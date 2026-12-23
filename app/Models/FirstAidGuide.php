<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FirstAidGuide extends Model
{
    protected $fillable = [
        'slug',
        'title',
        'burn_type',
        'short_description',
        'icon_name',
        'color_hex',
        'steps',
        'do_not_list',
        'emergency_threshold',
        'is_published',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'steps' => 'array',
            'do_not_list' => 'array',
            'is_published' => 'boolean',
            'sort_order' => 'integer',
        ];
    }
}
