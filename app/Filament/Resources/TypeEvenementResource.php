<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TypeEvenementResource\Pages;
use App\Filament\Resources\TypeEvenementResource\RelationManagers;
use App\Models\TypeEvenement;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class TypeEvenementResource extends Resource
{
    protected static ?string $model = TypeEvenement::class;
    protected static ?string $navigationIcon = 'heroicon-o-tag';
    protected static ?int $navigationSort = 1;

    //protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    public static function getNavigationGroup(): ?string
    {
        return __('Finance');
    }

    public static function getNavigationLabel(): string
    {
        return __('Event Types');
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('nom')
                    ->required()
                    ->maxLength(255)
                    ->label('Nom du type d\'événement'),
                Forms\Components\Textarea::make('description')
                    ->maxLength(65535)
                    ->columnSpanFull()
                    ->label('Description'),
                Forms\Components\Select::make('categorie')
                    ->options([
                        'heureux' => 'Événement heureux',
                        'malheureux' => 'Événement malheureux',
                    ])
                    ->required()
                    ->label('Catégorie'),
                Forms\Components\TextInput::make('montant_standard')
                    ->required()
                    ->numeric()
                    ->prefix('FCFA')
                    ->default(0)
                    ->label('Montant standard de contribution'),
                Forms\Components\Toggle::make('actif')
                    ->required()
                    ->default(true)
                    ->label('Actif'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('nom')
                    ->searchable(),
                Tables\Columns\TextColumn::make('categorie'),
                Tables\Columns\TextColumn::make('montant_standard')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\IconColumn::make('actif')
                    ->boolean(),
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
            'index' => Pages\ListTypeEvenements::route('/'),
            'create' => Pages\CreateTypeEvenement::route('/create'),
            'edit' => Pages\EditTypeEvenement::route('/{record}/edit'),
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
