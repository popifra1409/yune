<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ReunionResource\Pages;
use App\Filament\Resources\ReunionResource\RelationManagers;
use App\Models\Reunion;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ReunionResource extends Resource
{
    protected static ?string $model = Reunion::class;
    protected static ?string $navigationIcon = 'heroicon-o-user-group';
    protected static ?int $navigationSort = 1;

    //protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    public static function getNavigationGroup(): ?string
    {
        return __('Communication');
    }

    public static function getNavigationLabel(): string
    {
        return __('Meetings');
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Informations de la réunion')
                    ->schema([
                        Forms\Components\TextInput::make('titre')
                            ->required()
                            ->maxLength(255)
                            ->label('Titre'),
                        Forms\Components\Textarea::make('ordre_du_jour')
                            ->maxLength(65535)
                            ->columnSpanFull()
                            ->label('Ordre du jour'),
                    ])
                    ->columns(1),

                Forms\Components\Section::make('Date, lieu et type')
                    ->schema([
                        Forms\Components\DateTimePicker::make('date_heure')
                            ->required()
                            ->label('Date et heure'),
                        Forms\Components\TextInput::make('lieu')
                            ->required()
                            ->maxLength(255)
                            ->label('Lieu'),
                        Forms\Components\Select::make('type')
                            ->options([
                                'assemblee_ordinaire' => 'Assemblée ordinaire',
                                'reunion_executif' => 'Réunion de l\'exécutif',
                                'assemblee_extraordinaire' => 'Assemblée extraordinaire',
                                'reunion_commissions' => 'Réunion de commissions',
                                'bureau' => 'Réunion du bureau',
                            ])
                            ->required()
                            ->default('assemblee_ordinaire')
                            ->label('Type de réunion'),
                        Forms\Components\Select::make('statut')
                            ->options([
                                'planifiee' => 'Planifiée',
                                'en_cours' => 'En cours',
                                'terminee' => 'Terminée',
                                'annulee' => 'Annulée',
                            ])
                            ->required()
                            ->default('planifiee')
                            ->label('Statut'),
                    ])
                    ->columns(2),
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
                Tables\Columns\TextColumn::make('date_heure')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->label('Date et heure'),
                Tables\Columns\TextColumn::make('lieu')
                    ->searchable()
                    ->label('Lieu'),
                Tables\Columns\TextColumn::make('type')
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'assemblee_ordinaire' => 'success',
                        'reunion_executif' => 'info',
                        'assemblee_extraordinaire' => 'warning',
                        'reunion_commissions' => 'gray',
                        'bureau' => 'primary',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn(string $state): string => match ($state) {
                        'assemblee_ordinaire' => 'Assemblée ordinaire',
                        'reunion_executif' => 'Réunion de l\'exécutif',
                        'assemblee_extraordinaire' => 'Assemblée extraordinaire',
                        'reunion_commissions' => 'Réunion de commissions',
                        'bureau' => 'Réunion du bureau',
                        default => $state,
                    })
                    ->label('Type'),
                Tables\Columns\TextColumn::make('statut')
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'planifiee' => 'warning',
                        'en_cours' => 'info',
                        'terminee' => 'success',
                        'annulee' => 'danger',
                    })
                    ->label('Statut'),
                Tables\Columns\IconColumn::make('rapport')
                    ->boolean()
                    ->getStateUsing(fn($record) => $record->rapport !== null)
                    ->label('Rapport'),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('statut')
                    ->options([
                        'planifiee' => 'Planifiée',
                        'en_cours' => 'En cours',
                        'terminee' => 'Terminée',
                        'annulee' => 'Annulée',
                    ]),
                Tables\Filters\SelectFilter::make('type')
                    ->options([
                        'ordinaire' => 'Ordinaire',
                        'extraordinaire' => 'Extraordinaire',
                        'bureau' => 'Bureau',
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
            'index' => Pages\ListReunions::route('/'),
            'create' => Pages\CreateReunion::route('/create'),
            'edit' => Pages\EditReunion::route('/{record}/edit'),
        ];
    }

    public static function canViewAny(): bool
    {
        return auth()->check() ? auth()->user()->hasPermissionTo('voir_reunions') : false;
    }

    public static function canCreate(): bool
    {
        return auth()->check() ? auth()->user()->hasPermissionTo('creer_reunions') : false;
    }

    public static function canEdit($record): bool
    {
        return auth()->check() ? auth()->user()->hasPermissionTo('modifier_reunions') : false;
    }

    public static function canDelete($record): bool
    {
        return auth()->check() ? auth()->user()->hasPermissionTo('supprimer_reunions') : false;
    }
}
