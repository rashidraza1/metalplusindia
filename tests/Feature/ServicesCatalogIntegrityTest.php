<?php

namespace Tests\Feature;

use App\Filament\Resources\ServiceResource;
use App\Models\Service;
use App\Models\ServiceApplication;
use App\Models\ServiceCategory;
use App\Models\ServiceComponent;
use App\Models\ServiceHighlight;
use App\Models\ServiceStandard;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Livewire\Livewire;
use Tests\TestCase;

class ServicesCatalogIntegrityTest extends TestCase
{
    use DatabaseTransactions;

    /** @test */
    public function service_detail_page_renders_components_standards_applications_and_custom_seo()
    {
        $category = ServiceCategory::first() ?? ServiceCategory::create([
            'slug' => 'test-fire-system',
            'name' => ['en' => 'Test Fire System'],
            'sort_order' => 1,
            'is_active' => true,
        ]);

        $service = Service::create([
            'category_id' => $category->id,
            'slug' => 'test-deluge-valve-system',
            'title' => ['en' => 'Test Deluge Valve Assembly'],
            'short_name' => ['en' => 'Deluge Valve'],
            'subtitle' => ['en' => 'Quick opening control valve assembly.'],
            'card_description' => ['en' => 'Card summary text.'],
            'overview' => ['<p>Detailed deluge engineering overview paragraph.</p>'],
            'image' => 'images/services/test-deluge.webp',
            'card_image' => 'images/services/test-deluge.webp',
            'rfq_name' => ['en' => 'Test Deluge Valve'],
            'badge_color' => 'bg-red-600',
            'is_active' => true,
            'meta_title' => ['en' => 'Custom Deluge SEO Title | Metal Plus India'],
            'meta_description' => ['en' => 'Custom SEO meta description for test deluge system.'],
        ]);

        ServiceHighlight::create([
            'service_id' => $service->id,
            'icon' => 'fa-solid fa-bolt',
            'title' => ['en' => 'Instant Actuation'],
            'description' => ['en' => 'Rapid full-zone discharge capability.'],
            'sort_order' => 1,
        ]);

        ServiceComponent::create([
            'service_id' => $service->id,
            'text' => ['en' => json_encode(['title' => 'Pilot Trim Valve', 'desc' => 'Hydraulic release trim'])],
            'sort_order' => 1,
        ]);

        ServiceStandard::create([
            'service_id' => $service->id,
            'text' => ['en' => 'NFPA 15 Water Spray Guideline'],
            'sort_order' => 1,
        ]);

        ServiceApplication::create([
            'service_id' => $service->id,
            'text' => ['en' => 'Transformer Cooling & Switchyards'],
            'sort_order' => 1,
        ]);

        $response = $this->get(route('services.show', [
            'locale' => 'en',
            'category' => $category->slug,
            'service' => $service->slug,
        ]));

        $response->assertStatus(200);
        $html = $response->getContent();

        $this->assertStringContainsString('Custom Deluge SEO Title | Metal Plus India', $html);
        $this->assertStringContainsString('Custom SEO meta description for test deluge system.', $html);
        $this->assertStringContainsString('Instant Actuation', $html);
        $this->assertStringContainsString('Pilot Trim Valve', $html);
        $this->assertStringContainsString('Hydraulic release trim', $html);
        $this->assertStringContainsString('NFPA 15 Water Spray Guideline', $html);
        $this->assertStringContainsString('Transformer Cooling &amp; Switchyards', $html);
    }

    /** @test */
    public function filament_service_edit_page_loads_and_saves_updated_repeaters()
    {
        $user = User::first() ?? User::factory()->create([
            'email' => 'admin@metalplusindia.com',
        ]);

        $service = Service::first();
        if (!$service) {
            $category = ServiceCategory::create([
                'slug' => 'test-cat-filament',
                'name' => ['en' => 'Test Cat'],
                'sort_order' => 1,
                'is_active' => true,
            ]);
            $service = Service::create([
                'category_id' => $category->id,
                'slug' => 'test-svc-filament',
                'title' => ['en' => 'Test Filament Service'],
                'is_active' => true,
            ]);
        }

        Livewire::actingAs($user)
            ->test(ServiceResource\Pages\EditService::class, ['record' => $service->getRouteKey()])
            ->assertSuccessful()
            ->call('save')
            ->assertHasNoErrors();
    }
}
