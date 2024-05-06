<?php

namespace App\Filament\Resources\PageResource\Pages;

use App\Filament\Resources\PageResource;
use App\Models\Banner;
use App\Models\Bannerdetail;
use App\Models\PageFooter;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;

class CreatePage extends CreateRecord
{
    protected static string $resource = PageResource::class;


    protected function handleRecordCreation(array $data): Model
    {



//        protected $fillable = ['code', 'type_id','main_category_id', 'title', 'short_desc', 'description', 'page_slug'];
        $page = static::getModel()::create([
            'code' => 'product',
            'type_id' => $data['type_id'],
            'main_category_id' => $data['main_category_id'],
            'title_en' => $data['title_en'],
            'desc_en' => $data['desc_en'],
            'title_mm' => $data['title_mm'],
            'desc_mm' => $data['desc_mm'],
            'cover_title_en' => $data['cover_title_en'],
            'cover_title_mm' => $data['cover_title_mm'],
            'cover_desc_en' => $data['cover_desc_en'],
            'cover_desc_mm' => $data['cover_desc_mm'],
            'cover_img' => $data['cover_img'],
        ]);

//        create banner
            $main_banner = Banner::create([
                'page_id' => $page->id
            ]);

            foreach($data['banners'] as $banner){
                Bannerdetail::create([
                    'banner_id' => $main_banner->id,
                    'title_en' => $banner['title_en'],
                    'title_mm' => $banner['title_mm'],
                    'desc_en' => $banner['desc_en'],
                    'desc_mm' => $banner['desc_mm'],
                    'image' => $banner['image'],
                ]);
            }

            //page_footer create

        if(array_key_exists('footer_id', $data) && !is_null($data['footer_id'])){

            PageFooter::create([
                'page_id' => $page->id,
                'footer_id' => $data['footer_id']
            ]);

        }


            return $page;

    }
}
