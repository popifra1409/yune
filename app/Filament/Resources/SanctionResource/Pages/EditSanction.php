<?php

namespace App\Filament\Resources\SanctionResource\Pages;

use App\Filament\Resources\SanctionResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditSanction extends EditRecord
{
    protected static string $resource = SanctionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
