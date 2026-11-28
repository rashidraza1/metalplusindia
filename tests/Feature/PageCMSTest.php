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
        $consultSec->update([
            'is_active' => false,
            'data' => array_merge($consultSec->data ?? [], ['is_enabled' => false]),
        ]);
        Cache::forget('page_content_home');

        $responseDisabled = $this->get('/en');
        $responseDisabled->assertStatus(200);
        $this->assertStringNotContainsString($uniqueMarker, $responseDisabled->getContent());
    }

    /** @test */
    public function services_disabled_does_not_hide_consultation_desk()
    {
        $homePage = Page::where('slug', 'home')->first();

        $servicesSec = PageSection::firstOrCreate(
            ['page_id' => $homePage->id, 'section_key' => 'services'],
            ['title' => 'Specialized Services Unique Marker ' . uniqid(), 'is_active' => true]
        );
        $consultSec = PageSection::firstOrCreate(
            ['page_id' => $homePage->id, 'section_key' => 'consultation'],
            ['title' => 'Consultation Desk Unique Marker ' . uniqid(), 'is_active' => true]
        );

        $servicesMarker = 'SVC_MARKER_' . uniqid();
        $consultMarker = 'CONSULT_MARKER_' . uniqid();

        $servicesSec->update([
            'title' => $servicesMarker,
            'is_active' => false,
            'data' => array_merge($servicesSec->data ?? [], ['is_enabled' => false]),
        ]);
        $consultSec->update([
            'title' => $consultMarker,
            'is_active' => true,
            'data' => array_merge($consultSec->data ?? [], ['is_enabled' => true]),
        ]);

        Cache::forget('page_content_home');
        $response = $this->get('/en');
        $response->assertStatus(200);

        $content = $response->getContent();
        // Services title should NOT be present
        $this->assertStringNotContainsString($servicesMarker, $content);
        // Consultation title MUST still be present
        $this->assertStringContainsString($consultMarker, $content);
        // And it should render in the standalone consultation container
        $this->assertStringContainsString('id="consultation"', $content);
    }

    /** @test */
    public function about_overview_and_infrastructure_toggle_independently()
    {
        $aboutPage = Page::where('slug', 'about')->first();

        $overviewSec = PageSection::firstOrCreate(
            ['page_id' => $aboutPage->id, 'section_key' => 'overview'],
            ['title' => 'Overview Story ' . uniqid(), 'is_active' => true]
        );
        $infraSec = PageSection::firstOrCreate(
            ['page_id' => $aboutPage->id, 'section_key' => 'infrastructure'],
            ['title' => 'Infrastructure ' . uniqid(), 'is_active' => true]
        );

        $overviewMarker = 'OVERVIEW_MARKER_' . uniqid();
        $infraMarker = 'INFRA_MARKER_' . uniqid();

        // 1. Disable Overview, Enable Infrastructure
        $overviewSec->update([
            'title' => $overviewMarker,
            'is_active' => false,
            'data' => array_merge($overviewSec->data ?? [], ['is_enabled' => false]),
        ]);
        $infraSec->update([
            'title' => $infraMarker,
            'is_active' => true,
            'data' => array_merge($infraSec->data ?? [], ['is_enabled' => true]),
        ]);

        Cache::forget('page_content_about');
        $resp1 = $this->get('/en/about-us');
        $resp1->assertStatus(200);
        $this->assertStringNotContainsString($overviewMarker, $resp1->getContent());
        $this->assertStringContainsString($infraMarker, $resp1->getContent());
        // Infrastructure expands to full 12 columns
        $this->assertStringContainsString('lg:col-span-12', $resp1->getContent());

        // 2. Enable Overview, Disable Infrastructure
        $overviewSec->update([
            'is_active' => true,
            'data' => array_merge($overviewSec->data ?? [], ['is_enabled' => true]),
        ]);
        $infraSec->update([
            'is_active' => false,
            'data' => array_merge($infraSec->data ?? [], ['is_enabled' => false]),
        ]);

        Cache::forget('page_content_about');
        $resp2 = $this->get('/en/about-us');
        $resp2->assertStatus(200);
        $this->assertStringContainsString($overviewMarker, $resp2->getContent());
        $this->assertStringNotContainsString($infraMarker, $resp2->getContent());
        $this->assertStringContainsString('lg:col-span-12', $resp2->getContent());

        // 3. Re-enable both
        $infraSec->update([
            'is_active' => true,
            'data' => array_merge($infraSec->data ?? [], ['is_enabled' => true]),
        ]);
        Cache::forget('page_content_about');
        $resp3 = $this->get('/en/about-us');
        $resp3->assertStatus(200);
        $this->assertStringContainsString($overviewMarker, $resp3->getContent());
        $this->assertStringContainsString($infraMarker, $resp3->getContent());
    }

    /** @test */
    public function filament_cms_pages_toggle_sections_and_persist_is_enabled()
    {
        $user = User::first() ?? User::factory()->create([
            'email' => 'admin@metalplusindia.com',
        ]);

        // Test Home Page CMS toggle saves
        Livewire::actingAs($user)
            ->test(HomePageCMS::class)
            ->assertSuccessful()
            ->fillForm([
                'hero_is_enabled' => false,
                'stats_is_enabled' => false,
                'services_is_enabled' => true,
                'consultation_is_enabled' => false,
                'about_intro_is_enabled' => true,
            ])
            ->call('save')
            ->assertHasNoErrors();

        $homePage = Page::where('slug', 'home')->first();
        $this->assertFalse($homePage->isSectionEnabled('hero'));
        $this->assertFalse($homePage->isSectionEnabled('stats'));
        $this->assertTrue($homePage->isSectionEnabled('services'));
        $this->assertFalse($homePage->isSectionEnabled('consultation'));
        $this->assertTrue($homePage->isSectionEnabled('about_intro'));

        // Test About Us Page CMS toggle saves
        Livewire::actingAs($user)
            ->test(AboutUsPageCMS::class)
            ->assertSuccessful()
            ->fillForm([
                'hero_is_enabled' => false,
                'overview_is_enabled' => true,
                'infra_is_enabled' => false,
                'stats_is_enabled' => false,
                'clients_is_enabled' => true,
                'cta_is_enabled' => false,
            ])
            ->call('save')
            ->assertHasNoErrors();

        $aboutPage = Page::where('slug', 'about')->first();
        $this->assertFalse($aboutPage->isSectionEnabled('hero'));
        $this->assertTrue($aboutPage->isSectionEnabled('overview'));
        $this->assertFalse($aboutPage->isSectionEnabled('infrastructure'));
        $this->assertFalse($aboutPage->isSectionEnabled('stats'));
        $this->assertTrue($aboutPage->isSectionEnabled('clients'));
        $this->assertFalse($aboutPage->isSectionEnabled('cta'));
    }

    /** @test */
    public function home_page_cms_saves_with_all_content_fields_blank()
    {
        $user = User::first() ?? User::factory()->create([
            'email' => 'admin@metalplusindia.com',
        ]);

        Livewire::actingAs($user)
            ->test(HomePageCMS::class)
            ->assertSuccessful()
            ->fillForm([
                // SEO
                'meta_title' => null,
                'meta_description' => null,
                'og_image' => null,

                // Hero
                'hero_badge_text' => null,
                'hero_badge_icon' => null,
                'hero_badge_color' => null,
                'hero_title' => null,
                'hero_subtitle' => null,
                'hero_btn1_text' => null,
                'hero_btn1_url' => null,
                'hero_btn2_text' => null,
                'hero_btn2_url' => null,
                'hero_stats_badge' => null,
                'hero_media_type' => 'video',
                'hero_video_file' => null,
                'hero_video_poster' => null,
                'hero_image' => null,

                // Stats
                'stats_kicker' => null,
                'stats_items' => [],

                // Services & Pillars
                'services_badge_text' => null,
                'services_badge_icon' => null,
                'services_badge_color' => null,
                'services_title' => null,
                'services_subtitle' => null,
                'services_portal_title' => null,
                'services_portal_domain' => null,
                'services_portal_url' => null,
                'capability_ribbon' => [],

                // Consultation Desk
                'consultation_badge_text' => null,
                'consultation_badge_icon' => null,
                'consultation_badge_color' => null,
                'consultation_title' => null,
                'consultation_description' => null,
                'consultation_phone' => null,
                'consultation_email' => null,
                'consultation_office_hours' => null,
                'consultation_btn_text' => null,
                'consultation_btn_url' => null,
                'consultation_features' => [],

                // About & Proposal
                'about_intro_kicker' => null,
                'about_intro_heading' => null,
                'about_intro_content' => null,
                'about_intro_features' => [],
                'about_intro_submit_btn_text' => null,
            ])
            ->call('save')
            ->assertHasNoErrors()
            ->assertNotified();

        $homePage = Page::where('slug', 'home')->first();
        $this->assertEmpty($homePage->meta_title);
        $this->assertEmpty($homePage->section('hero')->title);
        $this->assertEmpty($homePage->section('services')->title);
        $this->assertEmpty($homePage->section('consultation')->title);
        $this->assertEmpty($homePage->section('about_intro')->title);
    }

    /** @test */
    public function about_us_page_cms_saves_with_all_content_fields_blank()
    {
        $user = User::first() ?? User::factory()->create([
            'email' => 'admin@metalplusindia.com',
        ]);

        Livewire::actingAs($user)
            ->test(AboutUsPageCMS::class)
            ->assertSuccessful()
            ->fillForm([
                // SEO
                'meta_title' => null,
                'meta_description' => null,
                'og_image' => null,

                // Hero
                'hero_badge_text' => null,
                'hero_badge_icon' => null,
                'hero_heading' => null,
                'hero_description' => null,

                // Overview & Story
                'overview_kicker' => null,
                'overview_heading' => null,
                'overview_paragraphs' => [],
                'overview_bullets' => [],

                // Infrastructure Card
                'infra_title' => null,
                'infra_icon' => null,
                'infra_items' => [],
                'infra_location_label' => null,
                'infra_location_value' => null,

                // Stats & Clients
                'clients_heading' => null,

                // Call To Action
                'cta_heading' => null,
                'cta_description' => null,
                'cta_btn1_text' => null,
                'cta_btn1_url' => null,
                'cta_btn2_text' => null,
                'cta_btn2_url' => null,
            ])
            ->call('save')
            ->assertHasNoErrors()
            ->assertNotified();

        $aboutPage = Page::where('slug', 'about')->first();
        $this->assertEmpty($aboutPage->meta_title);
        $this->assertEmpty($aboutPage->section('hero')->title);
        $this->assertEmpty($aboutPage->section('overview')->title);
        $this->assertEmpty($aboutPage->section('infrastructure')->title);
        $this->assertEmpty($aboutPage->section('clients')->title);
        $this->assertEmpty($aboutPage->section('cta')->title);
    }

    /** @test */
    public function cleared_content_remains_blank_and_does_not_restore_defaults()
    {
        $user = User::first() ?? User::factory()->create([
            'email' => 'admin@metalplusindia.com',
        ]);

        // Save blank hero title and services title
        Livewire::actingAs($user)
            ->test(HomePageCMS::class)
            ->fillForm([
                'hero_title' => null,
                'services_title' => null,
                'consultation_title' => null,
            ])
            ->call('save')
            ->assertHasNoErrors();

        // Re-mount HomePageCMS and verify fields remain empty, not restored to defaults
        $homeTest = Livewire::actingAs($user)->test(HomePageCMS::class);
        $this->assertEmpty($homeTest->get('data.hero_title'));
        $this->assertEmpty($homeTest->get('data.services_title'));
        $this->assertEmpty($homeTest->get('data.consultation_title'));

        // Save blank about hero heading and overview heading
        Livewire::actingAs($user)
            ->test(AboutUsPageCMS::class)
            ->fillForm([
                'hero_heading' => null,
                'overview_heading' => null,
                'cta_heading' => null,
            ])
            ->call('save')
            ->assertHasNoErrors();

        // Re-mount AboutUsPageCMS and verify fields remain empty
        $aboutTest = Livewire::actingAs($user)->test(AboutUsPageCMS::class);
        $this->assertEmpty($aboutTest->get('data.hero_heading'));
        $this->assertEmpty($aboutTest->get('data.overview_heading'));
        $this->assertEmpty($aboutTest->get('data.cta_heading'));
    }

    /** @test */
    public function frontend_does_not_render_empty_tags_when_cms_fields_are_cleared()
    {
        $user = User::first() ?? User::factory()->create([
            'email' => 'admin@metalplusindia.com',
        ]);

        Livewire::actingAs($user)
            ->test(HomePageCMS::class)
            ->fillForm([
                'hero_badge_text' => null,
                'hero_title' => null,
                'hero_subtitle' => null,
                'hero_btn1_text' => null,
                'hero_btn2_text' => null,
                'stats_items' => [],
                'services_title' => null,
                'capability_ribbon' => [],
                'consultation_title' => null,
                'about_intro_features' => [],
            ])
            ->call('save')
            ->assertHasNoErrors();

        Cache::forget('page_content_home');
        $homeResp = $this->get('/en');
        $homeResp->assertStatus(200);

        $homeContent = $homeResp->getContent();
        // Ensure no empty <h1></h1> tag
        $this->assertDoesNotMatchRegularExpression('/<h1[^>]*>\s*<\/h1>/', $homeContent);

        Livewire::actingAs($user)
            ->test(AboutUsPageCMS::class)
            ->fillForm([
                'hero_badge_text' => null,
                'hero_heading' => null,
                'hero_description' => null,
                'overview_kicker' => null,
                'overview_heading' => null,
                'overview_paragraphs' => [],
                'overview_bullets' => [],
                'infra_items' => [],
                'clients_heading' => null,
                'cta_heading' => null,
                'cta_description' => null,
                'cta_btn1_text' => null,
                'cta_btn2_text' => null,
            ])
            ->call('save')
            ->assertHasNoErrors();

        Cache::forget('page_content_about');
        $aboutResp = $this->get('/en/about-us');
        $aboutResp->assertStatus(200);

        $aboutContent = $aboutResp->getContent();
        $this->assertDoesNotMatchRegularExpression('/<h1[^>]*>\s*<\/h1>/', $aboutContent);
    }
}
