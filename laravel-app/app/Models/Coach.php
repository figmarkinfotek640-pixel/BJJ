<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Coach extends Model
{
    protected $fillable = [
        'gym_id',
        'name',
        'slug',
        'title',
        'belt_rank',
        'lineage',
        'bio',
        'achievements',
        'image_path',
        'is_featured',
        'sort_order',
    ];

    protected $casts = [
        'achievements' => 'array',
        'is_featured' => 'boolean',
    ];

    public function gym(): BelongsTo
    {
        return $this->belongsTo(Gym::class);
    }

    public function schedules(): HasMany
    {
        return $this->hasMany(ClassSchedule::class);
    }
}
