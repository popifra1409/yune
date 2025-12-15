<?php

namespace App\Filament\Resources;

use App\Filament\Resources\EvenementResource\Pages;
use App\Filament\Resources\EvenementResource\RelationManagers;
use App\Models\Evenement;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class EvenementResource extends Resource
{
    protected static ?string $model = Evenement::class;
    protected static ?string $navigationIcon = 'heroicon-o-calendar';
    protected static ?int $navigationSort = 2;

    //protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    public static function getNavigationGroup(): ?string
    {
        return __('Finance');
    }

    public static function getNavigationLabel(): string
    {
        return __('Events');
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Informations de l\'événement')
                    ->schema([
                        Forms\Components\Select::make('type_evenement_id')
                            ->relationship('typeEvenement', 'nom')
                            ->required()
                            ->searchable()
                            ->preload()
                            ->label('Type d\'événement')
                            ->reactive()
                            ->afterStateUpdated(function ($state, callable $set) {
                                $type = \App\Models\TypeEvenement::find($state);
                                if ($type) {
                                    $set('montant_collecte_vise', $type->montant_standard);
                                }
                            }),
                        Forms\Components\Select::make('membre_concerne_id')
                            ->relationship('membreConcerne', 'numero_membre')
                            ->required()
                            ->searchable()
                            ->preload()
                            ->getOptionLabelFromRecordUsing(fn($record) => $record->numero_membre . ' - ' . $record->user->name . ' ' . $record->user->prenom)
                            ->label('Membre concerné'),
                        Forms\Components\TextInput::make('titre')
                            ->required()
                            ->maxLength(255)
                            ->label('Titre'),
                        Forms\Components\DatePicker::make('date_evenement')
                            ->required()
                            ->default(now())
                            ->label('Date de l\'événement'),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('Collecte')
                    ->schema([
                        Forms\Components\TextInput::make('montant_collecte_vise')
                            ->required()
                            ->numeric()
                            ->prefix('FCFA')
                            ->default(0)
                            ->label('Montant visé'),
                        Forms\Components\TextInput::make('montant_collecte_actuel')
                            ->numeric()
                            ->prefix('FCFA')
                            ->default(0)
                            ->disabled()
                            ->label('Montant collecté'),
                        Forms\Components\Select::make('statut')
                            ->options([
                                'en_cours' => 'En cours',
                                'cloture' => 'Clôturé',
                                'annule' => 'Annulé',
                            ])
                            ->required()
                            ->default('en_cours')
                            ->label('Statut'),
                    ])
                    ->columns(3),

                Forms\Components\Textarea::make('description')
                    ->maxLength(65535)
                    ->columnSpanFull()
                    ->label('Description'),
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
                Tables\Columns\TextColumn::make('typeEvenement.nom')
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        default => 'gray',
                    })
                    ->label('Type'),
                Tables\Columns\TextColumn::make('membreConcerne.numero_membre')
                    ->searchable()
                    ->label('Membre'),
                Tables\Columns\TextColumn::make('date_evenement')
                    ->date('d/m/Y')
                    ->sortable()
                    ->label('Date'),
                Tables\Columns\TextColumn::make('montant_collecte_vise')
                    ->money('XAF')
                    ->label('Montant visé'),
                Tables\Columns\TextColumn::make('montant_collecte_actuel')
                    ->money('XAF')
                    ->label('Collecté'),
                Tables\Columns\TextColumn::make('statut')
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'en_cours' => 'warning',
                        'cloture' => 'success',
                        'annule' => 'danger',
                    })
                    ->label('Statut'),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('statut')
                    ->options([
                        'en_cours' => 'En cours',
                        'cloture' => 'Clôturé',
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
            'index' => Pages\ListEvenements::route('/'),
            'create' => Pages\CreateEvenement::route('/create'),
            'edit' => Pages\EditEvenement::route('/{record}/edit'),
        ];
    }

    public static function canViewAny(): bool
    {
        return auth()->check() ? auth()->user()->hasPermissionTo('voir_evenements') : false;
    }

    public static function canCreate(): bool
    {
        return auth()->check() ? auth()->user()->hasPermissionTo('creer_evenements') : false;
    }

    public static function canEdit($record): bool
    {
        return auth()->check() ? auth()->user()->hasPermissionTo('modifier_evenements') : false;
    }

    public static function canDelete($record): bool
    {
        return auth()->check() ? auth()->user()->hasPermissionTo('supprimer_evenements') : false;
    }
}
