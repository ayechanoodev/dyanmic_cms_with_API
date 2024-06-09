<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class GoodToKnowResource extends JsonResource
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
            'cover_desc_en' => [
                'en' => $this->cover_desc_en,
                'mm' => $this->cover_desc_mm ?? $this->cover_title_en,
            ],
            'main_title' => [
                'en' => $this->main_title_en,
                'mm' => $this->main_title_mm ?? $this->cover_title_en,
            ],
            'main_desc' => [
                'en' => $this->main_desc_en,
                'mm' => $this->main_desc_mm ?? $this->cover_title_en,
            ],
            'image'      => $this->image ? url('storage/'.$this->image) : null,
            'is_active'  => $this->is_active,
            'created_at' => $this->created_at,
        ];
    }
}
