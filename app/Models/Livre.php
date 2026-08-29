<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Livre extends Model
{
    use HasFactory;

    protected $fillable = [
        'titre',
        'auteur',
        'isbn',
        'annee',
        'quantite',
        'categorie_id',
    ];

    protected $casts = [
        'annee' => 'integer',
        'quantite' => 'integer',
    ];

    public function categorie()
    {
        return $this->belongsTo(Categorie::class, 'categorie_id');
    }

    public function emprunts()
    {
        return $this->hasMany(Emprunt::class);
    }

    public function estDisponible(): bool
    {
        return $this->quantite > 0;
    }
}
