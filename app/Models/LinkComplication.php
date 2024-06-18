<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LinkComplication extends Model
{
    use HasFactory;

    protected $fillable = ['model_id',
        'model_type',
        'type_id',
        'grade',
        'title_en',
        'title_mm',
        'is_internal',
        'main_category_id',
        'value',
        'action_type'
    ];


}
