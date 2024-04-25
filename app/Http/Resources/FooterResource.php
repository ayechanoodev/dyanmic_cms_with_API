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
            'id' => $this->id,
            'type' => config('helper.footer_type'.$this->type),
            "title"=>[
                'en' => $this->title,
                'mm' => $this->title,
            ],
            "desc"=>[
                'en' => $this->remark,
                'mm' => $this->remark,
            ],

            'details' => FooterDetailResource::collection($this->details)
        ];
    }
}
