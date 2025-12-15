<?php

namespace App\Filament\Resources;

use App\Filament\Resources\AnnonceResource\Pages;
use App\Filament\Resources\AnnonceResource\RelationManagers;
use App\Models\Annonce;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class AnnonceResource extends Resource
{
    protected static ?string $model = Annonce::class;
    protected static ?string $navigationIcon = 'heroicon-o-megaphone';
    protected static ?int $navigationSort = 3;

    //protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    public static function getNavigationGroup(): ?string
    {
        return __('Communication');
    }

    public static function getNavigationLabel(): string
    {
        return __('Announcements');
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Contenu de l\'annonce')
                    ->schema([
                        Forms\Components\TextInput::make('titre')
                            ->required()
                            ->maxLength(255)
                            ->label('Titre'),
                        Forms\Components\RichEditor::make('contenu')
                            ->maxLength(65535)
                            ->columnSpanFull()
                            ->label('Contenu'),
                    ])
                    ->columns(1),

                Forms\Components\Section::make('Classification')
                    ->schema([
                        Forms\Components\Select::make('type')
                            ->options([
                                'information' => 'Information',
                                'urgent' => 'Urgent',
                                'evenement' => 'Événement',
                                'autre' => 'Autre',
                            ])
                            ->required()
                            ->default('information')
                            ->label('Type'),
                        Forms\Components\Select::make('statut')
                            ->options([
                                'brouillon' => 'Brouillon',
                                'publiée' => 'Publiée',
                                'archivée' => 'Archivée',
                            ])
                            ->required()
                            ->default('brouillon')
                            ->reactive()
                            ->afterStateUpdated(function ($state, callable $set) {
                                if ($state === 'publiée') {
                                    $set('est_publie', true);
                                    $set('date_publication', now());
                                } else {
                                    $set('est_publie', false);
                                }
                            })
                            ->label('Statut'),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('Publication')
                    ->schema([
                        Forms\Components\Toggle::make('est_publie')
                            ->label('Est publié')
                            ->disabled(),
                        Forms\Components\DateTimePicker::make('date_publication')
                            ->label('Date de publication')
                            ->disabled(),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('Membre concerné')
                    ->schema([
                        Forms\Components\Select::make('membre_id')
                            ->relationship('membre', 'numero_membre')
                            ->required()
                            ->searchable()
                            ->preload()
                            ->getOptionLabelFromRecordUsing(fn($record) => $record->numero_membre . ' - ' . $record->user->name . ' ' . $record->user->prenom)
                            ->label('Membre'),
                        Forms\Components\Select::make('cree_par')
                            ->relationship('creePar', 'name')
                            ->required()
                            ->searchable()
                            ->preload()
                            ->getOptionLabelFromRecordUsing(fn($record) => $record->name . ' ' . ($record->prenom ?? ''))
                            ->label('Créé par'),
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
                Tables\Columns\TextColumn::make('membre.numero_membre')
                    ->searchable()
                    ->formatStateUsing(fn($record) => $record->membre->numero_membre . ' - ' . $record->membre->user->name)
                    ->label('Membre'),
                Tables\Columns\TextColumn::make('type')
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'information' => 'info',
                        'urgent' => 'danger',
                        'evenement' => 'success',
                        'autre' => 'gray',
                    })
                    ->label('Type'),
                Tables\Columns\TextColumn::make('statut')
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'brouillon' => 'gray',
                        'publiée' => 'success',
                        'archivée' => 'warning',
                    })
                    ->label('Statut'),
                Tables\Columns\IconColumn::make('est_publie')
                    ->boolean()
                    ->label('Publié'),
                Tables\Columns\TextColumn::make('date_publication')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->label('Date publication'),
                Tables\Columns\TextColumn::make('creePar.name')
                    ->searchable()
                    ->formatStateUsing(fn($record) => $record->creePar->name . ' ' . ($record->creePar->prenom ?? ''))
                    ->label('Créé par'),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('type')
                    ->options([
                        'information' => 'Information',
                        'urgent' => 'Urgent',
                        'evenement' => 'Événement',
                        'autre' => 'Autre',
                    ]),
                Tables\Filters\SelectFilter::make('statut')
                    ->options([
                        'brouillon' => 'Brouillon',
                        'publiée' => 'Publiée',
                        'archivée' => 'Archivée',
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
            'index' => Pages\ListAnnonces::route('/'),
            'create' => Pages\CreateAnnonce::route('/create'),
            'edit' => Pages\EditAnnonce::route('/{record}/edit'),
        ];
    }

    public static function canViewAny(): bool
    {
        return auth()->check() ? auth()->user()->hasPermissionTo('voir_annonces') : false;
    }

    public static function canCreate(): bool
    {
        return auth()->check() ? auth()->user()->hasPermissionTo('creer_annonces') : false;
    }

    public static function canEdit($record): bool
    {
        return auth()->check() ? auth()->user()->hasPermissionTo('modifier_annonces') : false;
    }

    public static function canDelete($record): bool
    {
        return auth()->check() ? auth()->user()->hasPermissionTo('supprimer_annonces') : false;
    }
}
