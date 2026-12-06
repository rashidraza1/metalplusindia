<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class HeroSlide extends Model
{
    use HasTranslations;

    protected $fillable = [
        'title',
        'badge_text',
        'description',
        'button1_label',
        'button1_url',
        'button2_label',
        'button2_url',
        'media_type',
        'video_file',
        'video_poster',
        'image',
        'overlay_opacity',
        'sort_order',
        'is_active',
    ];

    public $translatable = [
        'title',
        'badge_text',
        'description',
        'button1_label',
        'button2_label',
    ];

    protected $casts = [
        'overlay_opacity' => 'integer',
        'sort_order' => 'integer',
        'is_active' => 'boolean',
    ];

    protected static function booted(): void
    {
        static::saved(fn () => cache()->forget('page_content_home'));
        static::deleted(fn () => cache()->forget('page_content_home'));
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderBy('sort_order', 'asc');
    }

    public function getVideoFileUrlAttribute(): string
    {
        return media_url($this->video_file, 'video/RR-PLAST-FRONT-PAGE-SLIDE-DESKTOP.mp4');
    }

    public function getVideoPosterUrlAttribute(): string
    {
        return media_url($this->video_poster, 'images/fire-hydrant.png');
    }

    public function getImageUrlAttribute(): string
    {
        return media_url($this->image, 'images/fire-hydrant.png');
    }
}
