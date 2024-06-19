<?php

namespace App\Filament\Resources\FooterResource\Pages;

use App\Filament\Resources\FooterResource;
use App\Models\Footerdetail;
use App\Models\MainCategory;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Database\Eloquent\Model;

class EditFooter extends EditRecord
{
    protected static string $resource = FooterResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }

    protected function mutateFormDataBeforeFill(array $data): array
    {

        $model = $this->record;

        $data['detail'] = [];

        foreach ($model->details as $index => $item) {
            $i = $index + 1;
            $menu = [];
            $data['detail']["f{$i}"] = null;

            if ($item->action_link_type == 2) {
                $slug = MainCategory::where('slug', 'like', "%{$item->action_link}%")->first()->id;
            } else {
                $slug = $item->action_link;
            }

            $menu = [
                'image'             => $item->image,
                'title'             => $item->title,
                'title_en'             => $item->title_en,
                'title_mm'             => $item->title_mm,
                'desc_en'              => $item->desc_en,
                'desc_mm'              => $item->desc_mm,
                'action_link_exist' => $item->action_link_type == 1 ? true : false,
                'link'              => $slug,
            ];
            $data['detail']["f{$i}"] = $menu;
        }

        return $data;
    }

    protected function handleRecordUpdate(Model $record, array $data): Model
    {



        if ($data['type'] == 2) {
            $record->title_en = $data['title_en'];
            $record->title_mm = $data['title_mm'];
            $record->desc_en = $data['desc_en'];
            $record->desc_mm = $data['desc_mm'];

        }
        $record->type = $data['type'];
        $record->title = $data['title'];
        $record->save();



        $record->details()->delete();


        foreach ($data['detail'] as $detail) {
            if (is_null($detail['title_en'])) {
                continue;
            }



            if($data['type'] == 1){

                if (array_key_exists('action_link_exist', $detail) && ! is_null($detail['action_link_exist'])) {

                    if ($detail['action_link_exist'] == 1) {
                        $category = MainCategory::find($detail['link']);
                        $slug = $category->slug ?? '';
                    } else {

                        $slug = $detail['link'];
                    }
                    $link_type = $detail['action_link_exist'];
                }

            }else {
                $category = MainCategory::find($detail['link']);
                $slug = $category->slug ?? '';
                $link_type = 2;
            }

            Footerdetail::create([
                'footer_id'         => $record->id,
                'image'             => $detail['image'],
                'title_en'          => $detail['title_en'],
                'title_mm'          => $detail['title_mm'],
                'desc_en'           => $detail['desc_en'],
                'desc_mm'           => $detail['desc_mm'],
                'action_link_exist' => 1,
                'action_link_type'  => $link_type,
                'action_link'       => $slug,

            ]);
        }

        return $record;
    }
}
