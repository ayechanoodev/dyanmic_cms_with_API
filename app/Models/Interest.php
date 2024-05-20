<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Interest extends Model
{
    use HasFactory;

    protected $fillable = ['message'];

    public function enquiries()
    {
        return $this->hasMany(Enquiry::class);
    }
}
