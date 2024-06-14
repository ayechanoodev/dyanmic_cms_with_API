<?php

namespace App\Filament\Resources\DownloadBrochureResource\Pages;

use App\Filament\Resources\DownloadBrochureResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListDownloadBrochures extends ListRecords
{
    protected static string $resource = DownloadBrochureResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
