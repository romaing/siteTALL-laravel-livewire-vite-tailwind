<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cours extends Model
{
    use HasFactory;

    protected $fillable = [
        'titre', 'description', 'type_danse', 'niveau',
        'jour_semaine', 'heure_debut', 'heure_fin', 'lieu',
        'adresse', 'ville', 'code_postal', 'prix_mensuel',
        'prix_essai', 'media_id', 'actif',
    ];

    protected $casts = [
        'heure_debut' => 'datetime',
        'heure_fin' => 'datetime',
        'prix_mensuel' => 'decimal:2',
        'prix_essai' => 'decimal:2',
        'actif' => 'boolean',
    ];

    public function professeurs()
    {
        return $this->belongsToMany('App\Models\Professeur');
    }

    public function inscriptions()
    {
        return $this->hasMany('App\Models\Inscription');
    }

    public function media()
    {
        return $this->belongsTo('App\Models\Media');
    }

    public function scopeActif($query)
    {
        return $query->where('actif', true);
    }
}
