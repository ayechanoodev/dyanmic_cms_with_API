<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Bannerdetail extends Model
{
    use HasFactory, SoftDeletes;
    protected  $fillable = ['title', 'desc', 'image', 'action_exist', 'slug', 'main_category_id', 'banner_id'];
}
