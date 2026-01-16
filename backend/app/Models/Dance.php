<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Dance extends Model
{
    protected $fillable = [
        'slug',
        'title',
        'description',
        'history',
        'characteristics',
        'program',
        'image',
        'media_id',
        'tempo',
        'style',
        'level',
        'ambiance',
        'active',
        'order',
    ];

    protected $casts = [
        'characteristics' => 'array',
        'program' => 'array',
    ];

    public function getRouteKeyName()
    {
        return 'slug';
    }

    public function scopeActive($query)
    {
        return $query->where('active', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('order');
    }

    /**
     * Get the media associated with the dance.
     */
    public function media(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo('App\Models\Media');
    }

    /**
     * Get the image URL attribute (for backward compatibility).
     */
    public function getImageUrlAttribute(): ?string
    {
        return $this->media ? asset('storage/' . $this->media->path) : null;
    }
}
