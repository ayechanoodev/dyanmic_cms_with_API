<?php

namespace App\Filament\Resources\PracticalResource\Pages;

use App\Filament\Resources\PracticalResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreatePractical extends CreateRecord
{
    protected static string $resource = PracticalResource::class;
    protected function mutateFormDataBeforeCreate(array $data): array
    {
//        $data['user_id'] = auth()->id();
        if($data['link_exist'] == false){
            unset($data['link_exist']);
        }

        return $data;
    }

}
