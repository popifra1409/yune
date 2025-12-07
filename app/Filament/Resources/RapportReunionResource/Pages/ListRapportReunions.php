<?php

namespace App\Filament\Resources\RapportReunionResource\Pages;

use App\Filament\Resources\RapportReunionResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListRapportReunions extends ListRecords
{
    protected static string $resource = RapportReunionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
