<?php

namespace App\Filament\Resources\FooterResource\Pages;

use App\Filament\Resources\FooterResource;
use App\Models\Footer;
use App\Models\Footerdetail;
use App\Models\MainCategory;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;

class CreateFooter extends CreateRecord
{
    protected static string $resource = FooterResource::class;

    protected function handleRecordCreation(array $data): Model
    {
        $results = $data['detail']['f1'];
        $footer = Footer::create([
            'title_en' => $results['title_en'],
            'desc_en'  => $results['desc_en'],
            'desc_mm'  => $results['desc_mm'],
            'title_mm' => $results['title_mm'],
            'remark'   => $results['remark'] ?? null,
            'type'     => $data['type'],
        ]);

        foreach ($data['detail'] as $detail) {
            if ($detail['action_link_exist'] === 1) {
                $category = MainCategory::find($detail['link']);
                $slug = $category->slug;
            } else {
                $slug = $detail['link'];
            }

            Footerdetail::create([
                'footer_id' => $footer->id,
                'image'     => $detail['image'],
                'title_en'  => $detail['title_en'],
                'title_mm'  => $detail['title_mm'],

                'desc_en' => $detail['desc_en'],
                'desc_mm' => $detail['desc_mm'],

                'action_link_exist' => 1,
                'action_link_type'  => $detail['action_link_exist'],
                'action_link'       => $slug,

            ]);
        }

        return $footer;
    }
}
