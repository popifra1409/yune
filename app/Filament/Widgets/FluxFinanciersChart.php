<?php

namespace App\Filament\Widgets;

use Filament\Widgets\ChartWidget;
use App\Models\Transaction;
use Illuminate\Support\Facades\DB;

class FluxFinanciersChart extends ChartWidget
{
    protected static ?string $heading = 'Flux financiers (6 derniers mois)';

    protected function getData(): array
    {
        $entrees = Transaction::where('type', 'entree')
            ->where('date_transaction', '>=', now()->subMonths(6))
            ->select(
                DB::raw('MONTH(date_transaction) as month'),
                DB::raw('YEAR(date_transaction) as year'),
                DB::raw('SUM(montant) as total')
            )
            ->groupBy('year', 'month')
            ->orderBy('year')
            ->orderBy('month')
            ->get();

        $sorties = Transaction::where('type', 'sortie')
            ->where('date_transaction', '>=', now()->subMonths(6))
            ->select(
                DB::raw('MONTH(date_transaction) as month'),
                DB::raw('YEAR(date_transaction) as year'),
                DB::raw('SUM(montant) as total')
            )
            ->groupBy('year', 'month')
            ->orderBy('year')
            ->orderBy('month')
            ->get();

        $labels = [];
        $entreesData = [];
        $sortiesData = [];

        // Générer les 6 derniers mois
        for ($i = 5; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $labels[] = $date->format('M Y');

            $entree = $entrees->firstWhere(function ($item) use ($date) {
                return $item->month == $date->month && $item->year == $date->year;
            });
            $entreesData[] = $entree ? $entree->total : 0;

            $sortie = $sorties->firstWhere(function ($item) use ($date) {
                return $item->month == $date->month && $item->year == $date->year;
            });
            $sortiesData[] = $sortie ? $sortie->total : 0;
        }

        return [
            'datasets' => [
                [
                    'label' => 'Entrées (FCFA)',
                    'data' => $entreesData,
                    'backgroundColor' => 'rgba(34, 197, 94, 0.5)',
                    'borderColor' => 'rgb(34, 197, 94)',
                ],
                [
                    'label' => 'Sorties (FCFA)',
                    'data' => $sortiesData,
                    'backgroundColor' => 'rgba(239, 68, 68, 0.5)',
                    'borderColor' => 'rgb(239, 68, 68)',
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
