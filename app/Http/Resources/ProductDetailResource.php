<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductDetailResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $data = parent::toArray($request);
        // dd($data);
        // main_category_id
 

        if (array_key_exists('specification', $data)) {
            unset($data['specification']);
        }
        if (array_key_exists('feature', $data)) {
            unset($data['feature']);
        }

        $data['image'] = url('storage/'.$data['image']);
        $data['brouchure_pdf'] = url('storage/'.$data['brouchure_pdf']);
        // $data['main_category_id'] = $this->main_category_id ? MainCategoryresource::collection($this->main_category_id) : null;
        $data['main_specifics'] = $this->productDetails->map(function ($item) {
            return [
                'id'         => $item->id,
                'field_name' => $item->field->name,
                'value'      => $item->value,
            ];
        });

        return $data;
    }
}
