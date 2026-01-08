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

    public function stages()
    {
        return $this->hasMany('App\Models\Stage');
    }

    public function cours()
    {
        return $this->belongsToMany('App\Models\Cours');
    }

    public function media()
    {
        return $this->belongsTo('App\Models\Media');
    }

    public function getFullNameAttribute()
    {
        return "{$this->prenom} {$this->nom}";
    }

    public function getPhotoUrlAttribute()
    {
        return $this->media ? asset($this->media->path) : null;
    }
}
