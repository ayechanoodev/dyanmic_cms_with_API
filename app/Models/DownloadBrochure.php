<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DownloadBrochure extends Model
{
    use HasFactory;

    protected $fillable = [
        'title_en',
        'title_mm',
        'image',
        'download_file',
        'download_category_id',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(DownloadCategory::class, 'download_category_id')->where('parent_id', '!=', null);
    }
}
