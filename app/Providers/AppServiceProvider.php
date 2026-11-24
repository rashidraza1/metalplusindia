<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Route;
use Livewire\Livewire;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Support subfolder hosting in XAMPP (e.g. /metalplusindia/public)
        $subPath = trim(parse_url(config('app.url'), PHP_URL_PATH) ?? '', '/');

        if (! empty($subPath)) {
            Livewire::setScriptRoute(function ($handle) use ($subPath) {
                return Route::get('/' . $subPath . '/livewire/livewire.js', $handle);
            });

            Livewire::setUpdateRoute(function ($handle) use ($subPath) {
                return Route::post('/' . $subPath . '/livewire/update', $handle)->middleware('web');
            });
        }
    }
}
