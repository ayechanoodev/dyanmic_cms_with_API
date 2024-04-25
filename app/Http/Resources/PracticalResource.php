<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PracticalResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {

        return [
            "id"=> 1,
            'title' => [
                "en"=> $this->en_title,
                "mm"=> $this->mm_title
            ]
            ,
            'desc' => [
                "en"=> $this->en_desc,
                "mm"=> $this->mm_desc,
            ],
            "cover_img"=> url('storage/'.$this->cover_img),
            "created_at"=> $this->created_at,
            "updated_at"=> $this->updated_at
        ];
    }
}
