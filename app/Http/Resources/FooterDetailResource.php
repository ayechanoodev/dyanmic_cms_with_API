<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class FooterDetailResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'        => $this->id,
            'footer_id' => $this->footer_id,
            'image'     => url('storage/'.$this->image),
            'title'     => [
                'en' => $this->title_en,
                'mm' => $this->title_mm,
            ],
            'desc' => [
                'en' => $this->desc_en,
                'mm' => $this->desc_mm,
            ],
            'action_status' => $this->action_link_exist === 0 ? false : true,
            'action'        => [
                'title' => [
                    'en' => $this->action_en,
                    'mm' => $this->action_mm,
                ],
                'is_external' => $this->action_link_type === 1 ? true : false,
                'link'        => $this->action_link,
            ],

            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
