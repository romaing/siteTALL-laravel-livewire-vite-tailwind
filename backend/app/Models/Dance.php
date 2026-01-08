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
}
