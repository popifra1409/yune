<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PresenceEvenementResource\Pages;
use App\Filament\Resources\PresenceEvenementResource\RelationManagers;
use App\Models\PresenceEvenement;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class PresenceEvenementResource extends Resource
{
    protected static ?string $model = PresenceEvenement::class;

    protected static ?string $navigationGroup = 'Communication';
    protected static ?string $navigationIcon = 'heroicon-o-clipboard-document-check';
    protected static ?int $navigationSort = 5;

    public static function getNavigationLabel(): string
    {
        return __('Event Attendances');
    }

    public static function getPluralLabel(): string
    {
        return __('Event Attendances');
    }

    public static function getLabel(): string
    {
        return __('Event Attendance');
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Présence à l\'événement')
                    ->schema([
                        Forms\Components\Select::make('evenement_id')
                            ->relationship('evenement', 'titre')
                            ->required()
                            ->searchable()
                            ->preload()
                            ->label('Événement'),
                        Forms\Components\Select::make('membre_id')
                            ->relationship('membre', 'numero_membre')
                            ->required()
                            ->searchable()
                            ->preload()
                            ->getOptionLabelFromRecordUsing(fn($record) => $record->numero_membre . ' - ' . $record->user->name . ' ' . $record->user->prenom)
                            ->label('Membre'),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('Détails de présence')
                    ->schema([
                        Forms\Components\Toggle::make('present')
                            ->required()
                            ->default(true)
                            ->label('Présent'),
                        Forms\Components\TimePicker::make('heure_arrivee')
                            ->label('Heure d\'arrivée'),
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
                Tables\Columns\TextColumn::make('evenement.titre')
                    ->searchable()
                    ->sortable()
                    ->label('Événement'),
                Tables\Columns\TextColumn::make('evenement.date_evenement')
                    ->date('d/m/Y')
                    ->sortable()
                    ->label('Date événement'),
                Tables\Columns\TextColumn::make('membre.numero_membre')
                    ->searchable()
                    ->formatStateUsing(fn($record) => $record->membre->numero_membre . ' - ' . $record->membre->user->name)
                    ->label('Membre'),
                Tables\Columns\IconColumn::make('present')
                    ->boolean()
                    ->label('Présent'),
                Tables\Columns\TextColumn::make('heure_arrivee')
                    ->time('H:i')
                    ->label('Heure'),
                Tables\Columns\TextColumn::make('enregistreePar.name')
                    ->formatStateUsing(fn($record) => $record->enregistreePar->name)
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->label('Enregistrée par'),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('evenement_id')
                    ->relationship('evenement', 'titre')
                    ->label('Événement'),
                Tables\Filters\TernaryFilter::make('present')
                    ->label('Présent'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('created_at', 'desc');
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
            'index' => Pages\ListPresenceEvenements::route('/'),
            'create' => Pages\CreatePresenceEvenement::route('/create'),
            'edit' => Pages\EditPresenceEvenement::route('/{record}/edit'),
        ];
    }

    public static function canViewAny(): bool
    {
        return auth()->check() ? auth()->user()->hasPermissionTo('gerer_presences') : false;
    }

    public static function canCreate(): bool
    {
        return auth()->check() ? auth()->user()->hasPermissionTo('gerer_presences') : false;
    }

    public static function canEdit($record): bool
    {
        return auth()->check() ? auth()->user()->hasPermissionTo('gerer_presences') : false;
    }

    public static function canDelete($record): bool
    {
        return auth()->check() ? auth()->user()->hasPermissionTo('gerer_presences') : false;
    }
}
