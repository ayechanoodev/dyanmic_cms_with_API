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
        $arr = [
            'id'    => $this->id,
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
            'email'        => $this->email,
            'opening_time' => $this->opening_time,
            'link'         => $this->link,
            'image'        => $this->image ? url('storage/'.$this->image) : null,
            'created_at'   => $this->created_at,
            'footer'       => null,
        ];

        if ($this->footer_id) {
            if (count($this->footer->details) > 0) {
                $arr['footer'] = new FooterResource($this->footer);
            }
        }

        return $arr;
    }
}
