<?php

namespace App\Filament\Resources\CompteBancaireResource\Pages;

use App\Filament\Resources\CompteBancaireResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListCompteBancaires extends ListRecords
{
    protected static string $resource = CompteBancaireResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
