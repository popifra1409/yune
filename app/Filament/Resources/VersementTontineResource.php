<?php

namespace App\Filament\Resources;

use App\Filament\Resources\VersementTontineResource\Pages;
use App\Filament\Resources\VersementTontineResource\RelationManagers;
use App\Models\VersementTontine;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class VersementTontineResource extends Resource
{
    protected static ?string $model = VersementTontine::class;
    protected static ?string $navigationIcon = 'heroicon-o-currency-dollar';
    protected static ?int $navigationSort = 3;

    //protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    public static function getNavigationGroup(): ?string
    {
        return __('Rotating Savings');
    }

    public static function getNavigationLabel(): string
    {
        return __('Tontine Payments');
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Informations du versement')
                    ->schema([
                        Forms\Components\Select::make('participation_tontine_id')
                            ->relationship('participationTontine', 'id')
                            ->required()
                            ->searchable()
                            ->preload()
                            ->label('Participation')
                            ->getOptionLabelFromRecordUsing(
                                fn($record) =>
                                $record->tontine->nom . ' - ' . $record->membre->numero_membre
                            ),
                        Forms\Components\TextInput::make('periode_numero')
                            ->required()
                            ->numeric()
                            ->label('Période N°'),
                        Forms\Components\TextInput::make('montant')
                            ->required()
                            ->numeric()
                            ->prefix('FCFA')
                            ->label('Montant'),
                    ])
                    ->columns(3),

                Forms\Components\TextInput::make('montant_supplementaire')
                    ->numeric()
                    ->prefix('FCFA')
                    ->default(0)
                    ->helperText('Montant supplémentaire au-delà du montant périodique minimum')
                    ->label('Montant supplémentaire'),
                Forms\Components\TextInput::make('montant_total_verse')
                    ->numeric()
                    ->prefix('FCFA')
                    ->disabled()
                    ->label('Montant total versé'),

                Forms\Components\Section::make('Dates')
                    ->schema([
                        Forms\Components\DatePicker::make('date_versement_prevue')
                            ->required()
                            ->label('Date prévue'),
                        Forms\Components\DatePicker::make('date_versement_reelle')
                            ->label('Date réelle'),
                        Forms\Components\Select::make('statut')
                            ->options([
                                'paye' => 'Payé',
                                'impaye' => 'Impayé',
                                'retard' => 'En retard',
                            ])
                            ->required()
                            ->default('impaye')
                            ->label('Statut'),
                    ])
                    ->columns(3),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('participationTontine.tontine.nom')
                    ->searchable()
                    ->sortable()
                    ->label('Tontine'),
                Tables\Columns\TextColumn::make('participationTontine.membre.numero_membre')
                    ->searchable()
                    ->sortable()
                    ->label('Membre'),
                Tables\Columns\TextColumn::make('periode_numero')
                    ->sortable()
                    ->label('Période'),
                Tables\Columns\TextColumn::make('montant')
                    ->money('XAF')
                    ->sortable()
                    ->label('Montant'),
                Tables\Columns\TextColumn::make('montant_supplementaire')
                    ->money('XAF')
                    ->sortable()
                    ->toggleable()
                    ->label('Supplément'),
                Tables\Columns\TextColumn::make('montant_total_verse')
                    ->money('XAF')
                    ->sortable()
                    ->label('Total versé'),
                Tables\Columns\TextColumn::make('date_versement_prevue')
                    ->date('d/m/Y')
                    ->sortable()
                    ->label('Date prévue'),
                Tables\Columns\TextColumn::make('date_versement_reelle')
                    ->date('d/m/Y')
                    ->sortable()
                    ->label('Date réelle'),
                Tables\Columns\TextColumn::make('statut')
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'paye' => 'success',
                        'impaye' => 'warning',
                        'retard' => 'danger',
                    })
                    ->label('Statut'),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('statut')
                    ->options([
                        'paye' => 'Payé',
                        'impaye' => 'Impayé',
                        'retard' => 'En retard',
                    ]),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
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
            'index' => Pages\ListVersementTontines::route('/'),
            'create' => Pages\CreateVersementTontine::route('/create'),
            'edit' => Pages\EditVersementTontine::route('/{record}/edit'),
        ];
    }

    public static function canViewAny(): bool
    {
        return auth()->check() ? auth()->user()->hasPermissionTo('voir_tontines') : false;
    }

    public static function canCreate(): bool
    {
        return auth()->check() ? auth()->user()->hasPermissionTo('creer_tontines') : false;
    }

    public static function canEdit($record): bool
    {
        return auth()->check() ? auth()->user()->hasPermissionTo('modifier_tontines') : false;
    }

    public static function canDelete($record): bool
    {
        return auth()->check() ? auth()->user()->hasPermissionTo('supprimer_tontines') : false;
    }
}
