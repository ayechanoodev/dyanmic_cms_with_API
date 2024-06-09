<?php

namespace App\Filament\Resources\RequiredResource\Pages;

use App\Filament\Resources\RequiredResource;
use Filament\Actions;
use Filament\Resources\Pages\ManageRecords;

class ManageRequireds extends ManageRecords
{
    protected static string $resource = RequiredResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
