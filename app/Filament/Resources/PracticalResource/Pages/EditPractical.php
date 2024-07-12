<?php

namespace App\Filament\Resources\PracticalResource\Pages;

use App\Filament\Resources\PracticalResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditPractical extends EditRecord
{
    protected static string $resource = PracticalResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }

    protected function mutateFormDataBeforeFill(array $data): array
    {
//        if ($data['goto']) {
//            $data['link_exist'] = true;
//        }

        //        unset($data['is_admin']);

        return $data;
    }
}
