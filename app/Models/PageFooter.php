<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PageFooter extends Model
{
    use HasFactory, SoftDeletes;
    protected  $fillable = ['footer_id', 'page_id'];
}
