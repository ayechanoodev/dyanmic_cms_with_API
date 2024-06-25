<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Footer extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'title', 'title_en', 'title_mm', 'desc_en', 'desc_mm', 'type', 'remark'];

    public function details()
    {
        return $this->hasMany(Footerdetail::class);
    }
}
