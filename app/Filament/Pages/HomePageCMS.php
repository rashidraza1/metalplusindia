<?php

namespace App\Filament\Pages;

use Filament\Pages\Page as FilamentPage;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Form;
use Filament\Forms;
use Filament\Notifications\Notification;
use Filament\Actions\Action;
use App\Models\Page;
use App\Models\PageSection;
use App\Models\HeroSlide;
use App\Filament\Components\MediaUpload;
use App\Filament\Components\IconPicker;

class HomePageCMS extends FilamentPage implements HasForms
{
    use InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-home';
    protected static ?string $navigationGroup = 'Homepage & Content';
    protected static ?string $navigationLabel = 'Home Page CMS';
    protected static ?string $title = 'Home Page CMS';
    protected static ?int $navigationSort = 2;
    protected static string $view = 'filament.pages.home-page-cms';

    public ?array $data = [];

    public function mount(): void
    {
        $page = Page::getPageWithSections('home');
        $hero = $page->section('hero');
        $stats = $page->section('stats');
        $services = $page->section('services');
        $consultation = $page->section('consultation');
        $aboutIntro = $page->section('about_intro');

        $heroExists = $hero !== null;
        $statsExists = $stats !== null;
        $servicesExists = $services !== null;
        $consultationExists = $consultation !== null;
        $aboutIntroExists = $aboutIntro !== null;

        $this->form->fill([
            // SEO
            'meta_title' => $page->meta_title,
            'meta_description' => $page->meta_description,
            'og_image' => $page->og_image,

            // Hero
            'hero_is_enabled' => $hero?->isEnabled() ?? true,
            'hero_is_active' => $hero?->isEnabled() ?? true,
            'hero_badge_text' => $heroExists ? $hero->getSetting('badge_text') : 'LIVE AUTOMATED MANUFACTURING',
            'hero_badge_icon' => $heroExists ? $hero->getSetting('badge_icon') : 'fa-solid fa-circle-dot',
            'hero_title' => $heroExists ? $hero->title : 'Advanced Metal Fabrication & Turnkey Fire Protection',
            'hero_description' => $heroExists ? $hero->subtitle : 'Premier heavy engineering and certified manufacturing for critical infrastructure.',
            'hero_media_type' => $heroExists ? ($hero->getSetting('media_type') ?: 'video') : 'video',
            'hero_video_file' => $heroExists ? static::resolveEditableDiskPath($hero->getSetting('video_file')) : null,
            'hero_video_poster' => $heroExists ? static::resolveEditableDiskPath($hero->getSetting('video_poster')) : null,
            'hero_image' => $heroExists ? $hero->getSetting('image') : 'images/fire-hydrant.png',
            'hero_button1_text' => $heroExists ? $hero->getSetting('button1_text') : 'Explore Services',
            'hero_button1_url' => $heroExists ? $hero->getSetting('button1_url') : '#services',
            'hero_button2_text' => $heroExists ? $hero->getSetting('button2_text') : 'Quick RFQ',
            'hero_button2_url' => $heroExists ? $hero->getSetting('button2_url') : '#contact',

            // Stats
            'stats_is_enabled' => $stats?->isEnabled() ?? true,
            'stats_is_active' => $stats?->isEnabled() ?? true,
            'stats_kicker' => $statsExists ? $stats->getSetting('kicker') : 'PROVEN INDUSTRIAL BENCHMARKS & VERIFIED TRACK RECORD',
            'stats_items' => $stats?->getSetting('items', []),

            // Services
            'services_is_enabled' => $services?->isEnabled() ?? true,
            'services_is_active' => $services?->isEnabled() ?? true,
            'services_badge_text' => $servicesExists ? $services->getSetting('badge_text') : 'PREMIER DESTINATION FOR ADVANCED METAL FABRICATION, FIRE PROTECTION & INDUSTRIAL AUTOMATION',
            'services_title' => $servicesExists ? $services->title : 'Specialized Industrial Services & Turnkey Solutions',
            'services_title_highlight' => $servicesExists ? $services->getSetting('title_highlight') : 'Services & Turnkey Solutions',
            'services_portal_label' => $servicesExists ? $services->getSetting('portal_label') : 'Official Portal:',
            'services_portal_text' => $servicesExists ? $services->getSetting('portal_text') : 'metalplusindia.com',
            'services_portal_url' => $servicesExists ? $services->getSetting('portal_url') : 'https://metalplusindia.com/',
            'services_display_limit' => $servicesExists ? $services->getSetting('display_limit') : 9,
            'capability_ribbon' => $services?->getSetting('capability_ribbon', []),

            // Consultation
            'consultation_is_enabled' => $consultation?->isEnabled() ?? true,
            'consultation_is_active' => $consultation?->isEnabled() ?? true,
            'consultation_badge_text' => $consultationExists ? $consultation->getSetting('badge_text') : 'Direct Engineering Consultation Desk',
            'consultation_badge_icon' => $consultationExists ? $consultation->getSetting('badge_icon') : 'fa-solid fa-headset',
            'consultation_title' => $consultationExists ? $consultation->title : 'Need Custom Drawings or Immediate RFQ Estimation?',
            'consultation_description' => $consultationExists ? $consultation->subtitle : 'Our engineering cell in Indore reviews blueprints (.dwg, .step, .pdf) for rolling shutters, certified fire doors, pressure vessels, and specialized piping networks with direct factory quotations.',
            'consultation_rfq_btn_text' => $consultationExists ? $consultation->getSetting('rfq_btn_text') : 'Request Fast Quote',
            'consultation_phone' => $consultationExists ? $consultation->getSetting('phone') : '+91 93024 55550',
            'consultation_whatsapp' => $consultationExists ? $consultation->getSetting('whatsapp') : '+91 93024 55550',

            // About Intro
            'about_intro_is_enabled' => $aboutIntro?->isEnabled() ?? true,
            'about_intro_is_active' => $aboutIntro?->isEnabled() ?? true,
            'about_intro_badge' => $aboutIntroExists ? $aboutIntro->getSetting('badge') : 'About Metal Plus India',
            'about_intro_heading' => $aboutIntroExists ? $aboutIntro->title : 'Your Trusted Partner in Engineered Metal Solutions',
            'about_intro_description' => $aboutIntroExists ? $aboutIntro->content : 'Metal Plus India has built an industrial reputation for manufacturing excellence, integrating advanced CNC machinery, specialized stamping presses, and rigorous laboratory quality checks.',
            'about_intro_features' => $aboutIntro?->getSetting('features', []),
            'about_intro_proposal_title' => $aboutIntroExists ? $aboutIntro->getSetting('proposal_title') : 'Request a Custom Proposal',
            'about_intro_proposal_subtitle' => $aboutIntroExists ? $aboutIntro->getSetting('proposal_subtitle') : 'Send us your technical drawings (.dwg, .dxf, .step, .pdf) for instant quotation.',
            'about_intro_proposal_button_text' => $aboutIntroExists ? $aboutIntro->getSetting('proposal_button_text') : 'Send Inquiry',
        ]);
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Tabs::make('Home Page CMS')
                    ->tabs([
                        // Tab 1: Hero Section
                        Forms\Components\Tabs\Tab::make('Hero Section')
                            ->icon('heroicon-o-presentation-chart-bar')
                            ->schema([
                                Forms\Components\Toggle::make('hero_is_enabled')
                                    ->label('Show Hero Section on Website')
                                    ->default(true)
                                    ->helperText('Enable to display this section on the frontend.')
                                    ->columnSpanFull(),

                                Forms\Components\Section::make('Hero Headlines & Call to Action')
                                    ->schema([
                                        Forms\Components\TextInput::make('hero_badge_text')
                                            ->label('Live Status Pill Text')
                                            ->nullable()
                                            ->placeholder('e.g. LIVE AUTOMATED MANUFACTURING')
                                            ->maxLength(100),

                                        IconPicker::make('hero_badge_icon')
                                            ->label('Status Pill Icon'),

                                        Forms\Components\TextInput::make('hero_title')
                                            ->label('Main H1 Headline')
                                            ->nullable()
                                            ->maxLength(200)
                                            ->columnSpanFull(),

                                        Forms\Components\Textarea::make('hero_description')
                                            ->label('Hero Description / Subtitle')
                                            ->nullable()
                                            ->rows(2)
                                            ->columnSpanFull(),

                                        Forms\Components\TextInput::make('hero_button1_text')
                                            ->label('Primary Button Label')
                                            ->nullable()
                                            ->placeholder('Explore Services'),

                                        Forms\Components\TextInput::make('hero_button1_url')
                                            ->label('Primary Button URL')
                                            ->nullable()
                                            ->placeholder('#services'),

                                        Forms\Components\TextInput::make('hero_button2_text')
                                            ->label('Secondary Button Label')
                                            ->nullable()
                                            ->placeholder('Quick RFQ'),

                                        Forms\Components\TextInput::make('hero_button2_url')
                                            ->label('Secondary Button URL')
                                            ->nullable()
                                            ->placeholder('#contact'),
                                    ])->columns(2),

                                Forms\Components\Section::make('Background Media')
                                    ->schema([
                                        Forms\Components\Select::make('hero_media_type')
                                            ->options([
                                                'video' => 'MP4 Video (Autoplay)',
                                                'image' => 'Static Image Banner',
                                            ])
                                            ->default('video')
                                            ->live(),

                                        MediaUpload::video('hero_video_file', 'videos/hero')
                                            ->label('Hero Background Video (MP4 / WebM)')
                                            ->visible(fn (Forms\Get $get) => $get('hero_media_type') === 'video')
                                            ->columnSpanFull(),

                                        MediaUpload::image('hero_video_poster', 'images/hero')
                                            ->label('Hero Video Poster Image')
                                            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                                            ->maxSize(5120)
                                            ->imagePreviewHeight('180')
                                            ->nullable()
                                            ->helperText('Optional preview image displayed before video playback starts. Supports JPG, JPEG, PNG, and WebP (max 5MB). Leave empty to use the default Fire Hydrant poster.')
                                            ->visible(fn (Forms\Get $get) => $get('hero_media_type') === 'video')
                                            ->columnSpanFull(),

                                        MediaUpload::image('hero_image', 'images/hero')
                                            ->label('Static Hero Image Banner')
                                            ->visible(fn (Forms\Get $get) => $get('hero_media_type') === 'image')
                                            ->columnSpanFull(),
                                    ]),
                            ]),

                        // Tab 2: Statistics Strip
                        Forms\Components\Tabs\Tab::make('Statistics Strip')
                            ->icon('heroicon-o-chart-bar')
                            ->schema([
                                Forms\Components\Toggle::make('stats_is_enabled')
                                    ->label('Show Statistics Section on Website')
                                    ->default(true)
                                    ->helperText('Enable to display this section on the frontend.')
                                    ->columnSpanFull(),

                                Forms\Components\TextInput::make('stats_kicker')
                                    ->label('Top Kicker Badge Text')
                                    ->nullable()
                                    ->placeholder('PROVEN INDUSTRIAL BENCHMARKS & VERIFIED TRACK RECORD')
                                    ->maxLength(150)
                                    ->columnSpanFull(),

                                Forms\Components\Repeater::make('stats_items')
                                    ->label('Custom Counter Overrides (Optional)')
                                    ->helperText('Leave empty to automatically display all active stats from the Stats Catalog.')
                                    ->schema([
                                        Forms\Components\TextInput::make('value')
                                            ->label('Number / Metric')
                                            ->nullable()
                                            ->placeholder('25+'),
                                        Forms\Components\TextInput::make('label')
                                            ->label('Title Label')
                                            ->nullable()
                                            ->placeholder('Years of Excellence'),
                                        Forms\Components\TextInput::make('sublabel')
                                            ->label('Supporting Text')
                                            ->nullable()
                                            ->placeholder('Over two decades of precision metal engineering...'),
                                        Forms\Components\TextInput::make('badge')
                                            ->label('Corner Tag')
                                            ->nullable()
                                            ->placeholder('Since 1999'),
                                        IconPicker::make('icon')
                                            ->label('Counter Icon'),
                                        Forms\Components\TextInput::make('footer_text')
                                            ->label('Footer Check Text')
                                            ->nullable()
                                            ->placeholder('Central Indore HQ'),
                                        Forms\Components\TextInput::make('footer_est')
                                            ->label('Footer Est Text')
                                            ->nullable()
                                            ->placeholder('EST. 1999'),
                                    ])
                                    ->columns(2)
                                    ->collapsible()
                                    ->collapsed()
                                    ->columnSpanFull(),
                            ]),

                        // Tab 3: Services & Pillars
                        Forms\Components\Tabs\Tab::make('Services & Pillars')
                            ->icon('heroicon-o-wrench-screwdriver')
                            ->schema([
                                Forms\Components\Toggle::make('services_is_enabled')
                                    ->label('Show Services & Pillars Section on Website')
                                    ->default(true)
                                    ->helperText('Enable to display this section on the frontend.')
                                    ->columnSpanFull(),

                                Forms\Components\Section::make('Section Headings & Official Reference')
                                    ->schema([
                                        Forms\Components\TextInput::make('services_badge_text')
                                            ->label('Top Authority Badge')
                                            ->nullable()
                                            ->maxLength(200)
                                            ->columnSpanFull(),

                                        Forms\Components\TextInput::make('services_title')
                                            ->label('Main Section Heading')
                                            ->nullable()
                                            ->maxLength(200),

                                        Forms\Components\TextInput::make('services_title_highlight')
                                            ->label('Gradient Highlight Text')
                                            ->nullable()
                                            ->maxLength(100),

                                        Forms\Components\TextInput::make('services_portal_label')
                                            ->label('Portal Reference Label')
                                            ->nullable()
                                            ->default('Official Portal:'),

                                        Forms\Components\TextInput::make('services_portal_text')
                                            ->label('Portal Domain Text')
                                            ->nullable()
                                            ->default('metalplusindia.com'),

                                        Forms\Components\TextInput::make('services_portal_url')
                                            ->label('Portal Link URL')
                                            ->nullable()
                                            ->default('https://metalplusindia.com/'),

                                        Forms\Components\TextInput::make('services_display_limit')
                                            ->label('Services Display Limit')
                                            ->numeric()
                                            ->nullable()
                                            ->default(9)
                                            ->helperText('Maximum number of service cards to display on the homepage grid.'),
                                    ])->columns(2),

                                Forms\Components\Section::make('4-Pillar Capability Ribbon')
                                    ->description('Configure the key highlight cards displayed above the service division tabs.')
                                    ->schema([
                                        Forms\Components\Repeater::make('capability_ribbon')
                                            ->label('Capability Pillars')
                                            ->schema([
                                                IconPicker::make('icon')
                                                    ->label('Pillar Icon'),
                                                Forms\Components\TextInput::make('title')
                                                    ->label('Pillar Title')
                                                    ->nullable(),
                                                Forms\Components\TextInput::make('description')
                                                    ->label('Brief Specification')
                                                    ->nullable(),
                                                Forms\Components\Select::make('accent_color')
                                                    ->label('Color Accent')
                                                    ->options([
                                                        'teal' => 'Teal (Brand)',
                                                        'red' => 'Red (Fire Safety)',
                                                        'amber' => 'Amber (Automation)',
                                                        'cyan' => 'Cyan (Tanks & Vessels)',
                                                    ])
                                                    ->default('teal'),
                                            ])
                                            ->columns(2)
                                            ->collapsible()
                                            ->columnSpanFull(),
                                    ]),
                            ]),

                        // Tab 4: Consultation Desk
                        Forms\Components\Tabs\Tab::make('Consultation Desk')
                            ->icon('heroicon-o-chat-bubble-left-right')
                            ->schema([
                                Forms\Components\Toggle::make('consultation_is_enabled')
                                    ->label('Show Consultation Desk Section on Website')
                                    ->default(true)
                                    ->helperText('Enable to display this section on the frontend.')
                                    ->columnSpanFull(),

                                Forms\Components\TextInput::make('consultation_badge_text')
                                    ->label('Pill Badge Text')
                                    ->nullable()
                                    ->maxLength(100),

                                IconPicker::make('consultation_badge_icon')
                                    ->label('Badge Icon'),

                                Forms\Components\TextInput::make('consultation_title')
                                    ->label('Heading')
                                    ->nullable()
                                    ->maxLength(200)
                                    ->columnSpanFull(),

                                Forms\Components\Textarea::make('consultation_description')
                                    ->label('Description')
                                    ->nullable()
                                    ->rows(3)
                                    ->columnSpanFull(),

                                Forms\Components\TextInput::make('consultation_rfq_btn_text')
                                    ->label('Fast Quote Button Text')
                                    ->nullable()
                                    ->default('Request Fast Quote'),

                                Forms\Components\TextInput::make('consultation_phone')
                                    ->label('Direct Phone Display')
                                    ->nullable()
                                    ->placeholder('+91 93024 55550'),

                                Forms\Components\TextInput::make('consultation_whatsapp')
                                    ->label('WhatsApp Number')
                                    ->nullable()
                                    ->placeholder('+91 93024 55550'),
                            ])->columns(2),

                        // Tab 5: About & Proposal
                        Forms\Components\Tabs\Tab::make('About & Proposal')
                            ->icon('heroicon-o-building-office-2')
                            ->schema([
                                Forms\Components\Toggle::make('about_intro_is_enabled')
                                    ->label('Show About & Proposal Section on Website')
                                    ->default(true)
                                    ->helperText('Enable to display this section on the frontend.')
                                    ->columnSpanFull(),

                                Forms\Components\Section::make('Left Column: Company Story & Features')
                                    ->schema([
                                        Forms\Components\TextInput::make('about_intro_badge')
                                            ->label('Top Kicker Badge')
                                            ->nullable()
                                            ->default('About Metal Plus India'),

                                        Forms\Components\TextInput::make('about_intro_heading')
                                            ->label('Section Heading')
                                            ->nullable()
                                            ->maxLength(200),

                                        Forms\Components\Textarea::make('about_intro_description')
                                            ->label('Intro Story Paragraph')
                                            ->nullable()
                                            ->rows(3)
                                            ->columnSpanFull(),

                                        Forms\Components\Repeater::make('about_intro_features')
                                            ->label('Feature Highlight Boxes')
                                            ->schema([
                                                Forms\Components\TextInput::make('title')
                                                    ->label('Feature Title')
                                                    ->nullable(),
                                                Forms\Components\TextInput::make('description')
                                                    ->label('Feature Description')
                                                    ->nullable(),
                                                Forms\Components\Select::make('accent_color')
                                                    ->label('Border Color')
                                                    ->options([
                                                        'teal' => 'Teal Border',
                                                        'amber' => 'Amber Border',
                                                        'red' => 'Red Border',
                                                        'cyan' => 'Cyan Border',
                                                    ])
                                                    ->default('teal'),
                                            ])
                                            ->columns(3)
                                            ->collapsible()
                                            ->columnSpanFull(),
                                    ])->columns(2),

                                Forms\Components\Section::make('Right Column: Interactive Proposal Form')
                                    ->schema([
                                        Forms\Components\TextInput::make('about_intro_proposal_title')
                                            ->label('Proposal Form Title')
                                            ->nullable()
                                            ->default('Request a Custom Proposal'),

                                        Forms\Components\TextInput::make('about_intro_proposal_subtitle')
                                            ->label('Proposal Form Subtitle')
                                            ->nullable()
                                            ->default('Send us your technical drawings (.dwg, .dxf, .step, .pdf) for instant quotation.')
                                            ->columnSpanFull(),

                                        Forms\Components\TextInput::make('about_intro_proposal_button_text')
                                            ->label('Submit Button Label')
                                            ->nullable()
                                            ->default('Send Inquiry'),
                                    ])->columns(2),
                            ]),

                        // Tab 6: SEO Metadata
                        Forms\Components\Tabs\Tab::make('SEO Metadata')
                            ->icon('heroicon-o-globe-alt')
                            ->schema([
                                Forms\Components\TextInput::make('meta_title')
                                    ->label('Homepage Meta Title')
                                    ->nullable()
                                    ->placeholder('Metal Plus India | Precision Metal Manufacturing')
                                    ->maxLength(200)
                                    ->columnSpanFull(),

                                Forms\Components\Textarea::make('meta_description')
                                    ->label('Homepage Meta Description')
                                    ->nullable()
                                    ->rows(3)
                                    ->columnSpanFull(),

                                MediaUpload::image('og_image', 'images/pages')
                                    ->label('Homepage Social Share Image (OG Image)')
                                    ->columnSpanFull(),
                            ]),
                    ])
                    ->columnSpanFull(),
            ])
            ->statePath('data');
    }

    public function save(): void
    {
        $data = $this->form->getState();

        // 1. Update or create Page record
        $page = Page::firstOrCreate(
            ['slug' => 'home'],
            ['title' => 'Home', 'template' => 'home', 'is_active' => true]
        );

        $page->update([
            'meta_title' => filled($data['meta_title'] ?? null) ? trim($data['meta_title']) : null,
            'meta_description' => filled($data['meta_description'] ?? null) ? trim($data['meta_description']) : null,
            'og_image' => $data['og_image'] ?? null,
        ]);

        $heroEnabled = (bool) ($data['hero_is_enabled'] ?? $data['hero_is_active'] ?? true);
        $statsEnabled = (bool) ($data['stats_is_enabled'] ?? $data['stats_is_active'] ?? true);
        $servicesEnabled = (bool) ($data['services_is_enabled'] ?? $data['services_is_active'] ?? true);
        $consultationEnabled = (bool) ($data['consultation_is_enabled'] ?? $data['consultation_is_active'] ?? true);
        $aboutIntroEnabled = (bool) ($data['about_intro_is_enabled'] ?? $data['about_intro_is_active'] ?? true);

        // 2. Hero Section
        $existingHero = $page->section('hero');
        $previousVideoFile = $existingHero?->getSetting('video_file');
        $previousPoster = $existingHero?->getSetting('video_poster');
        $mediaType = $data['hero_media_type'] ?? 'video';

        $uploadedVideoFile = $data['hero_video_file'] ?? null;
        $newVideoFile = match (true) {
            $mediaType !== 'video' => $previousVideoFile,
            filled($uploadedVideoFile) => $uploadedVideoFile,
            filled($previousVideoFile) && static::isNonStorageMediaPath($previousVideoFile) => $previousVideoFile,
            default => null,
        };

        $newPoster = $mediaType === 'video'
            ? (filled($data['hero_video_poster'] ?? null) ? $data['hero_video_poster'] : null)
            : $previousPoster;

        PageSection::updateOrCreate(
            ['page_id' => $page->id, 'section_key' => 'hero'],
            [
                'title' => filled($data['hero_title'] ?? null) ? trim($data['hero_title']) : null,
                'subtitle' => filled($data['hero_description'] ?? null) ? trim($data['hero_description']) : null,
                'is_active' => $heroEnabled,
                'sort_order' => 1,
                'data' => [
                    'is_enabled' => $heroEnabled,
                    'badge_text' => filled($data['hero_badge_text'] ?? null) ? trim($data['hero_badge_text']) : null,
                    'badge_icon' => filled($data['hero_badge_icon'] ?? null) ? trim($data['hero_badge_icon']) : null,
                    'media_type' => $mediaType,
                    'video_file' => $newVideoFile,
                    'video_poster' => $newPoster,
                    'image' => $data['hero_image'] ?? null,
                    'button1_text' => filled($data['hero_button1_text'] ?? null) ? trim($data['hero_button1_text']) : null,
                    'button1_url' => filled($data['hero_button1_url'] ?? null) ? trim($data['hero_button1_url']) : null,
                    'button2_text' => filled($data['hero_button2_text'] ?? null) ? trim($data['hero_button2_text']) : null,
                    'button2_url' => filled($data['hero_button2_url'] ?? null) ? trim($data['hero_button2_url']) : null,
                ],
            ]
        );

        // Synchronize with all HeroSlide records so no stale slide poster conflicts with canonical CMS
        $primaryHero = HeroSlide::first();
        if ($primaryHero) {
            $primaryHero->update([
                'title' => filled($data['hero_title'] ?? null) ? trim($data['hero_title']) : '',
                'badge_text' => filled($data['hero_badge_text'] ?? null) ? trim($data['hero_badge_text']) : null,
                'description' => filled($data['hero_description'] ?? null) ? trim($data['hero_description']) : null,
                'media_type' => $mediaType,
                'video_file' => $newVideoFile,
                'video_poster' => $newPoster,
                'image' => $data['hero_image'] ?? null,
                'button1_label' => filled($data['hero_button1_text'] ?? null) ? trim($data['hero_button1_text']) : null,
                'button1_url' => filled($data['hero_button1_url'] ?? null) ? trim($data['hero_button1_url']) : null,
                'button2_label' => filled($data['hero_button2_text'] ?? null) ? trim($data['hero_button2_text']) : null,
                'button2_url' => filled($data['hero_button2_url'] ?? null) ? trim($data['hero_button2_url']) : null,
            ]);
        }

        // Remove superseded uploaded poster files in images/hero without touching legacy default assets
        if (
            filled($previousPoster) &&
            $previousPoster !== $newPoster &&
            str_starts_with(ltrim($previousPoster, '/\\'), 'images/hero/') &&
            \Illuminate\Support\Facades\Storage::disk('public')->exists($previousPoster)
        ) {
            $usedByOtherSlide = HeroSlide::where('video_poster', $previousPoster)
                ->when($primaryHero, fn ($q) => $q->where('id', '!=', $primaryHero->id))
                ->exists();
            if (!$usedByOtherSlide) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($previousPoster);
            }
        }

        // 3. Stats Section
        PageSection::updateOrCreate(
            ['page_id' => $page->id, 'section_key' => 'stats'],
            [
                'title' => 'Proven Industrial Benchmarks & Verified Track Record',
                'is_active' => $statsEnabled,
                'sort_order' => 2,
                'data' => [
                    'is_enabled' => $statsEnabled,
                    'kicker' => filled($data['stats_kicker'] ?? null) ? trim($data['stats_kicker']) : null,
                    'items' => $data['stats_items'] ?? [],
                ],
            ]
        );

        // 4. Services Section
        PageSection::updateOrCreate(
            ['page_id' => $page->id, 'section_key' => 'services'],
            [
                'title' => filled($data['services_title'] ?? null) ? trim($data['services_title']) : null,
                'subtitle' => filled($data['services_badge_text'] ?? null) ? trim($data['services_badge_text']) : null,
                'is_active' => $servicesEnabled,
                'sort_order' => 3,
                'data' => [
                    'is_enabled' => $servicesEnabled,
                    'badge_text' => filled($data['services_badge_text'] ?? null) ? trim($data['services_badge_text']) : null,
                    'title_highlight' => filled($data['services_title_highlight'] ?? null) ? trim($data['services_title_highlight']) : null,
                    'portal_label' => filled($data['services_portal_label'] ?? null) ? trim($data['services_portal_label']) : null,
                    'portal_text' => filled($data['services_portal_text'] ?? null) ? trim($data['services_portal_text']) : null,
                    'portal_url' => filled($data['services_portal_url'] ?? null) ? trim($data['services_portal_url']) : null,
                    'display_limit' => filled($data['services_display_limit'] ?? null) ? (int) $data['services_display_limit'] : null,
                    'capability_ribbon' => $data['capability_ribbon'] ?? [],
                ],
            ]
        );

        // 5. Consultation Section
        PageSection::updateOrCreate(
            ['page_id' => $page->id, 'section_key' => 'consultation'],
            [
                'title' => filled($data['consultation_title'] ?? null) ? trim($data['consultation_title']) : null,
                'subtitle' => filled($data['consultation_description'] ?? null) ? trim($data['consultation_description']) : null,
                'is_active' => $consultationEnabled,
                'sort_order' => 4,
                'data' => [
                    'is_enabled' => $consultationEnabled,
                    'badge_text' => filled($data['consultation_badge_text'] ?? null) ? trim($data['consultation_badge_text']) : null,
                    'badge_icon' => filled($data['consultation_badge_icon'] ?? null) ? trim($data['consultation_badge_icon']) : null,
                    'rfq_btn_text' => filled($data['consultation_rfq_btn_text'] ?? null) ? trim($data['consultation_rfq_btn_text']) : null,
                    'phone' => filled($data['consultation_phone'] ?? null) ? trim($data['consultation_phone']) : null,
                    'whatsapp' => filled($data['consultation_whatsapp'] ?? null) ? trim($data['consultation_whatsapp']) : null,
                ],
            ]
        );

        // 6. About Intro Section
        PageSection::updateOrCreate(
            ['page_id' => $page->id, 'section_key' => 'about_intro'],
            [
                'title' => filled($data['about_intro_heading'] ?? null) ? trim($data['about_intro_heading']) : null,
                'subtitle' => filled($data['about_intro_badge'] ?? null) ? trim($data['about_intro_badge']) : null,
                'content' => filled($data['about_intro_description'] ?? null) ? trim($data['about_intro_description']) : null,
                'is_active' => $aboutIntroEnabled,
                'sort_order' => 5,
                'data' => [
                    'is_enabled' => $aboutIntroEnabled,
                    'badge' => filled($data['about_intro_badge'] ?? null) ? trim($data['about_intro_badge']) : null,
                    'features' => $data['about_intro_features'] ?? [],
                    'proposal_title' => filled($data['about_intro_proposal_title'] ?? null) ? trim($data['about_intro_proposal_title']) : null,
                    'proposal_subtitle' => filled($data['about_intro_proposal_subtitle'] ?? null) ? trim($data['about_intro_proposal_subtitle']) : null,
                    'proposal_button_text' => filled($data['about_intro_proposal_button_text'] ?? null) ? trim($data['about_intro_proposal_button_text']) : null,
                ],
            ]
        );

        cache()->forget('page_content_home');

        Notification::make()
            ->title('Home Page CMS updated successfully')
            ->success()
            ->send();
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('view_live')
                ->label('View Live Home Page')
                ->icon('heroicon-o-arrow-top-right-on-square')
                ->color('gray')
                ->url(fn (): string => url('/' . (app()->getLocale() ?? 'en')))
                ->openUrlInNewTab(),
            Action::make('save')
                ->label('Save Changes')
                ->icon('heroicon-o-check')
                ->action('save'),
        ];
    }

    /**
     * Return stored media path for Filament FileUpload preview only when present on the public disk.
     */
    protected static function resolveEditableDiskPath(?string $path): ?string
    {
        if (!filled($path)) {
            return null;
        }

        $trimmed = ltrim($path, '/\\');

        return \Illuminate\Support\Facades\Storage::disk('public')->exists($trimmed) ? $trimmed : null;
    }

    /**
     * Identify seeded public/ or external media URLs that live outside the public storage disk.
     */
    protected static function isNonStorageMediaPath(?string $path): bool
    {
        if (!filled($path)) {
            return false;
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://') || str_starts_with($path, '//')) {
            return true;
        }

        $trimmed = ltrim($path, '/\\');

        return !\Illuminate\Support\Facades\Storage::disk('public')->exists($trimmed) && file_exists(public_path($trimmed));
    }
}
