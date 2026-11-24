<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Client;
use Illuminate\Http\Request;

class ClientController extends Controller
{
    public function index(Request $request, string $locale = 'en')
    {
        $clients = Client::active()->get();
        return view('pages.clients', compact('clients', 'locale'));
    }
}
