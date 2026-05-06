<?php

namespace App\Services;

use App\Models\Mouvement;
use App\Models\Stock;
use App\Models\Alerte;
use App\Models\Produit;
use Illuminate\Support\Facades\DB;

class MouvementService
{
    public function enregistrer(array $data): Mouvement
    {
        return DB::transaction(function () use ($data) {

            // 1. Créer le mouvement
            $data['valeur_totale'] = $data['quantite'] * ($data['prix_unitaire'] ?? 0);
            $mouvement = Mouvement::create($data);

            // 2. Mettre à jour le stock
            $this->mettreAJourStock($mouvement);

            // 3. Vérifier les alertes
            $this->verifierAlertes($mouvement->produit_id, $mouvement->entrepot_id);

            return $mouvement;
        });
    }

    private function mettreAJourStock(Mouvement $mouvement): void
    {
        $stock = Stock::firstOrCreate(
            [
                'produit_id'  => $mouvement->produit_id,
                'entrepot_id' => $mouvement->entrepot_id,
            ],
            [
                'quantite'       => 0,
                'valeur_unitaire' => 0,
            ]
        );

        $produit = Produit::find($mouvement->produit_id);

        if (in_array($mouvement->type, ['entree', 'retour_client', 'transfert_entree'])) {
            // Calcul PMP
            if ($produit->methode_valorisation === 'PMP') {
                $ancienneValeur  = $stock->quantite * $stock->valeur_unitaire;
                $nouvelleValeur  = $mouvement->quantite * $mouvement->prix_unitaire;
                $nouvelleQuantite = $stock->quantite + $mouvement->quantite;
                $nouveauPMP = $nouvelleQuantite > 0
                    ? ($ancienneValeur + $nouvelleValeur) / $nouvelleQuantite
                    : $mouvement->prix_unitaire;

                $stock->update([
                    'quantite'        => $nouvelleQuantite,
                    'valeur_unitaire' => round($nouveauPMP, 2),
                    'date_maj'        => now(),
                ]);
            } else {
                // FIFO / LIFO — on met juste à jour la quantité
                $stock->update([
                    'quantite' => $stock->quantite + $mouvement->quantite,
                    'date_maj' => now(),
                ]);
            }

        } elseif (in_array($mouvement->type, ['sortie', 'retour_fournisseur', 'transfert_sortie', 'ajustement'])) {
            $stock->update([
                'quantite' => max(0, $stock->quantite - $mouvement->quantite),
                'date_maj' => now(),
            ]);

            // Si transfert, ajouter dans l'entrepôt destination
            if ($mouvement->type === 'transfert_sortie' && $mouvement->entrepot_destination_id) {
                $stockDest = Stock::firstOrCreate(
                    [
                        'produit_id'  => $mouvement->produit_id,
                        'entrepot_id' => $mouvement->entrepot_destination_id,
                    ],
                    ['quantite' => 0, 'valeur_unitaire' => $stock->valeur_unitaire]
                );
                $stockDest->update([
                    'quantite' => $stockDest->quantite + $mouvement->quantite,
                    'date_maj' => now(),
                ]);
            }
        }
    }

    private function verifierAlertes(int $produitId, int $entrepotId): void
    {
        $stock   = Stock::where('produit_id', $produitId)
                        ->where('entrepot_id', $entrepotId)
                        ->first();
        $produit = Produit::find($produitId);

        if (!$stock || !$produit) return;

        // Supprimer les anciennes alertes non traitées pour ce produit
        Alerte::where('produit_id', $produitId)
              ->where('entrepot_id', $entrepotId)
              ->where('traitee', false)
              ->delete();

        if ($stock->quantite <= 0) {
            Alerte::create([
                'produit_id'       => $produitId,
                'entrepot_id'      => $entrepotId,
                'type'             => 'rupture',
                'quantite_actuelle' => $stock->quantite,
                'seuil_alerte'     => $produit->seuil_alerte,
            ]);
        } elseif ($stock->quantite <= $produit->seuil_alerte) {
            Alerte::create([
                'produit_id'       => $produitId,
                'entrepot_id'      => $entrepotId,
                'type'             => 'rupture_imminente',
                'quantite_actuelle' => $stock->quantite,
                'seuil_alerte'     => $produit->seuil_alerte,
            ]);
        }
    }
}