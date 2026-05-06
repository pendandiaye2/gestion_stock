<?php

namespace App\Filament\Widgets;

use App\Models\Produit;
use App\Models\Mouvement;
use App\Models\Alerte;
use App\Models\Stock;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends BaseWidget
{
    protected function getStats(): array
    {
        $totalProduits = Produit::where('actif', true)->count();

        $valeurStock = Stock::join('produits', 'stocks.produit_id', '=', 'produits.id')
            ->selectRaw('SUM(stocks.quantite * stocks.valeur_unitaire) as total')
            ->value('total') ?? 0;

        $alertesActives = Alerte::where('traitee', false)->count();

        $entreesDuJour = Mouvement::whereDate('date_mouvement', today())
            ->whereIn('type', ['entree', 'retour_client'])
            ->sum('quantite');

        $sortiesDuJour = Mouvement::whereDate('date_mouvement', today())
            ->whereIn('type', ['sortie', 'retour_fournisseur'])
            ->sum('quantite');

        return [
            Stat::make('Total Produits', $totalProduits)
                ->description('Produits actifs en catalogue')
                ->descriptionIcon('heroicon-o-cube')
                ->color('primary'),

            Stat::make('Valeur du Stock', number_format($valeurStock, 0, ',', ' ') . ' FCFA')
                ->description('Valorisation totale des stocks')
                ->descriptionIcon('heroicon-o-banknotes')
                ->color('success'),

            Stat::make('Alertes Actives', $alertesActives)
                ->description('Ruptures imminentes non traitées')
                ->descriptionIcon('heroicon-o-bell-alert')
                ->color($alertesActives > 0 ? 'danger' : 'success'),

            Stat::make('Mouvements aujourd\'hui', $entreesDuJour + $sortiesDuJour)
                ->description("↑ $entreesDuJour entrées · ↓ $sortiesDuJour sorties")
                ->descriptionIcon('heroicon-o-arrows-right-left')
                ->color('info'),
        ];
    }
}   