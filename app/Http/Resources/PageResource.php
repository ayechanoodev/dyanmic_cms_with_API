<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PageResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $data =  ["id"=> $this->id,
                "type"=> $this->type_id,
                "main_category_id"=> $this->maincategory_id,
                "title"=>[
                    'en' => $this->title_en,
                    'mm' => $this->title_mm,
                ],
                "desc"=>[
                    'en' => $this->desc_en,
                    'mm' => $this->desc_mm,
                ],
                "title_en"=> "100 YEARS OF POWERING AGRICULTURE",
                "desc_en"=> "Since 1919, we’ve helped farmers move food from field to table. Around one million of our agriculture engines power farming around the world.",
                "created_at"=> $this->created_at,
                "updated_at"=> $this->updated_at
        ];
        $maincategory = $this->maincategory;
        $children = $maincategory->children;
        if(count($children) > 0){
          $data['list'] = MainCategoryresource::collection($children);
            $data ['products'] = null;

        }else{
            $data['list'] = null;
            $data ['products'] = ProductResource::collection($this->maincategory->products);
        }

        $data['paracticals'] = PracticalResource::collection($this->maincategory->practicals);


        $data['banners'] = BannerDetailResource::collection($this->banners->filter(fn($item) => !is_null($item->image)));
        $data['footer'] = is_null($this->footer) ? null :  new FooterResource($this->footer);
        $data['main_category'] = new MainCategoryresource($this->mainCategory);
        return $data;
    }
}
