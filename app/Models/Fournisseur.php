<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Fournisseur extends Model
{
    protected $fillable = [
        'nom', 'code', 'contact_nom', 'email', 'telephone',
        'adresse', 'ville', 'pays', 'conditions_paiement',
        'delai_livraison', 'note_evaluation', 'notes', 'actif'
    ];

    protected $casts = [
        'actif' => 'boolean',
        'note_evaluation' => 'float',
    ];

    protected $attributes = [
        'note_evaluation'     => 0,
        'delai_livraison'     => 7,
        'conditions_paiement' => '30 jours',
        'pays'                => 'Sénégal',
        'actif'               => true,
    ];

    public function produits(): HasMany
    {
        return $this->hasMany(Produit::class);
    }

    public function commandesAchat(): HasMany
    {
        return $this->hasMany(CommandeAchat::class);
    }

    public function mouvements(): HasMany
    {
        return $this->hasMany(Mouvement::class);
    }
}