<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LigneCommande extends Model
{
    protected $table = 'lignes_commande';
    protected $fillable = [
        'commande_achat_id', 'produit_id', 'quantite_commandee',
        'quantite_recue', 'prix_unitaire', 'total'
    ];

    protected $casts = [
        'quantite_commandee' => 'integer',
        'quantite_recue' => 'integer',
        'prix_unitaire' => 'float',
        'total' => 'float',
    ];

    protected static function boot()
    {
        parent::boot();
        // Calcule automatiquement le total
        static::saving(function ($ligne) {
            $ligne->total = $ligne->quantite_commandee * $ligne->prix_unitaire;
        });
    }

    public function commandeAchat(): BelongsTo
    {
        return $this->belongsTo(CommandeAchat::class);
    }

    public function produit(): BelongsTo
    {
        return $this->belongsTo(Produit::class);
    }

    public function getQuantiteRestanteAttribute(): int
    {
        return $this->quantite_commandee - $this->quantite_recue;
    }
}