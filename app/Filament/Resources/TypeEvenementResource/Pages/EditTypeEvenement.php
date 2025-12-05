<?php

namespace App\Filament\Resources\TypeEvenementResource\Pages;

use App\Filament\Resources\TypeEvenementResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditTypeEvenement extends EditRecord
{
    protected static string $resource = TypeEvenementResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
