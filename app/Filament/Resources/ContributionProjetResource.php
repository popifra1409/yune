<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ContributionProjetResource\Pages;
use App\Filament\Resources\ContributionProjetResource\RelationManagers;
use App\Models\ContributionProjet;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ContributionProjetResource extends Resource
{
    protected static ?string $model = ContributionProjet::class;
    protected static ?string $navigationIcon = 'heroicon-o-currency-dollar';
    protected static ?int $navigationSort = 2;

    //protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    public static function getNavigationGroup(): ?string
    {
        return __('Projects');
    }

    public static function getNavigationLabel(): string
    {
        return __('Project Contributions');
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Contribution au projet')
                    ->schema([
                        Forms\Components\Select::make('projet_id')
                            ->relationship('projet', 'titre')
                            ->required()
                            ->searchable()
                            ->preload()
                            ->label('Projet'),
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
                        Forms\Components\TextInput::make('reference_paiement')
                            ->maxLength(255)
                            ->label('Référence de paiement'),
                    ])
                    ->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('projet.titre')
                    ->searchable()
                    ->sortable()
                    ->label('Projet'),
                Tables\Columns\TextColumn::make('membre.numero_membre')
                    ->searchable()
                    ->formatStateUsing(fn($record) => $record->membre->numero_membre . ' - ' . $record->membre->user->name)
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
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('projet_id')
                    ->relationship('projet', 'titre')
                    ->label('Projet'),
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
            'index' => Pages\ListContributionProjets::route('/'),
            'create' => Pages\CreateContributionProjet::route('/create'),
            'edit' => Pages\EditContributionProjet::route('/{record}/edit'),
        ];
    }

    public static function canViewAny(): bool
    {
        return auth()->check() ? auth()->user()->hasPermissionTo('voir_projets') : false;
    }

    public static function canCreate(): bool
    {
        return auth()->check() ? auth()->user()->hasPermissionTo('creer_projets') : false;
    }

    public static function canEdit($record): bool
    {
        return auth()->check() ? auth()->user()->hasPermissionTo('modifier_projets') : false;
    }

    public static function canDelete($record): bool
    {
        return auth()->check() ? auth()->user()->hasPermissionTo('supprimer_projets') : false;
    }
}
