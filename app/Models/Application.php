<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Application extends Model
{
    use HasFactory;

    protected $fillable = ['product_id', 'main_category_id'];

    public function maincategory()
    {
        return $this->belongsTo(MainCategory::class, 'main_category_id', 'id');
    }

}
