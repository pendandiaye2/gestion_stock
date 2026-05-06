<?php

namespace App\Filament\Pages;

use App\Filament\Widgets\StatsOverview;
use App\Filament\Widgets\MouvementsChart;
use Filament\Pages\Dashboard as BaseDashboard;

class Dashboard extends BaseDashboard
{
    protected static ?string $navigationIcon = 'heroicon-o-home';
    protected static ?string $title = 'Tableau de bord';

    public function getWidgets(): array
    {
        return [
            StatsOverview::class,
            MouvementsChart::class,
        ];
    }

    public function getColumns(): int | array
    {
        return 2;
    }
}