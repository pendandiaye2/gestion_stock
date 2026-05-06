<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Stock extends Model
{
    protected $fillable = [
        'produit_id', 'entrepot_id', 'quantite', 'valeur_unitaire', 'date_maj'
    ];

    protected $casts = [
        'quantite' => 'integer',
        'valeur_unitaire' => 'float',
        'date_maj' => 'datetime',
    ];

    public function produit(): BelongsTo
    {
        return $this->belongsTo(Produit::class);
    }

    public function entrepot(): BelongsTo
    {
        return $this->belongsTo(Entrepot::class);
    }

    public function getValeurTotaleAttribute(): float
    {
        return $this->quantite * $this->valeur_unitaire;
    }
}