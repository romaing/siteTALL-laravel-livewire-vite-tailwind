<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Faq extends Model
{
    protected $fillable = [
        'question',
        'answer',
        'icon',
        'order',
        'active'
    ];

    protected $casts = [
        'active' => 'boolean',
        'order' => 'integer'
    ];

    /**
     * Scope for active FAQs ordered by order field
     */
    public function scopeActive($query)
    {
        return $query->where('active', true)->orderBy('order');
    }
}
