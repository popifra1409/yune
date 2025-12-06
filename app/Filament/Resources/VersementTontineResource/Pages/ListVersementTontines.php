<?php

namespace App\Filament\Resources\VersementTontineResource\Pages;

use App\Filament\Resources\VersementTontineResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListVersementTontines extends ListRecords
{
    protected static string $resource = VersementTontineResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
