<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MainField extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'product_id', 'main_category_id'];

    public function product()
    {
        return $this->hasMany(Product::class, 'id', 'product_id');
    }

    public function porductDetail()
    {
        return $this->hasMany(ProductDetail::class, 'id', 'main_field_id');
    }
}
