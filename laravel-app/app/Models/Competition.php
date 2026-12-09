<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Competition extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'status',
        'status_badge',
        'matchup_label',
        'start_date',
        'end_date',
        'venue',
        'city',
        'banner_image',
        'summary',
        'divisions',
        'rules',
        'schedule',
        'results',
        'gallery',
        'detail_payload',
        'registration_url',
        'is_featured',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'divisions' => 'array',
        'rules' => 'array',
        'schedule' => 'array',
        'results' => 'array',
        'gallery' => 'array',
        'detail_payload' => 'array',
        'is_featured' => 'boolean',
    ];
}
