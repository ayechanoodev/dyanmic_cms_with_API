<?php

namespace App\Filament\Resources\ProductResource\Pages;

use App\Filament\Resources\ProductResource;
use App\Models\Application;
use App\Models\ProductDetail;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Database\Eloquent\Model;

class EditProduct extends EditRecord
{
    protected static string $resource = ProductResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }

    protected function mutateFormDataBeforeFill(array $data): array
    {
        $model = $this->record;
        $data['application'] = $model->application;

        $data['field'] = $model->productDetails->pluck('value', 'field_id');
        $data['brouchure_pdf_old'] = url('storage/'.$model->brouchure_pdf);

        $data['features'] = $this->record->feature;

        return $data;
    }

    protected function handleRecordUpdate(Model $record, array $data): Model
    {
        //create Product
        $product = [
            'name'     => $data['name'],
            'overview' => $data['overview'],
            //            'specification' => $data['specification'],
            //            'feature' => $data['features'],
            'image'            => $data['image'],
            'brouchure_pdf'    => $data['brouchure_pdf'],
            'main_category_id' => $data['main_category_id'],
            'cover_title_en'   => $data['cover_title_en'],
            'cover_title_mm'   => $data['cover_title_mm'],
            'cover_desc_en'    => $data['cover_desc_en'],
            'cover_desc_mm'    => $data['cover_desc_mm'],
            'cover_img'        => $data['cover_img'],
        ];

        $record->update($product);
        $record->refresh();

        //       application editing

        $record->applications()->delete();

        foreach ($data['application'] as $app) {
            Application::create([
                'product_id'       => $record->id,
                'main_category_id' => $app,
            ]);
        }

        //        editing product and spec
        $record->productDetails()->delete();

        foreach ($data['field'] as $field_id => $value) {
            ProductDetail::create([
                'product_id' => $record->id,
                'field_id'   => $field_id,
                'value'      => $value,
            ]);
        }

        return $record;
    }
}
