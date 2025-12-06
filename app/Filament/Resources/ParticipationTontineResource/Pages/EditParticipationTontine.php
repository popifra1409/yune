<?php

namespace App\Filament\Resources\ParticipationTontineResource\Pages;

use App\Filament\Resources\ParticipationTontineResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditParticipationTontine extends EditRecord
{
    protected static string $resource = ParticipationTontineResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
