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

    public function section(string $key): ?PageSection
    {
        return $this->relationLoaded('sections')
            ? $this->sections->firstWhere('section_key', $key)
            : $this->sections()->where('section_key', $key)->first();
    }

    public function isSectionEnabled(string $key, bool $default = true): bool
    {
        $sec = $this->section($key);
        return $sec ? $sec->isEnabled() : $default;
    }

    public function getSectionSetting(string $sectionKey, string $dataKey, mixed $default = null): mixed
    {
        $sec = $this->section($sectionKey);
        return $sec ? $sec->getSetting($dataKey, $default) : $default;
    }

    public static function getPageWithSections(string $slug): self
    {
        return static::with('sections')->where('slug', $slug)->first()
            ?? new static(['slug' => $slug, 'title' => ucfirst($slug), 'is_active' => true]);
    }

    public function getOgImageUrlAttribute(): string
    {
        return media_url($this->og_image, 'images/fire-hydrant.png');
    }
}
