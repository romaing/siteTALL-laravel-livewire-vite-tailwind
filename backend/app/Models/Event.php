<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    use HasFactory;

    protected $fillable = [
        'title', 'description', 'startDate', 'endDate', 'location', 'address', 'city',
        'department', 'coordinates', 'price', 'danceType', 'organizer', 'source',
        'sourceUrl', 'imageUrl', 'collectedAt', 'validated'
    ];

    protected $casts = [
        'startDate' => 'datetime',
        'endDate' => 'datetime',
        'collectedAt' => 'datetime',
        'coordinates' => 'array',
        'validated' => 'boolean',
    ];
}

