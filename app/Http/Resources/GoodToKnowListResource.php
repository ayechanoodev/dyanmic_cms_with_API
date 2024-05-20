<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class GoodToKnowListResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'          => $this->id,
            'slug'        => $this->slug,
            'cover_title' => [
                'en' => $this->cover_title_en,
                'mm' => $this->cover_title_mm ?? $this->cover_title_en,
            ],
            'cover_description' => [
                'en' => $this->cover_desc_en,
                'mm' => $this->cover_desc_mm ?? $this->cover_desc_mm,
            ],
            'image' => $this->image ? url('storage/'.$this->image) : null,
        ];
    }
}
