<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SanctionResource\Pages;
use App\Filament\Resources\SanctionResource\RelationManagers;
use App\Models\Sanction;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class SanctionResource extends Resource
{
    protected static ?string $model = Sanction::class;

    protected static ?string $navigationGroup = 'Administration';
    protected static ?string $navigationIcon = 'heroicon-o-exclamation-triangle';
    protected static ?int $navigationSort = 3;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Informations de la sanction')
                    ->schema([
                        Forms\Components\Select::make('membre_id')
                            ->relationship('membre', 'numero_membre')
                            ->required()
                            ->searchable()
                            ->preload()
                            ->getOptionLabelFromRecordUsing(fn($record) => $record->numero_membre . ' - ' . $record->user->name . ' ' . $record->user->prenom)
                            ->label('Membre'),
                        Forms\Components\Select::make('type_sanction')
                            ->options([
                                'retard_reunion' => 'Retard à une réunion',
                                'absence_non_justifiee' => 'Absence non justifiée',
                                'echec_tontine' => 'Échec de tontine',
                                'indiscipline' => 'Indiscipline',
                                'manquement_reglement' => 'Manquement au règlement',
                                'autre' => 'Autre',
                            ])
                            ->required()
                            ->reactive()
                            ->afterStateUpdated(function ($state, callable $set) {
                                // Montants fixes par type de sanction
                                $montants = [
                                    'retard_reunion' => 500,
                                    'absence_non_justifiee' => 1000,
                                    'echec_tontine' => 5000,
                                    'indiscipline' => 2000,
                                    'manquement_reglement' => 3000,
                                    'autre' => 0,
                                ];
                                $set('montant_amende', $montants[$state] ?? 0);
                            })
                            ->label('Type de sanction'),
                        Forms\Components\DatePicker::make('date_sanction')
                            ->required()
                            ->default(now())
                            ->label('Date de la sanction'),
                    ])
                    ->columns(3),

                Forms\Components\Section::make('Détails')
                    ->schema([
                        Forms\Components\Textarea::make('motif')
                            ->required()
                            ->maxLength(65535)
                            ->rows(3)
                            ->label('Motif'),
                        Forms\Components\TextInput::make('montant_amende')
                            ->required()
                            ->numeric()
                            ->prefix('FCFA')
                            ->label('Montant de l\'amende'),
                    ])
                    ->columns(1),

                Forms\Components\Section::make('Paiement')
                    ->schema([
                        Forms\Components\Select::make('statut_paiement')
                            ->options([
                                'impaye' => 'Impayé',
                                'paye' => 'Payé',
                                'annule' => 'Annulé',
                            ])
                            ->required()
                            ->default('impaye')
                            ->reactive()
                            ->label('Statut de paiement'),
                        Forms\Components\DatePicker::make('date_paiement')
                            ->visible(fn(callable $get) => $get('statut_paiement') === 'paye')
                            ->label('Date de paiement'),
                        Forms\Components\Select::make('enregistree_par_id')
                            ->relationship('enregistreePar', 'name')
                            ->required()
                            ->searchable()
                            ->preload()
                            ->getOptionLabelFromRecordUsing(fn($record) => $record->name . ' ' . ($record->prenom ?? ''))
                            ->default(fn() => auth()->id())
                            ->label('Enregistrée par'),
                    ])
                    ->columns(3),

                Forms\Components\Section::make('Commentaire')
                    ->schema([
                        Forms\Components\Textarea::make('commentaire')
                            ->maxLength(65535)
                            ->columnSpanFull()
                            ->label('Commentaire'),
                    ])
                    ->collapsed(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('membre.numero_membre')
                    ->searchable()
                    ->formatStateUsing(fn($record) => $record->membre->numero_membre . ' - ' . $record->membre->user->name)
                    ->label('Membre'),
                Tables\Columns\TextColumn::make('type_sanction')
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'retard_reunion' => 'warning',
                        'absence_non_justifiee' => 'danger',
                        'echec_tontine' => 'danger',
                        'indiscipline' => 'warning',
                        'manquement_reglement' => 'danger',
                        'autre' => 'gray',
                    })
                    ->formatStateUsing(fn(string $state): string => match ($state) {
                        'retard_reunion' => 'Retard',
                        'absence_non_justifiee' => 'Absence',
                        'echec_tontine' => 'Échec tontine',
                        'indiscipline' => 'Indiscipline',
                        'manquement_reglement' => 'Manquement',
                        'autre' => 'Autre',
                    })
                    ->label('Type'),
                Tables\Columns\TextColumn::make('motif')
                    ->limit(30)
                    ->searchable()
                    ->label('Motif'),
                Tables\Columns\TextColumn::make('montant_amende')
                    ->money('XAF')
                    ->sortable()
                    ->label('Amende'),
                Tables\Columns\TextColumn::make('date_sanction')
                    ->date('d/m/Y')
                    ->sortable()
                    ->label('Date'),
                Tables\Columns\TextColumn::make('statut_paiement')
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'impaye' => 'danger',
                        'paye' => 'success',
                        'annule' => 'gray',
                    })
                    ->formatStateUsing(fn(string $state): string => match ($state) {
                        'impaye' => 'Impayé',
                        'paye' => 'Payé',
                        'annule' => 'Annulé',
                    })
                    ->label('Statut'),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('type_sanction')
                    ->options([
                        'retard_reunion' => 'Retard',
                        'absence_non_justifiee' => 'Absence',
                        'echec_tontine' => 'Échec tontine',
                        'indiscipline' => 'Indiscipline',
                        'manquement_reglement' => 'Manquement',
                        'autre' => 'Autre',
                    ]),
                Tables\Filters\SelectFilter::make('statut_paiement')
                    ->options([
                        'impaye' => 'Impayé',
                        'paye' => 'Payé',
                        'annule' => 'Annulé',
                    ]),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('date_sanction', 'desc');
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListSanctions::route('/'),
            'create' => Pages\CreateSanction::route('/create'),
            'edit' => Pages\EditSanction::route('/{record}/edit'),
        ];
    }

    public static function canViewAny(): bool
    {
        return auth()->check() ? auth()->user()->hasPermissionTo('gerer_sanctions') : false;
    }

    public static function canCreate(): bool
    {
        return auth()->check() ? auth()->user()->hasPermissionTo('gerer_sanctions') : false;
    }

    public static function canEdit($record): bool
    {
        return auth()->check() ? auth()->user()->hasPermissionTo('gerer_sanctions') : false;
    }

    public static function canDelete($record): bool
    {
        return auth()->check() ? auth()->user()->hasPermissionTo('gerer_sanctions') : false;
    }
}
