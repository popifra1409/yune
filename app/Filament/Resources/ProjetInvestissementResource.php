<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProjetInvestissementResource\Pages;
use App\Filament\Resources\ProjetInvestissementResource\RelationManagers;
use App\Models\ProjetInvestissement;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ProjetInvestissementResource extends Resource
{
    protected static ?string $model = ProjetInvestissement::class;
    protected static ?string $navigationIcon = 'heroicon-o-briefcase';
    protected static ?int $navigationSort = 1;

    //protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    public static function getNavigationGroup(): ?string
    {
        return __('Projects');
    }

    public static function getNavigationLabel(): string
    {
        return __('Investment Projects');
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Informations du projet')
                    ->schema([
                        Forms\Components\TextInput::make('titre')
                            ->required()
                            ->maxLength(255)
                            ->label('Titre du projet'),
                        Forms\Components\Textarea::make('description')
                            ->maxLength(65535)
                            ->columnSpanFull()
                            ->label('Description'),
                        Forms\Components\Select::make('responsable_id')
                            ->relationship('responsable', 'numero_membre')
                            ->required()
                            ->searchable()
                            ->preload()
                            ->getOptionLabelFromRecordUsing(fn($record) => $record->numero_membre . ' - ' . $record->user->name . ' ' . $record->user->prenom)
                            ->label('Responsable'),
                    ])
                    ->columns(1),

                Forms\Components\Section::make('Budget et collecte')
                    ->schema([
                        Forms\Components\TextInput::make('budget_total')
                            ->required()
                            ->numeric()
                            ->prefix('FCFA')
                            ->label('Budget total'),
                        Forms\Components\TextInput::make('montant_collecte')
                            ->numeric()
                            ->prefix('FCFA')
                            ->default(0)
                            ->disabled()
                            ->label('Montant collecté'),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('Dates et statut')
                    ->schema([
                        Forms\Components\DatePicker::make('date_debut')
                            ->required()
                            ->default(now())
                            ->label('Date de début'),
                        Forms\Components\DatePicker::make('date_fin_prevue')
                            ->label('Date de fin prévue'),
                        Forms\Components\Select::make('statut')
                            ->options([
                                'planification' => 'Planification',
                                'collecte' => 'En collecte',
                                'execution' => 'En exécution',
                                'termine' => 'Terminé',
                                'annule' => 'Annulé',
                            ])
                            ->required()
                            ->default('planification')
                            ->label('Statut'),
                    ])
                    ->columns(3),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('titre')
                    ->searchable()
                    ->sortable()
                    ->label('Titre'),
                Tables\Columns\TextColumn::make('responsable.numero_membre')
                    ->searchable()
                    ->formatStateUsing(fn($record) => $record->responsable->numero_membre . ' - ' . $record->responsable->user->name)
                    ->label('Responsable'),
                Tables\Columns\TextColumn::make('budget_total')
                    ->money('XAF')
                    ->sortable()
                    ->label('Budget'),
                Tables\Columns\TextColumn::make('montant_collecte')
                    ->money('XAF')
                    ->sortable()
                    ->label('Collecté'),
                Tables\Columns\TextColumn::make('progression')
                    ->getStateUsing(fn($record) => number_format($record->calculerProgression(), 1) . '%')
                    ->label('Progression'),
                Tables\Columns\TextColumn::make('date_debut')
                    ->date('d/m/Y')
                    ->sortable()
                    ->label('Date début'),
                Tables\Columns\TextColumn::make('statut')
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'planification' => 'gray',
                        'collecte' => 'warning',
                        'execution' => 'info',
                        'termine' => 'success',
                        'annule' => 'danger',
                    })
                    ->label('Statut'),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('statut')
                    ->options([
                        'planification' => 'Planification',
                        'collecte' => 'En collecte',
                        'execution' => 'En exécution',
                        'termine' => 'Terminé',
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
            'index' => Pages\ListProjetInvestissements::route('/'),
            'create' => Pages\CreateProjetInvestissement::route('/create'),
            'edit' => Pages\EditProjetInvestissement::route('/{record}/edit'),
        ];
    }

    public static function canViewAny(): bool
    {
        return auth()->check() ? auth()->user()->hasPermissionTo('voir_projets') : false;
    }

    public static function canCreate(): bool
    {
        return auth()->check() ? auth()->user()->hasPermissionTo('creer_projets') : false;
    }

    public static function canEdit($record): bool
    {
        return auth()->check() ? auth()->user()->hasPermissionTo('modifier_projets') : false;
    }

    public static function canDelete($record): bool
    {
        return auth()->check() ? auth()->user()->hasPermissionTo('supprimer_projets') : false;
    }
}
