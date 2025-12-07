<?php

namespace App\Filament\Resources\ProjetInvestissementResource\Pages;

use App\Filament\Resources\ProjetInvestissementResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditProjetInvestissement extends EditRecord
{
    protected static string $resource = ProjetInvestissementResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
