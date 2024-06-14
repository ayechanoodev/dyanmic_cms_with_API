<?php

namespace App\Filament\Resources\DownloadBrochureResource\Pages;

use App\Filament\Resources\DownloadBrochureResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditDownloadBrochure extends EditRecord
{
    protected static string $resource = DownloadBrochureResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
