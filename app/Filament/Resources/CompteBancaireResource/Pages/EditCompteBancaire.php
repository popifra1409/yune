<?php

namespace App\Filament\Resources\CompteBancaireResource\Pages;

use App\Filament\Resources\CompteBancaireResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditCompteBancaire extends EditRecord
{
    protected static string $resource = CompteBancaireResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
