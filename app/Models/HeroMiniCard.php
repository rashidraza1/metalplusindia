<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class HeroMiniCard extends Model
{
    use HasTranslations;

    protected $fillable = [
        'icon',
        'title',
        'subtitle',
        'url',
        'sort_order',
        'is_active',
    ];

    public $translatable = [
        'title',
        'subtitle',
    ];

    protected $casts = [
        'sort_order' => 'integer',
        'is_active' => 'boolean',
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderBy('sort_order', 'asc');
    }
}
