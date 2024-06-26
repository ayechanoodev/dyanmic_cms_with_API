<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Banner extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = ['page_id', 'name', 'home_page_id', 'default_page'];

    protected $casts = [
        'default_page' => 'boolean',
    ];

    public function details()
    {
        return $this->hasMany(Bannerdetail::class);
    }
}
