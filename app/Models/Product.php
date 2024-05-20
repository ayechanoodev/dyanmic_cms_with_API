<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'application', 'overview', 'specification', 'feature', 'image',
        'main_category_id', 'segmentation', 'cover_img', 'cover_title_en', 'cover_title_mm', 'cover_desc_en', 'is_popular', 'brouchure_pdf'];

    protected $casts = [
        'application'  => 'array',
        'segmentation' => 'array',
    ];

    public function category()
    {
        return $this->belongsTo(MainCategory::class, 'main_category_id', 'id');
    }

    public function fileds()
    {
        return $this->belongsToMany(MainField::class, 'id', 'product_id');
    }

    public function productDetails()
    {
        return $this->hasMany(ProductDetail::class, 'product_id', 'id')->with('field');
    }

    public function applications()
    {
        return $this->hasMany(Application::class);
    }

    public function getApplicationAttribute()
    {
        return $this->hasMany(Application::class)->pluck('main_category_id');
    }
}
