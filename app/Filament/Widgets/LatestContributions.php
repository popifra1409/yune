<?php

namespace App\Filament\Widgets;

use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;
use App\Models\Contribution;

class LatestContributions extends BaseWidget
{
    protected int | string | array $columnSpan = 'full';

    protected static ?string $heading = 'Dernières contributions';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                Contribution::query()
                    ->latest()
                    ->limit(10)
            )
            ->columns([
                Tables\Columns\TextColumn::make('membre.numero_membre')
                    ->formatStateUsing(fn($record) => $record->membre->numero_membre . ' - ' . $record->membre->user->name)
                    ->label('Membre'),
                Tables\Columns\TextColumn::make('evenement.titre')
                    ->label('Événement'),
                Tables\Columns\TextColumn::make('montant')
                    ->money('XAF')
                    ->label('Montant'),
                Tables\Columns\TextColumn::make('date_contribution')
                    ->date('d/m/Y')
                    ->label('Date'),
                Tables\Columns\TextColumn::make('statut')
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'en_attente' => 'warning',
                        'validee' => 'success',
                        'rejetee' => 'danger',
                    })
                    ->label('Statut'),
            ]);
    }
}
