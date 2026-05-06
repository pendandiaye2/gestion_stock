<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Categorie extends Model
{
    protected $fillable = [
        'nom', 'code', 'description', 'couleur', 'actif'
    ];
    protected $attributes = [
        'couleur' => '#3B82F6',
        'actif'   => true,
    ];

    protected $casts = [
        'actif' => 'boolean',
    ];

    public function produits(): HasMany
    {
        return $this->hasMany(Produit::class);
    }
}