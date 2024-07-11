<?php

namespace app\filament\resources\userresource\pages;

use app\filament\resources\userresource;
use filament\actions;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use filament\resources\pages\listrecords;

class listusers extends listrecords
{
    protected static string $resource = userresource::class;

    protected function getheaderactions(): array
    {
        return [
            CreateAction::make(),

        ];
    }
}
