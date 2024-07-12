<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SiteSetting extends Model
{
    use HasFactory;

    protected $fillable = [


        'us_banner_title_en', 'us_banner_title_mm', 'us_banner_desc_en', 'us_banner_desc_mm', 'us_banner_image', 'us_banner_action', 'us_banner_action_title_en',
        'us_footer_title_en', 'us_footer_title_mm', 'us_footer_desc_en', 'us_footer_desc_mm', 'us_footer_image', 'us_footer_action', 'us_footer_action_title_mm',
        'privacy_policy_en', 'privacy_policy_mm', 'phone', 'facebook', 'youtube', 'email',
        'us_title_en', 'us_desc_en', 'us_title_mm', 'us_desc_mm', 'us_mvv',
        'us_first_contact_title_en', 'us_first_contact_title_mm', 'us_first_contact_note_en',
        'us_first_contact_note_mm', 'us_first_contact_desc_en', 'us_first_contact_desc_mm', 'us_first_contact_image',
        'us_second_contact_title_en', 'us_second_contact_title_mm', 'us_second_contact_note_en',
        'us_second_contact_note_mm', 'us_second_contact_desc_en', 'us_second_contact_desc_mm', 'us_second_contact_image',

        'contact_us_footer_title_en', 'contact_us_footer_title_mm', 'contact_us_footer_desc_en', 'contact_us_footer_desc_mm',
        'contact_us_footer_action_exist','contact_us_footer_image',
        'support_banner_action_exist',
        'support_footer_action_exist' ,
        'us_banner_action_exist' ,
        'us_footer_action_exist',
         'support_quote_action_exist',
         'support_goodToKnow_action_exist',
        'us_footer_title_en','us_footer_title_mm','us_footer_desc_en', 'us_footer_desc_mm', 'us_footer_image','contact_us_sub_title_en',
'contact_us_sub_title_mm',
        'contact_us_sub_title_en',
        'contact_us_sub_title_mm',
        'us_first_contact_sub_title_en',
        'us_first_contact_sub_title_mm',
        'us_second_contact_sub_title_en',
        'us_second_contact_sub_title_mm',
        'contact_us_footer_action',
        'contact_us_footer_action_title_en','contact_us_footer_action_title_mm'
    ];




    protected $casts = [
        'us_mvv' => 'array',
    ];

    public  function bannerLink(){

        return $this->hasOne(LinkComplication::class, 'model_id', 'id')
            ->where('grade', config('helper.link_grade.setting_about_banner'))
            ->where('model_type', 'App\Models\SiteSetting');
    }

    public  function footerLink(){
        return $this->hasOne(LinkComplication::class, 'model_id', 'id')
            ->where('grade', config('helper.link_grade.setting_about_footer'))
            ->where('model_type', 'App\Models\SiteSetting');
    }
}
