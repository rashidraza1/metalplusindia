<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Languages
        Schema::create('languages', function (Blueprint $table) {
            $table->id();
            $table->string('code', 10)->unique();
            $table->string('name', 50);
            $table->string('native_name', 50);
            $table->enum('direction', ['ltr', 'rtl'])->default('ltr');
            $table->string('flag', 20)->nullable();
            $table->boolean('is_default')->default(false);
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });

        // 2. Settings (Global site configuration)
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('group', 50)->default('general')->index();
            $table->string('key', 100)->unique();
            $table->json('value')->nullable();
            $table->boolean('is_public')->default(true);
            $table->timestamps();
        });

        // 3. UI Strings (Buttons, labels, static text dictionary)
        Schema::create('ui_strings', function (Blueprint $table) {
            $table->id();
            $table->string('key', 100)->unique();
            $table->json('value')->nullable();
            $table->string('group', 50)->default('general')->index();
            $table->timestamps();
        });

        // 4. Menus & Menu Items
        Schema::create('menus', function (Blueprint $table) {
            $table->id();
            $table->string('code', 50)->unique();
            $table->string('name', 100);
            $table->string('location', 50)->default('header');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('menu_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('menu_id')->constrained('menus')->cascadeOnDelete();
            $table->foreignId('parent_id')->nullable()->constrained('menu_items')->cascadeOnDelete();
            $table->json('label');
            $table->string('type', 30)->default('custom'); // route, url, service, category, page
            $table->string('url')->nullable();
            $table->string('route_name')->nullable();
            $table->unsignedBigInteger('target_id')->nullable();
            $table->boolean('open_new_tab')->default(false);
            $table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // 5. Service Categories
        Schema::create('service_categories', function (Blueprint $table) {
            $table->id();
            $table->string('slug', 100)->unique();
            $table->json('name');
            $table->json('description')->nullable();
            $table->string('icon', 100)->nullable();
            $table->string('badge_color', 50)->default('bg-teal-600');
            $table->string('image')->nullable();
            $table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // 6. Services
        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained('service_categories')->cascadeOnDelete();
            $table->string('slug', 100)->unique();
            $table->json('title');
            $table->json('short_name')->nullable();
            $table->json('subtitle')->nullable();
            $table->json('card_description')->nullable();
            $table->json('overview')->nullable(); // Multi-paragraph or rich text
            $table->string('image')->nullable(); // Main banner image
            $table->string('card_image')->nullable();
            $table->json('image_caption')->nullable();
            $table->string('external_url')->nullable();
            $table->json('rfq_name')->nullable();
            $table->string('icon', 100)->nullable();
            $table->string('badge_color', 50)->default('bg-teal-600');
            $table->boolean('is_featured')->default(false);
            $table->boolean('show_on_home')->default(true);
            $table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->json('meta_title')->nullable();
            $table->json('meta_description')->nullable();
            $table->string('og_image')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });

        // 7. Service Highlights
        Schema::create('service_highlights', function (Blueprint $table) {
            $table->id();
            $table->foreignId('service_id')->constrained('services')->cascadeOnDelete();
            $table->string('icon', 100)->default('fa-solid fa-check');
            $table->json('title');
            $table->json('description')->nullable();
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });

        // 8. Service Components
        Schema::create('service_components', function (Blueprint $table) {
            $table->id();
            $table->foreignId('service_id')->constrained('services')->cascadeOnDelete();
            $table->json('text');
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });

        // 9. Service Technical Specs (Data Matrix)
        Schema::create('service_specs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('service_id')->constrained('services')->cascadeOnDelete();
            $table->json('label');
            $table->json('value');
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });

        // 10. Service Standards & Certifications
        Schema::create('service_standards', function (Blueprint $table) {
            $table->id();
            $table->foreignId('service_id')->constrained('services')->cascadeOnDelete();
            $table->json('text');
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });

        // 11. Service Applications
        Schema::create('service_applications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('service_id')->constrained('services')->cascadeOnDelete();
            $table->json('text');
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });

        // 12. Hero Slides
        Schema::create('hero_slides', function (Blueprint $table) {
            $table->id();
            $table->json('title'); // Rich HTML allowed with highlight span
            $table->json('badge_text')->nullable();
            $table->json('description')->nullable();
            $table->json('button1_label')->nullable();
            $table->string('button1_url')->nullable();
            $table->json('button2_label')->nullable();
            $table->string('button2_url')->nullable();
            $table->string('media_type', 20)->default('video'); // video, image
            $table->string('video_file')->nullable();
            $table->string('video_poster')->nullable();
            $table->string('image')->nullable();
            $table->integer('overlay_opacity')->default(60);
            $table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // 13. Hero Mini Cards
        Schema::create('hero_mini_cards', function (Blueprint $table) {
            $table->id();
            $table->string('icon', 100);
            $table->json('title');
            $table->json('subtitle')->nullable();
            $table->string('url')->nullable();
            $table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // 14. Stats Strip
        Schema::create('stats', function (Blueprint $table) {
            $table->id();
            $table->string('value', 50);
            $table->string('suffix', 20)->nullable()->default('+');
            $table->json('label');
            $table->json('description')->nullable();
            $table->json('badge')->nullable();
            $table->json('sub_label')->nullable();
            $table->string('icon', 100)->nullable();
            $table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // 15. Pages (CMS)
        Schema::create('pages', function (Blueprint $table) {
            $table->id();
            $table->string('slug', 100)->unique();
            $table->string('template', 50)->default('default'); // home, about, gallery, contact, clients, default
            $table->json('title');
            $table->json('content')->nullable();
            $table->json('meta_title')->nullable();
            $table->json('meta_description')->nullable();
            $table->string('og_image')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // 16. Page Sections (Modular Block Builder)
        Schema::create('page_sections', function (Blueprint $table) {
            $table->id();
            $table->foreignId('page_id')->nullable()->constrained('pages')->cascadeOnDelete();
            $table->string('section_key', 50)->index();
            $table->json('title')->nullable();
            $table->json('subtitle')->nullable();
            $table->json('content')->nullable();
            $table->json('data')->nullable(); // arbitrary structured settings
            $table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // 17. Gallery Categories & Items
        Schema::create('gallery_categories', function (Blueprint $table) {
            $table->id();
            $table->string('slug', 100)->unique();
            $table->json('name');
            $table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('gallery_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->nullable()->constrained('gallery_categories')->nullOnDelete();
            $table->string('type', 20)->default('image'); // image, video, youtube
            $table->json('title')->nullable();
            $table->json('caption')->nullable();
            $table->string('file_path');
            $table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // 18. Clients
        Schema::create('clients', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('logo');
            $table->string('website')->nullable();
            $table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // 19. Contact & RFQ Messages (Enquiries Inbox)
        Schema::create('contact_messages', function (Blueprint $table) {
            $table->id();
            $table->string('type', 20)->default('contact'); // contact, rfq, proposal
            $table->string('name', 100);
            $table->string('email', 150);
            $table->string('phone', 50)->nullable();
            $table->string('company', 150)->nullable();
            $table->string('subject')->nullable();
            $table->text('message')->nullable();
            $table->foreignId('service_id')->nullable()->constrained('services')->nullOnDelete();
            $table->string('attachment')->nullable();
            $table->string('ip', 45)->nullable();
            $table->string('user_agent')->nullable();
            $table->enum('status', ['new', 'read', 'replied', 'closed'])->default('new')->index();
            $table->text('admin_notes')->nullable();
            $table->timestamp('read_at')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });

        // 20. Activity Logs
        Schema::create('activity_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('action', 100);
            $table->string('subject_type')->nullable();
            $table->unsignedBigInteger('subject_id')->nullable();
            $table->json('details')->nullable();
            $table->string('ip', 45)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('activity_logs');
        Schema::dropIfExists('contact_messages');
        Schema::dropIfExists('clients');
        Schema::dropIfExists('gallery_items');
        Schema::dropIfExists('gallery_categories');
        Schema::dropIfExists('page_sections');
        Schema::dropIfExists('pages');
        Schema::dropIfExists('stats');
        Schema::dropIfExists('hero_mini_cards');
        Schema::dropIfExists('hero_slides');
        Schema::dropIfExists('service_applications');
        Schema::dropIfExists('service_standards');
        Schema::dropIfExists('service_specs');
        Schema::dropIfExists('service_components');
        Schema::dropIfExists('service_highlights');
        Schema::dropIfExists('services');
        Schema::dropIfExists('service_categories');
        Schema::dropIfExists('menu_items');
        Schema::dropIfExists('menus');
        Schema::dropIfExists('ui_strings');
        Schema::dropIfExists('settings');
        Schema::dropIfExists('languages');
    }
};
