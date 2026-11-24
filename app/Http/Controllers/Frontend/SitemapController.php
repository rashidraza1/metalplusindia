<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Models\ServiceCategory;
use App\Models\Language;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function index()
    {
        $languages = Language::active()->get();
        $categories = ServiceCategory::active()->get();
        $services = Service::active()->with('category')->get();

        $routes = [
            'home',
            'about',
            'services.index',
            'gallery',
            'clients',
            'contact',
            'rfq.index',
        ];

        $urls = [];

        // Static routes in all languages
        foreach ($languages as $lang) {
            foreach ($routes as $route) {
                $urls[] = [
                    'loc' => route($route, ['locale' => $lang->code]),
                    'lastmod' => now()->toAtomString(),
                    'changefreq' => 'weekly',
                    'priority' => ($route === 'home') ? '1.0' : '0.8',
                ];
            }

            // Categories
            foreach ($categories as $cat) {
                $urls[] = [
                    'loc' => route('services.category', ['locale' => $lang->code, 'category' => $cat->slug]),
                    'lastmod' => $cat->updated_at ? $cat->updated_at->toAtomString() : now()->toAtomString(),
                    'changefreq' => 'weekly',
                    'priority' => '0.8',
                ];
            }

            // Services
            foreach ($services as $srv) {
                $catSlug = $srv->category ? $srv->category->slug : 'all';
                $urls[] = [
                    'loc' => route('services.show', ['locale' => $lang->code, 'category' => $catSlug, 'service' => $srv->slug]),
                    'lastmod' => $srv->updated_at ? $srv->updated_at->toAtomString() : now()->toAtomString(),
                    'changefreq' => 'weekly',
                    'priority' => '0.9',
                ];
            }
        }

        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:xhtml="http://www.w3.org/1999/xhtml">' . "\n";

        foreach ($urls as $u) {
            $xml .= "  <url>\n";
            $xml .= "    <loc>" . htmlspecialchars($u['loc']) . "</loc>\n";
            $xml .= "    <lastmod>" . $u['lastmod'] . "</lastmod>\n";
            $xml .= "    <changefreq>" . $u['changefreq'] . "</changefreq>\n";
            $xml .= "    <priority>" . $u['priority'] . "</priority>\n";
            $xml .= "  </url>\n";
        }

        $xml .= '</urlset>';

        return response($xml, 200, ['Content-Type' => 'application/xml']);
    }

    public function robots()
    {
        $robots = "User-agent: *\n";
        $robots .= "Allow: /\n";
        $robots .= "Disallow: /admin\n";
        $robots .= "Disallow: /admin/\n\n";
        $robots .= "Sitemap: " . url('/sitemap.xml') . "\n";

        return response($robots, 200, ['Content-Type' => 'text/plain']);
    }
}
