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
}
