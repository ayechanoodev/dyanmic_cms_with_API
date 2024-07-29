<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\App;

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

        return $this->belongsToMany(Product::class, 'applications', 'main_category_id', 'product_id')
                ->where('is_popular', 1);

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

    public function pages()
    {
        return $this->hasMany(Page::class)->latest();
    }

    public static function withGenerationLevels($type= null)
    {
        if(is_null($type)){
            $categories = self::with('children')->whereNull('parent_id')->get();
        }else{
            $categories = self::with('children')->whereNull('parent_id')->where('type_id', $type)->get();
        }

        return self::assignGenerationLevels($categories);
    }

    private static function assignGenerationLevels(Collection $categories, $generation = 0)
    {
        foreach ($categories as $category) {
            $category->generation_level = $generation;
            if ($category->children) {
                self::assignGenerationLevels($category->children, $generation + 1);
            }
        }

        return $categories;
    }

    public static function getChildrenWithGenerationLevel($level, $type = null)
    {
        $categories = self::withGenerationLevels($type);
        return self::filterByGenerationLevel($categories, $level);
    }

    private static function filterByGenerationLevel(Collection $categories, $level)
    {
        $filteredCategories = collect();

        foreach ($categories as $category) {
            if ($category->generation_level == $level) {
                $filteredCategories->push($category);
            }

            if ($category->children) {
                $childFilteredCategories = self::filterByGenerationLevel($category->children, $level);
                $filteredCategories = $filteredCategories->merge($childFilteredCategories);
            }
        }

        return $filteredCategories;
    }

    public function getAllParents()
    {
        $parents = collect();
        $parent = $this->parent;

        while ($parent) {
            $parents->push($parent);
            $parent = $parent->parent;
        }

        return $parents;
    }

//    private static function filterByGenerationLevel(Collection $categories, $level)
//    {
//        $filteredCategories = collect();
//
//        foreach ($categories as $category) {
//            if ($category->generation_level == $level) {
//                $filteredCategories->push($category);
//            }
//
//            if ($category->children) {
//                $childFilteredCategories = self::filterByGenerationLevel($category->children, $level);
//                $filteredCategories = $filteredCategories->merge($childFilteredCategories);
//            }
//        }
//
//        return $filteredCategories;
//    }


}
