<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DownloadCategory extends Model
{
    use HasFactory;

    protected $fillable = [
        'slug',
        'title_en',
        'title_mm',
        'desc_en',
        'desc_mm',
        'image',
        'download_file',
        'parent_id',
    ];

    public function resolveRouteBinding($value, $field = null)
    {
        return is_numeric($value)
            ? $this->where('id', $value)->firstOrFail()
            : $this->where('slug', $value)->firstOrFail();
    }

    public function children(): HasMany
    {
        return $this->hasMany(DownloadCategory::class, 'parent_id');
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(DownloadCategory::class, 'parent_id');
    }

    public function brochures(): HasMany
    {
        return $this->hasMany(DownloadBrochure::class, 'download_category_id');
    }
}
