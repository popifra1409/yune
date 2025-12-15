<?php

namespace App\Filament\Resources;

use App\Filament\Resources\RapportReunionResource\Pages;
use App\Filament\Resources\RapportReunionResource\RelationManagers;
use App\Models\RapportReunion;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class RapportReunionResource extends Resource
{
    protected static ?string $model = RapportReunion::class;
    protected static ?string $navigationIcon = 'heroicon-o-document-text';
    protected static ?int $navigationSort = 2;

    //protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    public static function getNavigationGroup(): ?string
    {
        return __('Communication');
    }

    public static function getNavigationLabel(): string
    {
        return __('Meeting Reports');
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Informations du rapport')
                    ->schema([
                        Forms\Components\Select::make('reunion_id')
                            ->relationship('reunion', 'titre')
                            ->required()
                            ->searchable()
                            ->preload()
                            ->label('Réunion'),
                        Forms\Components\Select::make('redige_par_id')
                            ->relationship('redigePar', 'name')
                            ->required()
                            ->searchable()
                            ->preload()
                            ->getOptionLabelFromRecordUsing(fn($record) => $record->name . ' ' . $record->prenom)
                            ->default(auth()->id())
                            ->label('Rédigé par'),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('Contenu du rapport')
                    ->schema([
                        Forms\Components\Textarea::make('compte_rendu')
                            ->required()
                            ->maxLength(65535)
                            ->columnSpanFull()
                            ->rows(5)
                            ->label('Compte rendu'),
                        Forms\Components\Textarea::make('decisions')
                            ->maxLength(65535)
                            ->columnSpanFull()
                            ->rows(4)
                            ->label('Décisions prises'),
                        Forms\Components\Textarea::make('actions_a_mener')
                            ->maxLength(65535)
                            ->columnSpanFull()
                            ->rows(4)
                            ->label('Actions à mener'),
                    ])
                    ->columns(1),

                Forms\Components\Section::make('Présences')
                    ->schema([
                        Forms\Components\CheckboxList::make('participants_presents')
                            ->options(
                                \App\Models\Membre::with('user')
                                    ->get()
                                    ->mapWithKeys(fn($membre) => [
                                        $membre->id => $membre->numero_membre . ' - ' . $membre->user->name . ' ' . $membre->user->prenom
                                    ])
                            )
                            ->columns(2)
                            ->searchable()
                            ->label('Participants présents'),
                        Forms\Components\CheckboxList::make('participants_absents')
                            ->options(
                                \App\Models\Membre::with('user')
                                    ->get()
                                    ->mapWithKeys(fn($membre) => [
                                        $membre->id => $membre->numero_membre . ' - ' . $membre->user->name . ' ' . $membre->user->prenom
                                    ])
                            )
                            ->columns(2)
                            ->searchable()
                            ->label('Participants absents'),
                    ])
                    ->columns(1),
                Forms\Components\Section::make('Document')
                    ->schema([
                        Forms\Components\FileUpload::make('document_pdf')
                            ->acceptedFileTypes(['application/pdf'])
                            ->directory('rapports')
                            ->label('Document PDF'),
                    ])
                    ->collapsed(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('reunion.titre')
                    ->searchable()
                    ->sortable()
                    ->label('Réunion'),
                Tables\Columns\TextColumn::make('reunion.date_heure')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->label('Date'),
                Tables\Columns\TextColumn::make('redigePar.name')
                    ->searchable()
                    ->formatStateUsing(fn($record) => $record->redigePar->name . ' ' . $record->redigePar->prenom)
                    ->label('Rédigé par'),
                Tables\Columns\TextColumn::make('participants_presents')
                    ->getStateUsing(fn($record) => is_array($record->participants_presents) ? count($record->participants_presents) : 0)
                    ->label('Présents'),
                Tables\Columns\TextColumn::make('participants_absents')
                    ->getStateUsing(fn($record) => is_array($record->participants_absents) ? count($record->participants_absents) : 0)
                    ->label('Absents'),
                Tables\Columns\IconColumn::make('document_pdf')
                    ->boolean()
                    ->label('PDF'),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->label('Créé le'),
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
            'index' => Pages\ListRapportReunions::route('/'),
            'create' => Pages\CreateRapportReunion::route('/create'),
            'edit' => Pages\EditRapportReunion::route('/{record}/edit'),
        ];
    }
    public static function canViewAny(): bool
    {
        return auth()->check() ? auth()->user()->hasPermissionTo('voir_reunions') : false;
    }

    public static function canCreate(): bool
    {
        return auth()->check() ? auth()->user()->hasPermissionTo('rediger_rapports') : false;
    }

    public static function canEdit($record): bool
    {
        return auth()->check() ? auth()->user()->hasPermissionTo('rediger_rapports') : false;
    }

    public static function canDelete($record): bool
    {
        return auth()->check() ? auth()->user()->hasPermissionTo('supprimer_reunions') : false;
    }
}
