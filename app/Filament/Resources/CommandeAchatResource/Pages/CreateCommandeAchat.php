<?php

namespace App\Filament\Resources\CommandeAchatResource\Pages;

use App\Filament\Resources\CommandeAchatResource;
use Filament\Resources\Pages\CreateRecord;

class CreateCommandeAchat extends CreateRecord
{
    protected static string $resource = CommandeAchatResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['created_by'] = auth()->id();
        return $data;
    }
}