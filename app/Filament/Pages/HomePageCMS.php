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

        $this->form->fill([
            // SEO
            'meta_title' => $page->meta_title,
            'meta_description' => $page->meta_description,
            'og_image' => $page->og_image,

            // Hero
            'hero_is_enabled' => $hero?->isEnabled() ?? true,
            'hero_is_active' => $hero?->isEnabled() ?? true,
            'hero_badge_text' => $hero?->getSetting('badge_text', 'LIVE AUTOMATED MANUFACTURING'),
            'hero_badge_icon' => $hero?->getSetting('badge_icon', 'fa-solid fa-circle-dot'),
            'hero_title' => $hero?->title ?? 'Advanced Metal Fabrication & Turnkey Fire Protection',
            'hero_description' => $hero?->subtitle ?? 'Premier heavy engineering and certified manufacturing for critical infrastructure.',
            'hero_media_type' => $hero?->getSetting('media_type', 'video'),
            'hero_video_file' => $hero?->getSetting('video_file', 'video/RR-PLAST-FRONT-PAGE-SLIDE-DESKTOP.mp4'),
            'hero_video_poster' => $hero?->getSetting('video_poster', 'images/fire-hydrant.png'),
            'hero_image' => $hero?->getSetting('image', 'images/fire-hydrant.png'),
            'hero_button1_text' => $hero?->getSetting('button1_text', 'Explore Services'),
            'hero_button1_url' => $hero?->getSetting('button1_url', '#services'),
            'hero_button2_text' => $hero?->getSetting('button2_text', 'Quick RFQ'),
            'hero_button2_url' => $hero?->getSetting('button2_url', '#contact'),

            // Stats
            'stats_is_enabled' => $stats?->isEnabled() ?? true,
            'stats_is_active' => $stats?->isEnabled() ?? true,
            'stats_kicker' => $stats?->getSetting('kicker', 'PROVEN INDUSTRIAL BENCHMARKS & VERIFIED TRACK RECORD'),
            'stats_items' => $stats?->getSetting('items', []),

            // Services
            'services_is_enabled' => $services?->isEnabled() ?? true,
            'services_is_active' => $services?->isEnabled() ?? true,
            'services_badge_text' => $services?->getSetting('badge_text', 'PREMIER DESTINATION FOR ADVANCED METAL FABRICATION, FIRE PROTECTION & INDUSTRIAL AUTOMATION'),
            'services_title' => $services?->title ?? 'Specialized Industrial Services & Turnkey Solutions',
            'services_title_highlight' => $services?->getSetting('title_highlight', 'Services & Turnkey Solutions'),
            'services_portal_label' => $services?->getSetting('portal_label', 'Official Portal:'),
            'services_portal_text' => $services?->getSetting('portal_text', 'metalplusindia.com'),
            'services_portal_url' => $services?->getSetting('portal_url', 'https://metalplusindia.com/'),
            'services_display_limit' => $services?->getSetting('display_limit', 9),
            'capability_ribbon' => $services?->getSetting('capability_ribbon', []),

            // Consultation
            'consultation_is_enabled' => $consultation?->isEnabled() ?? true,
            'consultation_is_active' => $consultation?->isEnabled() ?? true,
            'consultation_badge_text' => $consultation?->getSetting('badge_text', 'Direct Engineering Consultation Desk'),
            'consultation_badge_icon' => $consultation?->getSetting('badge_icon', 'fa-solid fa-headset'),
            'consultation_title' => $consultation?->title ?? 'Need Custom Drawings or Immediate RFQ Estimation?',
            'consultation_description' => $consultation?->subtitle ?? 'Our engineering cell in Indore reviews blueprints (.dwg, .step, .pdf) for rolling shutters, certified fire doors, pressure vessels, and specialized piping networks with direct factory quotations.',
            'consultation_rfq_btn_text' => $consultation?->getSetting('rfq_btn_text', 'Request Fast Quote'),
            'consultation_phone' => $consultation?->getSetting('phone', '+91 93024 55550'),
            'consultation_whatsapp' => $consultation?->getSetting('whatsapp', '+91 93024 55550'),

            // About Intro
            'about_intro_is_enabled' => $aboutIntro?->isEnabled() ?? true,
            'about_intro_is_active' => $aboutIntro?->isEnabled() ?? true,
            'about_intro_badge' => $aboutIntro?->getSetting('badge', 'About Metal Plus India'),
            'about_intro_heading' => $aboutIntro?->title ?? 'Your Trusted Partner in Engineered Metal Solutions',
            'about_intro_description' => $aboutIntro?->content ?? 'Metal Plus India has built an industrial reputation for manufacturing excellence, integrating advanced CNC machinery, specialized stamping presses, and rigorous laboratory quality checks.',
            'about_intro_features' => $aboutIntro?->getSetting('features', []),
            'about_intro_proposal_title' => $aboutIntro?->getSetting('proposal_title', 'Request a Custom Proposal'),
            'about_intro_proposal_subtitle' => $aboutIntro?->getSetting('proposal_subtitle', 'Send us your technical drawings (.dwg, .dxf, .step, .pdf) for instant quotation.'),
            'about_intro_proposal_button_text' => $aboutIntro?->getSetting('proposal_button_text', 'Send Inquiry'),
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
                                            ->placeholder('e.g. LIVE AUTOMATED MANUFACTURING')
                                            ->maxLength(100),

                                        IconPicker::make('hero_badge_icon')
                                            ->label('Status Pill Icon'),

                                        Forms\Components\TextInput::make('hero_title')
                                            ->label('Main H1 Headline')
                                            ->required()
                                            ->maxLength(200)
                                            ->columnSpanFull(),

                                        Forms\Components\Textarea::make('hero_description')
                                            ->label('Hero Description / Subtitle')
                                            ->rows(2)
                                            ->columnSpanFull(),

                                        Forms\Components\TextInput::make('hero_button1_text')
                                            ->label('Primary Button Label')
                                            ->placeholder('Explore Services'),

                                        Forms\Components\TextInput::make('hero_button1_url')
                                            ->label('Primary Button URL')
                                            ->placeholder('#services'),

                                        Forms\Components\TextInput::make('hero_button2_text')
                                            ->label('Secondary Button Label')
                                            ->placeholder('Quick RFQ'),

                                        Forms\Components\TextInput::make('hero_button2_url')
                                            ->label('Secondary Button URL')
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
                                            ->live()
                                            ->required(),

                                        MediaUpload::video('hero_video_file', 'videos/hero')
                                            ->label('Hero Background Video (MP4 / WebM)')
                                            ->visible(fn (Forms\Get $get) => $get('hero_media_type') === 'video')
                                            ->columnSpanFull(),

                                        MediaUpload::image('hero_video_poster', 'images/hero')
                                            ->label('Video Poster Image (Fallback preview)')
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
                                    ->placeholder('PROVEN INDUSTRIAL BENCHMARKS & VERIFIED TRACK RECORD')
                                    ->maxLength(150)
                                    ->columnSpanFull(),

                                Forms\Components\Repeater::make('stats_items')
                                    ->label('Custom Counter Overrides (Optional)')
                                    ->helperText('Leave empty to automatically display all active stats from the Stats Catalog.')
                                    ->schema([
                                        Forms\Components\TextInput::make('value')
                                            ->label('Number / Metric')
                                            ->placeholder('25+')
                                            ->required(),
                                        Forms\Components\TextInput::make('label')
                                            ->label('Title Label')
                                            ->placeholder('Years of Excellence')
                                            ->required(),
                                        Forms\Components\TextInput::make('sublabel')
                                            ->label('Supporting Text')
                                            ->placeholder('Over two decades of precision metal engineering...'),
                                        Forms\Components\TextInput::make('badge')
                                            ->label('Corner Tag')
                                            ->placeholder('Since 1999'),
                                        IconPicker::make('icon')
                                            ->label('Counter Icon'),
                                        Forms\Components\TextInput::make('footer_text')
                                            ->label('Footer Check Text')
                                            ->placeholder('Central Indore HQ'),
                                        Forms\Components\TextInput::make('footer_est')
                                            ->label('Footer Est Text')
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
                                            ->maxLength(200)
                                            ->columnSpanFull(),

                                        Forms\Components\TextInput::make('services_title')
                                            ->label('Main Section Heading')
                                            ->required()
                                            ->maxLength(200),

                                        Forms\Components\TextInput::make('services_title_highlight')
                                            ->label('Gradient Highlight Text')
                                            ->maxLength(100),

                                        Forms\Components\TextInput::make('services_portal_label')
                                            ->label('Portal Reference Label')
                                            ->default('Official Portal:'),

                                        Forms\Components\TextInput::make('services_portal_text')
                                            ->label('Portal Domain Text')
                                            ->default('metalplusindia.com'),

                                        Forms\Components\TextInput::make('services_portal_url')
                                            ->label('Portal Link URL')
                                            ->default('https://metalplusindia.com/'),

                                        Forms\Components\TextInput::make('services_display_limit')
                                            ->label('Services Display Limit')
                                            ->numeric()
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
                                                    ->label('Pillar Icon')
                                                    ->required(),
                                                Forms\Components\TextInput::make('title')
                                                    ->label('Pillar Title')
                                                    ->required(),
                                                Forms\Components\TextInput::make('description')
                                                    ->label('Brief Specification')
                                                    ->required(),
                                                Forms\Components\Select::make('accent_color')
                                                    ->label('Color Accent')
                                                    ->options([
                                                        'teal' => 'Teal (Brand)',
                                                        'red' => 'Red (Fire Safety)',
                                                        'amber' => 'Amber (Automation)',
                                                        'cyan' => 'Cyan (Tanks & Vessels)',
                                                    ])
                                                    ->default('teal')
                                                    ->required(),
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
                                    ->maxLength(100),

                                IconPicker::make('consultation_badge_icon')
                                    ->label('Badge Icon'),

                                Forms\Components\TextInput::make('consultation_title')
                                    ->label('Heading')
                                    ->required()
                                    ->maxLength(200)
                                    ->columnSpanFull(),

                                Forms\Components\Textarea::make('consultation_description')
                                    ->label('Description')
                                    ->rows(3)
                                    ->columnSpanFull(),

                                Forms\Components\TextInput::make('consultation_rfq_btn_text')
                                    ->label('Fast Quote Button Text')
                                    ->default('Request Fast Quote'),

                                Forms\Components\TextInput::make('consultation_phone')
                                    ->label('Direct Phone Display')
                                    ->placeholder('+91 93024 55550'),

                                Forms\Components\TextInput::make('consultation_whatsapp')
                                    ->label('WhatsApp Number')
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
                                            ->default('About Metal Plus India'),

                                        Forms\Components\TextInput::make('about_intro_heading')
                                            ->label('Section Heading')
                                            ->required()
                                            ->maxLength(200),

                                        Forms\Components\Textarea::make('about_intro_description')
                                            ->label('Intro Story Paragraph')
                                            ->rows(3)
                                            ->columnSpanFull(),

                                        Forms\Components\Repeater::make('about_intro_features')
                                            ->label('Feature Highlight Boxes')
                                            ->schema([
                                                Forms\Components\TextInput::make('title')
                                                    ->label('Feature Title')
                                                    ->required(),
                                                Forms\Components\TextInput::make('description')
                                                    ->label('Feature Description')
                                                    ->required(),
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
                                            ->default('Request a Custom Proposal'),

                                        Forms\Components\TextInput::make('about_intro_proposal_subtitle')
                                            ->label('Proposal Form Subtitle')
                                            ->default('Send us your technical drawings (.dwg, .dxf, .step, .pdf) for instant quotation.')
                                            ->columnSpanFull(),

                                        Forms\Components\TextInput::make('about_intro_proposal_button_text')
                                            ->label('Submit Button Label')
                                            ->default('Send Inquiry'),
                                    ])->columns(2),
                            ]),

                        // Tab 6: SEO Metadata
                        Forms\Components\Tabs\Tab::make('SEO Metadata')
                            ->icon('heroicon-o-globe-alt')
                            ->schema([
                                Forms\Components\TextInput::make('meta_title')
                                    ->label('Homepage Meta Title')
                                    ->placeholder('Metal Plus India | Precision Metal Manufacturing')
                                    ->maxLength(200)
                                    ->columnSpanFull(),

                                Forms\Components\Textarea::make('meta_description')
                                    ->label('Homepage Meta Description')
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
            'meta_title' => $data['meta_title'] ?? null,
            'meta_description' => $data['meta_description'] ?? null,
            'og_image' => $data['og_image'] ?? null,
        ]);

        $heroEnabled = (bool) ($data['hero_is_enabled'] ?? $data['hero_is_active'] ?? true);
        $statsEnabled = (bool) ($data['stats_is_enabled'] ?? $data['stats_is_active'] ?? true);
        $servicesEnabled = (bool) ($data['services_is_enabled'] ?? $data['services_is_active'] ?? true);
        $consultationEnabled = (bool) ($data['consultation_is_enabled'] ?? $data['consultation_is_active'] ?? true);
        $aboutIntroEnabled = (bool) ($data['about_intro_is_enabled'] ?? $data['about_intro_is_active'] ?? true);

        // 2. Hero Section
        PageSection::updateOrCreate(
            ['page_id' => $page->id, 'section_key' => 'hero'],
            [
                'title' => $data['hero_title'] ?? 'Advanced Metal Fabrication & Turnkey Fire Protection',
                'subtitle' => $data['hero_description'] ?? null,
                'is_active' => $heroEnabled,
                'sort_order' => 1,
                'data' => [
                    'is_enabled' => $heroEnabled,
                    'badge_text' => $data['hero_badge_text'] ?? null,
                    'badge_icon' => $data['hero_badge_icon'] ?? 'fa-solid fa-circle-dot',
                    'media_type' => $data['hero_media_type'] ?? 'video',
                    'video_file' => $data['hero_video_file'] ?? null,
                    'video_poster' => $data['hero_video_poster'] ?? null,
                    'image' => $data['hero_image'] ?? null,
                    'button1_text' => $data['hero_button1_text'] ?? null,
                    'button1_url' => $data['hero_button1_url'] ?? null,
                    'button2_text' => $data['hero_button2_text'] ?? null,
                    'button2_url' => $data['hero_button2_url'] ?? null,
                ],
            ]
        );

        // Synchronize with primary HeroSlide
        $primaryHero = HeroSlide::first();
        if ($primaryHero) {
            $primaryHero->update([
                'title' => $data['hero_title'] ?? $primaryHero->title,
                'badge_text' => $data['hero_badge_text'] ?? $primaryHero->badge_text,
                'description' => $data['hero_description'] ?? $primaryHero->description,
                'media_type' => $data['hero_media_type'] ?? $primaryHero->media_type,
                'video_file' => $data['hero_video_file'] ?? $primaryHero->video_file,
                'video_poster' => $data['hero_video_poster'] ?? $primaryHero->video_poster,
                'image' => $data['hero_image'] ?? $primaryHero->image,
                'button1_label' => $data['hero_button1_text'] ?? $primaryHero->button1_label,
                'button1_url' => $data['hero_button1_url'] ?? $primaryHero->button1_url,
                'button2_label' => $data['hero_button2_text'] ?? $primaryHero->button2_label,
                'button2_url' => $data['hero_button2_url'] ?? $primaryHero->button2_url,
            ]);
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
                    'kicker' => $data['stats_kicker'] ?? 'PROVEN INDUSTRIAL BENCHMARKS & VERIFIED TRACK RECORD',
                    'items' => $data['stats_items'] ?? [],
                ],
            ]
        );

        // 4. Services Section
        PageSection::updateOrCreate(
            ['page_id' => $page->id, 'section_key' => 'services'],
            [
                'title' => $data['services_title'] ?? 'Specialized Industrial Services & Turnkey Solutions',
                'subtitle' => $data['services_badge_text'] ?? null,
                'is_active' => $servicesEnabled,
                'sort_order' => 3,
                'data' => [
                    'is_enabled' => $servicesEnabled,
                    'badge_text' => $data['services_badge_text'] ?? null,
                    'title_highlight' => $data['services_title_highlight'] ?? null,
                    'portal_label' => $data['services_portal_label'] ?? 'Official Portal:',
                    'portal_text' => $data['services_portal_text'] ?? 'metalplusindia.com',
                    'portal_url' => $data['services_portal_url'] ?? 'https://metalplusindia.com/',
                    'display_limit' => (int) ($data['services_display_limit'] ?? 9),
                    'capability_ribbon' => $data['capability_ribbon'] ?? [],
                ],
            ]
        );

        // 5. Consultation Section
        PageSection::updateOrCreate(
            ['page_id' => $page->id, 'section_key' => 'consultation'],
            [
                'title' => $data['consultation_title'] ?? 'Need Custom Drawings or Immediate RFQ Estimation?',
                'subtitle' => $data['consultation_description'] ?? null,
                'is_active' => $consultationEnabled,
                'sort_order' => 4,
                'data' => [
                    'is_enabled' => $consultationEnabled,
                    'badge_text' => $data['consultation_badge_text'] ?? null,
                    'badge_icon' => $data['consultation_badge_icon'] ?? 'fa-solid fa-headset',
                    'rfq_btn_text' => $data['consultation_rfq_btn_text'] ?? 'Request Fast Quote',
                    'phone' => $data['consultation_phone'] ?? '+91 93024 55550',
                    'whatsapp' => $data['consultation_whatsapp'] ?? '+91 93024 55550',
                ],
            ]
        );

        // 6. About Intro Section
        PageSection::updateOrCreate(
            ['page_id' => $page->id, 'section_key' => 'about_intro'],
            [
                'title' => $data['about_intro_heading'] ?? 'Your Trusted Partner in Engineered Metal Solutions',
                'subtitle' => $data['about_intro_badge'] ?? 'About Metal Plus India',
                'content' => $data['about_intro_description'] ?? null,
                'is_active' => $aboutIntroEnabled,
                'sort_order' => 5,
                'data' => [
                    'is_enabled' => $aboutIntroEnabled,
                    'badge' => $data['about_intro_badge'] ?? 'About Metal Plus India',
                    'features' => $data['about_intro_features'] ?? [],
                    'proposal_title' => $data['about_intro_proposal_title'] ?? 'Request a Custom Proposal',
                    'proposal_subtitle' => $data['about_intro_proposal_subtitle'] ?? null,
                    'proposal_button_text' => $data['about_intro_proposal_button_text'] ?? 'Send Inquiry',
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
}
