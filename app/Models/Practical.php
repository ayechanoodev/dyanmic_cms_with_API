<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Practical extends Model
{
    use HasFactory;

    protected $fillable = ['en_title', 'mm_title', 'en_desc', 'mm_desc', 'cover_img', 'link_en_name', 'link_mm_name', 'goto','main_category_id'];

    public  function category()
    {
        return $this->belongsTo(MainCategory::class,  'main_category_id', 'id');
    }

}
