<?php

namespace App\Filament\Resources\PresenceEvenementResource\Pages;

use App\Filament\Resources\PresenceEvenementResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditPresenceEvenement extends EditRecord
{
    protected static string $resource = PresenceEvenementResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
