<?php

namespace App\Filament\Resources\ProjetInvestissementResource\Pages;

use App\Filament\Resources\ProjetInvestissementResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListProjetInvestissements extends ListRecords
{
    protected static string $resource = ProjetInvestissementResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
