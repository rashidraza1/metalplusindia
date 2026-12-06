<?php

namespace Tests\Feature;

use App\Models\Service;
use App\Models\ServiceCategory;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class ServiceImageNoCategoryOverlayTest extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();
        Cache::forget('page_content_home');
    }

    /** @test */
    public function service_images_have_no_category_title_overlay_while_headings_filters_and_nav_keep_categories()
    {
        $category = ServiceCategory::create([
            'slug' => 'custom-overlay-check-cat',
            'name' => ['en' => 'Overlay Check Division', 'hi' => 'ओवरले जांच विभाग'],
            'icon' => 'fa-solid fa-fire-extinguisher',
            'badge_color' => 'bg-red-600',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        $service = Service::create([
            'category_id' => $category->id,
            'slug' => 'custom-overlay-check-service',
            'title' => ['en' => 'Overlay Check Service', 'hi' => 'ओवरले जांच सेवा'],
            'short_name' => ['en' => 'Overlay Check'],
            'subtitle' => ['en' => 'Verification service record'],
            'image' => 'images/services/fire-hydrant.webp',
            'card_image' => 'images/services/fire-hydrant.webp',
            'icon' => 'fa-solid fa-fire-extinguisher',
            'badge_color' => 'bg-red-600',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        foreach (['en', 'hi'] as $locale) {
            $expectedCatName = $locale === 'hi' ? 'ओवरले जांच विभाग' : 'Overlay Check Division';

            // 1. Homepage: image container must not contain category overlay pill
            $homeHtml = $this->get('/' . $locale)->assertStatus(200)->getContent();
            $this->assertStringContainsString($expectedCatName, $homeHtml); // Tabs & nav keep category name
            preg_match_all('/<div class="h-64 relative overflow-hidden bg-slate-950">(.*?)<\/div>/s', $homeHtml, $homeImgs);
            $this->assertNotEmpty($homeImgs[1]);
            foreach ($homeImgs[1] as $imgBoxHtml) {
                $this->assertStringNotContainsString($expectedCatName, $imgBoxHtml);
                $this->assertStringNotContainsString('absolute top-4 left-4', $imgBoxHtml);
            }

            // 2. Services Catalog page: image container must not contain category overlay pill
            $catalogHtml = $this->get(route('services.index', ['locale' => $locale]))->assertStatus(200)->getContent();
            $this->assertStringContainsString($expectedCatName, $catalogHtml); // Filter tabs keep category name
            preg_match_all('/<div class="relative h-52 overflow-hidden bg-slate-950">(.*?)<!-- ISO Indicator -->/s', $catalogHtml, $catImgs);
            $this->assertNotEmpty($catImgs[1]);
            foreach ($catImgs[1] as $imgBoxHtml) {
                $this->assertStringNotContainsString($expectedCatName, $imgBoxHtml);
                $this->assertStringNotContainsString('absolute top-3 left-3', $imgBoxHtml);
            }

            // 3. Service Category page: image container must not contain category overlay pill
            $categoryPageHtml = $this->get(route('services.category', ['locale' => $locale, 'category' => $category->slug]))->assertStatus(200)->getContent();
            $this->assertStringContainsString($expectedCatName, $categoryPageHtml); // Page heading/breadcrumb keeps category name
            preg_match_all('/<div class="relative h-52 overflow-hidden bg-slate-950">(.*?)<div class="absolute top-3 right-3">/s', $categoryPageHtml, $catPageImgs);
            $this->assertNotEmpty($catPageImgs[1]);
            foreach ($catPageImgs[1] as $imgBoxHtml) {
                $this->assertStringNotContainsString($expectedCatName, $imgBoxHtml);
                $this->assertStringNotContainsString('absolute top-3 left-3', $imgBoxHtml);
            }

            // 4. Service Details page: featured image container keeps no category title overlay
            $detailHtml = $this->get(route('services.show', [
                'locale' => $locale,
                'category' => $category->slug,
                'service' => $service->slug,
            ]))->assertStatus(200)->getContent();
            $this->assertStringContainsString($expectedCatName, $detailHtml); // Breadcrumb & page hero badge keep category name
            preg_match('/<div class="relative h-80[^>]*>(.*?)<\/div>\s*<\/div>/s', $detailHtml, $featImgMatch);
            $this->assertNotEmpty($featImgMatch[1]);
            $this->assertStringNotContainsString($expectedCatName, $featImgMatch[1]);
        }
    }
}
