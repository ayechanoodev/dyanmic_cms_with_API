<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'application', 'overview', 'specification', 'feature', 'image', 'category_id', 'segmentation'];

    protected $casts = [
        'application' => 'array',
        'segmentation' => 'array'
    ];

    public function category()
    {
        return $this->belongsTo(MainCategory::class);
    }

    public function mainField()
    {
        return $this->belongsToMany(MainField::class, 'id', 'product_id');
    }

    public function productDetail()
    {
        return $this->hasMany(ProductDetail::class, 'id', 'product_id');
    }
}
