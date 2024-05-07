<?php

namespace App\Http\Resources;

use App\Models\MainField;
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
        $data =  parent::toArray($request);
        if(array_key_exists('specification',$data)){
            unset($data['specification']);
        }
        if(array_key_exists('feature', $data)){
            unset($data['feature']);
        }

        $data['image'] = url('storage/'.$data['image']);
        $data['brouchure_pdf'] = url('storage/'.$data['brouchure_pdf']);
        $data['main_specifics'] = $this->productDetails->map(function($item){

            return [
                'id' => $item->id,
                'field_name' => $item->field->name,
                'value' => $item->value
            ];
        });
        return $data;
    }
}
