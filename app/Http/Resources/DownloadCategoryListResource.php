<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DownloadCategoryListResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return parent::toArray($request);

        return [
            'id'    => $this->id,
            'slug'  => $this->slugs,
            'title' => [
                'title_en' => $this->title_en,
                'title_mm' => $this->title_mm,
            ],
            'desc' => [
                'desc_en' => $this->desc_en,
                'desc_mm' => $this->desc_mm,
            ],
            'image' => $this->image ? url('storage/'.$this->image) : null,
            // "download_file" =>  $this->download_file ? url('storage/download_category/'.$this->image) : null,
            'parent_id' => $this->parent_id ? DownloadCategoryListResource::collection($this->parent_id) : null,
        ];
    }
}
