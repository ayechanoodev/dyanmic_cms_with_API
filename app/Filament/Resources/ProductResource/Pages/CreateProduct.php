<?php

namespace App\Filament\Resources\ProductResource\Pages;

use App\Filament\Resources\ProductResource;
use App\Models\Application;
use App\Models\ProductDetail;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;

class CreateProduct extends CreateRecord
{
    protected static string $resource = ProductResource::class;

    protected function handleRecordCreation(array $data): Model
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
        ];
        $product = static::getModel()::create($product);

        //       application creating

        foreach ($data['application'] as $app) {
            Application::create([
                'product_id'       => $product->id,
                'main_category_id' => $app,
            ]);
        }

        //        create product and spec
        foreach ($data['field'] as $field_id => $value) {
            ProductDetail::create([
                'product_id' => $product->id,
                'field_id'   => $field_id,
                'value'      => $value,
            ]);
        }

        return $product;
    }
}
