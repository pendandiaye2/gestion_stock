<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Produit extends Model
{
    protected $fillable = [
        'reference', 'designation', 'description', 'categorie_id',
        'fournisseur_id', 'unite', 'prix_achat', 'prix_vente',
        'code_barre', 'qr_code_path', 'seuil_alerte', 'stock_securite',
        'methode_valorisation', 'emplacement', 'image', 'actif'
    ];

    protected $casts = [
        'actif' => 'boolean',
        'prix_achat' => 'float',
        'prix_vente' => 'float',
    ];

    public function categorie(): BelongsTo
    {
        return $this->belongsTo(Categorie::class);
    }

    public function fournisseur(): BelongsTo
    {
        return $this->belongsTo(Fournisseur::class);
    }

    public function stocks(): HasMany
    {
        return $this->hasMany(Stock::class);
    }

    public function mouvements(): HasMany
    {
        return $this->hasMany(Mouvement::class);
    }

    public function alertes(): HasMany
    {
        return $this->hasMany(Alerte::class);
    }

    // Quantité totale tous entrepôts confondus
    public function getQuantiteTotaleAttribute(): int
    {
        return $this->stocks->sum('quantite');
    }

    // Valeur totale du stock (PMP × quantité)
    public function getValeurStockAttribute(): float
    {
        return $this->stocks->sum(fn($s) => $s->quantite * $s->valeur_unitaire);
    }

    // Vérifie si le stock est sous le seuil d'alerte
    public function getEstEnRuptureAttribute(): bool
    {
        return $this->quantite_totale <= $this->seuil_alerte;
    }
}