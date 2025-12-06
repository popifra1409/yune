<?php

namespace App\Filament\Resources\VersementTontineResource\Pages;

use App\Filament\Resources\VersementTontineResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditVersementTontine extends EditRecord
{
    protected static string $resource = VersementTontineResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
