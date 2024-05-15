<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{
    use HasFactory;

    protected $fillable = ['title_en', 'title_mm', 'address_en', 'address_mm', 'phone', 'email', 'opening_time', 'link', 'image', 'footer_id'];

    public function footer()
    {
        return $this->hasOne(Footer::class, 'id', 'footer_id');
    }
}
