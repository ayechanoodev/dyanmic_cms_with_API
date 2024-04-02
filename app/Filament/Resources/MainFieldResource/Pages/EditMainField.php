<?php

namespace App\Filament\Resources\MainFieldResource\Pages;

use App\Filament\Resources\MainFieldResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditMainField extends EditRecord
{
    protected static string $resource = MainFieldResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
