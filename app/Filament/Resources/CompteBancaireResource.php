<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CompteBancaireResource\Pages;
use App\Filament\Resources\CompteBancaireResource\RelationManagers;
use App\Models\CompteBancaire;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class CompteBancaireResource extends Resource
{
    protected static ?string $model = CompteBancaire::class;
    protected static ?string $navigationIcon = 'heroicon-o-building-library';
    protected static ?int $navigationSort = 1;

    //protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    public static function getNavigationGroup(): ?string
    {
        return __('Accounting');
    }

    public static function getNavigationLabel(): string
    {
        return __('Bank Accounts');
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Informations du compte')
                    ->schema([
                        Forms\Components\TextInput::make('nom_compte')
                            ->required()
                            ->maxLength(255)
                            ->label('Nom du compte'),
                        Forms\Components\Select::make('type_compte')
                            ->options([
                                'banque' => 'Compte bancaire',
                                'caisse' => 'Caisse',
                                'mobile_money' => 'Mobile Money',
                            ])
                            ->required()
                            ->default('caisse')
                            ->label('Type de compte'),
                        Forms\Components\Toggle::make('actif')
                            ->default(true)
                            ->label('Compte actif'),
                    ])
                    ->columns(3),

                Forms\Components\Section::make('Détails bancaires')
                    ->schema([
                        Forms\Components\TextInput::make('nom_banque')
                            ->maxLength(255)
                            ->label('Nom de la banque'),
                        Forms\Components\TextInput::make('numero_compte')
                            ->maxLength(255)
                            ->label('Numéro de compte'),
                    ])
                    ->columns(2)
                    ->visible(fn(callable $get) => $get('type_compte') === 'banque'),

                Forms\Components\Section::make('Soldes')
                    ->schema([
                        Forms\Components\TextInput::make('solde_initial')
                            ->required()
                            ->numeric()
                            ->prefix('FCFA')
                            ->default(0)
                            ->label('Solde initial'),
                        Forms\Components\TextInput::make('solde_actuel')
                            ->numeric()
                            ->prefix('FCFA')
                            ->disabled()
                            ->default(0)
                            ->label('Solde actuel'),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('Description')
                    ->schema([
                        Forms\Components\Textarea::make('description')
                            ->maxLength(65535)
                            ->columnSpanFull()
                            ->label('Description'),
                    ])
                    ->collapsed(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('nom_compte')
                    ->searchable()
                    ->sortable()
                    ->label('Nom du compte'),
                Tables\Columns\TextColumn::make('type_compte')
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'banque' => 'info',
                        'caisse' => 'success',
                        'mobile_money' => 'warning',
                    })
                    ->label('Type'),
                Tables\Columns\TextColumn::make('nom_banque')
                    ->searchable()
                    ->toggleable()
                    ->label('Banque'),
                Tables\Columns\TextColumn::make('numero_compte')
                    ->searchable()
                    ->toggleable()
                    ->label('N° Compte'),
                Tables\Columns\TextColumn::make('solde_actuel')
                    ->money('XAF')
                    ->sortable()
                    ->color(fn($state) => $state < 0 ? 'danger' : 'success')
                    ->label('Solde actuel'),
                Tables\Columns\TextColumn::make('transactions_count')
                    ->counts('transactions')
                    ->label('Transactions'),
                Tables\Columns\IconColumn::make('actif')
                    ->boolean()
                    ->label('Actif'),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('type_compte')
                    ->options([
                        'banque' => 'Compte bancaire',
                        'caisse' => 'Caisse',
                        'mobile_money' => 'Mobile Money',
                    ]),
                Tables\Filters\TernaryFilter::make('actif')
                    ->label('Compte actif'),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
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
            'index' => Pages\ListCompteBancaires::route('/'),
            'create' => Pages\CreateCompteBancaire::route('/create'),
            'edit' => Pages\EditCompteBancaire::route('/{record}/edit'),
        ];
    }

    public static function canViewAny(): bool
    {
        return auth()->check() ? auth()->user()->hasPermissionTo('voir_comptabilite') : false;
    }

    public static function canCreate(): bool
    {
        return auth()->check() ? auth()->user()->hasPermissionTo('gerer_comptes') : false;
    }

    public static function canEdit($record): bool
    {
        return auth()->check() ? auth()->user()->hasPermissionTo('gerer_comptes') : false;
    }

    public static function canDelete($record): bool
    {
        return auth()->check() ? auth()->user()->hasPermissionTo('gerer_comptes') : false;
    }
}
