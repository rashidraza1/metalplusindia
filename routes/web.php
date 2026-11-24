<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\Frontend\AboutController;
use App\Http\Controllers\Frontend\ServiceController;
use App\Http\Controllers\Frontend\GalleryController;
use App\Http\Controllers\Frontend\ClientController;
use App\Http\Controllers\Frontend\ContactController;
use App\Http\Controllers\Frontend\RfqController;
use App\Http\Controllers\Frontend\PageController;
use App\Http\Controllers\Frontend\SitemapController;
use App\Models\Language;

// Root redirect to default locale
Route::get('/', function () {
    $default = Language::getDefault()->code ?? 'en';
    return redirect('/' . $default);
});

// Fallback direct POST handler for Filament Admin Login (prevents 405 MethodNotAllowed)
Route::post('/admin/login', function (\Illuminate\Http\Request $request) {
    $data = $request->input('data', []);
    $email = $data['email'] ?? $request->input('email');
    $password = $data['password'] ?? $request->input('password');
    $remember = !empty($data['remember']) || $request->boolean('remember');

    if (\Illuminate\Support\Facades\Auth::attempt(['email' => $email, 'password' => $password], $remember)) {
        $request->session()->regenerate();
        return redirect()->intended('/admin');
    }

    return back()->withInput()->withErrors([
        'data.email' => 'These credentials do not match our records.',
    ]);
})->middleware(['web']);

// SEO Sitemaps
Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');
Route::get('/robots.txt', [SitemapController::class, 'robots'])->name('robots');

// Multilingual Routes
Route::group([
    'prefix' => '{locale}',
    'where' => ['locale' => '[a-zA-Z]{2}'],
    'middleware' => ['setLocale'],
], function () {

    Route::get('/', [HomeController::class, 'index'])->name('home');
    Route::get('/about-us', [AboutController::class, 'index'])->name('about');

    Route::get('/services', [ServiceController::class, 'index'])->name('services.index');
    Route::get('/services/{category}', [ServiceController::class, 'category'])->name('services.category');
    Route::get('/services/{category}/{service}', [ServiceController::class, 'show'])->name('services.show');

    Route::get('/gallery', [GalleryController::class, 'index'])->name('gallery');
    Route::get('/clients', [ClientController::class, 'index'])->name('clients');
    Route::get('/contact-us', [ContactController::class, 'index'])->name('contact');

    Route::get('/request-quote', [RfqController::class, 'index'])->name('rfq.index');
    Route::post('/rfq/submit', [RfqController::class, 'submit'])->name('rfq.submit');
    Route::post('/contact/submit', [ContactController::class, 'submit'])->name('contact.submit');

    Route::get('/page/{slug}', [PageController::class, 'show'])->name('page.show');
});
