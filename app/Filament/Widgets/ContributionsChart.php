<?php

namespace App\Filament\Widgets;

use Filament\Widgets\ChartWidget;
use App\Models\Contribution;
use Illuminate\Support\Facades\DB;

class ContributionsChart extends ChartWidget
{
    protected static ?string $heading = 'Contributions mensuelles';

    protected function getData(): array
    {
        $data = Contribution::where('statut', 'validee')
            ->where('date_contribution', '>=', now()->subMonths(6))
            ->select(
                DB::raw('MONTH(date_contribution) as month'),
                DB::raw('YEAR(date_contribution) as year'),
                DB::raw('SUM(montant) as total')
            )
            ->groupBy('year', 'month')
            ->orderBy('year')
            ->orderBy('month')
            ->get();

        $labels = [];
        $values = [];

        foreach ($data as $item) {
            $labels[] = date('M Y', mktime(0, 0, 0, $item->month, 1, $item->year));
            $values[] = $item->total;
        }

        return [
            'datasets' => [
                [
                    'label' => 'Contributions (FCFA)',
                    'data' => $values,
                    'backgroundColor' => 'rgba(59, 130, 246, 0.5)',
                    'borderColor' => 'rgb(59, 130, 246)',
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}
