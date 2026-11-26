<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Cache;
use App\Models\Page;
use App\Models\PageSection;
use App\Models\User;
use Livewire\Livewire;
use App\Filament\Pages\HomePageCMS;
use App\Filament\Pages\AboutUsPageCMS;

class PageCMSTest extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();
        Cache::forget('page_content_home');
        Cache::forget('page_content_about');
    }

    /** @test */
    public function page_model_and_page_section_helpers_function_correctly()
    {
        $homePage = Page::getPageWithSections('home');
        $this->assertNotNull($homePage);
        $this->assertEquals('home', $homePage->slug);

        // Check section helper
        $hero = $homePage->section('hero');
        $this->assertNotNull($hero);
        $this->assertTrue($homePage->isSectionEnabled('hero'));

        // Check getSectionSetting helper
        $badgeText = $homePage->getSectionSetting('hero', 'badge_text');
        $this->assertNotNull($badgeText);

        $phone = $homePage->getSectionSetting('consultation', 'phone');
        $this->assertNotNull($phone);

        // Fallback checks
        $this->assertEquals('default_val', $homePage->getSectionSetting('hero', 'non_existing_key', 'default_val'));
        $this->assertEquals('default_sec', $homePage->getSectionSetting('non_existing_section', 'key', 'default_sec'));
        $this->assertTrue($homePage->isSectionEnabled('non_existing_section', true));
        $this->assertFalse($homePage->isSectionEnabled('non_existing_section', false));
    }

    /** @test */
    public function frontend_home_page_renders_with_cms_data()
    {
        $response = $this->get('/en');
        $response->assertStatus(200);

        $content = $response->getContent();

        // Check hero badge and headline
        $homePage = Page::getPageWithSections('home');
        $heroBadge = $homePage->getSectionSetting('hero', 'badge_text', 'LIVE AUTOMATED MANUFACTURING');
        $this->assertStringContainsString($heroBadge, $content);

        // Check services section badge
        $servicesBadge = $homePage->getSectionSetting('services', 'badge_text', 'PREMIER DESTINATION');
        $this->assertStringContainsString(e($servicesBadge), $content);

        // Check consultation section title
        $consultationTitle = $homePage->section('consultation')?->title ?? 'Need Custom Drawings or Immediate RFQ Estimation?';
        $this->assertStringContainsString($consultationTitle, $content);
    }

    /** @test */
    public function frontend_about_page_renders_with_cms_data()
    {
        $response = $this->get('/en/about-us');
        $response->assertStatus(200);

        $content = $response->getContent();

        // Check hero badge and title
        $aboutPage = Page::getPageWithSections('about');
        $heroBadge = $aboutPage->getSectionSetting('hero', 'badge_text', 'ISO 9001:2015 Accredited Facility');
        $this->assertStringContainsString($heroBadge, $content);

        // Check overview kicker
        $overviewKicker = $aboutPage->getSectionSetting('overview', 'kicker', 'Who We Are');
        $this->assertStringContainsString($overviewKicker, $content);

        // Check infrastructure title
        $infraTitle = $aboutPage->section('infrastructure')?->title ?? 'Core Manufacturing Infrastructure';
        $this->assertStringContainsString($infraTitle, $content);
    }

    /** @test */
    public function filament_home_page_cms_screen_loads_and_saves_data()
    {
        $user = User::first() ?? User::factory()->create([
            'email' => 'admin@metalplusindia.com',
        ]);

        $testHeadline = 'Custom Precision CNC & Fabrication Testing ' . uniqid();

        Livewire::actingAs($user)
            ->test(HomePageCMS::class)
            ->assertSuccessful()
            ->assertSee('Hero Section')
            ->assertSee('Statistics Strip')
            ->assertSee('Services & Pillars')
            ->assertSee('Consultation Desk')
            ->assertSee('About & Proposal')
            ->assertSee('SEO Metadata')
            ->fillForm([
                'hero_title' => $testHeadline,
            ])
            ->call('save')
            ->assertHasNoErrors()
            ->assertNotified();

        // Verify database persistence
        $heroSec = PageSection::whereHas('page', fn($q) => $q->where('slug', 'home'))
            ->where('section_key', 'hero')
            ->first();

        $this->assertNotNull($heroSec);
        $this->assertEquals($testHeadline, $heroSec->title);

        // Verify frontend reflects updated headline
        Cache::forget('page_content_home');
        $response = $this->get('/en');
        $response->assertStatus(200);
        $this->assertStringContainsString(e($testHeadline), $response->getContent());
    }

    /** @test */
    public function filament_about_us_page_cms_screen_loads_and_saves_data()
    {
        $user = User::first() ?? User::factory()->create([
            'email' => 'admin@metalplusindia.com',
        ]);

        $testCtaTitle = 'Ready to elevate manufacturing standards? ' . uniqid();

        Livewire::actingAs($user)
            ->test(AboutUsPageCMS::class)
            ->assertSuccessful()
            ->assertSee('Hero Banner')
            ->assertSee('Overview & Story')
            ->assertSee('Infrastructure Card')
            ->assertSee('Stats & Clients')
            ->assertSee('Call To Action')
            ->assertSee('SEO Metadata')
            ->fillForm([
                'cta_heading' => $testCtaTitle,
            ])
            ->call('save')
            ->assertHasNoErrors()
            ->assertNotified();

        // Verify database persistence
        $ctaSec = PageSection::whereHas('page', fn($q) => $q->where('slug', 'about'))
            ->where('section_key', 'cta')
            ->first();

        $this->assertNotNull($ctaSec);
        $this->assertEquals($testCtaTitle, $ctaSec->title);

        // Verify frontend reflects updated title
        Cache::forget('page_content_about');
        $response = $this->get('/en/about-us');
        $response->assertStatus(200);
        $this->assertStringContainsString($testCtaTitle, $response->getContent());
    }

    /** @test */
    public function section_visibility_toggle_hides_section_from_frontend()
    {
        $homePage = Page::where('slug', 'home')->first();
        $consultSec = PageSection::where('page_id', $homePage->id)
            ->where('section_key', 'consultation')
            ->first();

        $uniqueMarker = 'TEST_CONSULTATION_UNIQUE_' . uniqid();
        $consultSec->update([
            'title' => $uniqueMarker,
            'is_active' => true,
        ]);

        Cache::forget('page_content_home');
        $responseEnabled = $this->get('/en');
        $responseEnabled->assertStatus(200);
        $this->assertStringContainsString($uniqueMarker, $responseEnabled->getContent());

        // Now disable the section
        $consultSec->update(['is_active' => false]);
        Cache::forget('page_content_home');

        $responseDisabled = $this->get('/en');
        $responseDisabled->assertStatus(200);
        $this->assertStringNotContainsString($uniqueMarker, $responseDisabled->getContent());
    }
}
