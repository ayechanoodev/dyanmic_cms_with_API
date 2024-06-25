<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MainCategoryresource extends JsonResource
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
            'name'      => $this->name,
            'type_id'   => $this->type_id,
            'nav_title' => [
                'en' => $this->nav_en_title,
                'mm' => $this->nav_mm_title,
            ],
            'cover_title' => [
                'en' => $this->cover_en_title,
                'mm' => $this->cover_mm_title,
            ],

            'cover_sub_title' => [
                'en' => $this->sub_cover_en_title,
                'mm' => $this->sub_cover_mm_title,
            ],
            'cover_desc' => [
                'en' => $this->cover_en_desc,
                'mm' => $this->cover_mm_desc,
            ],

            'cover_img'  => url('storage/'.$this->cover_img),
            'cover_link' => [
                'en' => $this->cover_en_link_name,
                'mm' => $this->cover_mm_link_name,
            ],

            'slug'        => $this->slug,
            'parent_id'   => $this->parent_id,
            'parent_slug' => $this->parent ? $this->parent->slug : null,
            'published'   => $this->published,
            'is_child'    => $this->is_child,
            'list '       => $this->children,
        ];
    }
}
