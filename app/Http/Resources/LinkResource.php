<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class LinkResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'title' => [
                'en' => $this->title_en ?? null,
                'mm' => $this->title_mm ?? null,
            ],
            'is_external' =>( $this->is_internal == 0 || is_null($this->is_internal)) ? false : true,
            'link' => $this->value ?? null,
        ];
    }
}
