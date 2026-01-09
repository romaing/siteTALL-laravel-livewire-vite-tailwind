<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    use HasFactory;

    protected $fillable = [
        'nom',
        'email',
        'telephone',
        'sujet',
        'message',
        'statut',
        'ip_address',
        'user_agent',
        'notes_admin',
    ];

    protected $casts = [
        'statut' => 'string',
    ];

    /**
     * Scope for unread messages.
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     */
    public function scopeNonLu($query): \Illuminate\Database\Eloquent\Builder
    {
        return $query->where('statut', 'non_lu');
    }

    /**
     * Scope for read messages.
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     */
    public function scopeLu($query): \Illuminate\Database\Eloquent\Builder
    {
        return $query->where('statut', 'lu');
    }

    /**
     * Scope for replied messages.
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     */
    public function scopeRepondu($query): \Illuminate\Database\Eloquent\Builder
    {
        return $query->where('statut', 'repondu');
    }
}
