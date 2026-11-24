<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class Page extends Model
{
    use HasTranslations;

    protected $fillable = [
        'slug',
        'template',
        'title',
        'content',
        'meta_title',
        'meta_description',
        'og_image',
        'is_active',
    ];

    public $translatable = [
        'title',
        'content',
        'meta_title',
        'meta_description',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function sections()
    {
        return $this->hasMany(PageSection::class)->orderBy('sort_order', 'asc');
    }

    public function getOgImageUrlAttribute(): string
    {
        return media_url($this->og_image, 'images/fire-hydrant.png');
    }
}
