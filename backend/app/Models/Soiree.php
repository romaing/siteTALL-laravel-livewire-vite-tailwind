<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Soiree extends Model
{
    use HasFactory;

    protected $fillable = [
        'titre', 'description', 'date', 'heure_debut', 'heure_fin',
        'lieu', 'adresse', 'ville', 'code_postal', 'capacite',
        'places_disponibles', 'prix', 'theme', 'dj_invite',
        'programme', 'photo_url', 'statut', 'types_danse',
        'professeurs_ids', 'covoiturage_organise', 'infos_covoiturage',
    ];

    protected $casts = [
        'date' => 'date',
        'heure_debut' => 'datetime',
        'heure_fin' => 'datetime',
        'types_danse' => 'array',
        'prix' => 'decimal:2',
        'covoiturage_organise' => 'boolean',
        'professeurs_ids' => 'array',
    ];

    public function professeurs()
    {
        return $this->belongsToMany('App\Models\Professeur');
    }

    public function inscriptions()
    {
        return $this->hasMany('App\Models\Inscription');
    }

    public function scopeAVenir($query)
    {
        return $query->where('date', '>=', now()->toDateString());
    }

    public function scopeOuvert($query)
    {
        return $query->where('statut', 'ouvert');
    }

    public function scopeComplet($query)
    {
        return $query->where('statut', 'complet');
    }

    public function scopePasse($query)
    {
        return $query->where('date', '<', now()->toDateString());
    }
}
