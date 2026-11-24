<?php

use App\Models\Language;
use App\Models\Setting;
use App\Models\UiString;

if (!function_exists('setting')) {
    function setting(string $key, $default = null)
    {
        return Setting::get($key, $default);
    }
}

if (!function_exists('ui_trans')) {
    function ui_trans(string $key, ?string $default = null): string
    {
        return UiString::get($key, $default);
    }
}

if (!function_exists('current_locale')) {
    function current_locale(): string
    {
        return app()->getLocale();
    }
}

if (!function_exists('is_rtl')) {
    function is_rtl(?string $locale = null): bool
    {
        $locale = $locale ?? app()->getLocale();
        return in_array($locale, ['ar', 'fa', 'ur', 'he']);
    }
}

if (!function_exists('active_languages')) {
    function active_languages()
    {
        return cache()->remember('active_languages', 3600, function () {
            return Language::active()->get();
        });
    }
}

if (!function_exists('localized_url')) {
    function localized_url(string $locale, ?string $targetUrl = null): string
    {
        $targetUrl = $targetUrl ?? request()->path();
        $segments = explode('/', trim($targetUrl, '/'));
        
        $activeCodes = active_languages()->pluck('code')->toArray();
        if (!empty($segments) && in_array($segments[0], $activeCodes)) {
            array_shift($segments);
        }

        $remainingPath = implode('/', $segments);
        return url($locale . ($remainingPath ? '/' . $remainingPath : ''));
    }
}

if (!function_exists('media_url')) {
    /**
     * Resolve media URL for uploaded files, local assets, and external links.
     * Compatible with both legacy seeded paths and new Laravel storage uploads.
     */
    function media_url(?string $path, ?string $fallback = null): string
    {
        if (empty($path)) {
            return $fallback ? media_url($fallback) : '';
        }

        // Return immediately if external URL
        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://') || str_starts_with($path, '//')) {
            return $path;
        }

        $trimmed = ltrim($path, '/\\');

        // If explicitly prefixed with storage/
        if (str_starts_with($trimmed, 'storage/')) {
            return asset($trimmed);
        }

        // If file exists on public storage disk
        if (\Illuminate\Support\Facades\Storage::disk('public')->exists($trimmed)) {
            return \Illuminate\Support\Facades\Storage::disk('public')->url($trimmed);
        }

        // If file exists in public/ folder (legacy assets)
        if (file_exists(public_path($trimmed))) {
            return asset($trimmed);
        }

        // Default uploaded storage relative paths
        if (
            str_starts_with($trimmed, 'images/') ||
            str_starts_with($trimmed, 'videos/') ||
            str_starts_with($trimmed, 'video/') ||
            str_starts_with($trimmed, 'services/') ||
            str_starts_with($trimmed, 'categories/') ||
            str_starts_with($trimmed, 'gallery/') ||
            str_starts_with($trimmed, 'clients/') ||
            str_starts_with($trimmed, 'logos/') ||
            str_starts_with($trimmed, 'hero/') ||
            str_starts_with($trimmed, 'settings/') ||
            str_starts_with($trimmed, 'pages/')
        ) {
            return \Illuminate\Support\Facades\Storage::disk('public')->url($trimmed);
        }

        return asset($trimmed);
    }
}
