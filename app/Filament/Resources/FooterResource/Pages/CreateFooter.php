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
        $footer = Footer::create([
            'title'  => $data['title'],
            'remark' => $data['remark'] ?? null,
            'type'   => $data['type'],
        ]);

        foreach ($data['detail'] as $detail) {
            if ($detail['action_link_exist'] === 1) {
                $category = MainCategory::find($detail['link']);
                $slug = $category->slug;
            } else {
                $slug = $detail['link'];
            }

            Footerdetail::create([
                'footer_id'         => $footer->id,
                'image'             => $detail['image'],
                'title'             => $detail['title'],
                'desc'              => $detail['desc'],
                'action_link_exist' => 1,
                'action_link_type'  => $detail['action_link_exist'],
                'action_link'       => $slug,

            ]);
        }

        return $footer;
    }
}
