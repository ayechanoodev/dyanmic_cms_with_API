<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ContactResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        // return parent::toArray($request);
        return [
            'id' => $this->id,
            'title' => [
                'en' => $this->title_en,
                'mm' => $this->title_mm ?? $this->title_en,
            ],
            'address' => [
                'en' => $this->address_en,
                'mm' => $this->address_mm ?? $this->address_en,
            ],
            'phone' => [
                'en' => $this->phone,
                'mm' => $this->phone,
            ],
            'email' => 'caitlyn22@example.net',
            'opening_time' => $this->opening_time,
            'link' => $this->link,
            'image' => $this->image ? url('storage/'.$this->image) : null,
            'created_at' => $this->created_at,
        ];
    }
}
