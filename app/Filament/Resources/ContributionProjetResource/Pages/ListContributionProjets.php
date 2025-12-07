<?php

namespace App\Filament\Resources\ContributionProjetResource\Pages;

use App\Filament\Resources\ContributionProjetResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListContributionProjets extends ListRecords
{
    protected static string $resource = ContributionProjetResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
