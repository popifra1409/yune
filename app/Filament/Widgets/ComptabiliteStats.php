<?php

namespace App\Filament\Widgets;

use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use App\Models\CompteBancaire;
use App\Models\Transaction;

class ComptabiliteStats extends BaseWidget
{
    protected function getStats(): array
    {
        $totalSoldes = CompteBancaire::where('actif', true)->sum('solde_actuel');
        $entreesMois = Transaction::where('type', 'entree')
            ->whereMonth('date_transaction', now()->month)
            ->whereYear('date_transaction', now()->year)
            ->sum('montant');
        $sortiesMois = Transaction::where('type', 'sortie')
            ->whereMonth('date_transaction', now()->month)
            ->whereYear('date_transaction', now()->year)
            ->sum('montant');
        $balanceMois = $entreesMois - $sortiesMois;

        return [
            Stat::make('Solde Total', number_format($totalSoldes, 0, ',', ' ') . ' FCFA')
                ->description('Tous comptes confondus')
                ->descriptionIcon('heroicon-m-banknotes')
                ->color('success'),

            Stat::make('Entrées du mois', number_format($entreesMois, 0, ',', ' ') . ' FCFA')
                ->description('Recettes de ' . now()->format('F Y'))
                ->descriptionIcon('heroicon-m-arrow-trending-up')
                ->color('success'),

            Stat::make('Sorties du mois', number_format($sortiesMois, 0, ',', ' ') . ' FCFA')
                ->description('Dépenses de ' . now()->format('F Y'))
                ->descriptionIcon('heroicon-m-arrow-trending-down')
                ->color('danger'),

            Stat::make('Balance du mois', number_format($balanceMois, 0, ',', ' ') . ' FCFA')
                ->description($balanceMois >= 0 ? 'Excédent' : 'Déficit')
                ->descriptionIcon($balanceMois >= 0 ? 'heroicon-m-check-circle' : 'heroicon-m-exclamation-circle')
                ->color($balanceMois >= 0 ? 'success' : 'danger'),
        ];
    }
}
