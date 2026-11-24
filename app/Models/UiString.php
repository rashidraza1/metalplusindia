<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class UiString extends Model
{
    use HasTranslations;

    protected $fillable = [
        'key',
        'value',
        'group',
    ];

    public $translatable = ['value'];

    public static function get(string $key, ?string $default = null, ?string $locale = null): string
    {
        $locale = $locale ?? app()->getLocale();
        $record = static::where('key', $key)->first();
        if (!$record) {
            return $default ?? $key;
        }

        $val = $record->getTranslation('value', $locale, false);
        if (empty($val) && $locale !== config('app.fallback_locale', 'en')) {
            $val = $record->getTranslation('value', config('app.fallback_locale', 'en'), false);
        }

        return !empty($val) ? $val : ($default ?? $key);
    }
}
