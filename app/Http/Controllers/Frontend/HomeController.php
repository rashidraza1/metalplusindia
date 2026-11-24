<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\HeroSlide;
use App\Models\HeroMiniCard;
use App\Models\Stat;
use App\Models\ServiceCategory;
use App\Models\Service;
use App\Models\Client;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request, string $locale = 'en')
    {
        $hero = HeroSlide::active()->first();
        $miniCards = HeroMiniCard::active()->get();
        $stats = Stat::active()->get();
        $categories = ServiceCategory::active()->withCount('services')->get();
        $services = Service::home()->with('category')->get();
        $clients = Client::active()->get();

        return view('pages.home', compact('hero', 'miniCards', 'stats', 'categories', 'services', 'clients', 'locale'));
    }
}
