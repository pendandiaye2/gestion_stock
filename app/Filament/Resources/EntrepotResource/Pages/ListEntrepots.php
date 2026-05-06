<?php

namespace App\Filament\Resources\EntrepotResource\Pages;

use App\Filament\Resources\EntrepotResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListEntrepots extends ListRecords
{
    protected static string $resource = EntrepotResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
