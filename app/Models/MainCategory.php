<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MainCategory extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'type_id',
        'nav_en_title', 'cover_en_title', 'cover_en_desc', 'cover_img', 'cover_en_link_name', 'sub_cover_en_title',
        'nav_mm_title', 'cover_mm_title', 'cover_mm_desc', 'cover_mm_link_name', 'slug',
        'parent_id', 'published', 'sub_cover_mm_title'
    ];

    protected $casts = [
        'is_child' => 'boolean',
    ];

    public function parent()
    {
        return $this->hasOne(MainCategory::class, 'id', 'parent_id');
    }

    public function type()
    {
        return $this->belongsTo(Type::class, 'type_id', 'id');
    }

    public function setisChildAttribute()
    {
        if (is_null($this->parent_id)) {
            return false;
        } else {
            return true;
        }
    }

    public function children()
    {
        return $this->hasMany(MainCategory::class, 'parent_id', 'id');
    }

    public function products()
    {
        return $this->hasMany(Product::class);
    }

    public function popularProducts()
    {
        return $this->hasMany(Product::class)->where('is_popular', true);
    }

    public function practicals()
    {
        return $this->hasMany(Practical::class);
    }

    public function enquiries()
    {
        return $this->hasMany(Enquiry::class, 'main_categorie_id');
    }

    public function page()
    {
        return $this->hasOne(Page::class)->latest();
    }


}
