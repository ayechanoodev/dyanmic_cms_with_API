<?php

namespace App\Filament\Resources\PageResource\Pages;

use App\Filament\Resources\PageResource;
use App\Models\Bannerdetail;
use App\Models\PageFooter;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Database\Eloquent\Model;

class EditPage extends EditRecord
{
    protected static string $resource = PageResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }

    protected function mutateFormDataBeforeFill(array $data): array
    {
        $model = $this->record;



        $data['banners'] = [];

        foreach ($model->banners as $k => $banner) {
            $item = [
                'title_en'     => $banner->title_en,
                'title_mm'     => $banner->title_mm,
                'desc_en'      => $banner->desc_en,
                'desc_mm'      => $banner->desc_mm,
                'image'        => $banner->image,
                'action_exist' => $banner->action_exist ?? null,
                'is_external'  => $banner->is_external === 1 ? true : false,
                'action_en'    => $banner->action_en ?? null,
                'action_mm'    => $banner->action_mm ?? null,
                'slug'         => $banner->slug ?? null,
            ];

            $data['banners'][$k + 1] = $item;
        }



        if ($model->footer) {
            $data['footer_id'] = $model->footer->id;
        }



        return $data;
    }

    protected function handleRecordUpdate(Model $record, array $data): Model
    {


        if(!array_key_exists('card_style',$data) || is_null($data['card_style'])){
            $data['card_style'] = 1;
        }

        if(!array_key_exists('card_image_style',$data) || is_null($data['card_image_style'])){
            $data['card_image_style'] = 1;
        }

        //create Product
        $page = [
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
        ];

        $record->update($page);
        $record->refresh();



        $main_banner = $record->mainbanner;

        $record->banners()->delete();

        foreach ($data['banners'] as $banner) {
            if(is_null($banner['image'])){
                continue;
            }

            $detail = Bannerdetail::create([
                'banner_id'    => $main_banner->id,
                'title_en'     => $banner['title_en'],
                'title_mm'     => $banner['title_mm'],
                'desc_en'      => $banner['desc_en'],
                'desc_mm'      => $banner['desc_mm'],
                'image'        => $banner['image'],
                'action_exist' => $banner['action_exist'] === true ? 1 : 0,
                'is_external'  => (array_key_exists('is_external', $banner) && $banner['is_external'] === true) ? 1 : 0,
                'slug'         => (array_key_exists('slug', $banner)) ? $banner['slug'] : null,
                'action_en'    => (array_key_exists('action_en', $banner)) ? $banner['action_en'] : null,
                'action_mm'    => (array_key_exists('action_mm', $banner)) ? $banner['action_mm'] : null,
            ]);
        }


        if (array_key_exists('footer_id', $data) && ! is_null($data['footer_id'])) {



            if($record->footer){
                $record->footer()->update([
                    'footer_id' => $data['footer_id'],
                ]);
            }else{

                PageFooter::create([
                    'page_id'   => $record->id,
                    'footer_id' => $data['footer_id'],
                ]);
            }

        }





        return $record;
    }
}
