<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class GalleryCategory extends Model
{
    use HasTranslations;

    protected $fillable = [
        'slug',
        'name',
        'sort_order',
        'is_active',
    ];

    public $translatable = ['name'];

    protected $casts = [
        'sort_order' => 'integer',
        'is_active' => 'boolean',
    ];

    public function items()
    {
        return $this->hasMany(GalleryItem::class, 'category_id')->orderBy('sort_order', 'asc');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderBy('sort_order', 'asc');
    }
}
