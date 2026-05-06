<?php

namespace App\Filament\Resources\MouvementResource\Pages;

use App\Filament\Resources\MouvementResource;
use App\Services\MouvementService;
use Filament\Resources\Pages\CreateRecord;

class CreateMouvement extends CreateRecord
{
    protected static string $resource = MouvementResource::class;

    protected function handleRecordCreation(array $data): \Illuminate\Database\Eloquent\Model
    {
        $data['user_id'] = auth()->id();

        $service = new MouvementService();
        return $service->enregistrer($data);
    }
}