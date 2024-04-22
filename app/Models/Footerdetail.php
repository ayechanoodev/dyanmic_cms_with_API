<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Footerdetail extends Model
{
    use HasFactory, SoftDeletes;
    protected $fillable = ['id', 'footer_id', 'image', 'title', 'desc', 'action_link_exist', 'action_link_type','action_link'];
}
