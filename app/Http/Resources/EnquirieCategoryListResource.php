<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class EnquirieCategoryListResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        // return parent::toArray($request)
        return [
            'id'    => $this->id,
            'title'     => [
                'en' => $this->nav_en_title,
                'mm' => $this->nav_mm_title,
            ],
        ];
    }
}
