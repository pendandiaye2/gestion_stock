<?php

namespace App\Filament\Resources\CommandeAchatResource\Pages;

use App\Filament\Resources\CommandeAchatResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditCommandeAchat extends EditRecord
{
    protected static string $resource = CommandeAchatResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
