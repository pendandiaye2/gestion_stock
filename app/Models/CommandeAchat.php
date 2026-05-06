<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CommandeAchat extends Model
{
    protected $table = 'commandes_achats';
    protected $fillable = [
        'numero', 'fournisseur_id', 'entrepot_id', 'statut',
        'date_commande', 'date_livraison_prevue', 'date_livraison_reelle',
        'total_ht', 'tva', 'total_ttc', 'notes', 'created_by', 'validated_by', 'validated_at'
    ];

    protected $casts = [
        'date_commande' => 'date',
        'date_livraison_prevue' => 'date',
        'date_livraison_reelle' => 'date',
        'validated_at' => 'datetime',
        'total_ht' => 'float',
        'tva' => 'float',
        'total_ttc' => 'float',
    ];

    const STATUTS = [
        'brouillon' => 'Brouillon',
        'envoyee' => 'Envoyée',
        'partiellement_recue' => 'Partiellement reçue',
        'recue' => 'Reçue',
        'annulee' => 'Annulée',
    ];

    // Génère le numéro automatiquement
    protected static function boot()
    {
        parent::boot();
        static::creating(function ($commande) {
            $annee = now()->year;
            $count = static::whereYear('created_at', $annee)->count() + 1;
            $commande->numero = 'BC-' . $annee . '-' . str_pad($count, 4, '0', STR_PAD_LEFT);
        });
    }

    public function fournisseur(): BelongsTo
    {
        return $this->belongsTo(Fournisseur::class);
    }

    public function entrepot(): BelongsTo
    {
        return $this->belongsTo(Entrepot::class);
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function validatedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'validated_by');
    }

    public function lignes(): HasMany
    {
        return $this->hasMany(LigneCommande::class);
    }

    public function mouvements(): HasMany
    {
        return $this->hasMany(Mouvement::class);
    }

    // Recalcule les totaux
    public function recalculerTotaux(): void
    {
        $totalHT = $this->lignes->sum('total');
        $this->update([
            'total_ht' => $totalHT,
            'total_ttc' => $totalHT * (1 + $this->tva / 100),
        ]);
    }
}