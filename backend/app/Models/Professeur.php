<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Professeur extends Model
{
    use HasFactory;

    protected $fillable = [
        'nom', 'prenom', 'email', 'telephone', 'biographie',
        'media_id', 'specialites', 'actif',
    ];

    protected $casts = [
        'specialites' => 'array',
        'actif' => 'boolean',
    ];

    /**
     * Get the stages associated with the professor.
     */
    public function stages(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany('App\Models\Stage');
    }

    /**
     * Get the courses associated with the professor.
     */
    public function cours(): \Illuminate\Database\Eloquent\Relations\BelongsToMany
    {
        return $this->belongsToMany('App\Models\Cours');
    }

    /**
     * Get the media associated with the professor.
     */
    public function media(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo('App\Models\Media');
    }

    /**
     * Get the full name attribute.
     */
    public function getFullNameAttribute(): string
    {
        return "{$this->prenom} {$this->nom}";
    }

    /**
     * Get the photo URL attribute.
     */
    public function getPhotoUrlAttribute(): ?string
    {
        return $this->media ? asset('storage/' . $this->media->path) : null;
    }

    /**
     * Scope for active professors only.
     */
    public function scopeActif($query)
    {
        return $query->where('actif', true);
    }
}
