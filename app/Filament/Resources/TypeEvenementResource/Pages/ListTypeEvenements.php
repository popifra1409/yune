<?php

namespace App\Filament\Resources\TypeEvenementResource\Pages;

use App\Filament\Resources\TypeEvenementResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListTypeEvenements extends ListRecords
{
    protected static string $resource = TypeEvenementResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
