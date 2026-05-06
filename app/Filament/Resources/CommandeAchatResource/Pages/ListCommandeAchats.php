<?php

namespace App\Filament\Resources\CommandeAchatResource\Pages;

use App\Filament\Resources\CommandeAchatResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListCommandeAchats extends ListRecords
{
    protected static string $resource = CommandeAchatResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
