<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Professeur extends Model
{
    use HasFactory;

    protected $fillable = [
        'nom', 'prenom', 'email', 'telephone', 'biographie',
        'photo_url', 'specialites', 'actif',
    ];

    protected $casts = [
        'specialites' => 'array',
        'actif' => 'boolean',
    ];

    public function stages()
    {
        return $this->hasMany('App\Models\Stage');
    }

    public function cours()
    {
        return $this->hasMany('App\Models\Cours');
    }

    public function getFullNameAttribute()
    {
        return "{$this->prenom} {$this->nom}";
    }
}
