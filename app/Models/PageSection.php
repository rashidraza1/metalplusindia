<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class PageSection extends Model
{
    use HasTranslations;

    protected $fillable = [
        'page_id',
        'section_key',
        'title',
        'subtitle',
        'content',
        'data',
        'sort_order',
        'is_active',
    ];

    public $translatable = [
        'title',
        'subtitle',
        'content',
    ];

    protected $casts = [
        'data' => 'array',
        'sort_order' => 'integer',
        'is_active' => 'boolean',
    ];

    public function page()
    {
        return $this->belongsTo(Page::class);
    }

    public function isEnabled(): bool
    {
        if (isset($this->data['is_enabled'])) {
            return (bool) $this->data['is_enabled'];
        }
        if (!is_null($this->is_active)) {
            return (bool) $this->is_active;
        }
        return true;
    }

    public function getSetting(string $key, mixed $default = null): mixed
    {
        return data_get($this->data, $key, $default);
    }
}
