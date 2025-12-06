<?php

namespace App\Filament\Resources\ParticipationTontineResource\Pages;

use App\Filament\Resources\ParticipationTontineResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListParticipationTontines extends ListRecords
{
    protected static string $resource = ParticipationTontineResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
