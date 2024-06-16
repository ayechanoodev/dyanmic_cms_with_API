<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HomePage extends Model
{
    use HasFactory;

    protected  $fillable = ['banner_list', 'main_title_en', 'main_title_mm',
        'page_desc_en', 'page_desc_mm','home_page_link_id','video_link',
        'video_main_title_en',
        'video_main_title_mm',
        'video_full_desc_en',
        'video_full_desc_mm',
        'video_action_status',
        'video_link_id',
        'good_to_knows',
        'blog_action_status',
        'blog_link_id',
        'prj_ref',
        'prj_ref_title_en',
        'prj_ref_title_mm',
        'prj_ref_desc_en',
        'prj_ref_desc_mm',
        'm_img',
        'm_img_action_status',
        'img_link_id',
        'footer_id',
    ];


}
