<?php

namespace Tests\Feature;

use App\Models\Language;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class HeaderAndBenchmarksLayoutTest extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();
        Cache::forget('active_languages');
        Cache::forget('page_content_home');
    }

    /** @test */
    public function topbar_and_header_request_button_are_removed_and_header_uses_compact_classes()
    {
        $response = $this->get('/en');
        $response->assertStatus(200);
        $html = $response->getContent();

        $this->assertMatchesRegularExpression('/<header[^>]*id="site-header"[^>]*>/', $html);
        preg_match('/<header\b[^>]*id="site-header".*?<\/header>/s', $html, $matches);
        $this->assertNotEmpty($matches);
        $headerHtml = $matches[0];

        // Top bar & Request button removed from header
        $this->assertStringNotContainsString('TOP BAR', $html);
        $this->assertStringNotContainsString('top-[37px]', $headerHtml);
        $this->assertStringNotContainsString('py-3 flex items-center justify-between', $headerHtml);
        $this->assertStringNotContainsString('id="btn-quote"', $headerHtml);
        $this->assertStringNotContainsString('REQUEST A QUOTE', $headerHtml);

        // Compact header positioning & zero vertical padding on wrapper
        $this->assertStringContainsString('sticky top-0', $headerHtml);
        $this->assertStringContainsString('py-0 flex items-center justify-between', $headerHtml);

        // RFQ functionality elsewhere on page remains intact
        $this->assertStringContainsString('openRfqModal', $html);
        $this->assertStringContainsString('id="rfqModal"', $html);
    }

    /** @test */
    public function header_preserves_order_logo_nav_languages_and_socials()
    {
        $response = $this->get('/en');
        $response->assertStatus(200);
        $html = $response->getContent();

        preg_match('/<header\b[^>]*id="site-header".*?<\/header>/s', $html, $matches);
        $this->assertNotEmpty($matches);
        $headerHtml = $matches[0];

        $posNav = strpos($headerHtml, 'id="nav-home"');
        $posServices = strpos($headerHtml, 'id="nav-products"');
        $posLang = strpos($headerHtml, 'id="header-lang-nav"');
        $posSocial = strpos($headerHtml, 'id="header-social-links"');

        $this->assertNotFalse($posNav);
        $this->assertNotFalse($posServices);
        $this->assertNotFalse($posLang);
        $this->assertNotFalse($posSocial);
        $this->assertLessThan($posServices, $posNav);
        $this->assertLessThan($posLang, $posServices);
        $this->assertLessThan($posSocial, $posLang);

        // All 3 existing social links remain present after language navigation with larger prominent circular buttons
        $socialSection = substr($headerHtml, $posSocial);
        $this->assertStringContainsString('https://www.linkedin.com/company/metalplusindia', $socialSection);
        $this->assertStringContainsString('https://www.facebook.com/metalplusindia', $socialSection);
        $this->assertStringContainsString('https://wa.me/', $socialSection);
        $this->assertStringContainsString('text-[20px] sm:text-[21px]', $socialSection);
        $this->assertStringContainsString('w-8 h-8 sm:w-9 sm:h-9', $socialSection);
        $this->assertStringContainsString('rounded-full', $socialSection);
        $this->assertStringContainsString('hover:bg-teal-50', $socialSection);
    }

    /** @test */
    public function language_navigation_shows_first_four_inline_and_remainder_in_dropdown_without_duplicates()
    {
        $activeLangs = Language::active()->get();
        $this->assertGreaterThanOrEqual(5, $activeLangs->count());

        $response = $this->get('/en');
        $response->assertStatus(200);
        $html = $response->getContent();

        preg_match('/<div id="header-lang-nav".*?(?=<div id="header-social-links")/s', $html, $langMatch);
        $this->assertNotEmpty($langMatch);
        $langHtml = $langMatch[0];

        $this->assertStringContainsString('id="lang-dropdown-toggle"', $langHtml);
        $this->assertStringContainsString('id="lang-dropdown-menu"', $langHtml);

        $dropdownPos = strpos($langHtml, 'id="lang-dropdown-menu"');
        $inlineHtml = substr($langHtml, 0, $dropdownPos);
        $dropdownHtml = substr($langHtml, $dropdownPos);

        foreach ($activeLangs->take(4) as $visLang) {
            $this->assertStringContainsString('id="lang-btn-' . $visLang->code . '"', $inlineHtml);
            $this->assertStringNotContainsString('id="lang-btn-' . $visLang->code . '"', $dropdownHtml);
        }

        foreach ($activeLangs->slice(4) as $dropLang) {
            $this->assertStringNotContainsString('id="lang-btn-' . $dropLang->code . '"', $inlineHtml);
            $this->assertStringContainsString('id="lang-btn-' . $dropLang->code . '"', $dropdownHtml);
        }

        // Switching across every active locale highlights cleanly
        foreach ($activeLangs as $lang) {
            $locResp = $this->get('/' . $lang->code);
            $locResp->assertStatus(200);
            $locHtml = $locResp->getContent();
            $this->assertStringContainsString('id="lang-btn-' . $lang->code . '"', $locHtml);
            $this->assertMatchesRegularExpression(
                '/id="lang-btn-' . preg_quote($lang->code, '/') . '"[^>]*bg-teal-(?:600|50)/s',
                $locHtml
            );
        }
    }

    /** @test */
    public function proven_industrial_benchmarks_section_uses_two_rem_vertical_padding_only()
    {
        $response = $this->get('/en');
        $response->assertStatus(200);
        $html = $response->getContent();

        $this->assertMatchesRegularExpression(
            '/<section[^>]*id="proven-benchmarks-section"[^>]*class="py-8\b/s',
            $html
        );
        $this->assertStringContainsString('PROVEN INDUSTRIAL BENCHMARKS', $html);

        // Other sections keep py-16 untouched (not overridden globally)
        $this->assertMatchesRegularExpression('/\bpy-16\b/', $html);
    }

    /** @test */
    public function navigation_active_and_hover_states_work_across_all_routes_and_dropdown()
    {
        $routes = [
            '/en' => 'nav-home',
            '/en/about-us' => 'nav-about',
            '/en/services' => 'nav-products',
            '/en/gallery' => 'nav-gallery',
            '/en/clients' => 'nav-clients',
            '/en/contact-us' => 'nav-contact',
        ];

        $allNavIds = array_values($routes);

        foreach ($routes as $uri => $expectedActiveId) {
            $resp = $this->get($uri);
            $resp->assertStatus(200);
            $html = $resp->getContent();

            preg_match('/<header\b[^>]*id="site-header".*?<\/header>/s', $html, $matches);
            $this->assertNotEmpty($matches);
            $headerHtml = $matches[0];

            foreach ($allNavIds as $navId) {
                $matched = preg_match(
                    '/<a[^>]*id="' . preg_quote($navId, '/') . '"[^>]*class="([^"]+)"/s',
                    $headerHtml,
                    $attrMatch
                );
                $this->assertSame(1, $matched, "Missing nav link #{$navId} on {$uri}");
                $classes = $attrMatch[1];

                if ($navId === $expectedActiveId) {
                    $this->assertStringContainsString('bg-teal-600', $classes, "#{$navId} should have teal active background on {$uri}");
                    $this->assertStringContainsString('text-white', $classes, "#{$navId} should have crisp white active text on {$uri}");
                } else {
                    $this->assertStringNotContainsString('bg-teal-600', $classes, "Inactive #{$navId} should not keep active bg on {$uri}");
                    $this->assertStringContainsString('hover:bg-teal-50', $classes, "Inactive #{$navId} missing hover background on {$uri}");
                    $this->assertStringContainsString('hover:text-teal-700', $classes, "Inactive #{$navId} missing hover text on {$uri}");
                }
            }
        }
    }
}
