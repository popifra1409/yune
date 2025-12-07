<?php

namespace App\Filament\Resources\MembreResource\Pages;

use App\Filament\Resources\MembreResource;
use Filament\Resources\Pages\ViewRecord;
use Filament\Infolists\Infolist;
use Filament\Infolists\Components;

class ViewMembre extends ViewRecord
{
    protected static string $resource = MembreResource::class;

    public function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                Components\Section::make('Informations du membre')
                    ->schema([
                        Components\TextEntry::make('numero_membre')
                            ->label('Numéro de membre'),
                        Components\TextEntry::make('user.name')
                            ->formatStateUsing(fn($record) => $record->user->name . ' ' . $record->user->prenom)
                            ->label('Nom complet'),
                        Components\TextEntry::make('user.email')
                            ->label('Email'),
                        Components\TextEntry::make('user.telephone')
                            ->label('Téléphone'),
                        Components\TextEntry::make('date_adhesion')
                            ->date('d/m/Y')
                            ->label('Date d\'adhésion'),
                        Components\TextEntry::make('statut_membre')
                            ->badge()
                            ->label('Statut'),
                    ])
                    ->columns(3),

                Components\Section::make('Statistiques')
                    ->schema([
                        Components\TextEntry::make('contributions_count')
                            ->getStateUsing(fn($record) => $record->contributions()->count())
                            ->label('Nombre de contributions'),
                        Components\TextEntry::make('total_contributions')
                            ->getStateUsing(fn($record) => number_format($record->contributions()->sum('montant'), 0, ',', ' ') . ' FCFA')
                            ->label('Total des contributions'),
                        Components\TextEntry::make('tontines_count')
                            ->getStateUsing(fn($record) => $record->participationsTontine()->count())
                            ->label('Nombre de tontines'),
                    ])
                    ->columns(3),

                Components\Section::make('Historique des contributions aux événements')
                    ->schema([
                        Components\RepeatableEntry::make('contributions')
                            ->schema([
                                Components\TextEntry::make('evenement.titre')
                                    ->label('Événement'),
                                Components\TextEntry::make('montant')
                                    ->money('XAF')
                                    ->label('Montant'),
                                Components\TextEntry::make('date_contribution')
                                    ->date('d/m/Y')
                                    ->label('Date'),
                                Components\TextEntry::make('statut')
                                    ->badge()
                                    ->label('Statut'),
                            ])
                            ->columns(4),
                    ])
                    ->collapsible(),

                Components\Section::make('Participations aux tontines')
                    ->schema([
                        Components\RepeatableEntry::make('participationsTontine')
                            ->schema([
                                Components\TextEntry::make('tontine.nom')
                                    ->label('Tontine'),
                                Components\TextEntry::make('ordre_tirage')
                                    ->label('Ordre'),
                                Components\TextEntry::make('date_reception_prevue')
                                    ->date('d/m/Y')
                                    ->label('Date prévue'),
                                Components\IconEntry::make('a_recu')
                                    ->boolean()
                                    ->label('A reçu'),
                            ])
                            ->columns(4),
                    ])
                    ->collapsible(),
            ]);
    }
}
