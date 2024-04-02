<?php

namespace App\Filament\Resources\PracticalResource\Pages;

use App\Filament\Resources\PracticalResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListPracticals extends ListRecords
{
    protected static string $resource = PracticalResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
