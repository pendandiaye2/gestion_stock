<?php

namespace App\Jobs;

use App\Models\Stock;
use App\Models\Alerte;
use App\Models\Produit;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class VerifierAlertes implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function handle(): void
    {
        $stocks = Stock::with(['produit', 'entrepot'])->get();

        foreach ($stocks as $stock) {
            $produit = $stock->produit;
            if (!$produit) continue;

            // Supprimer anciennes alertes non traitées
            Alerte::where('produit_id', $produit->id)
                  ->where('entrepot_id', $stock->entrepot_id)
                  ->where('traitee', false)
                  ->delete();

            if ($stock->quantite <= 0) {
                Alerte::create([
                    'produit_id'        => $produit->id,
                    'entrepot_id'       => $stock->entrepot_id,
                    'type'              => 'rupture',
                    'quantite_actuelle' => $stock->quantite,
                    'seuil_alerte'      => $produit->seuil_alerte,
                ]);
            } elseif ($stock->quantite <= $produit->seuil_alerte) {
                Alerte::create([
                    'produit_id'        => $produit->id,
                    'entrepot_id'       => $stock->entrepot_id,
                    'type'              => 'rupture_imminente',
                    'quantite_actuelle' => $stock->quantite,
                    'seuil_alerte'      => $produit->seuil_alerte,
                ]);
            }
        }
    }
}