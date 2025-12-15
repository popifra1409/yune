<?php

namespace App\Filament\Resources;

use App\Filament\Resources\RemboursementResource\Pages;
use App\Filament\Resources\RemboursementResource\RelationManagers;
use App\Models\Remboursement;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class RemboursementResource extends Resource
{
    protected static ?string $model = Remboursement::class;
    protected static ?string $navigationIcon = 'heroicon-o-arrow-path';
    protected static ?int $navigationSort = 5;

    //protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    public static function getNavigationGroup(): ?string
    {
        return __('Finance');
    }

    public static function getNavigationLabel(): string
    {
        return __('Repayments');
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Informations du remboursement')
                    ->schema([
                        Forms\Components\Select::make('pret_id')
                            ->label('Prêt')
                            ->options(function () {
                                return \App\Models\Pret::where('statut', 'en_cours')
                                    ->with('membre.user')
                                    ->get()
                                    ->mapWithKeys(fn($pret) => [
                                        $pret->id => $pret->membre->user->name . ' ' . $pret->membre->user->prenom .
                                            ' - Restant: ' . number_format($pret->montant_restant, 0, ',', ' ') . ' FCFA'
                                    ]);
                            })
                            ->required()
                            ->searchable()
                            ->preload(),
                        Forms\Components\TextInput::make('montant')
                            ->required()
                            ->numeric()
                            ->prefix('FCFA')
                            ->label('Montant du remboursement'),
                        Forms\Components\DatePicker::make('date_remboursement')
                            ->required()
                            ->default(now())
                            ->label('Date de remboursement'),
                        Forms\Components\DatePicker::make('date_echeance_prevue')
                            ->label('Date d\'échéance prévue'),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('Mode de paiement')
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
                        Forms\Components\TextInput::make('reference_paiement')
                            ->maxLength(255)
                            ->label('Référence de paiement'),
                        Forms\Components\Select::make('statut')
                            ->options([
                                'en_attente' => 'En attente',
                                'valide' => 'Validé',
                                'rejete' => 'Rejeté',
                            ])
                            ->required()
                            ->default('en_attente')
                            ->label('Statut'),
                        Forms\Components\Select::make('enregistre_par_id')
                            ->relationship('enregistrePar', 'name')
                            ->required()
                            ->searchable()
                            ->preload()
                            ->getOptionLabelFromRecordUsing(fn($record) => $record->name . ' ' . ($record->prenom ?? ''))
                            ->default(fn() => auth()->id())
                            ->label('Enregistré par'),
                    ])
                    ->columns(2),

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
                Tables\Columns\TextColumn::make('pret.membre.numero_membre')
                    ->searchable()
                    ->formatStateUsing(fn($record) => $record->pret->membre->numero_membre . ' - ' . $record->pret->membre->user->name)
                    ->label('Membre'),
                Tables\Columns\TextColumn::make('pret.montant_principal')
                    ->money('XAF')
                    ->label('Prêt initial'),
                Tables\Columns\TextColumn::make('montant')
                    ->money('XAF')
                    ->sortable()
                    ->label('Montant remboursé'),
                Tables\Columns\TextColumn::make('date_remboursement')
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
                        'valide' => 'success',
                        'rejete' => 'danger',
                    })
                    ->label('Statut'),
                Tables\Columns\TextColumn::make('enregistrePar.name')
                    ->formatStateUsing(fn($record) => $record->enregistrePar->name . ' ' . ($record->enregistrePar->prenom ?? ''))
                    ->label('Enregistré par'),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('statut')
                    ->options([
                        'en_attente' => 'En attente',
                        'valide' => 'Validé',
                        'rejete' => 'Rejeté',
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
            'index' => Pages\ListRemboursements::route('/'),
            'create' => Pages\CreateRemboursement::route('/create'),
            'edit' => Pages\EditRemboursement::route('/{record}/edit'),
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
