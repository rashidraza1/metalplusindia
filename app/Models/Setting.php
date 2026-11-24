<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class Setting extends Model
{
    use HasTranslations;

    protected $fillable = [
        'group',
        'key',
        'value',
        'is_public',
    ];

    public $translatable = ['value'];

    protected $casts = [
        'is_public' => 'boolean',
    ];

    public static function get(string $key, $default = null, ?string $locale = null)
    {
        $setting = static::where('key', $key)->first();
        if (!$setting) {
            return $default;
        }

        $locale = $locale ?? app()->getLocale();
        $translation = $setting->getTranslation('value', $locale, false);
        
        if (empty($translation) && $locale !== config('app.fallback_locale', 'en')) {
            $translation = $setting->getTranslation('value', config('app.fallback_locale', 'en'), false);
        }

        return !empty($translation) ? $translation : $default;
    }

    public static function set(string $key, $value, string $group = 'general', ?string $locale = null): self
    {
        $locale = $locale ?? app()->getLocale();
        $setting = static::firstOrNew(['key' => $key]);
        $setting->group = $group;
        $setting->setTranslation('value', $locale, $value);
        $setting->save();
        return $setting;
    }
}
