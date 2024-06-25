<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HomePage extends Model
{
    use HasFactory;

    protected $fillable = [
        'main_title_en',
        'main_title_mm',
        'page_desc_en',
        'page_desc_mm',
        'page_action_status',
        'video_link',
        'video_main_title_en',
        'video_main_title_mm',
        'video_full_desc_en',
        'video_full_desc_mm',
        'video_action_status',
        'good_to_knows',
        'blog_action_status',
        'prj_ref',
        'prj_ref_title_en',
        'prj_ref_title_mm',
        'prj_ref_desc_en',
        'prj_ref_desc_mm',
        'prj_ref_action_status',
        'm_img',
        'm_img_action_status',
        'footer_id',
        'category_list',
        'card_style',
        'card_type',

    ];

    protected function casts(): array
    {
        return [
            'good_to_knows' => 'array',
            'category_list' => 'array',
        ];
    }

    public  function banner()
    {
        return $this->hasOne(Banner::class,'home_page_id', 'id')->latest();
    }

    public function bannerDetails()
    {
        return $this->hasManyThrough(Bannerdetail::class, Banner::class, 'home_page_id', 'banner_id', 'id', 'id')
            ->where('banners.default_page', true)
            ->where('bannerdetails.image','!=', '')
            ->whereNotNull('bannerdetails.image');
    }

    public  function videoLink()
    {
        return $this->hasOne(LinkComplication::class,'model_id','id')
            ->where('grade',config('helper.link_grade.video'))
            ->where('model_type', 'App\Models\HomePage');
    }

    public  function mainSecLink()
    {
        return $this->hasOne(LinkComplication::class,'model_id','id')
            ->where('grade',config('helper.link_grade.main_sec'))
            ->where('model_type', 'App\Models\HomePage');
    }


    public  function imgLink()
    {
        return $this->hasOne(LinkComplication::class,'model_id','id')
            ->where('grade',config('helper.link_grade.img_sec'))
            ->where('model_type', 'App\Models\HomePage');
    }

    public  function footer()
    {
        return Footer::with('details')->where('id',$this->footer_id)->first();
    }






}
