<?php

namespace App\Filament\Resources\GoodToKnowResource\Pages;

use App\Filament\Resources\GoodToKnowResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListGoodToKnows extends ListRecords
{
    protected static string $resource = GoodToKnowResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
