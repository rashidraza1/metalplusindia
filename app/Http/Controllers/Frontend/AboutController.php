<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Stat;
use App\Models\Client;
use App\Models\Page;
use Illuminate\Http\Request;

class AboutController extends Controller
{
    public function index(Request $request, string $locale = 'en')
    {
        $page = cache()->remember('page_content_about', 3600, function () {
            return Page::getPageWithSections('about');
        });
        $aboutPage = $page;

        $stats = Stat::active()->get();
        $clients = Client::active()->get();
        return view('pages.about', compact('page', 'aboutPage', 'stats', 'clients', 'locale'));
    }
}
