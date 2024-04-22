<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Page extends Model
{
    use HasFactory;
    protected $fillable = ['code', 'type_id','main_category_id', 'title', 'short_desc', 'description', 'page_slug'];
}
