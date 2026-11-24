<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\UploadedFile;
use App\Models\User;
use App\Models\HeroSlide;
use App\Models\Service;
use App\Models\ServiceCategory;
use App\Models\GalleryItem;
use App\Models\Client;
use App\Models\Page;
use App\Models\Setting;
use App\Models\ContactMessage;

class MediaUploadTest extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');

        // Clean any residual test records from prior runs
        Service::where('slug', 'like', 'test-%')->forceDelete();
        ServiceCategory::where('slug', 'cleanroom-systems')->orWhere('slug', 'test-category')->forceDelete();
        Page::where('slug', 'test-privacy')->forceDelete();
        Client::where('name', 'Defense Partner Aerospace')->forceDelete();
        HeroSlide::where('title', 'Next-Gen Metal Fabrication')->forceDelete();
        GalleryItem::where('title', 'like', '%Laser Cutting%')->orWhere('title', 'like', '%Submerged Arc%')->forceDelete();
        ContactMessage::where('email', 'rfq-tester@example.com')->forceDelete();
    }

    /** @test */
    public function it_resolves_media_urls_correctly_for_legacy_and_storage_paths()
    {
        // 1. External URL
        $external = 'https://images.unsplash.com/photo-123456';
        $this->assertEquals($external, media_url($external));

        // 2. Storage relative path
        $storagePath = 'images/services/custom-valve.png';
        Storage::disk('public')->put($storagePath, 'fake-content');
        $this->assertEquals(Storage::disk('public')->url($storagePath), media_url($storagePath));

        // 3. Legacy path
        $legacy = 'images/fire-hydrant.png';
        $this->assertNotEmpty(media_url($legacy));

        // 4. Leading slash normalization
        $withSlash = '/images/fire-hydrant.png';
        $this->assertStringNotContainsString('//images', media_url($withSlash));

        // 5. Null with fallback
        $this->assertNotEmpty(media_url(null, 'images/fire-hydrant.png'));
    }

    /** @test */
    public function it_can_upload_and_replace_service_images()
    {
        $category = ServiceCategory::firstOrCreate(
            ['slug' => 'test-category'],
            ['name' => 'Test Division', 'is_active' => true]
        );

        // Upload new image
        $file = UploadedFile::fake()->image('valve-assembly.jpg', 800, 600);
        $path = $file->store('images/services', 'public');

        $this->assertTrue(Storage::disk('public')->exists($path));

        $service = Service::create([
            'category_id' => $category->id,
            'slug' => 'test-precision-valve',
            'title' => 'Test Precision Valve',
            'subtitle' => 'High-tolerance engineering valve',
            'image' => $path,
            'is_active' => true,
        ]);

        $this->assertEquals($path, $service->image);
        $this->assertEquals(Storage::disk('public')->url($path), $service->image_url);

        // Replace image
        $newFile = UploadedFile::fake()->image('valve-v2.png', 1000, 800);
        $newPath = $newFile->store('images/services', 'public');

        $service->update(['image' => $newPath]);
        $this->assertEquals($newPath, $service->fresh()->image);
        $this->assertEquals(Storage::disk('public')->url($newPath), $service->fresh()->image_url);

        // Remove image
        Storage::disk('public')->delete($path);
        $this->assertFalse(Storage::disk('public')->exists($path));
    }

    /** @test */
    public function it_can_upload_hero_slide_video_and_poster()
    {
        $videoFile = UploadedFile::fake()->create('background.mp4', 5000, 'video/mp4');
        $posterFile = UploadedFile::fake()->image('poster.jpg', 1920, 1080);

        $videoPath = $videoFile->store('videos/hero', 'public');
        $posterPath = $posterFile->store('images/hero', 'public');

        $this->assertTrue(Storage::disk('public')->exists($videoPath));
        $this->assertTrue(Storage::disk('public')->exists($posterPath));

        $hero = HeroSlide::create([
            'title' => 'Next-Gen Metal Fabrication',
            'media_type' => 'video',
            'video_file' => $videoPath,
            'video_poster' => $posterPath,
            'is_active' => true,
        ]);

        $this->assertEquals(Storage::disk('public')->url($videoPath), $hero->video_file_url);
        $this->assertEquals(Storage::disk('public')->url($posterPath), $hero->video_poster_url);
    }

    /** @test */
    public function it_can_upload_gallery_image_and_video()
    {
        $galleryImage = UploadedFile::fake()->image('factory-floor.webp', 1200, 900);
        $imgPath = $galleryImage->store('images/gallery', 'public');

        $item = GalleryItem::create([
            'title' => 'Factory Laser Cutting Bay',
            'type' => 'image',
            'file_path' => $imgPath,
            'is_active' => true,
        ]);

        $this->assertEquals(Storage::disk('public')->url($imgPath), $item->image_url);
        $this->assertEquals($imgPath, $item->image);

        // Video item
        $galleryVideo = UploadedFile::fake()->create('welding-demo.webm', 8000, 'video/webm');
        $vidPath = $galleryVideo->store('videos/gallery', 'public');

        $videoItem = GalleryItem::create([
            'title' => 'Automated Submerged Arc Welding',
            'type' => 'video',
            'file_path' => $vidPath,
            'is_active' => true,
        ]);

        $this->assertEquals(Storage::disk('public')->url($vidPath), $videoItem->image_url);
    }

    /** @test */
    public function it_can_upload_client_logo()
    {
        $logo = UploadedFile::fake()->image('defense-partner.png', 400, 200);
        $logoPath = $logo->store('images/logos', 'public');

        $client = Client::create([
            'name' => 'Defense Partner Aerospace',
            'logo' => $logoPath,
            'is_active' => true,
        ]);

        $this->assertEquals(Storage::disk('public')->url($logoPath), $client->logo_url);
    }

    /** @test */
    public function it_can_upload_category_cover_and_page_og_image()
    {
        $cover = UploadedFile::fake()->image('category-cover.jpg', 800, 400);
        $coverPath = $cover->store('images/categories', 'public');

        $cat = ServiceCategory::create([
            'slug' => 'cleanroom-systems',
            'name' => 'Cleanroom Systems',
            'image' => $coverPath,
            'is_active' => true,
        ]);

        $this->assertEquals(Storage::disk('public')->url($coverPath), $cat->image_url);

        // Page OG Image
        $og = UploadedFile::fake()->image('og-privacy.jpg', 1200, 630);
        $ogPath = $og->store('images/pages', 'public');

        $page = Page::create([
            'slug' => 'test-privacy',
            'title' => 'Privacy Policy',
            'og_image' => $ogPath,
            'is_active' => true,
        ]);

        $this->assertEquals(Storage::disk('public')->url($ogPath), $page->og_image_url);
    }

    /** @test */
    public function it_can_store_media_setting()
    {
        $settingLogo = UploadedFile::fake()->image('header-logo.png', 300, 100);
        $logoPath = $settingLogo->store('images/settings', 'public');

        Setting::set('site_logo', $logoPath, 'branding');

        $this->assertEquals($logoPath, Setting::get('site_logo'));
        $this->assertEquals(Storage::disk('public')->url($logoPath), media_url(setting('site_logo')));
    }

    /** @test */
    public function it_can_upload_service_card_image_and_og_image()
    {
        $category = ServiceCategory::firstOrCreate(
            ['slug' => 'test-category-media'],
            ['name' => 'Fabrication Tech', 'is_active' => true]
        );

        $cardImage = UploadedFile::fake()->image('card-thumb.jpg', 600, 400);
        $ogImage = UploadedFile::fake()->image('service-social.jpg', 1200, 630);

        $cardPath = $cardImage->store('images/services', 'public');
        $ogPath = $ogImage->store('images/services', 'public');

        $service = Service::create([
            'category_id' => $category->id,
            'slug' => 'test-cnc-machining',
            'title' => 'CNC 5-Axis Machining',
            'card_image' => $cardPath,
            'og_image' => $ogPath,
            'is_active' => true,
        ]);

        $this->assertEquals(Storage::disk('public')->url($cardPath), $service->card_image_url);
        $this->assertEquals(Storage::disk('public')->url($ogPath), $service->og_image_url);
    }

    /** @test */
    public function it_can_store_rfq_attachment_document()
    {
        $doc = UploadedFile::fake()->create('engineering_spec.pdf', 1024, 'application/pdf');
        $docPath = $doc->storeAs('rfq_attachments', 'spec_101.pdf', 'public');

        $message = ContactMessage::create([
            'type' => 'rfq',
            'name' => 'Test Engineer',
            'email' => 'rfq-tester@example.com',
            'phone' => '+91 98765 43210',
            'subject' => 'RFQ for Laser Cutting',
            'message' => 'Please provide quote for mild steel cut parts',
            'attachment' => $docPath,
            'status' => 'new',
        ]);

        $this->assertTrue(Storage::disk('public')->exists($docPath));
        $this->assertEquals($docPath, $message->attachment);
        $this->assertEquals(Storage::disk('public')->url($docPath), Storage::disk('public')->url($message->attachment));
    }

    /** @test */
    public function frontend_pages_render_with_http_200_ok()
    {
        $responseHome = $this->get('/en');
        $responseHome->assertStatus(200);

        $responseAbout = $this->get('/en/about-us');
        $responseAbout->assertStatus(200);

        $responseServices = $this->get('/en/services');
        $responseServices->assertStatus(200);

        $responseGallery = $this->get('/en/gallery');
        $responseGallery->assertStatus(200);

        $responseClients = $this->get('/en/clients');
        $responseClients->assertStatus(200);
    }
}
