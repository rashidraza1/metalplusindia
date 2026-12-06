<?php

namespace Tests\Feature;

use App\Filament\Pages\HomePageCMS;
use App\Filament\Resources\HeroSlideResource\Pages\EditHeroSlide;
use App\Models\HeroSlide;
use App\Models\Page;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class HeroVideoPosterCmsTest extends TestCase
{
    use DatabaseTransactions;

    protected User $user;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
        Cache::forget('page_content_home');

        $this->user = User::first() ?? User::factory()->create([
            'email' => 'admin@metalplusindia.com',
        ]);
    }

    /** @test */
    public function home_page_cms_renders_hero_video_poster_image_field_and_hero_slide_defers_to_canonical_source()
    {
        $response = $this->actingAs($this->user)->get('/admin/home-page-c-m-s');
        $response->assertStatus(200);
        $response->assertSee('Hero Video Poster Image');

        $slide = HeroSlide::first() ?? HeroSlide::create([
            'title' => ['en' => 'Hero Slide'],
            'media_type' => 'video',
            'is_active' => true,
            'sort_order' => 1,
        ]);

        Livewire::actingAs($this->user)
            ->test(EditHeroSlide::class, ['record' => $slide->getRouteKey()])
            ->assertSuccessful()
            ->assertSee('Managed centrally in Home Page CMS')
            ->assertDontSee('data.video_poster');
    }

    /** @test */
    public function admin_can_upload_preview_replace_preserve_and_remove_hero_video_poster_with_cache_invalidation()
    {
        $originalVideo = 'videos/hero/existing-hero.mp4';
        Storage::disk('public')->put($originalVideo, 'fake-mp4-stream');

        $homePage = Page::getPageWithSections('home');
        $heroSec = $homePage->section('hero');
        $data = $heroSec->data ?? [];
        $data['is_enabled'] = true;
        $data['media_type'] = 'video';
        $data['video_file'] = $originalVideo;
        $heroSec->update(['is_active' => true, 'data' => $data]);

        if ($primarySlide = HeroSlide::first()) {
            $primarySlide->update(['video_file' => $originalVideo]);
        }

        // Warm page_content_home cache before updating poster (do not manually forget after save)
        $this->get('/en')->assertStatus(200);

        // 1. Upload initial WebP poster in Home Page CMS
        $firstPoster = UploadedFile::fake()->image('hero-poster-one.webp', 1280, 720);

        Livewire::actingAs($this->user)
            ->test(HomePageCMS::class)
            ->assertSuccessful()
            ->fillForm([
                'hero_media_type' => 'video',
                'hero_video_poster' => $firstPoster,
            ])
            ->call('save')
            ->assertHasNoErrors();

        $heroSecAfterUpload = Page::where('slug', 'home')->first()->section('hero');
        $firstPath = $heroSecAfterUpload->getSetting('video_poster');

        $this->assertNotEmpty($firstPath);
        $this->assertStringStartsWith('images/hero/', $firstPath);
        $this->assertTrue(Storage::disk('public')->exists($firstPath));
        $this->assertSame($originalVideo, $heroSecAfterUpload->getSetting('video_file'));
        $this->assertSame($firstPath, HeroSlide::first()?->video_poster);

        // Re-mount confirms uploaded poster preview path is loaded on edit screen
        $remounted = Livewire::actingAs($this->user)
            ->test(HomePageCMS::class)
            ->assertSuccessful();
        $this->assertContains($firstPath, array_values((array) $remounted->get('data.hero_video_poster')));

        // Immediate GET /en (without manual Cache::forget) proves cache was invalidated
        $homeResp1 = $this->get('/en');
        $homeResp1->assertStatus(200);
        $html1 = $homeResp1->getContent();
        $this->assertStringContainsString('poster="' . Storage::disk('public')->url($firstPath) . '"', $html1);
        $this->assertStringContainsString('<video id="bgMotionVideo" autoplay loop playsinline', $html1);
        $this->assertStringContainsString('id="heroVideoSoundToggle"', $html1);
        $this->assertStringContainsString(media_url($originalVideo), $html1);
        $this->assertStringNotContainsString(storage_path(), $html1);

        // 2. Edit unrelated field without changing poster -> previously uploaded poster is preserved
        $remounted
            ->fillForm([
                'services_display_limit' => 9,
            ])
            ->call('save')
            ->assertHasNoErrors();

        $this->assertSame($firstPath, Page::where('slug', 'home')->first()->section('hero')->getSetting('video_poster'));
        $this->assertTrue(Storage::disk('public')->exists($firstPath));

        // 3. Replace with a new PNG poster -> homepage cache updates and old file is cleaned up
        $secondPoster = UploadedFile::fake()->image('hero-poster-two.png', 1280, 720);

        Livewire::actingAs($this->user)
            ->test(HomePageCMS::class)
            ->set('data.hero_video_poster', [])
            ->fillForm([
                'hero_media_type' => 'video',
                'hero_video_poster' => $secondPoster,
            ])
            ->call('save')
            ->assertHasNoErrors();

        $secondPath = Page::where('slug', 'home')->first()->section('hero')->getSetting('video_poster');
        $this->assertNotEmpty($secondPath);
        $this->assertNotSame($firstPath, $secondPath);
        $this->assertTrue(Storage::disk('public')->exists($secondPath));
        $this->assertFalse(Storage::disk('public')->exists($firstPath));
        $this->assertSame($secondPath, HeroSlide::first()?->video_poster);

        $homeResp2 = $this->get('/en');
        $homeResp2->assertStatus(200);
        $this->assertStringContainsString('poster="' . Storage::disk('public')->url($secondPath) . '"', $homeResp2->getContent());

        // 4. Remove poster image -> homepage falls back safely even if another HeroSlide holds a stale poster
        HeroSlide::create([
            'title' => ['en' => 'Secondary Stale Slide'],
            'media_type' => 'video',
            'video_poster' => 'images/hero/stale-secondary-poster.jpg',
            'is_active' => true,
            'sort_order' => -1,
        ]);

        Livewire::actingAs($this->user)
            ->test(HomePageCMS::class)
            ->fillForm([
                'hero_media_type' => 'video',
                'hero_video_poster' => null,
            ])
            ->call('save')
            ->assertHasNoErrors();

        $this->assertNull(Page::where('slug', 'home')->first()->section('hero')->getSetting('video_poster'));
        $this->assertNull(HeroSlide::first()?->video_poster);
        $this->assertFileExists(public_path('images/fire-hydrant.png'));

        $homeResp3 = $this->get('/en');
        $homeResp3->assertStatus(200);
        $html3 = $homeResp3->getContent();
        $this->assertStringContainsString('poster="' . asset('images/fire-hydrant.png') . '"', $html3);
        $this->assertStringNotContainsString('stale-secondary-poster.jpg', $html3);
    }

    /** @test */
    public function saving_home_page_cms_preserves_seeded_public_video_path_outside_storage_disk()
    {
        $legacyVideo = 'video/RR-PLAST-FRONT-PAGE-SLIDE-DESKTOP.mp4';
        $this->assertFileExists(public_path($legacyVideo));
        $this->assertFalse(Storage::disk('public')->exists($legacyVideo));

        $homePage = Page::getPageWithSections('home');
        $heroSec = $homePage->section('hero');
        $data = $heroSec->data ?? [];
        $data['is_enabled'] = true;
        $data['media_type'] = 'video';
        $data['video_file'] = $legacyVideo;
        $heroSec->update(['is_active' => true, 'data' => $data]);

        if ($primarySlide = HeroSlide::first()) {
            $primarySlide->update(['video_file' => $legacyVideo]);
        }

        // Upload a custom poster without re-uploading the legacy video
        $poster = UploadedFile::fake()->image('legacy-video-poster.jpg', 1280, 720);

        Livewire::actingAs($this->user)
            ->test(HomePageCMS::class)
            ->assertSuccessful()
            ->fillForm([
                'hero_media_type' => 'video',
                'hero_video_poster' => $poster,
            ])
            ->call('save')
            ->assertHasNoErrors();

        $updatedHeroSec = Page::where('slug', 'home')->first()->section('hero');
        $this->assertSame($legacyVideo, $updatedHeroSec->getSetting('video_file'));
        $this->assertSame($legacyVideo, HeroSlide::first()?->video_file);

        $response = $this->get('/en');
        $response->assertStatus(200);
        $this->assertStringContainsString('src="' . asset($legacyVideo) . '"', $response->getContent());
    }

    /** @test */
    public function empty_or_missing_poster_safely_falls_back_to_default_fire_hydrant_image()
    {
        $homePage = Page::getPageWithSections('home');
        $heroSec = $homePage->section('hero');
        $data = $heroSec->data ?? [];
        $data['media_type'] = 'video';
        $data['video_poster'] = 'images/hero/nonexistent-deleted-poster.webp';
        $heroSec->update(['is_active' => true, 'data' => $data]);

        Cache::forget('page_content_home');

        $response = $this->get('/en');
        $response->assertStatus(200);
        $html = $response->getContent();

        $this->assertStringContainsString('poster="' . asset('images/fire-hydrant.png') . '"', $html);
        $this->assertStringNotContainsString('nonexistent-deleted-poster.webp', $html);
    }

    /** @test */
    public function hero_video_poster_rejects_unsupported_file_types_and_oversized_uploads()
    {
        $badFile = UploadedFile::fake()->create('document.pdf', 200, 'application/pdf');

        Livewire::actingAs($this->user)
            ->test(HomePageCMS::class)
            ->fillForm([
                'hero_media_type' => 'video',
                'hero_video_poster' => $badFile,
            ])
            ->call('save')
            ->assertHasErrors(['data.hero_video_poster']);

        $oversizedImage = UploadedFile::fake()->create('huge-poster.jpg', 6000, 'image/jpeg');

        Livewire::actingAs($this->user)
            ->test(HomePageCMS::class)
            ->fillForm([
                'hero_media_type' => 'video',
                'hero_video_poster' => $oversizedImage,
            ])
            ->call('save')
            ->assertHasErrors(['data.hero_video_poster']);
    }
}
