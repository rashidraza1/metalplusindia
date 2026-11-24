<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class MenuItem extends Model
{
    use HasTranslations;

    protected $fillable = [
        'menu_id',
        'parent_id',
        'label',
        'type',
        'url',
        'route_name',
        'target_id',
        'open_new_tab',
        'sort_order',
        'is_active',
    ];

    public $translatable = ['label'];

    protected $casts = [
        'open_new_tab' => 'boolean',
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    public function menu()
    {
        return $this->belongsTo(Menu::class);
    }

    public function parent()
    {
        return $this->belongsTo(MenuItem::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(MenuItem::class, 'parent_id')->orderBy('sort_order', 'asc');
    }

    /**
     * Resolve the target URL for the menu item.
     */
    public function getResolvedUrlAttribute(): string
    {
        $locale = app()->getLocale();
        if ($this->type === 'route' && !empty($this->route_name)) {
            try {
                return route($this->route_name, ['locale' => $locale]);
            } catch (\Exception $e) {
                return url($locale . '/' . ltrim($this->url ?? '', '/'));
            }
        }

        if (!empty($this->url)) {
            if (str_starts_with($this->url, 'http://') || str_starts_with($this->url, 'https://') || str_starts_with($this->url, '#')) {
                return $this->url;
            }
            return url($locale . '/' . ltrim($this->url, '/'));
        }

        return '#';
    }
}
