<?php

namespace App\Filament\Resources;

use App\Filament\Resources\UserResource\Pages;
use App\Filament\Resources\UserResource\RelationManagers;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class UserResource extends Resource
{
    protected static ?string $model = User::class;

    /* public static function getNavigationGroup(): ?string
    {
        return __('resources.membres');
    } */

    protected static ?string $navigationIcon = 'heroicon-o-users';
    protected static ?int $navigationSort = 2;

    protected static ?string $navigationGroup = null;

    public static function getNavigationGroup(): ?string
    {
        return __('Members');
    }

    public static function getNavigationLabel(): string
    {
        return __('Users');
    }

    public static function getPluralLabel(): string
    {
        return __('Users');
    }

    public static function getLabel(): string
    {
        return __('User');
    }

    //protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Informations personnelles')
                    ->schema([
                        Forms\Components\TextInput::make('name')
                            ->required()
                            ->maxLength(255)
                            ->label('Nom'),
                        Forms\Components\TextInput::make('prenom')
                            ->required()
                            ->maxLength(255)
                            ->label('Prénom'),
                        Forms\Components\DatePicker::make('date_naissance')
                            ->label('Date de naissance'),
                        Forms\Components\FileUpload::make('photo')
                            ->image()
                            ->directory('photos')
                            ->label('Photo'),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('Coordonnées')
                    ->schema([
                        Forms\Components\TextInput::make('email')
                            ->email()
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->maxLength(255)
                            ->label('Email'),
                        Forms\Components\TextInput::make('telephone')
                            ->tel()
                            ->maxLength(255)
                            ->label('Téléphone'),
                        Forms\Components\TextInput::make('whatsapp')
                            ->tel()
                            ->maxLength(255)
                            ->label('WhatsApp'),
                        Forms\Components\Textarea::make('adresse')
                            ->maxLength(65535)
                            ->columnSpanFull()
                            ->label('Adresse'),
                    ])
                    ->columns(3),

                Forms\Components\Section::make('Pièce d\'identité')
                    ->schema([
                        Forms\Components\Select::make('type_piece')
                            ->options([
                                'cni' => 'CNI',
                                'passeport' => 'Passeport',
                                'permis' => 'Permis de conduire',
                            ])
                            ->label('Type de pièce'),
                        Forms\Components\TextInput::make('numero_piece')
                            ->maxLength(255)
                            ->label('Numéro de pièce'),
                        Forms\Components\DatePicker::make('date_validite_piece')
                            ->label('Date de validité'),
                        Forms\Components\FileUpload::make('fichier_piece')
                            ->image()
                            ->directory('pieces')
                            ->label('Scan de la pièce'),
                    ])
                    ->columns(2)
                    ->collapsed(),

                Forms\Components\Section::make('Compte')
                    ->schema([
                        Forms\Components\TextInput::make('password')
                            ->password()
                            ->required(fn($context) => $context === 'create')
                            ->maxLength(255)
                            ->dehydrated(fn($state) => filled($state))
                            ->label('Mot de passe'),
                        Forms\Components\Select::make('statut')
                            ->options([
                                'actif' => 'Actif',
                                'inactif' => 'Inactif',
                                'suspendu' => 'Suspendu',
                            ])
                            ->required()
                            ->default('actif')
                            ->label('Statut'),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('Rôles et Permissions')
                    ->schema([
                        Forms\Components\Select::make('roles')
                            ->multiple()
                            ->relationship('roles', 'name')
                            ->preload()
                            ->searchable()
                            ->label('Rôles'),
                        Forms\Components\Select::make('permissions')
                            ->multiple()
                            ->relationship('permissions', 'name')
                            ->preload()
                            ->searchable()
                            ->label('Permissions spécifiques'),
                    ])
                    ->columns(1)
                    ->collapsed(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('photo')
                    ->circular()
                    ->label('Photo'),
                Tables\Columns\TextColumn::make('name')
                    ->searchable()
                    ->sortable()
                    ->label('Nom'),
                Tables\Columns\TextColumn::make('prenom')
                    ->searchable()
                    ->sortable()
                    ->label('Prénom'),
                Tables\Columns\TextColumn::make('email')
                    ->searchable()
                    ->sortable()
                    ->label('Email'),
                Tables\Columns\TextColumn::make('telephone')
                    ->searchable()
                    ->label('Téléphone'),
                Tables\Columns\TextColumn::make('statut')
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'actif' => 'success',
                        'inactif' => 'gray',
                        'suspendu' => 'danger',
                    })
                    ->label('Statut'),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('statut')
                    ->options([
                        'actif' => 'Actif',
                        'inactif' => 'Inactif',
                        'suspendu' => 'Suspendu',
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
            'index' => Pages\ListUsers::route('/'),
            'create' => Pages\CreateUser::route('/create'),
            'edit' => Pages\EditUser::route('/{record}/edit'),
        ];
    }
    public static function canViewAny(): bool
    {
        return auth()->check() ? auth()->user()->hasPermissionTo('voir_utilisateurs') : false;
    }

    public static function canCreate(): bool
    {
        return auth()->check() ? auth()->user()->hasPermissionTo('creer_utilisateurs') : false;
    }

    public static function canEdit($record): bool
    {
        return auth()->check() ? auth()->user()->hasPermissionTo('modifier_utilisateurs') : false;
    }

    public static function canDelete($record): bool
    {
        return auth()->check() ? auth()->user()->hasPermissionTo('supprimer_utilisateurs') : false;
    }
}
