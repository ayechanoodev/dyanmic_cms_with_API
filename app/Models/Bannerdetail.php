<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Bannerdetail extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = ['title_en', 'title_mm', 'desc_en', 'desc_mm', 'image',
        'action_exist',
        'action_en',
        'action_mm',
        'slug', 'main_category_id', 'banner_id', 'is_external'];

}
