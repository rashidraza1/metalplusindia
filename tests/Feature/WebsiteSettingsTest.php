<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\UploadedFile;
use App\Models\Setting;
use App\Models\User;
use Livewire\Livewire;
use App\Filament\Pages\WebsiteSettings;

class WebsiteSettingsTest extends TestCase
{
    use DatabaseTransactions;

    protected User $user;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');

        $this->user = User::first() ?? User::factory()->create([
            'email' => 'admin@metalplusindia.com',
        ]);
    }

    /** @test */
    public function website_settings_page_can_be_rendered()
    {
        $response = $this->actingAs($this->user)->get('/admin/website-settings');
        $response->assertStatus(200);
        $response->assertSee('Website Settings');
        $response->assertSee('Header / Branding');
    }

    /** @test */
    public function website_settings_can_upload_new_logo_and_header_title()
    {
        $uniqueTitle = 'METAL TEST ' . uniqid();
        $fakeLogo = UploadedFile::fake()->image('brand-logo.png', 400, 100);

        Livewire::actingAs($this->user)
            ->test(WebsiteSettings::class)
            ->assertSuccessful()
            ->fillForm([
                'site_logo' => $fakeLogo,
                'header_title' => $uniqueTitle,
            ])
            ->call('save')
            ->assertHasNoErrors();

        $savedLogo = Setting::get('site_logo');
        $this->assertNotEmpty($savedLogo);
        $this->assertStringStartsWith('images/settings/', $savedLogo);
        $this->assertTrue(Storage::disk('public')->exists($savedLogo));
        $this->assertEquals($uniqueTitle, Setting::get('header_title'));
    }

    /** @test */
    public function header_title_is_optional_and_clearing_it_does_not_restore_default()
    {
        // 1. Initial save with title
        Setting::set('header_title', 'Initial Brand Title', 'branding');

        // 2. Clear title via form
        Livewire::actingAs($this->user)
            ->test(WebsiteSettings::class)
            ->assertSuccessful()
            ->fillForm([
                'header_title' => '',
            ])
            ->call('save')
            ->assertHasNoErrors();

        // Stored value should be empty / null
        $this->assertNull(Setting::get('header_title'));
        $this->assertNull(setting('header_title'));

        // 3. Re-mount page and confirm default is not automatically restored
        $component = Livewire::actingAs($this->user)
            ->test(WebsiteSettings::class)
            ->assertSuccessful();

        $this->assertEmpty($component->get('data.header_title'));
    }

    /** @test */
    public function frontend_header_displays_configured_title_when_present()
    {
        $customTitle = 'SPECIALTY METAL WORKS ' . uniqid();
        Setting::set('header_title', $customTitle, 'branding');

        $response = $this->get('/en');
        $response->assertStatus(200);
        $response->assertSee($customTitle);
    }

    /** @test */
    public function frontend_header_omits_title_element_when_title_is_blank()
    {
        Setting::set('header_title', '', 'branding');

        $response = $this->get('/en');
        $response->assertStatus(200);

        // Header Title element should not appear
        $this->assertStringNotContainsString('text-xl sm:text-2xl font-black tracking-tight text-slate-950', $response->getContent());
        // Default text should not appear
        $this->assertStringNotContainsString('METAL PLUS</span>', $response->getContent());
    }

    /** @test */
    public function existing_logo_is_preserved_when_only_title_is_updated()
    {
        $existingLogo = 'images/settings/preserved-logo.png';
        Storage::disk('public')->put($existingLogo, 'fake-logo-data');
        Setting::set('site_logo', $existingLogo, 'branding');

        Livewire::actingAs($this->user)
            ->test(WebsiteSettings::class)
            ->assertSuccessful()
            ->fillForm([
                'header_title' => 'Updated Title Only',
            ])
            ->call('save')
            ->assertHasNoErrors();

        $this->assertEquals($existingLogo, Setting::get('site_logo'));
        $this->assertEquals('Updated Title Only', Setting::get('header_title'));
    }
}
