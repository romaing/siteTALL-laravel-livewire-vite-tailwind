<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tarif extends Model
{
    use HasFactory;

    protected $fillable = [
        'nom',
        'description',
        'prix',
        'duree_mois',
        'type_danse',
        'niveau',
        'actif',
        'places_disponibles',
        'date_debut',
        'date_fin',
    ];

    protected $casts = [
        'prix' => 'decimal:2',
        'duree_mois' => 'integer',
        'actif' => 'boolean',
        'places_disponibles' => 'integer',
        'date_debut' => 'date',
        'date_fin' => 'date',
    ];

    public function scopeActif($query)
    {
        return $query->where('actif', true);
    }

    public function scopeDisponible($query)
    {
        return $query->where('places_disponibles', '>', 0);
    }
}
