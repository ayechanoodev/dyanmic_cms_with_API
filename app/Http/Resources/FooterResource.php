<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class FooterResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'    => $this->id,
            'type'  => config('helper.footer_type.'.$this->type),
            'title' => [
                'en' => $this->title_en,
                'mm' => $this->title_mm,
            ],
            'desc' => [
                'en' => $this->desc_en,
                'mm' => $this->desc_mm,
            ],


            'details' => FooterDetailResource::collection($this->details),
        ];
    }
}
