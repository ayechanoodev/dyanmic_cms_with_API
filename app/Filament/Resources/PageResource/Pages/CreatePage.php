<?php

namespace App\Filament\Resources\PageResource\Pages;

use App\Filament\Resources\PageResource;
use App\Models\Banner;
use App\Models\Bannerdetail;
use App\Models\PageFooter;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;

class CreatePage extends CreateRecord
{
    protected static string $resource = PageResource::class;

    protected function handleRecordCreation(array $data): Model
    {
        if(!array_key_exists('card_style',$data) || is_null($data['card_style'])){
            $data['card_style'] = 1;
        }

        if(!array_key_exists('card_image_style',$data) || is_null($data['card_image_style'])){
            $data['card_image_style'] = 1;
        }
        //        protected $fillable = ['code', 'type_id','main_category_id', 'title', 'short_desc', 'description', 'page_slug'];
        $page = static::getModel()::create([
            'code'             => 'product',
            'type_id'          => $data['type_id'],
            'main_category_id' => $data['main_category_id'],
            'title_en'         => $data['title_en'] ?? '',
            'desc_en'          => $data['desc_en'] ?? '',
            'title_mm'         => $data['title_mm'] ?? '',
            'desc_mm'          => $data['desc_mm'] ?? '',
            'card_style'       => $data['card_style'],
            'card_image_style' => $data['card_image_style'],
            'direct_products'  => $data['direct_products'] ?? 0,
        ]);

        //        create banner
        $main_banner = Banner::create([
            'page_id' => $page->id,
        ]);

        foreach ($data['banners'] as $banner) {
            Bannerdetail::create([
                'banner_id'    => $main_banner->id,
                'title_en'     => $banner['title_en'],
                'title_mm'     => $banner['title_mm'],
                'desc_en'      => $banner['desc_en'],
                'desc_mm'      => $banner['desc_mm'],
                'action_exist' => $banner['action_exist'],
                'is_external'  => (array_key_exists('is_external', $banner) && $banner['is_external'] === true) ? 1 : 0,
                'slug'         => (array_key_exists('slug', $banner)) ? $banner['slug'] : null,
                'action_en'    => (array_key_exists('action_en', $banner)) ? $banner['action_en'] : null,
                'action_mm'    => (array_key_exists('action_mm', $banner)) ? $banner['action_mm'] : null,
            ]);
        }

        //page_footer create

        if (array_key_exists('footer_id', $data) && ! is_null($data['footer_id'])) {
            PageFooter::create([
                'page_id'   => $page->id,
                'footer_id' => $data['footer_id'],
            ]);
        }

        return $page;
    }
}
