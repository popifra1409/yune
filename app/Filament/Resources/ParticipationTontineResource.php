<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ParticipationTontineResource\Pages;
use App\Filament\Resources\ParticipationTontineResource\RelationManagers;
use App\Models\ParticipationTontine;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ParticipationTontineResource extends Resource
{
    protected static ?string $model = ParticipationTontine::class;
    protected static ?string $navigationIcon = 'heroicon-o-user-plus';
    protected static ?int $navigationSort = 2;

    //protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    public static function getNavigationGroup(): ?string
    {
        return __('Rotating Savings');
    }

    public static function getNavigationLabel(): string
    {
        return __('Tontine Participations');
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Participation')
                    ->schema([
                        Forms\Components\Select::make('tontine_id')
                            ->relationship('tontine', 'nom')
                            ->required()
                            ->searchable()
                            ->preload()
                            ->label('Tontine'),
                        Forms\Components\Select::make('membre_id')
                            ->relationship('membre', 'numero_membre')
                            ->required()
                            ->searchable()
                            ->preload()
                            ->getOptionLabelFromRecordUsing(fn($record) => $record->numero_membre . ' - ' . $record->user->name . ' ' . $record->user->prenom)
                            ->label('Membre'),
                        Forms\Components\TextInput::make('ordre_tirage')
                            ->required()
                            ->numeric()
                            ->minValue(1)
                            ->label('Ordre de tirage'),
                    ])
                    ->columns(3),

                Forms\Components\Section::make('Réception')
                    ->schema([
                        Forms\Components\DatePicker::make('date_reception_prevue')
                            ->label('Date de réception prévue')
                            ->disabled(),
                        Forms\Components\DatePicker::make('date_reception_reelle')
                            ->label('Date de réception réelle'),
                        Forms\Components\Toggle::make('a_recu')
                            ->label('A reçu la somme'),
                        Forms\Components\TextInput::make('montant_recu')
                            ->numeric()
                            ->prefix('FCFA')
                            ->label('Montant reçu'),
                    ])
                    ->columns(2)
                    ->collapsed(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('tontine.nom')
                    ->searchable()
                    ->sortable()
                    ->label('Tontine'),
                Tables\Columns\TextColumn::make('membre.numero_membre')
                    ->searchable()
                    ->sortable()
                    ->label('Membre'),
                Tables\Columns\TextColumn::make('ordre_tirage')
                    ->sortable()
                    ->label('Ordre'),
                Tables\Columns\TextColumn::make('date_reception_prevue')
                    ->date('d/m/Y')
                    ->sortable()
                    ->label('Date prévue'),
                Tables\Columns\IconColumn::make('a_recu')
                    ->boolean()
                    ->label('A reçu'),
                Tables\Columns\TextColumn::make('montant_recu')
                    ->money('XAF')
                    ->label('Montant reçu'),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('tontine_id')
                    ->relationship('tontine', 'nom')
                    ->label('Tontine'),
                Tables\Filters\TernaryFilter::make('a_recu')
                    ->label('A reçu'),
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
            'index' => Pages\ListParticipationTontines::route('/'),
            'create' => Pages\CreateParticipationTontine::route('/create'),
            'edit' => Pages\EditParticipationTontine::route('/{record}/edit'),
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
