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
    protected static ?string $navigationIcon = 'heroicon-o-user-group';
    protected static ?int $navigationSort = 1;

    public static function getNavigationGroup(): ?string
    {
        return __('Members');
    }

    public static function getNavigationLabel(): string
    {
        return __('Members');
    }

    public static function getPluralLabel(): string
    {
        return __('Members');
    }

    public static function getLabel(): string
    {
        return __('Member');
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Tabs::make('Profil du membre')
                    ->tabs([
                        Forms\Components\Tabs\Tab::make('Informations')
                            ->schema([
                                Forms\Components\Section::make('Informations du membre')
                                    ->schema([
                                        Forms\Components\Select::make('user_id')
                                            ->relationship('user', 'name')
                                            ->required()
                                            ->searchable()
                                            ->preload()
                                            ->getOptionLabelFromRecordUsing(fn($record) => $record->name . ' ' . $record->prenom)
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
                                            ->getOptionLabelFromRecordUsing(fn($record) => $record->numero_membre . ' - ' . $record->user->name . ' ' . $record->user->prenom)
                                            ->label('Père'),
                                        Forms\Components\Select::make('mere_id')
                                            ->relationship('mere', 'numero_membre')
                                            ->searchable()
                                            ->preload()
                                            ->getOptionLabelFromRecordUsing(fn($record) => $record->numero_membre . ' - ' . $record->user->name . ' ' . $record->user->prenom)
                                            ->label('Mère'),
                                        Forms\Components\Select::make('conjoint_id')
                                            ->relationship('conjoint', 'numero_membre')
                                            ->searchable()
                                            ->preload()
                                            ->getOptionLabelFromRecordUsing(fn($record) => $record->numero_membre . ' - ' . $record->user->name . ' ' . $record->user->prenom)
                                            ->label('Conjoint(e)'),
                                    ])
                                    ->columns(3)
                                    ->collapsed(),
                            ]),
                        Forms\Components\Tabs\Tab::make('Informations Financières')
                            ->schema([
                                Forms\Components\Section::make('Frais d\'inscription')
                                    ->schema([
                                        Forms\Components\TextInput::make('frais_inscription')
                                            ->required()
                                            ->numeric()
                                            ->prefix('FCFA')
                                            ->default(0)
                                            ->label('Montant des frais'),
                                        Forms\Components\Toggle::make('frais_inscription_paye')
                                            ->label('Frais payés'),
                                        Forms\Components\DatePicker::make('date_paiement_inscription')
                                            ->label('Date de paiement'),
                                    ])
                                    ->columns(3),

                                Forms\Components\Section::make('Fonds')
                                    ->schema([
                                        Forms\Components\TextInput::make('solde_fonds_secours')
                                            ->numeric()
                                            ->prefix('FCFA')
                                            ->default(0)
                                            ->label('Solde fonds de secours'),
                                        Forms\Components\TextInput::make('solde_fonds_roulement')
                                            ->numeric()
                                            ->prefix('FCFA')
                                            ->default(0)
                                            ->label('Solde fonds de roulement'),
                                        Forms\Components\TextInput::make('epargne_simple')
                                            ->numeric()
                                            ->prefix('FCFA')
                                            ->default(0)
                                            ->label('Épargne simple'),
                                        Forms\Components\TextInput::make('epargne_scolaire')
                                            ->numeric()
                                            ->prefix('FCFA')
                                            ->default(0)
                                            ->label('Épargne scolaire'),
                                        Forms\Components\Toggle::make('participe_prets')
                                            ->label('Participe aux prêts')
                                            ->helperText('Le membre doit avoir un solde fonds de roulement pour participer'),
                                    ])
                                    ->columns(5),
                            ]),
                    ])
                    ->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('numero_membre')
                    ->searchable()
                    ->sortable()
                    ->label('N° Membre'),
                Tables\Columns\TextColumn::make('user.name')
                    ->searchable()
                    ->formatStateUsing(fn($record) => $record->user->name . ' ' . $record->user->prenom)
                    ->label('Nom complet'),
                Tables\Columns\TextColumn::make('user.telephone')
                    ->searchable()
                    ->label('Téléphone'),
                Tables\Columns\TextColumn::make('date_adhesion')
                    ->date('d/m/Y')
                    ->sortable()
                    ->label('Date d\'adhésion'),
                Tables\Columns\TextColumn::make('statut_membre')
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'actif' => 'success',
                        'inactif' => 'gray',
                        'honneur' => 'warning',
                    })
                    ->label('Statut'),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('statut_membre')
                    ->options([
                        'actif' => 'Actif',
                        'inactif' => 'Inactif',
                        'honneur' => 'Honneur',
                    ]),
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

    public static function getEloquentQuery(): \Illuminate\Database\Eloquent\Builder
    {
        $query = parent::getEloquentQuery();
        $user = auth()->user();

        // Si l'utilisateur est un membre simple, ne montrer que son propre profil
        if ($user && $user->hasRole('Membre') && !$user->hasAnyRole(['Super Admin', 'Président', 'Secrétaire', 'Trésorier'])) {
            return $query->where('user_id', $user->id);
        }

        return $query;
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
            'view' => Pages\ViewMembre::route('/{record}'),
            'edit' => Pages\EditMembre::route('/{record}/edit'),
        ];
    }

    /**
     * @return bool
     */
    public static function canViewAny(): bool
    {
        $user = auth()->user();
        if (!$user) return false;

        // Super Admin, Président, Secrétaire, Trésorier peuvent voir tous les membres
        if ($user->hasAnyRole(['Super Admin', 'Président', 'Secrétaire', 'Trésorier'])) {
            return true;
        }

        // Les membres simples peuvent voir la liste (pour voir leur propre profil)
        return $user->hasPermissionTo('voir_membres');
    }

    public static function canView($record): bool
    {
        $user = auth()->user();
        if (!$user) return false;

        // Super Admin, Président, Secrétaire, Trésorier peuvent voir tous les profils
        if ($user->hasAnyRole(['Super Admin', 'Président', 'Secrétaire', 'Trésorier'])) {
            return true;
        }

        // Les membres simples ne peuvent voir que leur propre profil
        if ($user->hasRole('Membre')) {
            return $record->user_id === $user->id;
        }

        return false;
    }
}
