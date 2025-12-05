<?php

namespace App\Filament\Resources;

use App\Filament\Resources\MembreResource\Pages;
use App\Filament\Resources\MembreResource\RelationManagers;
use App\Models\Membre;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class MembreResource extends Resource
{
    protected static ?string $model = Membre::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Informations du membre')
                    ->schema([
                        Forms\Components\Select::make('user_id')
                            ->relationship('user', 'name')
                            ->required()
                            ->searchable()
                            ->preload()
                            ->label('Utilisateur'),
                        Forms\Components\TextInput::make('numero_membre')
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->label('Numéro de membre'),
                        Forms\Components\DatePicker::make('date_adhesion')
                            ->required()
                            ->default(now())
                            ->label('Date d\'adhésion'),
                        Forms\Components\Select::make('statut_membre')
                            ->options([
                                'actif' => 'Actif',
                                'inactif' => 'Inactif',
                                'honneur' => 'Honneur',
                            ])
                            ->required()
                            ->default('actif')
                            ->label('Statut'),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('Informations généalogiques')
                    ->schema([
                        Forms\Components\Select::make('pere_id')
                            ->relationship('pere', 'numero_membre')
                            ->searchable()
                            ->preload()
                            ->label('Père'),
                        Forms\Components\Select::make('mere_id')
                            ->relationship('mere', 'numero_membre')
                            ->searchable()
                            ->preload()
                            ->label('Mère'),
                        Forms\Components\Select::make('conjoint_id')
                            ->relationship('conjoint', 'numero_membre')
                            ->searchable()
                            ->preload()
                            ->label('Conjoint(e)'),
                    ])
                    ->columns(3)
                    ->collapsed(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('user.name')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('numero_membre')
                    ->searchable(),
                Tables\Columns\TextColumn::make('date_adhesion')
                    ->date()
                    ->sortable(),
                Tables\Columns\TextColumn::make('statut_membre'),
                Tables\Columns\TextColumn::make('pere.id')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('mere.id')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('conjoint.id')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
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
            'index' => Pages\ListMembres::route('/'),
            'create' => Pages\CreateMembre::route('/create'),
            'edit' => Pages\EditMembre::route('/{record}/edit'),
        ];
    }
}
