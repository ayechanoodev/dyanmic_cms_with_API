<?php

namespace App\Filament\Resources\FooterResource\Pages;

use App\Filament\Resources\FooterResource;
use App\Models\Footer;
use App\Models\Footerdetail;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class CreateFooter extends CreateRecord
{
    protected static string $resource = FooterResource::class;

    protected function handleRecordCreation(array $data): Model
    {
        try {

            DB::beginTransaction();

            if ($data['type'] === 2) {
                $footer = Footer::create([
                    'title_en' => $data['title_en'],
                    'title_mm' => $data['title_mm'],
                    'desc_en' => $data['desc_en'],
                    'desc_mm' => $data['desc_mm'],
                    'title_mm' => $data['title_mm'],
                    'type' => $data['type'],
                ]);
            } else {
                $results = $data['detail']['f1'];
                $footer = Footer::create([
                    'title' => $data['title'],
                    'title_en' => $results['title_en'],
                    'title_mm' => $results['title_mm'],
                    'desc_en' => $results['desc_en'],
                    'desc_mm' => $results['desc_mm'],
                    'title_mm' => $results['title_mm'],
                    'remark' => $results['remark'] ?? null,
                    'type' => $data['type'],
                ]);
            }


            foreach ($data['detail'] as $detail) {


                if ($detail['action_link_exist'] != false) {

                    $item = [
                        'footer_id' => $footer->id,
                        'image' => $detail['image'],
                        'title_en' => $detail['title_en'],
                        'title_mm' => $detail['title_mm'],
                        'title' => $detail['title'],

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
                        'footer_id' => $footer->id,
                        'image' => $detail['image'],
                        'title_en' => $detail['title_en'],
                        'title_mm' => $detail['title_mm'],

                        'desc_en' => $detail['desc_en'],
                        'desc_mm' => $detail['desc_mm'],

                        'action_link_exist' => false

                    ];
                }

                Footerdetail::create($item);
            }

            \DB::commit();
            return $footer;



        } catch (\Exception $e) {
            \DB::rollback();
        }

    }
}
