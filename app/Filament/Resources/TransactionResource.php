<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TransactionResource\Pages;
use App\Filament\Resources\TransactionResource\RelationManagers;
use App\Models\Transaction;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class TransactionResource extends Resource
{
    protected static ?string $model = Transaction::class;
    protected static ?string $navigationIcon = 'heroicon-o-arrows-right-left';
    protected static ?int $navigationSort = 2;

    //protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    public static function getNavigationGroup(): ?string
    {
        return __('Accounting');
    }

    public static function getNavigationLabel(): string
    {
        return __('Transactions');
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Informations de la transaction')
                    ->schema([
                        Forms\Components\Select::make('compte_bancaire_id')
                            ->relationship('compteBancaire', 'nom_compte')
                            ->required()
                            ->searchable()
                            ->preload()
                            ->reactive()
                            ->afterStateUpdated(function ($state, callable $set) {
                                $compte = \App\Models\CompteBancaire::find($state);
                                if ($compte) {
                                    \Filament\Notifications\Notification::make()
                                        ->info()
                                        ->title('Solde actuel du compte')
                                        ->body(number_format($compte->solde_actuel, 0, ',', ' ') . ' FCFA')
                                        ->send();
                                }
                            })
                            ->label('Compte'),
                        Forms\Components\Select::make('type')
                            ->options([
                                'entree' => 'Entrée (Recette)',
                                'sortie' => 'Sortie (Dépense)',
                            ])
                            ->required()
                            ->default('entree')
                            ->label('Type'),
                        Forms\Components\Select::make('categorie')
                            ->options([
                                'contribution' => 'Contribution',
                                'tontine' => 'Tontine',
                                'projet' => 'Projet',
                                'pret' => 'Prêt',
                                'remboursement' => 'Remboursement',
                                'frais_inscription' => 'Frais d\'inscription',
                                'depot_fonds' => 'Dépôt de fonds',
                                'retrait_fonds' => 'Retrait de fonds',
                                'autre' => 'Autre',
                            ])
                            ->required()
                            ->default('autre')
                            ->label('Catégorie'),
                        Forms\Components\TextInput::make('montant')
                            ->required()
                            ->numeric()
                            ->prefix('FCFA')
                            ->label('Montant'),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('Détails')
                    ->schema([
                        Forms\Components\TextInput::make('libelle')
                            ->required()
                            ->maxLength(255)
                            ->label('Libellé'),
                        Forms\Components\DatePicker::make('date_transaction')
                            ->required()
                            ->default(now())
                            ->label('Date de transaction'),
                        Forms\Components\TextInput::make('reference')
                            ->maxLength(255)
                            ->label('Référence'),
                        Forms\Components\Select::make('effectuee_par_id')
                            ->relationship('effectueePar', 'name')
                            ->required()
                            ->searchable()
                            ->preload()
                            ->getOptionLabelFromRecordUsing(fn($record) => $record->name . ' ' . ($record->prenom ?? ''))
                            ->default(fn() => auth()->id())
                            ->label('Effectuée par'),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('Liaisons (optionnel)')
                    ->schema([
                        Forms\Components\Select::make('membre_id')
                            ->relationship('membre', 'numero_membre')
                            ->searchable()
                            ->preload()
                            ->getOptionLabelFromRecordUsing(fn($record) => $record->numero_membre . ' - ' . $record->user->name . ' ' . $record->user->prenom)
                            ->label('Membre'),
                        Forms\Components\Select::make('contribution_id')
                            ->options(function () {
                                return \App\Models\Contribution::with(['membre.user', 'evenement'])
                                    ->get()
                                    ->mapWithKeys(fn($contribution) => [
                                        $contribution->id => 'Contribution #' . $contribution->id . ' - ' .
                                            $contribution->evenement->titre . ' - ' .
                                            $contribution->membre->user->name . ' - ' .
                                            number_format($contribution->montant, 0, ',', ' ') . ' FCFA'
                                    ]);
                            })
                            ->searchable()
                            ->preload()
                            ->label('Contribution'),
                        Forms\Components\Select::make('pret_id')
                            ->options(function () {
                                return \App\Models\Pret::with('membre.user')
                                    ->get()
                                    ->mapWithKeys(fn($pret) => [
                                        $pret->id => 'Prêt #' . $pret->id . ' - ' .
                                            $pret->membre->user->name . ' ' . $pret->membre->user->prenom . ' - ' .
                                            number_format($pret->montant_principal, 0, ',', ' ') . ' FCFA - ' .
                                            $pret->statut
                                    ]);
                            })
                            ->searchable()
                            ->preload()
                            ->label('Prêt'),
                    ])
                    ->columns(3)
                    ->collapsed(),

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
                Tables\Columns\TextColumn::make('date_transaction')
                    ->date('d/m/Y')
                    ->sortable()
                    ->label('Date'),
                Tables\Columns\TextColumn::make('compteBancaire.nom_compte')
                    ->searchable()
                    ->sortable()
                    ->label('Compte'),
                Tables\Columns\TextColumn::make('type')
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'entree' => 'success',
                        'sortie' => 'danger',
                        'transfert' => 'info',
                    })
                    ->label('Type'),
                Tables\Columns\TextColumn::make('categorie')
                    ->badge()
                    ->label('Catégorie'),
                Tables\Columns\TextColumn::make('libelle')
                    ->searchable()
                    ->limit(30)
                    ->label('Libellé'),
                Tables\Columns\TextColumn::make('montant')
                    ->money('XAF')
                    ->sortable()
                    ->color(fn($record) => $record->type === 'entree' ? 'success' : 'danger')
                    ->label('Montant'),
                Tables\Columns\TextColumn::make('membre.numero_membre')
                    ->searchable()
                    ->toggleable()
                    ->label('Membre'),
                Tables\Columns\TextColumn::make('reference')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->label('Référence'),
                Tables\Columns\TextColumn::make('effectueePar.name')
                    ->formatStateUsing(fn($record) => $record->effectueePar->name . ' ' . ($record->effectueePar->prenom ?? ''))
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->label('Effectuée par'),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('type')
                    ->options([
                        'entree' => 'Entrée',
                        'sortie' => 'Sortie',
                        'transfert' => 'Transfert',
                    ]),
                Tables\Filters\SelectFilter::make('categorie')
                    ->options([
                        'contribution' => 'Contribution',
                        'tontine' => 'Tontine',
                        'projet' => 'Projet',
                        'pret' => 'Prêt',
                        'remboursement' => 'Remboursement',
                        'frais_inscription' => 'Frais d\'inscription',
                        'depot_fonds' => 'Dépôt de fonds',
                        'retrait_fonds' => 'Retrait de fonds',
                        'autre' => 'Autre',
                    ]),
                Tables\Filters\SelectFilter::make('compte_bancaire_id')
                    ->relationship('compteBancaire', 'nom_compte')
                    ->label('Compte'),
                Tables\Filters\Filter::make('date_transaction')
                    ->form([
                        Forms\Components\DatePicker::make('date_from')
                            ->label('Du'),
                        Forms\Components\DatePicker::make('date_to')
                            ->label('Au'),
                    ])
                    ->query(function ($query, array $data) {
                        return $query
                            ->when($data['date_from'], fn($q) => $q->whereDate('date_transaction', '>=', $data['date_from']))
                            ->when($data['date_to'], fn($q) => $q->whereDate('date_transaction', '<=', $data['date_to']));
                    }),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('date_transaction', 'desc');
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
            'index' => Pages\ListTransactions::route('/'),
            'create' => Pages\CreateTransaction::route('/create'),
            'edit' => Pages\EditTransaction::route('/{record}/edit'),
        ];
    }

    public static function canViewAny(): bool
    {
        return auth()->check() ? auth()->user()->hasPermissionTo('voir_comptabilite') : false;
    }

    public static function canCreate(): bool
    {
        return auth()->check() ? auth()->user()->hasPermissionTo('creer_transactions') : false;
    }

    public static function canEdit($record): bool
    {
        return auth()->check() ? auth()->user()->hasPermissionTo('modifier_transactions') : false;
    }

    public static function canDelete($record): bool
    {
        return auth()->check() ? auth()->user()->hasPermissionTo('supprimer_transactions') : false;
    }
}
