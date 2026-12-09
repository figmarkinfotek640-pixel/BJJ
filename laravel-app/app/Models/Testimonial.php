<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Testimonial extends Model
{
    protected $fillable = [
        'author_name',
        'subtitle',
        'category',
        'quote',
        'rating',
        'image_path',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'rating' => 'float',
        'is_active' => 'boolean',
    ];
}
