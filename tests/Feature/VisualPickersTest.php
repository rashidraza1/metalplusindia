<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use App\Filament\Components\IconPicker;
use App\Filament\Components\TailwindColorPicker;
use App\Models\ServiceCategory;
use App\Models\Service;
use App\Models\ServiceHighlight;
use App\Models\HeroMiniCard;
use App\Models\Stat;
use App\Models\User;

class VisualPickersTest extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();

        // Clean any residual test records from prior runs
        Service::where('slug', 'like', 'test-picker-%')->forceDelete();
        ServiceCategory::where('slug', 'like', 'test-picker-%')->forceDelete();
        HeroMiniCard::where('title', 'like', '%Test Mini Card%')->forceDelete();
        Stat::where('label', 'like', '%Test Metric%')->forceDelete();
    }

    /** @test */
    public function icon_picker_provides_comprehensive_catalog_and_searches_by_keywords()
    {
        $catalog = IconPicker::getDefaultCatalog();

        $this->assertIsArray($catalog);
        $this->assertGreaterThan(50, count($catalog));

        // Verify key engineering and safety icons exist
        $classes = array_column($catalog, 'class');
        $this->assertContains('fa-solid fa-fire-extinguisher', $classes);
        $this->assertContains('fa-solid fa-fire', $classes);
        $this->assertContains('fa-solid fa-gears', $classes);
        $this->assertContains('fa-solid fa-warehouse', $classes);
        $this->assertContains('fa-solid fa-door-open', $classes);
        $this->assertContains('fa-solid fa-database', $classes);
        $this->assertContains('fa-solid fa-screwdriver-wrench', $classes);

        // Verify keyword searchability
        $fireIcons = array_filter($catalog, function ($item) {
            return str_contains($item['keywords'], 'fire') || str_contains($item['class'], 'fire');
        });
        $this->assertNotEmpty($fireIcons);

        // Verify table column helper renders HTML with icon preview
        $column = IconPicker::tableColumn('icon', 'Icon');
        $this->assertEquals('Icon', $column->getLabel());
        $rendered = $column->formatState('fa-solid fa-fire-extinguisher');
        $this->assertStringContainsString('fa-solid fa-fire-extinguisher', (string) $rendered);
        $this->assertStringContainsString('<i class="fa-solid fa-fire-extinguisher', (string) $rendered);
    }

    /** @test */
    public function tailwind_color_picker_provides_full_standard_palette_and_resolves_hex()
    {
        $palette = TailwindColorPicker::getColorPalette();

        $this->assertIsArray($palette);
        $this->assertCount(22, $palette); // 22 standard families

        // Verify key families exist
        $this->assertArrayHasKey('teal', $palette);
        $this->assertArrayHasKey('amber', $palette);
        $this->assertArrayHasKey('red', $palette);
        $this->assertArrayHasKey('blue', $palette);
        $this->assertArrayHasKey('emerald', $palette);
        $this->assertArrayHasKey('rose', $palette);
        $this->assertArrayHasKey('slate', $palette);

        // Verify shades 50 to 950 exist for teal
        $this->assertCount(11, $palette['teal']['shades']);
        $this->assertEquals('#0d9488', $palette['teal']['shades'][600]);
        $this->assertEquals('#dc2626', $palette['red']['shades'][600]);
        $this->assertEquals('#d97706', $palette['amber']['shades'][600]);

        // Verify resolveHex method
        $this->assertEquals('#0d9488', TailwindColorPicker::resolveHex('bg-teal-600'));
        $this->assertEquals('#dc2626', TailwindColorPicker::resolveHex('bg-red-600'));
        $this->assertEquals('#f59e0b', TailwindColorPicker::resolveHex('text-amber-500'));
        $this->assertNull(TailwindColorPicker::resolveHex(null));

        // Verify table column helper
        $col = TailwindColorPicker::tableColumn('badge_color', 'Badge');
        $rendered = $col->formatState('bg-teal-600');
        $this->assertStringContainsString('bg-teal-600', (string) $rendered);
        $this->assertStringContainsString('#0d9488', (string) $rendered);
    }

    /** @test */
    public function it_persists_and_retrieves_font_awesome_icon_and_tailwind_color_in_service_category()
    {
        $category = ServiceCategory::create([
            'slug' => 'test-picker-valves',
            'name' => 'High-Pressure Valves',
            'icon' => 'fa-solid fa-fire',
            'badge_color' => 'bg-teal-600',
            'is_active' => true,
        ]);

        $this->assertEquals('fa-solid fa-fire', $category->icon);
        $this->assertEquals('bg-teal-600', $category->badge_color);

        // Reopen from database and verify persistence
        $fresh = ServiceCategory::find($category->id);
        $this->assertEquals('fa-solid fa-fire', $fresh->icon);
        $this->assertEquals('bg-teal-600', $fresh->badge_color);

        // Update with another icon and color
        $fresh->update([
            'icon' => 'fa-solid fa-gears',
            'badge_color' => 'bg-amber-600',
        ]);

        $this->assertEquals('fa-solid fa-gears', $fresh->fresh()->icon);
        $this->assertEquals('bg-amber-600', $fresh->fresh()->badge_color);
    }

    /** @test */
    public function it_persists_icon_and_color_in_service_and_highlights()
    {
        $category = ServiceCategory::firstOrCreate(
            ['slug' => 'test-picker-cat'],
            ['name' => 'Laser Division', 'is_active' => true]
        );

        $service = Service::create([
            'category_id' => $category->id,
            'slug' => 'test-picker-service',
            'title' => 'Laser Cut Components',
            'icon' => 'fa-solid fa-microchip',
            'badge_color' => 'bg-red-600',
            'is_active' => true,
        ]);

        $this->assertEquals('fa-solid fa-microchip', $service->icon);
        $this->assertEquals('bg-red-600', $service->badge_color);

        // Add highlight with icon
        $highlight = ServiceHighlight::create([
            'service_id' => $service->id,
            'title' => 'Sub-millimeter Tolerance',
            'icon' => 'fa-solid fa-gauge-high',
            'sort_order' => 1,
        ]);

        $this->assertEquals('fa-solid fa-gauge-high', $highlight->icon);
        $this->assertEquals('fa-solid fa-gauge-high', $service->fresh()->highlights->first()->icon);
    }

    /** @test */
    public function it_persists_icons_in_hero_mini_cards_and_stats()
    {
        $card = HeroMiniCard::create([
            'title' => 'Test Mini Card',
            'subtitle' => 'Turnkey Engineering',
            'icon' => 'fa-solid fa-warehouse',
            'url' => '#services',
            'is_active' => true,
        ]);

        $this->assertEquals('fa-solid fa-warehouse', $card->fresh()->icon);

        $stat = Stat::create([
            'value' => '500+',
            'label' => 'Test Metric Assemblies',
            'icon' => 'fa-solid fa-award',
            'is_active' => true,
        ]);

        $this->assertEquals('fa-solid fa-award', $stat->fresh()->icon);
    }

    /** @test */
    public function existing_seeded_icons_and_colors_remain_compatible()
    {
        // Category existing values
        $fireCat = ServiceCategory::where('slug', 'fire')->first();
        if ($fireCat) {
            $this->assertEquals('fa-solid fa-fire-extinguisher', $fireCat->icon);
            $this->assertEquals('bg-red-600', $fireCat->badge_color);
            $this->assertEquals('#dc2626', TailwindColorPicker::resolveHex($fireCat->badge_color));
        }

        // Service existing values
        $hydrant = Service::where('slug', 'fire-hydrant')->first();
        if ($hydrant) {
            $this->assertEquals('fa-solid fa-fire-extinguisher', $hydrant->icon);
            $this->assertEquals('bg-red-600', $hydrant->badge_color);
        }
    }

    /** @test */
    public function frontend_pages_render_with_icons_and_badge_colors()
    {
        $response = $this->get('/en');
        $response->assertStatus(200);

        // Verify HTML contains FontAwesome icon classes
        $content = $response->getContent();
        $this->assertStringContainsString('fa-solid', $content);
        $this->assertStringContainsString('fa-fire-extinguisher', $content);

        // Verify service details page renders
        $serviceResponse = $this->get('/en/services/fire/fire-hydrant');
        $serviceResponse->assertStatus(200);
        $svcContent = $serviceResponse->getContent();
        $this->assertStringContainsString('bg-red-600', $svcContent);
    }

    /** @test */
    public function it_can_render_filament_resource_forms_with_icon_and_color_pickers()
    {
        $user = User::first() ?? User::factory()->create([
            'email' => 'admin@metalplusindia.com',
        ]);

        \Livewire\Livewire::actingAs($user)
            ->test(\App\Filament\Resources\ServiceCategoryResource\Pages\CreateServiceCategory::class)
            ->assertSuccessful()
            ->assertSee('Category Icon')
            ->assertSee('Badge Color Class');

        \Livewire\Livewire::actingAs($user)
            ->test(\App\Filament\Resources\HeroMiniCardResource\Pages\CreateHeroMiniCard::class)
            ->assertSuccessful()
            ->assertSee('FontAwesome Icon');

        \Livewire\Livewire::actingAs($user)
            ->test(\App\Filament\Resources\StatResource\Pages\CreateStat::class)
            ->assertSuccessful()
            ->assertSee('FontAwesome Icon');
    }
}
