<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Mouvement extends Model
{
    protected $fillable = [
        'produit_id', 'type', 'quantite', 'prix_unitaire', 'valeur_totale',
        'entrepot_id', 'entrepot_destination_id', 'reference_doc',
        'fournisseur_id', 'commande_achat_id', 'user_id', 'motif', 'date_mouvement'
    ];

    protected $casts = [
        'quantite' => 'integer',
        'prix_unitaire' => 'float',
        'valeur_totale' => 'float',
        'date_mouvement' => 'datetime',
    ];

    // Types de mouvements
    const TYPES = [
        'entree' => 'Entrée Stock',
        'sortie' => 'Sortie Stock',
        'ajustement' => 'Ajustement',
        'transfert_entree' => 'Transfert (Entrée)',
        'transfert_sortie' => 'Transfert (Sortie)',
        'retour_fournisseur' => 'Retour Fournisseur',
        'retour_client' => 'Retour Client',
    ];

    public function produit(): BelongsTo
    {
        return $this->belongsTo(Produit::class);
    }

    public function entrepot(): BelongsTo
    {
        return $this->belongsTo(Entrepot::class);
    }

    public function entrepotDestination(): BelongsTo
    {
        return $this->belongsTo(Entrepot::class, 'entrepot_destination_id');
    }

    public function fournisseur(): BelongsTo
    {
        return $this->belongsTo(Fournisseur::class);
    }

    public function commandeAchat(): BelongsTo
    {
        return $this->belongsTo(CommandeAchat::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function getTypeLibelleAttribute(): string
    {
        return self::TYPES[$this->type] ?? $this->type;
    }
}