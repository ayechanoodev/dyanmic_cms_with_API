<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Page extends Model
{
    use HasFactory;
    protected $fillable = ['code', 'type_id','main_category_id', 'title_en', 'title_mm', 'desc_en', 'desc_mm', 'description',
        'page_slug', 'card_style', 'card_image_style', 'direct_products'];

    protected $casts = [
        'direct_products' => 'boolean',
    ];
    public  function type()
    {
        return $this->belongsTo(Type::class);
    }

    public  function maincategory()
    {
        return $this->belongsTo(MainCategory::class, 'main_category_id', 'id');
    }

    public  function mainbanner()
    {
        return $this->hasOne(Banner::class);
    }

    public  function banners()
    {
        return $this->hasManyThrough(Bannerdetail::class,Banner::class, 'page_id', 'banner_id', 'id', 'id');
    }

    public  function  footer()
    {
        return $this->hasOneThrough(Footer::class,PageFooter::class, 'page_id', 'id', 'id', 'footer_id');
    }
}
