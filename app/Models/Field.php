<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Field extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'main_category_id'];

    public function category()
    {

        return $this->belongsTo(MainCategory::class, 'main_category_id', 'id');
    }
}
