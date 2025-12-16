<?php

namespace App\Filament\Resources\PresenceEvenementResource\Pages;

use App\Filament\Resources\PresenceEvenementResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListPresenceEvenements extends ListRecords
{
    protected static string $resource = PresenceEvenementResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
