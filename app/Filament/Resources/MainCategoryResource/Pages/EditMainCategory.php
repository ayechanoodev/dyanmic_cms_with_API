<?php

namespace App\Filament\Resources\MainCategoryResource\Pages;

use App\Filament\Resources\MainCategoryResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Database\Eloquent\Model;

class EditMainCategory extends EditRecord
{
    protected static string $resource = MainCategoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }

    protected function mutateFormDataBeforeFill(array $data): array
    {
        if ($data['parent_id']) {
            $data['is_child'] = true;
        }

        return $data;
    }
    protected function handleRecordUpdate(Model $record, array $data): Model
    {
        if($data['is_child'] == false){
            $data['parent_id'] = null;
        }
        $record->update($data);
        return $record;
    }
}
