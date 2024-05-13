<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GoodToKnow extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'slug', 'image', 'description', 'is_active'];
}
