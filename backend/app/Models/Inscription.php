<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Inscription extends Model
{
    use HasFactory;

    protected $fillable = [
        'stage_id', 'cours_id', 'user_id', 'nom', 'prenom',
        'email', 'telephone', 'date_naissance', 'adresse',
        'ville', 'code_postal', 'statut', 'montant_total',
        'montant_paye', 'hebergement_souhaite', 'repas_souhaite',
        'informations_medicales', 'remarques', 'date_inscription',
    ];

    protected $casts = [
        'date_naissance' => 'date',
        'date_inscription' => 'datetime',
        'montant_total' => 'decimal:2',
        'montant_paye' => 'decimal:2',
        'hebergement_souhaite' => 'boolean',
        'repas_souhaite' => 'boolean',
    ];

    public function stage()
    {
        return $this->belongsTo('App\Models\Stage');
    }

    public function cours()
    {
        return $this->belongsTo('App\Models\Cours');
    }

    public function user()
    {
        return $this->belongsTo('App\Models\User');
    }

    public function paiements()
    {
        return $this->hasMany('App\Models\Paiement');
    }

    public function getSoldeDuAttribute()
    {
        return $this->montant_total - $this->montant_paye;
    }

    public function scopeConfirmee($query)
    {
        return $query->where('statut', 'confirme');
    }

    public function scopeEnAttente($query)
    {
        return $query->where('statut', 'en_attente');
    }
}
