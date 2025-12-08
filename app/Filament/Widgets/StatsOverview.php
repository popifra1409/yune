<?php

namespace App\Filament\Widgets;

use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use App\Models\Membre;
use App\Models\Evenement;
use App\Models\Contribution;
use App\Models\Tontine;
use App\Models\ProjetInvestissement;

class StatsOverview extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Membres Actifs', Membre::where('statut_membre', 'actif')->count())
                ->description('Total des membres actifs')
                ->descriptionIcon('heroicon-m-users')
                ->color('success'),

            Stat::make('Événements en cours', Evenement::where('statut', 'en_cours')->count())
                ->description('Événements actifs')
                ->descriptionIcon('heroicon-m-calendar')
                ->color('warning'),

            Stat::make('Total Contributions', number_format(Contribution::where('statut', 'validee')->sum('montant'), 0, ',', ' ') . ' FCFA')
                ->description('Contributions validées')
                ->descriptionIcon('heroicon-m-banknotes')
                ->color('success'),

            Stat::make('Tontines Actives', Tontine::where('statut', 'active')->count())
                ->description('Tontines en cours')
                ->descriptionIcon('heroicon-m-circle-stack')
                ->color('info'),

            Stat::make('Projets en cours', ProjetInvestissement::whereIn('statut', ['collecte', 'execution'])->count())
                ->description('Projets actifs')
                ->descriptionIcon('heroicon-m-briefcase')
                ->color('warning'),

            Stat::make('Budget Projets', number_format(ProjetInvestissement::whereIn('statut', ['collecte', 'execution'])->sum('budget_total'), 0, ',', ' ') . ' FCFA')
                ->description('Budget total des projets')
                ->descriptionIcon('heroicon-m-currency-dollar')
                ->color('success'),
        ];
    }
}
