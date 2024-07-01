<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Supportpage extends Model
{
    use HasFactory;

    protected $fillable = [
        'banner_title_en',
        'banner_title_mm',
        'banner_desc_en',
'banner_desc_mm',
        'support_title_en',
'support_title_mm',
        'support_desc_en',
'support_desc_mm',
    'goodToKnow_title_en',
'goodToKnow_title_mm',
    'goodToKnow_short_desc_en',
'goodToKnow_short_desc_mm',
    'goodToKnow_desc_en',
'goodToKnow_desc_mm',
'goodToKnow_image',
    'quote_title_en',
'quote_title_mm',
    'quote_short_desc_en',
'quote_short_desc_mm',
    'quote_desc_en',
'quote_desc_mm',
'quote_image',
        'banner_image',

        ];

    public  function bannerLink(){

        return $this->hasOne(LinkComplication::class, 'model_id', 'id')
            ->where('grade', config('helper.link_grade.setting_support_banner'))
            ->where('model_type', 'App\Models\Supportpage');
    }
    public  function quotLink(){
        return $this->hasOne(LinkComplication::class, 'model_id', 'id')
            ->where('grade', config('helper.link_grade.setting_support_quote'))
            ->where('model_type', 'App\Models\Supportpage');
    }
    public  function gtoKLink(){
        return $this->hasOne(LinkComplication::class, 'model_id', 'id')
            ->where('grade', config('helper.link_grade.setting_support_gtoknow'))
            ->where('model_type', 'App\Models\Supportpage');
    }
}
