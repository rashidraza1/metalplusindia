<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\GalleryCategory;
use App\Models\GalleryItem;
use Illuminate\Http\Request;

class GalleryController extends Controller
{
    public function index(Request $request, string $locale = 'en')
    {
        $categories = GalleryCategory::active()->with('items')->get();
        $items = GalleryItem::active()->get();
        return view('pages.gallery', compact('categories', 'items', 'locale'));
    }
}
