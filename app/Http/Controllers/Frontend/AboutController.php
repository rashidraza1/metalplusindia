<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Stat;
use App\Models\Client;
use Illuminate\Http\Request;

class AboutController extends Controller
{
    public function index(Request $request, string $locale = 'en')
    {
        $stats = Stat::active()->get();
        $clients = Client::active()->get();
        return view('pages.about', compact('stats', 'clients', 'locale'));
    }
}
