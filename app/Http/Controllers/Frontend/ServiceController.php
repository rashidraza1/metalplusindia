<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\ServiceCategory;
use App\Models\Service;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function index(Request $request, string $locale = 'en')
    {
        $categories = ServiceCategory::active()->withCount('services')->get();
        $selectedCategorySlug = $request->query('category', 'all');

        $query = Service::active()->with('category');
        if ($selectedCategorySlug !== 'all') {
            $query->whereHas('category', function ($q) use ($selectedCategorySlug) {
                $q->where('slug', $selectedCategorySlug);
            });
        }
        $services = $query->get();

        return view('pages.services', compact('categories', 'services', 'selectedCategorySlug', 'locale'));
    }

    public function category(Request $request, string $locale, string $category)
    {
        $categoryModel = ServiceCategory::where('slug', $category)->firstOrFail();
        $services = Service::active()->where('category_id', $categoryModel->id)->with('category')->get();
        $categories = ServiceCategory::active()->withCount('services')->get();

        return view('pages.category', compact('categoryModel', 'services', 'categories', 'locale'));
    }

    public function show(Request $request, string $locale, string $category, string $service)
    {
        $categoryModel = ServiceCategory::where('slug', $category)->first();

        // Support slug aliases or exact slug match
        $serviceModel = Service::where('slug', $service)
            ->with(['category', 'highlights', 'components', 'specs', 'standards', 'applications'])
            ->firstOrFail();

        $relatedServices = Service::active()
            ->where('id', '!=', $serviceModel->id)
            ->where('category_id', $serviceModel->category_id)
            ->with('category')
            ->take(4)
            ->get();

        if ($relatedServices->count() < 4) {
            $needed = 4 - $relatedServices->count();
            $excludeIds = $relatedServices->pluck('id')->push($serviceModel->id)->toArray();
            $additional = Service::active()
                ->whereNotIn('id', $excludeIds)
                ->with('category')
                ->take($needed)
                ->get();
            $relatedServices = $relatedServices->concat($additional);
        }

        $allCategories = ServiceCategory::active()->withCount('services')->get();

        return view('pages.service-details', compact('serviceModel', 'relatedServices', 'allCategories', 'locale'));
    }
}
