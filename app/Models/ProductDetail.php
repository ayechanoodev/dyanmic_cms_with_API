<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductDetail extends Model
{
    use HasFactory;

    protected $fillable = ['product_id', 'main_field_id', 'value'];

    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id');
    }

    public function mainField()
    {
        return $this->belongsTo(MainField::class, 'main_field_id');
    }
}
