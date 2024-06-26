<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BannerDetailResource extends JsonResource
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
                'mm' => $this->title_mm,
            ],
            'desc' => [
                'en' => $this->desc_en,
                'mm' => $this->desc_mm,
            ],
            'image'        => url('storage/'.$this->image),
            'action_exist' => $this->action_exist === 1 ? true : false,
            'action'       => [
                'title' => [
                    'en' => $this->action_en,
                    'mm' => $this->action_mm,
                ],
                'is_external' => $this->is_external === 1 ? true : false,
                'link'        => $this->slug,
            ],
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];

        return $arr;
    }
}
