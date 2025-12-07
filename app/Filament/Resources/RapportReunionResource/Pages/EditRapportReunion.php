<?php

namespace App\Filament\Resources\RapportReunionResource\Pages;

use App\Filament\Resources\RapportReunionResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditRapportReunion extends EditRecord
{
    protected static string $resource = RapportReunionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
