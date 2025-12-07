<?php

namespace App\Filament\Resources\ContributionProjetResource\Pages;

use App\Filament\Resources\ContributionProjetResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditContributionProjet extends EditRecord
{
    protected static string $resource = ContributionProjetResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
