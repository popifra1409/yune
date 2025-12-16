<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PretResource\Pages;
use App\Filament\Resources\PretResource\RelationManagers;
use App\Models\Pret;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class PretResource extends Resource
{
    protected static ?string $model = Pret::class;
    protected static ?string $navigationIcon = 'heroicon-o-credit-card';
    protected static ?int $navigationSort = 4;

    //protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    public static function getNavigationGroup(): ?string
    {
        return __('Finance');
    }

    public static function getNavigationLabel(): string
    {
        return __('Loans');
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Informations du prêt')
                    ->schema([
                        Forms\Components\Select::make('membre_id')
                            ->relationship('membre', 'numero_membre')
                            ->required()
                            ->searchable()
                            ->preload()
                            ->getOptionLabelFromRecordUsing(fn($record) => $record->numero_membre . ' - ' . $record->user->name . ' ' . $record->user->prenom)
                            ->reactive()
                            ->afterStateUpdated(function ($state, callable $get, callable $set) {
                                $membre = \App\Models\Membre::find($state);
                                if ($membre && !$membre->participe_prets) {
                                    \Filament\Notifications\Notification::make()
                                        ->warning()
                                        ->title('Attention')
                                        ->body('Ce membre ne participe pas aux prêts (fonds de roulement insuffisant)')
                                        ->send();
                                }
                            })
                            ->label('Membre'),
                        Forms\Components\TextInput::make('montant_principal')
                            ->required()
                            ->numeric()
                            ->prefix('FCFA')
                            ->reactive()
                            ->afterStateUpdated(function ($state, callable $get, callable $set) {
                                $taux = $get('taux_interet') ?? 0;
                                $duree = $get('duree_mois') ?? 1;
                                $interets = ($state * $taux / 100);
                                $total = $state + $interets;
                                $set('montant_total', $total);
                                $set('montant_mensuel', $total / $duree);
                                $set('montant_restant', $total);
                            })
                            ->label('Montant principal'),
                        Forms\Components\Toggle::make('taux_automatique')
                            ->label('Calcul automatique du taux')
                            ->default(true)
                            ->reactive()
                            ->helperText('20% fixe pour 5 mois max, puis 40% par mois supplémentaire')
                            ->afterStateUpdated(function ($state, callable $get, callable $set) {
                                if ($state) {
                                    // Recalculer avec le taux automatique
                                    $principal = $get('montant_principal') ?? 0;
                                    $duree = (int) ($get('duree_mois') ?? 1);

                                    if ($duree <= 5) {
                                        $interets = $principal * 0.20;
                                    } else {
                                        $interets = $principal * 0.20;
                                        $moisSupplementaires = $duree - 5;
                                        $interets += $principal * 0.40 * $moisSupplementaires;
                                    }

                                    $total = $principal + $interets;
                                    $set('montant_total', $total);
                                    $set('montant_mensuel', $total / $duree);
                                    $set('montant_restant', $total);
                                }
                            }),

                        Forms\Components\TextInput::make('taux_interet')
                            ->numeric()
                            ->suffix('%')
                            ->default(20)
                            ->reactive()
                            ->visible(fn(callable $get) => !$get('taux_automatique'))
                            ->afterStateUpdated(function ($state, callable $get, callable $set) {
                                $principal = $get('montant_principal') ?? 0;
                                $duree = (int) ($get('duree_mois') ?? 1);
                                $interets = ($principal * $state / 100);
                                $total = $principal + $interets;
                                $set('montant_total', $total);
                                $set('montant_mensuel', $total / $duree);
                                $set('montant_restant', $total);
                            })
                            ->label('Taux d\'intérêt manuel'),
                        Forms\Components\TextInput::make('duree_mois')
                            ->required()
                            ->numeric()
                            ->suffix('mois')
                            ->default(12)
                            ->minValue(1)
                            ->reactive()
                            ->afterStateUpdated(function ($state, callable $get, callable $set) {
                                $total = $get('montant_total') ?? 0;
                                $duree = (int) $state;

                                // Éviter la division par zéro
                                if ($duree > 0) {
                                    $set('montant_mensuel', $total / $duree);

                                    $dateOctroi = $get('date_octroi');
                                    if ($dateOctroi) {
                                        $set('date_echeance', now()->parse($dateOctroi)->addMonths($duree));
                                    }
                                }
                            })
                            ->label('Durée'),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('Calculs automatiques')
                    ->schema([
                        Forms\Components\TextInput::make('montant_total')
                            ->numeric()
                            ->prefix('FCFA')
                            ->readonly()
                            ->label('Montant total (Principal + Intérêts)'),
                        Forms\Components\TextInput::make('montant_mensuel')
                            ->numeric()
                            ->prefix('FCFA')
                            ->readonly()
                            ->label('Mensualité'),
                        Forms\Components\TextInput::make('montant_rembourse')
                            ->numeric()
                            ->prefix('FCFA')
                            ->readonly()
                            ->default(0)
                            ->label('Montant remboursé'),
                        Forms\Components\TextInput::make('montant_restant')
                            ->numeric()
                            ->prefix('FCFA')
                            ->readonly()
                            ->label('Montant restant'),
                    ])
                    ->columns(4),

                Forms\Components\Section::make('Dates et statut')
                    ->schema([
                        Forms\Components\DatePicker::make('date_octroi')
                            ->required()
                            ->default(now())
                            ->reactive()
                            ->afterStateUpdated(function ($state, callable $get, callable $set) {
                                $duree = (int) ($get('duree_mois') ?? 12); // Conversion en entier
                                $set('date_echeance', now()->parse($state)->addMonths($duree));
                            })
                            ->label('Date d\'octroi'),
                        Forms\Components\DatePicker::make('date_echeance')
                            ->required()
                            ->readonly()
                            ->label('Date d\'échéance'),
                        Forms\Components\Select::make('statut')
                            ->options([
                                'en_cours' => 'En cours',
                                'rembourse' => 'Remboursé',
                                'en_retard' => 'En retard',
                                'annule' => 'Annulé',
                            ])
                            ->required()
                            ->default('en_cours')
                            ->label('Statut'),
                        Forms\Components\Select::make('approuve_par_id')
                            ->relationship('approuvePar', 'name')
                            ->searchable()
                            ->preload()
                            ->getOptionLabelFromRecordUsing(fn($record) => $record->name . ' ' . ($record->prenom ?? ''))
                            ->default(fn() => auth()->id())
                            ->label('Approuvé par'),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('Détails')
                    ->schema([
                        Forms\Components\Textarea::make('objet')
                            ->maxLength(65535)
                            ->columnSpanFull()
                            ->label('Objet du prêt'),
                    ])
                    ->collapsed(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('membre.numero_membre')
                    ->searchable()
                    ->formatStateUsing(fn($record) => $record->membre->numero_membre . ' - ' . $record->membre->user->name)
                    ->label('Membre'),
                Tables\Columns\TextColumn::make('montant_principal')
                    ->money('XAF')
                    ->sortable()
                    ->label('Principal'),
                Tables\Columns\TextColumn::make('taux_interet')
                    ->suffix('%')
                    ->sortable()
                    ->label('Taux'),
                Tables\Columns\TextColumn::make('montant_total')
                    ->money('XAF')
                    ->sortable()
                    ->label('Total'),
                Tables\Columns\TextColumn::make('montant_rembourse')
                    ->money('XAF')
                    ->sortable()
                    ->label('Remboursé'),
                Tables\Columns\TextColumn::make('montant_restant')
                    ->money('XAF')
                    ->sortable()
                    ->color(fn($state) => $state > 0 ? 'danger' : 'success')
                    ->label('Restant'),
                Tables\Columns\TextColumn::make('date_echeance')
                    ->date('d/m/Y')
                    ->sortable()
                    ->label('Échéance'),
                Tables\Columns\TextColumn::make('statut')
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'en_cours' => 'warning',
                        'rembourse' => 'success',
                        'en_retard' => 'danger',
                        'annule' => 'gray',
                    })
                    ->label('Statut'),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('statut')
                    ->options([
                        'en_cours' => 'En cours',
                        'rembourse' => 'Remboursé',
                        'en_retard' => 'En retard',
                        'annule' => 'Annulé',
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
            'index' => Pages\ListPrets::route('/'),
            'create' => Pages\CreatePret::route('/create'),
            'edit' => Pages\EditPret::route('/{record}/edit'),
        ];
    }

    public static function canViewAny(): bool
    {
        return auth()->check() ? auth()->user()->hasPermissionTo('voir_prets') : false;
    }

    public static function canCreate(): bool
    {
        return auth()->check() ? auth()->user()->hasPermissionTo('creer_prets') : false;
    }

    public static function canEdit($record): bool
    {
        return auth()->check() ? auth()->user()->hasPermissionTo('modifier_prets') : false;
    }

    public static function canDelete($record): bool
    {
        return auth()->check() ? auth()->user()->hasPermissionTo('supprimer_prets') : false;
    }
}
