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

                Components\Section::make('Informations Financières')
                    ->schema([
                        Components\TextEntry::make('frais_inscription')
                            ->money('XAF')
                            ->label('Frais d\'inscription'),
                        Components\IconEntry::make('frais_inscription_paye')
                            ->boolean()
                            ->label('Payé'),
                        Components\TextEntry::make('date_paiement_inscription')
                            ->date('d/m/Y')
                            ->label('Date de paiement'),
                        Components\TextEntry::make('solde_fonds_secours')
                            ->money('XAF')
                            ->label('Fonds de secours'),
                        Components\TextEntry::make('solde_fonds_roulement')
                            ->money('XAF')
                            ->label('Fonds de roulement'),
                        Components\TextEntry::make('epargne_simple')
                            ->money('XAF')
                            ->label('Épargne simple'),
                        Components\TextEntry::make('epargne_scolaire')
                            ->money('XAF')
                            ->label('Épargne scolaire'),
                        Components\TextEntry::make('total_actifs')
                            ->money('XAF')
                            ->getStateUsing(fn($record) => $record->total_actifs)
                            ->label('Total des actifs')
                            ->columnSpanFull(),
                        Components\IconEntry::make('participe_prets')
                            ->boolean()
                            ->label('Participe aux prêts'),
                    ])
                    ->columns(4),

                Components\Section::make('Historique des prêts')
                    ->schema([
                        Components\RepeatableEntry::make('prets')
                            ->schema([
                                Components\TextEntry::make('montant_principal')
                                    ->money('XAF')
                                    ->label('Principal'),
                                Components\TextEntry::make('taux_interet')
                                    ->suffix('%')
                                    ->label('Taux'),
                                Components\TextEntry::make('montant_total')
                                    ->money('XAF')
                                    ->label('Total'),
                                Components\TextEntry::make('montant_rembourse')
                                    ->money('XAF')
                                    ->label('Remboursé'),
                                Components\TextEntry::make('montant_restant')
                                    ->money('XAF')
                                    ->label('Restant'),
                                Components\TextEntry::make('date_octroi')
                                    ->date('d/m/Y')
                                    ->label('Date'),
                                Components\TextEntry::make('statut')
                                    ->badge()
                                    ->label('Statut'),
                            ])
                            ->columns(4),
                    ])
                    ->collapsible(),

                Components\Section::make('Sanctions')
                    ->schema([
                        Components\RepeatableEntry::make('sanctions')
                            ->schema([
                                Components\TextEntry::make('type_sanction')
                                    ->formatStateUsing(fn(string $state): string => match ($state) {
                                        'retard_reunion' => 'Retard à une réunion',
                                        'absence_non_justifiee' => 'Absence non justifiée',
                                        'echec_tontine' => 'Échec de tontine',
                                        'indiscipline' => 'Indiscipline',
                                        'manquement_reglement' => 'Manquement au règlement',
                                        'autre' => 'Autre',
                                    })
                                    ->badge()
                                    ->label('Type'),
                                Components\TextEntry::make('motif')
                                    ->label('Motif'),
                                Components\TextEntry::make('montant_amende')
                                    ->money('XAF')
                                    ->label('Amende'),
                                Components\TextEntry::make('date_sanction')
                                    ->date('d/m/Y')
                                    ->label('Date'),
                                Components\TextEntry::make('statut_paiement')
                                    ->badge()
                                    ->formatStateUsing(fn(string $state): string => match ($state) {
                                        'impaye' => 'Impayé',
                                        'paye' => 'Payé',
                                        'annule' => 'Annulé',
                                    })
                                    ->label('Statut'),
                            ])
                            ->columns(5),
                    ])
                    ->collapsible(),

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
