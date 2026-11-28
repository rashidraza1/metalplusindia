<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\HeroSlide;
use App\Models\HeroMiniCard;
use App\Models\Stat;
use App\Models\ServiceCategory;
use App\Models\Service;
use App\Models\Client;
use App\Models\Page;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request, string $locale = 'en')
    {
        $page = cache()->remember('page_content_home', 3600, function () {
            return Page::getPageWithSections('home');
        });
        $homePage = $page;

        $servicesSec = $page->section('services');
        $displayLimit = (int) ($servicesSec?->getSetting('display_limit') ?? 9);

        $hero = HeroSlide::active()->first();
        $miniCards = HeroMiniCard::active()->get();
        $stats = Stat::active()->get();
        $categories = ServiceCategory::active()->withCount(['services' => function ($q) {
            $q->where('is_active', true);
        }])->get();
        $services = Service::active()->with('category')->orderBy('sort_order', 'asc')->get();
        $clients = Client::active()->get();

        return view('pages.home', compact('page', 'homePage', 'hero', 'miniCards', 'stats', 'categories', 'services', 'clients', 'locale'));
    }
}
