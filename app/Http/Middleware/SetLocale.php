<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\Language;

class SetLocale
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $locale = $request->route('locale');

        // Check if locale exists in active languages
        $activeLocales = Language::active()->pluck('code')->toArray();
        if (empty($activeLocales)) {
            $activeLocales = ['en', 'hi', 'de', 'es', 'ar'];
        }

        if ($locale && in_array($locale, $activeLocales)) {
            app()->setLocale($locale);
            session()->put('locale', $locale);
        } else {
            // Default locale
            $default = Language::getDefault()->code ?? 'en';
            app()->setLocale($default);
        }

        return $next($request);
    }
}
