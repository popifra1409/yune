<?php

namespace App\Filament\Pages;

use Filament\Pages\Dashboard as BaseDashboard;

class Dashboard extends BaseDashboard
{
    public function getWidgets(): array
    {
        return [
            \App\Filament\Widgets\StatsOverview::class,
            \App\Filament\Widgets\ComptabiliteStats::class,
            \App\Filament\Widgets\FluxFinanciersChart::class,
            \App\Filament\Widgets\ContributionsChart::class,
            \App\Filament\Widgets\EvenementsChart::class,
            \App\Filament\Widgets\LatestContributions::class,
        ];
    }
    
    public function getColumns(): int | string | array
    {
        return 2;
    }
}