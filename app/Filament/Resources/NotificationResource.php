<?php

namespace App\Filament\Resources;

use App\Filament\Resources\NotificationResource\Pages;
use App\Filament\Resources\NotificationResource\RelationManagers;
use App\Models\Notification;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class NotificationResource extends Resource
{
    protected static ?string $model = Notification::class;
    protected static ?string $navigationIcon = 'heroicon-o-bell';
    protected static ?int $navigationSort = 4;

    //protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    public static function getNavigationGroup(): ?string
    {
        return __('Communication');
    }

    public static function getNavigationLabel(): string
    {
        return __('Notifications');
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Informations de la notification')
                    ->schema([
                        Forms\Components\Select::make('user_id')
                            ->relationship('user', 'name')
                            ->required()
                            ->searchable()
                            ->preload()
                            ->getOptionLabelFromRecordUsing(fn($record) => $record->name . ' ' . ($record->prenom ?? ''))
                            ->label('Utilisateur'),
                        Forms\Components\TextInput::make('type')
                            ->required()
                            ->maxLength(255)
                            ->label('Type'),
                        Forms\Components\Select::make('canal')
                            ->options([
                                'database' => 'Base de données',
                                'email' => 'Email',
                                'push' => 'Push',
                                'whatsapp' => 'WhatsApp',
                                'sms' => 'SMS',
                            ])
                            ->required()
                            ->default('database')
                            ->label('Canal'),
                    ])
                    ->columns(3),

                Forms\Components\Section::make('Contenu')
                    ->schema([
                        Forms\Components\Textarea::make('message')
                            ->required()
                            ->maxLength(65535)
                            ->columnSpanFull()
                            ->label('Message'),
                        Forms\Components\KeyValue::make('data')
                            ->columnSpanFull()
                            ->label('Données supplémentaires'),
                    ])
                    ->columns(1),

                Forms\Components\Section::make('Statut')
                    ->schema([
                        Forms\Components\Toggle::make('lu')
                            ->label('Lu'),
                        Forms\Components\DateTimePicker::make('lu_at')
                            ->label('Lu le'),
                        Forms\Components\Toggle::make('envoye')
                            ->label('Envoyé'),
                        Forms\Components\DateTimePicker::make('envoye_at')
                            ->label('Envoyé le'),
                    ])
                    ->columns(4),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('user.name')
                    ->searchable()
                    ->formatStateUsing(fn($record) => $record->user->name . ' ' . ($record->user->prenom ?? ''))
                    ->label('Utilisateur'),
                Tables\Columns\TextColumn::make('type')
                    ->searchable()
                    ->badge()
                    ->label('Type'),
                Tables\Columns\TextColumn::make('message')
                    ->limit(50)
                    ->searchable()
                    ->label('Message'),
                Tables\Columns\TextColumn::make('canal')
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'email' => 'info',
                        'whatsapp' => 'success',
                        'sms' => 'warning',
                        'push' => 'danger',
                        'database' => 'gray',
                    })
                    ->label('Canal'),
                Tables\Columns\IconColumn::make('lu')
                    ->boolean()
                    ->label('Lu'),
                Tables\Columns\IconColumn::make('envoye')
                    ->boolean()
                    ->label('Envoyé'),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->label('Date'),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('canal')
                    ->options([
                        'database' => 'Base de données',
                        'email' => 'Email',
                        'push' => 'Push',
                        'whatsapp' => 'WhatsApp',
                        'sms' => 'SMS',
                    ]),
                Tables\Filters\TernaryFilter::make('lu')
                    ->label('Lu'),
                Tables\Filters\TernaryFilter::make('envoye')
                    ->label('Envoyé'),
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
            'index' => Pages\ListNotifications::route('/'),
            'create' => Pages\CreateNotification::route('/create'),
            'edit' => Pages\EditNotification::route('/{record}/edit'),
        ];
    }

    public static function canViewAny(): bool
    {
        return auth()->check() ? auth()->user()->hasPermissionTo('voir_notifications') : false;
    }

    public static function canCreate(): bool
    {
        return auth()->check() ? auth()->user()->hasPermissionTo('envoyer_notifications') : false;
    }

    public static function canEdit($record): bool
    {
        return auth()->check() ? auth()->user()->hasPermissionTo('envoyer_notifications') : false;
    }

    public static function canDelete($record): bool
    {
        return auth()->check() ? auth()->user()->hasPermissionTo('envoyer_notifications') : false;
    }
}
