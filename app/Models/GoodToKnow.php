<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GoodToKnow extends Model
{
    use HasFactory;

    protected $fillable = [
        'cover_title_en', 'cover_title_mm', 'cover_desc_en', 'cover_desc_mm',
        'main_title_en', 'main_title_mm', 'main_desc_en', 'main_desc_mm',
        'slug', 'image', 'is_active',
    ];

    public function resolveRouteBinding($value, $field = null)
    {
        return is_numeric($value)
            ? $this->where('id', $value)->firstOrFail()
            : $this->where('slug', $value)->firstOrFail();
    }
}
