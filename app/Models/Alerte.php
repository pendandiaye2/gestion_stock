<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Alerte extends Model
{
    protected $fillable = [
        'produit_id', 'entrepot_id', 'type', 'quantite_actuelle',
        'seuil_alerte', 'traitee', 'commande_suggeree',
        'traitee_at', 'traitee_par'
    ];

    protected $casts = [
        'traitee' => 'boolean',
        'commande_suggeree' => 'boolean',
        'traitee_at' => 'datetime',
        'quantite_actuelle' => 'integer',
        'seuil_alerte' => 'integer',
    ];

    const TYPES = [
        'rupture_imminente' => 'Rupture Imminente',
        'rupture' => 'Rupture de Stock',
        'surstock' => 'Surstock',
    ];

    public function produit(): BelongsTo
    {
        return $this->belongsTo(Produit::class);
    }

    public function entrepot(): BelongsTo
    {
        return $this->belongsTo(Entrepot::class);
    }

    public function traitePar(): BelongsTo
    {
        return $this->belongsTo(User::class, 'traitee_par');
    }
}