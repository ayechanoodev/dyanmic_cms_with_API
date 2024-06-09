<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'   => $this->id,
            'name' => [
                'en' => $this->name,
                'mm' => $this->name,
            ],
            'overview' => [
                'en' => $this->overview,
                'mm' => $this->overview,
            ],
            //            "specification" =>[
            //                'en' => $this->specification,
            //                'mm' => $this->specification,
            //            ] ,
            //            "feature"=>[
            //                'en' => $this->feature,
            //                'mm' => $this->feature,
            //            ],
            'cover_title' => [
                'en' => $this->cover_title_en,
                'mm' => $this->cover_title_mm,
            ],
            'cover_desc' => [
                'en' => $this->cover_desc_en,
                'mm' => $this->cover_desc_mm,
            ],
            'cover_img'        => url('storage/'.$this->cover_img),
            'image'            => url('storage/'.$this->image),
            'main_category_id' => $this->main_category_id,
            'created_at'       => $this->created_at,
            'updated_at'       => $this->updated_at,
        ];
    }
}
