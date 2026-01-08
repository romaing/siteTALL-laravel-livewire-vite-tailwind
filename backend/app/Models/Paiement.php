<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Paiement extends Model
{
    use HasFactory;

    protected $fillable = [
        'inscription_id', 'montant', 'date_paiement', 'methode',
        'stripe_payment_intent_id', 'statut', 'notes',
    ];

    protected $casts = [
        'montant' => 'decimal:2',
        'date_paiement' => 'datetime',
    ];

    public function inscription()
    {
        return $this->belongsTo('App\Models\Inscription');
    }

    public function scopeSucces($query)
    {
        return $query->where('statut', 'succes');
    }

    public function scopeEnAttente($query)
    {
        return $query->where('statut', 'en_attente');
    }

    public function scopeStripe($query)
    {
        return $query->where('methode', 'stripe');
    }
}
