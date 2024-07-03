<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DownloadCategoryResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $data =  parent::toArray($request);
        if(array_key_exists('image', $data) && !is_null($data['image'])){
            $data['image'] = url('storage/'.$data['image']);
        }
        return $data;
    }
}
