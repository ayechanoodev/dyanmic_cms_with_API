<?php

namespace App\Filament\Resources\DownloadCategoryResource\Pages;

use App\Filament\Resources\DownloadCategoryResource;
use App\Models\DownloadCategory;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Arr;

class CreateDownloadCategory extends CreateRecord
{
    protected static string $resource = DownloadCategoryResource::class;

    // protected function handleRecordCreation(array $data): Model
    // {
    //     $category = Arr::except($data, ['brochures']);
    //     $brochuresData = Arr::pull($data, 'brochures', []);
    //     $category = static::getModel()::create($category);
    //     // dd($category->toArray());
    //     $data = $this->handleBrochures($category, $brochuresData);
    //     dd($data);
    //     return $category;
       
    // }

    // protected function handleBrochures(DownloadCategory $category, array $brochures): void
    // {
    //     $category->brochures()->sync($brochures);
    // }
}
