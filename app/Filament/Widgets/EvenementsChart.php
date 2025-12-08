<?php

namespace App\Filament\Widgets;

use Filament\Widgets\ChartWidget;
use App\Models\Evenement;
use App\Models\TypeEvenement;

class EvenementsChart extends ChartWidget
{
    protected static ?string $heading = 'Événements par catégorie';

    protected function getData(): array
    {
        $heureux = Evenement::whereHas('typeEvenement', function ($query) {
            $query->where('categorie', 'heureux');
        })->count();

        $malheureux = Evenement::whereHas('typeEvenement', function ($query) {
            $query->where('categorie', 'malheureux');
        })->count();

        return [
            'datasets' => [
                [
                    'label' => 'Événements',
                    'data' => [$heureux, $malheureux],
                    'backgroundColor' => [
                        'rgba(34, 197, 94, 0.5)',
                        'rgba(239, 68, 68, 0.5)',
                    ],
                    'borderColor' => [
                        'rgb(34, 197, 94)',
                        'rgb(239, 68, 68)',
                    ],
                ],
            ],
            'labels' => ['Événements heureux', 'Événements malheureux'],
        ];
    }

    protected function getType(): string
    {
        return 'doughnut';
    }
}
