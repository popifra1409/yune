<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TontineResource\Pages;
use App\Filament\Resources\TontineResource\RelationManagers;
use App\Models\Tontine;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class TontineResource extends Resource
{
    protected static ?string $model = Tontine::class;
    protected static ?string $navigationIcon = 'heroicon-o-circle-stack';
    protected static ?int $navigationSort = 1;

    //protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    public static function getNavigationGroup(): ?string
    {
        return __('Rotating Savings');
    }

    public static function getNavigationLabel(): string
    {
        return __('Rotating Savings');
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Informations de la tontine')
                    ->schema([
                        Forms\Components\TextInput::make('nom')
                            ->required()
                            ->maxLength(255)
                            ->label('Nom de la tontine'),
                        Forms\Components\Textarea::make('description')
                            ->maxLength(65535)
                            ->columnSpanFull()
                            ->label('Description'),
                    ])
                    ->columns(1),

                Forms\Components\Section::make('Configuration')
                    ->schema([
                        Forms\Components\TextInput::make('montant_periodique')
                            ->required()
                            ->numeric()
                            ->prefix('FCFA')
                            ->label('Montant périodique'),
                        Forms\Components\Select::make('periodicite')
                            ->options([
                                'quotidien' => 'Quotidien',
                                'hebdomadaire' => 'Hebdomadaire',
                                'bi_hebdomadaire' => 'Bi-hebdomadaire (toutes les 2 semaines)',
                                'mensuelle' => 'Mensuelle',
                                'bimensuelle' => 'Bimensuelle (tous les 2 mois)',
                                'trimestrielle' => 'Trimestrielle',
                            ])
                            ->required()
                            ->label('Périodicité'),
                        Forms\Components\DatePicker::make('date_debut')
                            ->required()
                            ->default(now())
                            ->label('Date de début'),
                        Forms\Components\DatePicker::make('date_fin')
                            ->label('Date de fin (calculée automatiquement)')
                            ->disabled(),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('Statut')
                    ->schema([
                        Forms\Components\Select::make('statut')
                            ->options([
                                'active' => 'Active',
                                'terminee' => 'Terminée',
                                'suspendue' => 'Suspendue',
                            ])
                            ->required()
                            ->default('active')
                            ->label('Statut'),
                        Forms\Components\TextInput::make('tour_actuel')
                            ->numeric()
                            ->default(0)
                            ->disabled()
                            ->label('Tour actuel'),
                    ])
                    ->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('nom')
                    ->searchable()
                    ->sortable()
                    ->label('Nom'),
                Tables\Columns\TextColumn::make('montant_periodique')
                    ->money('XAF')
                    ->sortable()
                    ->label('Montant'),
                Tables\Columns\TextColumn::make('periodicite')
                    ->badge()
                    ->label('Périodicité'),
                Tables\Columns\TextColumn::make('date_debut')
                    ->date('d/m/Y')
                    ->sortable()
                    ->label('Date début'),
                Tables\Columns\TextColumn::make('date_fin')
                    ->date('d/m/Y')
                    ->sortable()
                    ->label('Date fin'),
                Tables\Columns\TextColumn::make('participations_count')
                    ->getStateUsing(fn($record) => $record->participations()->count())
                    ->label('Participants'),
                Tables\Columns\TextColumn::make('statut')
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'active' => 'success',
                        'terminee' => 'gray',
                        'suspendue' => 'warning',
                    })
                    ->label('Statut'),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('statut')
                    ->options([
                        'active' => 'Active',
                        'terminee' => 'Terminée',
                        'suspendue' => 'Suspendue',
                    ]),
            ])
            ->actions([
                Tables\Actions\Action::make('planifier')
                    ->label('Planifier les tours')
                    ->icon('heroicon-o-calendar')
                    ->color('success')
                    ->requiresConfirmation()
                    ->action(function ($record) {
                        $record->planifierTours();
                    })
                    ->visible(fn($record) => $record->participations()->count() > 0),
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
            'index' => Pages\ListTontines::route('/'),
            'create' => Pages\CreateTontine::route('/create'),
            'edit' => Pages\EditTontine::route('/{record}/edit'),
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
