<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Translatable\HasTranslations;

class Service extends Model
{
    use HasTranslations, SoftDeletes;

    protected $fillable = [
        'category_id',
        'slug',
        'title',
        'short_name',
        'subtitle',
        'card_description',
        'overview',
        'image',
        'card_image',
        'image_caption',
        'external_url',
        'rfq_name',
        'icon',
        'badge_color',
        'is_featured',
        'show_on_home',
        'sort_order',
        'is_active',
        'meta_title',
        'meta_description',
        'og_image',
    ];

    public $translatable = [
        'title',
        'short_name',
        'subtitle',
        'card_description',
        'overview',
        'image_caption',
        'rfq_name',
        'meta_title',
        'meta_description',
    ];

    protected $casts = [
        'overview' => 'array',
        'is_featured' => 'boolean',
        'show_on_home' => 'boolean',
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    public function category()
    {
        return $this->belongsTo(ServiceCategory::class, 'category_id');
    }

    public function highlights()
    {
        return $this->hasMany(ServiceHighlight::class)->orderBy('sort_order', 'asc');
    }

    public function components()
    {
        return $this->hasMany(ServiceComponent::class)->orderBy('sort_order', 'asc');
    }

    public function specs()
    {
        return $this->hasMany(ServiceSpec::class)->orderBy('sort_order', 'asc');
    }

    public function standards()
    {
        return $this->hasMany(ServiceStandard::class)->orderBy('sort_order', 'asc');
    }

    public function applications()
    {
        return $this->hasMany(ServiceApplication::class)->orderBy('sort_order', 'asc');
    }

    public function inquiries()
    {
        return $this->hasMany(ContactMessage::class, 'service_id');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderBy('sort_order', 'asc');
    }

    public function scopeHome($query)
    {
        return $query->where('is_active', true)->where('show_on_home', true)->orderBy('sort_order', 'asc');
    }

    public function getUrlAttribute(): string
    {
        $locale = app()->getLocale();
        $catSlug = $this->category ? $this->category->slug : 'all';
        return route('services.show', ['locale' => $locale, 'category' => $catSlug, 'service' => $this->slug]);
    }

    public function getImageUrlAttribute(): string
    {
        return media_url($this->image, 'images/fire-hydrant.png');
    }

    public function getCardImageUrlAttribute(): string
    {
        return media_url($this->card_image ?: $this->image, 'images/fire-hydrant.png');
    }

    public function getOgImageUrlAttribute(): string
    {
        return media_url($this->og_image ?: $this->image, 'images/fire-hydrant.png');
    }
}
