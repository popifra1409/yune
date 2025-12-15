<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ContributionResource\Pages;
use App\Filament\Resources\ContributionResource\RelationManagers;
use App\Models\Contribution;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ContributionResource extends Resource
{
    protected static ?string $model = Contribution::class;
    protected static ?string $navigationIcon = 'heroicon-o-banknotes';
    protected static ?int $navigationSort = 3;

    //protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    public static function getNavigationGroup(): ?string
    {
        return __('Finance');
    }

    public static function getNavigationLabel(): string
    {
        return __('Contributions');
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Informations de la contribution')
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
                        Forms\Components\TextInput::make('montant')
                            ->required()
                            ->numeric()
                            ->prefix('FCFA')
                            ->label('Montant'),
                        Forms\Components\DatePicker::make('date_contribution')
                            ->required()
                            ->default(now())
                            ->label('Date de contribution'),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('Détails du paiement')
                    ->schema([
                        Forms\Components\Select::make('mode_paiement')
                            ->options([
                                'especes' => 'Espèces',
                                'mobile_money' => 'Mobile Money',
                                'virement' => 'Virement',
                                'cheque' => 'Chèque',
                            ])
                            ->required()
                            ->default('especes')
                            ->label('Mode de paiement'),
                        Forms\Components\Toggle::make('prelevee_fonds_secours')
                            ->label('Prélever du fonds de secours')
                            ->helperText('Si activé, le montant sera déduit du fonds de secours du membre lors de la validation')
                            ->reactive()
                            ->afterStateUpdated(function ($state, callable $set, callable $get) {
                                if ($state) {
                                    $membreId = $get('membre_id');
                                    if ($membreId) {
                                        $membre = \App\Models\Membre::find($membreId);
                                        $montant = $get('montant') ?? 0;
                                        if ($membre && $membre->solde_fonds_secours < $montant) {
                                            \Filament\Notifications\Notification::make()
                                                ->warning()
                                                ->title('Fonds de secours insuffisant')
                                                ->body("Solde actuel : {$membre->solde_fonds_secours} FCFA. Montant demandé : {$montant} FCFA")
                                                ->send();
                                        }
                                    }
                                }
                            }),
                        Forms\Components\TextInput::make('reference_paiement')
                            ->maxLength(255)
                            ->label('Référence de paiement'),
                        Forms\Components\Select::make('statut')
                            ->options([
                                'en_attente' => 'En attente',
                                'validee' => 'Validée',
                                'rejetee' => 'Rejetée',
                            ])
                            ->required()
                            ->default('en_attente')
                            ->label('Statut'),
                    ])
                    ->columns(3),

                Forms\Components\Textarea::make('commentaire')
                    ->maxLength(65535)
                    ->columnSpanFull()
                    ->label('Commentaire'),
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
                Tables\Columns\TextColumn::make('membre.numero_membre')
                    ->searchable()
                    ->sortable()
                    ->label('Membre'),
                Tables\Columns\TextColumn::make('montant')
                    ->money('XAF')
                    ->sortable()
                    ->label('Montant'),
                Tables\Columns\TextColumn::make('date_contribution')
                    ->date('d/m/Y')
                    ->sortable()
                    ->label('Date'),
                Tables\Columns\TextColumn::make('mode_paiement')
                    ->badge()
                    ->label('Mode de paiement'),
                Tables\Columns\TextColumn::make('statut')
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'en_attente' => 'warning',
                        'validee' => 'success',
                        'rejetee' => 'danger',
                    })
                    ->label('Statut'),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('statut')
                    ->options([
                        'en_attente' => 'En attente',
                        'validee' => 'Validée',
                        'rejetee' => 'Rejetée',
                    ]),
                Tables\Filters\SelectFilter::make('mode_paiement')
                    ->options([
                        'especes' => 'Espèces',
                        'mobile_money' => 'Mobile Money',
                        'virement' => 'Virement',
                        'cheque' => 'Chèque',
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
            'index' => Pages\ListContributions::route('/'),
            'create' => Pages\CreateContribution::route('/create'),
            'edit' => Pages\EditContribution::route('/{record}/edit'),
        ];
    }

    public static function canViewAny(): bool
    {
        return auth()->check() ? auth()->user()->hasPermissionTo('voir_contributions') : false;
    }

    public static function canCreate(): bool
    {
        return auth()->check() ? auth()->user()->hasPermissionTo('creer_contributions') : false;
    }

    public static function canEdit($record): bool
    {
        return auth()->check() ? auth()->user()->hasPermissionTo('modifier_contributions') : false;
    }

    public static function canDelete($record): bool
    {
        return auth()->check() ? auth()->user()->hasPermissionTo('supprimer_contributions') : false;
    }
}
