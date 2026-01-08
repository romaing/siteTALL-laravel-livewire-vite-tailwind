<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Professeur;
use App\Models\Inscription;

class Stage extends Model
{
    use HasFactory;

    protected $fillable = [
        'titre', 'description', 'programme', 'date_debut', 'date_fin',
        'lieu', 'adresse', 'ville', 'code_postal', 'capacite',
        'places_disponibles', 'prix', 'niveau', 'types_danse',
        'photo_url', 'statut', 'hebergement_disponible',
        'infos_hebergement', 'repas_inclus', 'infos_repas', 'professeur_id'
    ];

    protected $casts = [
        'date_debut' => 'datetime',
        'date_fin' => 'datetime',
        'types_danse' => 'array',
        'prix' => 'decimal:2',
        'hebergement_disponible' => 'boolean',
        'repas_inclus' => 'boolean',
    ];

    public function professeur()
    {
        return $this->belongsTo('App\Models\Professeur');
    }

    public function inscriptions()
    {
        return $this->hasMany('App\Models\Inscription');
    }

    public function scopeAVenir($query)
    {
        return $query->where('date_debut', '>', now());
    }

    public function scopeOuvert($query)
    {
        return $query->where('statut', 'ouvert');
    }

    public function scopeComplet($query)
    {
        return $query->where('statut', 'complet');
    }
}
