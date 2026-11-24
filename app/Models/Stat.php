<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class Stat extends Model
{
    use HasTranslations;

    protected $fillable = [
        'value',
        'suffix',
        'label',
        'description',
        'badge',
        'sub_label',
        'icon',
        'sort_order',
        'is_active',
    ];

    public $translatable = [
        'label',
        'description',
        'badge',
        'sub_label',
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
