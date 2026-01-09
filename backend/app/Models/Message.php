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

    public function scopeNonLu($query)
    {
        return $query->where('statut', 'non_lu');
    }

    public function scopeLu($query)
    {
        return $query->where('statut', 'lu');
    }

    public function scopeRepondu($query)
    {
        return $query->where('statut', 'repondu');
    }
}
