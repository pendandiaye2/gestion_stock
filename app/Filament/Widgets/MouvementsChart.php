<?php

namespace App\Filament\Widgets;

use App\Models\Mouvement;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Carbon;

class MouvementsChart extends ChartWidget
{
    protected static ?string $heading = 'Mouvements des 30 derniers jours';
    protected static ?int $sort = 2;
    protected int | string | array $columnSpan = 'full';

    protected function getData(): array
    {
        $entrees = [];
        $sorties = [];
        $labels  = [];

        for ($i = 29; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $labels[] = $date->format('d/m');

            $entrees[] = Mouvement::whereDate('date_mouvement', $date)
                ->whereIn('type', ['entree', 'retour_client', 'transfert_entree'])
                ->sum('quantite');

            $sorties[] = Mouvement::whereDate('date_mouvement', $date)
                ->whereIn('type', ['sortie', 'retour_fournisseur', 'transfert_sortie'])
                ->sum('quantite');
        }

        return [
            'datasets' => [
                [
                    'label'           => 'Entrées',
                    'data'            => $entrees,
                    'borderColor'     => '#10B981',
                    'backgroundColor' => '#10B98120',
                    'fill'            => true,
                ],
                [
                    'label'           => 'Sorties',
                    'data'            => $sorties,
                    'borderColor'     => '#EF4444',
                    'backgroundColor' => '#EF444420',
                    'fill'            => true,
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}