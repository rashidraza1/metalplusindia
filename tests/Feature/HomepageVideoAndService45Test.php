<?php

namespace Tests\Feature;

use App\Models\Page;
use App\Models\PageSection;
use App\Models\Service;
use App\Models\ServiceCategory;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class HomepageVideoAndService45Test extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();
        Cache::forget('page_content_home');
    }

    /** @test */
    public function homepage_video_renders_muted_autoplay_with_sound_toggle_and_no_dark_haze_when_no_hero_text()
    {
        $homePage = Page::getPageWithSections('home');
        $heroSec = $homePage->section('hero');

        if ($heroSec) {
            $data = $heroSec->data ?? [];
            $data['media_type'] = 'video';
            $data['badge_text'] = null;
            $data['button1_text'] = null;
            $data['button2_text'] = null;
            $heroSec->update([
                'is_active' => true,
                'title' => null,
                'subtitle' => null,
                'data' => $data,
            ]);
            Cache::forget('page_content_home');
        }

        $response = $this->get('/en');
        $response->assertStatus(200);
        $html = $response->getContent();

        // Foreground video defaults to unmuted autoplay where permitted, never falsely indicates Sound On pre-playback,
        // displays Volume 2 / Volume X icons, keeps bottom-left positioning, and enables sound cleanly after interaction if blocked
        $this->assertStringContainsString('<video id="bgMotionVideo" autoplay loop playsinline', $html);
        $this->assertSame(1, substr_count($html, 'id="heroVideoSoundToggle"'));
        $this->assertStringContainsString('bottom-3 left-3 sm:bottom-6 sm:left-6 z-30', $html);
        $this->assertStringNotContainsString('bottom-3 right-3 sm:bottom-6 sm:right-6', $html);
        $this->assertStringContainsString('id="heroVideoSoundIconOn" data-icon="volume-2"', $html);
        $this->assertStringContainsString('id="heroVideoSoundIconOff" data-icon="volume-x"', $html);
        $this->assertStringContainsString('id="heroVideoSoundPrompt"', $html);
        $this->assertStringContainsString('aria-pressed="false"', $html);
        $this->assertStringContainsString('vid.defaultMuted = false;', $html);
        $this->assertStringContainsString('vid.muted = false;', $html);
        $this->assertStringContainsString('showSoundPrompt();', $html);
        $this->assertStringContainsString('handleFirstInteraction', $html);
        $this->assertStringContainsString('hero-video-showcase', $html);
        $this->assertStringContainsString('filter: none !important;', $html);

        // Dark haze overlay classes removed when showcase video has no overlay copy
        $this->assertStringNotContainsString('bg-slate-950/30 z-10 pointer-events-none', $html);
        $this->assertStringNotContainsString('from-slate-950/70 via-transparent to-slate-950/30', $html);
    }

    /** @test */
    public function disabling_hero_section_in_cms_hides_homepage_video_and_sound_toggle()
    {
        $homePage = Page::getPageWithSections('home');
        $heroSec = $homePage->section('hero');
        $this->assertNotNull($heroSec);

        $data = $heroSec->data ?? [];
        $data['is_enabled'] = false;
        $heroSec->update([
            'is_active' => false,
            'data' => $data,
        ]);
        Cache::forget('page_content_home');

        $response = $this->get('/en');
        $response->assertStatus(200);
        $html = $response->getContent();

        $this->assertStringNotContainsString('id="bgMotionVideo"', $html);
        $this->assertStringNotContainsString('id="heroVideoSoundToggle"', $html);
    }

    /** @test */
    public function ms_industrial_tank_service_and_category_routes_render_cleanly()
    {
        $category = ServiceCategory::where('slug', 'container-services')->first()
            ?? ServiceCategory::create([
                'slug' => 'container-services',
                'name' => ['en' => 'Container Services'],
                'sort_order' => 2,
                'is_active' => true,
            ]);

        $service = Service::where('slug', 'ms-industrial-tank')->first()
            ?? Service::create([
                'category_id' => $category->id,
                'slug' => 'ms-industrial-tank',
                'title' => ['en' => 'MS Industrial Tank'],
                'short_name' => ['en' => 'MS Industrial Tank'],
                'subtitle' => ['en' => 'Heavy-duty mild steel industrial storage tank.'],
                'card_description' => ['en' => 'Custom fabricated MS industrial storage tank.'],
                'overview' => ['en' => ['Robust welded mild steel storage tank for industrial utilities.']],
                'rfq_name' => ['en' => 'MS Industrial Tank'],
                'badge_color' => 'bg-teal-600',
                'is_active' => true,
            ]);

        $this->get(route('services.index', ['locale' => 'en', 'category' => $category->slug]))
            ->assertStatus(200)
            ->assertSee($service->title);

        $this->get(route('services.show', [
            'locale' => 'en',
            'category' => $category->slug,
            'service' => $service->slug,
        ]))
            ->assertStatus(200)
            ->assertSee($service->title);
    }
}
