<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Course extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'category',
        'level',
        'age_group',
        'duration_minutes',
        'description',
        'highlights',
        'image_path',
        'is_featured',
        'sort_order',
    ];

    protected $casts = [
        'highlights' => 'array',
        'is_featured' => 'boolean',
    ];

    public function schedules(): HasMany
    {
        return $this->hasMany(ClassSchedule::class);
    }
}
