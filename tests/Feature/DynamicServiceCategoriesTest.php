<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Cache;
use App\Models\ServiceCategory;
use App\Models\Service;
use App\Models\Page;
use App\Models\PageSection;

class DynamicServiceCategoriesTest extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();
        Cache::forget('page_content_home');
    }

    /** @test */
    public function categories_are_loaded_dynamically_from_database_on_homepage()
    {
        $response = $this->get('/en');
        $response->assertStatus(200);

        $content = $response->getContent();

        // Check that active categories from DB appear in the tabs
        $activeCategories = ServiceCategory::active()->get();
        $this->assertGreaterThan(0, $activeCategories->count());

        foreach ($activeCategories as $cat) {
            $this->assertStringContainsString('id="filter-btn-' . $cat->slug . '"', $content);
            $this->assertStringContainsString(e($cat->name), $content);
        }

        // Check "All Divisions" tab exists
        $this->assertStringContainsString('id="filter-btn-all"', $content);
        $this->assertStringContainsString('All Divisions', $content);
    }

    /** @test */
    public function newly_created_category_appears_without_code_change()
    {
        $uniqueSlug = 'test-category-' . uniqid();
        $uniqueName = 'Automated Test Division ' . uniqid();

        $newCategory = ServiceCategory::create([
            'slug' => $uniqueSlug,
            'name' => $uniqueName,
            'is_active' => true,
            'sort_order' => 99,
            'icon' => 'fa-solid fa-atom',
        ]);

        Cache::forget('page_content_home');
        $response = $this->get('/en');
        $response->assertStatus(200);

        $content = $response->getContent();
        $this->assertStringContainsString('id="filter-btn-' . $uniqueSlug . '"', $content);
        $this->assertStringContainsString(e($uniqueName), $content);
        $this->assertStringContainsString('fa-atom', $content);
    }

    /** @test */
    public function inactive_category_is_excluded_from_homepage()
    {
        $uniqueSlug = 'inactive-cat-' . uniqid();
        $uniqueName = 'Hidden Inactive Division ' . uniqid();

        ServiceCategory::create([
            'slug' => $uniqueSlug,
            'name' => $uniqueName,
            'is_active' => false,
            'sort_order' => 99,
        ]);

        Cache::forget('page_content_home');
        $response = $this->get('/en');
        $response->assertStatus(200);

        $content = $response->getContent();
        $this->assertStringNotContainsString('id="filter-btn-' . $uniqueSlug . '"', $content);
        $this->assertStringNotContainsString(e($uniqueName), $content);
    }

    /** @test */
    public function first_category_is_selected_by_default()
    {
        $firstCategory = ServiceCategory::active()->first();
        $this->assertNotNull($firstCategory);

        $response = $this->get('/en');
        $response->assertStatus(200);

        $content = $response->getContent();

        // The first category button should have the active styling in the rendered HTML
        $pattern = '/id="filter-btn-' . preg_quote($firstCategory->slug, '/') . '"[^>]*class="[^"]*bg-slate-950[^"]*text-white/';
        $this->assertMatchesRegularExpression($pattern, $content);

        // JavaScript initial call should target the first category slug
        $this->assertStringContainsString("const defaultCategory = '" . $firstCategory->slug . "';", $content);
    }

    /** @test */
    public function services_are_assigned_correct_category_attributes_and_relationships()
    {
        $response = $this->get('/en');
        $response->assertStatus(200);

        $content = $response->getContent();

        $activeServices = Service::active()->with('category')->get();
        $this->assertGreaterThan(0, $activeServices->count());

        foreach ($activeServices as $svc) {
            $catSlug = $svc->category ? $svc->category->slug : 'all';
            $this->assertStringContainsString('data-category="' . $catSlug . '"', $content);
            $this->assertStringContainsString('data-category-id="' . $svc->category_id . '"', $content);

            // Verify detail link
            $detailUrl = route('services.show', [
                'locale' => 'en',
                'category' => $catSlug,
                'service' => $svc->slug,
            ]);
            $this->assertStringContainsString(htmlspecialchars($detailUrl, ENT_QUOTES, 'UTF-8'), $content);
        }
    }

    /** @test */
    public function all_divisions_option_contains_count_of_all_active_services()
    {
        $totalActiveServices = Service::active()->count();

        $response = $this->get('/en');
        $response->assertStatus(200);

        $content = $response->getContent();

        // Check All Divisions button count badge
        $this->assertMatchesRegularExpression(
            '/id="filter-btn-all"[^>]*>.*?<span class="filter-badge[^"]*">\s*' . $totalActiveServices . '\s*<\/span>/s',
            $content
        );
    }

    /** @test */
    public function empty_category_shows_clean_empty_state_container()
    {
        // Category with 0 services
        $emptyCat = ServiceCategory::create([
            'slug' => 'zero-services-' . uniqid(),
            'name' => 'Empty Test Division ' . uniqid(),
            'is_active' => true,
            'sort_order' => 100,
        ]);

        $response = $this->get('/en');
        $response->assertStatus(200);

        $content = $response->getContent();

        // Empty state container must be present in the HTML
        $this->assertStringContainsString('id="services-empty-state"', $content);
        $this->assertStringContainsString('No Services Currently Listed in this Division', $content);
        $this->assertStringContainsString('id="filter-btn-' . $emptyCat->slug . '"', $content);

        // Badge count for empty category should be 0
        $this->assertMatchesRegularExpression(
            '/id="filter-btn-' . preg_quote($emptyCat->slug, '/') . '"[^>]*>.*?<span class="filter-badge[^"]*">\s*0\s*<\/span>/s',
            $content
        );
    }

    /** @test */
    public function existing_cms_services_visibility_toggle_continues_working()
    {
        $homePage = Page::where('slug', 'home')->first();
        $servicesSec = PageSection::where('page_id', $homePage->id)->where('section_key', 'services')->first();

        // Disable Services Section
        $servicesSec->update([
            'is_active' => false,
            'data' => array_merge($servicesSec->data ?? [], ['is_enabled' => false]),
        ]);

        Cache::forget('page_content_home');
        $response = $this->get('/en');
        $response->assertStatus(200);

        $content = $response->getContent();
        // Services section should not be rendered
        $this->assertStringNotContainsString('id="services-grid"', $content);
        $this->assertStringNotContainsString('id="filter-btn-all"', $content);

        // Re-enable
        $servicesSec->update([
            'is_active' => true,
            'data' => array_merge($servicesSec->data ?? [], ['is_enabled' => true]),
        ]);

        Cache::forget('page_content_home');
        $responseReenabled = $this->get('/en');
        $responseReenabled->assertStatus(200);

        $contentReenabled = $responseReenabled->getContent();
        $this->assertStringContainsString('id="services-grid"', $contentReenabled);
        $this->assertStringContainsString('id="filter-btn-all"', $contentReenabled);
    }
}
