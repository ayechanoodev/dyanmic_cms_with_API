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

            //            if ($item->action_link_type == 2) {
            //                $slug = MainCategory::where('slug', 'like', "%{$item->action_link}%")->first()->id;
            //            } else {
            //                $slug = $item->action_link;
            //            }

            $menu = [
                'image'             => $item->image,
                'title'             => $item->title,
                'title_en'          => $item->title_en,
                'title_mm'          => $item->title_mm,
                'desc_en'           => $item->desc_en,
                'desc_mm'           => $item->desc_mm,
                'action_link_exist' => $item->action_link_exist,

                'action' => [
                    'is_external' => $item->action_link_type == 1 ? true : false,
                    'title_en'    => $item->action_en,
                    'title_mm'    => $item->action_mm,
                    'link'        => $item->action_link,
                ],
            ];
            $data['detail']["f{$i}"] = $menu;
        }

        return $data;
    }

    protected function handleRecordUpdate(Model $record, array $data): Model
    {

        if ($data['type'] == 2) {
            $record->title_en = $data['title_en'];
            $record->title = $data['title'];
            $record->title_mm = $data['title_mm'];
            $record->desc_en = $data['desc_en'];
            $record->desc_mm = $data['desc_mm'];
        }
        $record->type = $data['type'];
        $record->title = $data['title'];
        $record->save();

        $record->details()->delete();



        foreach ($data['detail'] as $detail) {

//
//            if (is_null($detail['image']) && $detail['action_link_exist'] == false) {
//                continue;
//            }


            if ($detail['action_link_exist'] == true) {

                $item = [
                    'footer_id' => $record->id,
                    'image' => $detail['image'],
                    'title_en' => $detail['title_en'],
                    'title_mm' => $detail['title_mm'],

                    'desc_en' => $detail['desc_en'],
                    'desc_mm' => $detail['desc_mm'],

                    'action_link_exist' => $detail['action_link_exist'],
                    'action_link_type' => $detail['action']['is_external'] == true ? 1 : 0,  //1 for external, 0 for internal
                    'action_link' => $detail['action']['link'],
                    'action_en' => $detail['action']['title_en'],
                    'action_mm' => $detail['action']['title_mm'],

                ];
            } else {

                $item = [
                    'footer_id' => $record->id,
                    'image' => $detail['image'],
                    'title_en' => $detail['title_en'],
                    'title_mm' => $detail['title_mm'],

                    'desc_en' => $detail['desc_en'],
                    'desc_mm' => $detail['desc_mm'],

                    'action_link_exist' => false

                ];


            }




             $updateDate =  Footerdetail::create($item);

          return $updateDate;


        }

        return $record;
    }
}
