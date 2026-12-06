<?php

namespace Tests\Feature;

use App\Models\Service;
use App\Models\ServiceCategory;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class ServiceCardUiTest extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();
        Cache::forget('page_content_home');
    }

    /** @test */
    public function service_cards_remove_quick_rfq_and_right_align_read_more_across_pages()
    {
        $category = ServiceCategory::create([
            'slug' => 'ui-card-test-cat',
            'name' => ['en' => 'Card UI Division', 'hi' => 'कार्ड यूआई विभाग'],
            'icon' => 'fa-solid fa-cube',
            'badge_color' => 'bg-teal-600',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        $service = Service::create([
            'category_id' => $category->id,
            'slug' => 'ui-card-test-service',
            'title' => ['en' => 'Card UI Test Service', 'hi' => 'कार्ड यूआई सेवा'],
            'short_name' => ['en' => 'Card UI Service'],
            'subtitle' => ['en' => 'Testing footer alignment cleanly.'],
            'image' => 'images/services/fire-hydrant.webp',
            'card_image' => 'images/services/fire-hydrant.webp',
            'rfq_name' => ['en' => 'Card UI Test Service'],
            'sort_order' => 1,
            'is_active' => true,
        ]);

        $expectedDetailHref = route('services.show', [
            'locale' => 'en',
            'category' => $category->slug,
            'service' => $service->slug,
        ]);

        // 1. Homepage service cards
        $homeHtml = $this->get('/en')->assertStatus(200)->getContent();
        preg_match('/<div id="services-grid".*?<\/section>/s', $homeHtml, $homeGridMatch);
        $this->assertNotEmpty($homeGridMatch);
        $this->assertMatchesRegularExpression('/class="service-card[^"]*".*?' . preg_quote($expectedDetailHref, '/') . '/s', $homeHtml);
        preg_match_all('/<div class="mt-6 pt-5 border-t border-slate-100([^"]*)">(.*?)<\/div>\s*<\/div>\s*<\/div>/s', $homeHtml, $homeFooters, PREG_SET_ORDER);
        $this->assertNotEmpty($homeFooters);
        foreach ($homeFooters as $footer) {
            $this->assertStringContainsString('flex items-center justify-end', $footer[1]);
            $this->assertStringNotContainsString('openRfqModal', $footer[2]);
            $this->assertStringNotContainsString('Quick RFQ', $footer[2]);
        }
        // Independent RFQ controls outside service cards remain intact
        $this->assertStringContainsString('openRfqModal(\'Custom Engineering Requirement\')', $homeHtml);

        // 2. Services Catalog cards
        $catalogHtml = $this->get(route('services.index', ['locale' => 'en']))->assertStatus(200)->getContent();
        preg_match('/<section[^>]*id="serviceCatalog".*?<\/section>/s', $catalogHtml, $catGridMatch);
        $this->assertNotEmpty($catGridMatch);
        $this->assertStringContainsString($expectedDetailHref, $catGridMatch[0]);
        $this->assertStringNotContainsString('openRfqModal', $catGridMatch[0]);
        $this->assertStringNotContainsString('Quick RFQ', $catGridMatch[0]);
        $this->assertStringContainsString('pt-4 border-t border-slate-800/80 flex items-center justify-end', $catGridMatch[0]);
        // Independent bottom CTA RFQ stays intact
        $this->assertStringContainsString('openRfqModal(\'Custom Engineered Inquiry\')', $catalogHtml);

        // 3. Category Listing cards
        $catPageHtml = $this->get(route('services.category', ['locale' => 'en', 'category' => $category->slug]))->assertStatus(200)->getContent();
        preg_match('/<section class="py-16 bg-slate-950 min-h-\[50vh\]">(.*?)<\/section>/s', $catPageHtml, $catSecMatch);
        $this->assertNotEmpty($catSecMatch);
        $this->assertStringContainsString($expectedDetailHref, $catSecMatch[1]);
        $this->assertStringNotContainsString('openRfqModal', $catSecMatch[1]);
        $this->assertStringNotContainsString('Quick RFQ', $catSecMatch[1]);
        $this->assertStringContainsString('pt-4 border-t border-slate-800/80 flex items-center justify-end', $catSecMatch[1]);
    }
}
