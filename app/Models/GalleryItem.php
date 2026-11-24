<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class GalleryItem extends Model
{
    use HasTranslations;

    protected $fillable = [
        'category_id',
        'type',
        'title',
        'caption',
        'file_path',
        'sort_order',
        'is_active',
    ];

    public $translatable = ['title', 'caption'];

    protected $casts = [
        'sort_order' => 'integer',
        'is_active' => 'boolean',
    ];

    public function category()
    {
        return $this->belongsTo(GalleryCategory::class, 'category_id');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderBy('sort_order', 'asc');
    }

    public function getImageAttribute(): ?string
    {
        return $this->file_path;
    }

    public function setImageAttribute($value): void
    {
        $this->attributes['file_path'] = $value;
    }

    public function getImageUrlAttribute(): string
    {
        return media_url($this->file_path, 'images/fire-hydrant.png');
    }
}
