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
use App\Filament\Components\MediaUpload;
use App\Filament\Components\IconPicker;

class AboutUsPageCMS extends FilamentPage implements HasForms
{
    use InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-information-circle';
    protected static ?string $navigationGroup = 'Homepage & Content';
    protected static ?string $navigationLabel = 'About Us Page CMS';
    protected static ?string $title = 'About Us Page CMS';
    protected static ?int $navigationSort = 3;
    protected static string $view = 'filament.pages.about-us-page-cms';

    public ?array $data = [];

    public function mount(): void
    {
        $page = Page::getPageWithSections('about');
        $hero = $page->section('hero');
        $overview = $page->section('overview');
        $infrastructure = $page->section('infrastructure');
        $stats = $page->section('stats');
        $clients = $page->section('clients');
        $cta = $page->section('cta');

        $this->form->fill([
            // SEO
            'meta_title' => $page->meta_title,
            'meta_description' => $page->meta_description,
            'og_image' => $page->og_image,

            // Hero
            'hero_is_enabled' => $hero?->isEnabled() ?? true,
            'hero_is_active' => $hero?->isEnabled() ?? true,
            'hero_badge_text' => $hero?->getSetting('badge_text', 'ISO 9001:2015 Accredited Facility'),
            'hero_badge_icon' => $hero?->getSetting('badge_icon', 'fa-solid fa-certificate'),
            'hero_heading' => $hero?->title ?? 'Engineering Excellence & Precision Fabrication',
            'hero_description' => $hero?->content ?? 'Metal Plus India is an Indore-based premier heavy engineering and manufacturing enterprise specializing in high-tolerance metal products, turnkey fire protection, motorized rolling access, cleanroom systems, and industrial pressure vessels.',

            // Overview & Story
            'overview_is_enabled' => $overview?->isEnabled() ?? true,
            'overview_is_active' => $overview?->isEnabled() ?? true,
            'overview_kicker' => $overview?->getSetting('kicker', 'Who We Are'),
            'overview_heading' => $overview?->title ?? '25+ Years of Engineered Reliability for Critical Infrastructure',
            'overview_paragraphs' => $overview?->getSetting('paragraphs', [
                ['text' => 'Founded with a mission to bridge the gap between heavy structural strength and micrometer-precision fabrication, Metal Plus India has evolved into a trusted partner for aerospace, chemical, pharmaceutical, automotive, and commercial infrastructure projects across India and global export markets.'],
                ['text' => 'Operating from our state-of-the-art manufacturing works in Indore, Madhya Pradesh, our facility is equipped with multi-axis CNC fiber lasers, high-tonnage hydraulic press brakes, automated submerged arc welding, and complete blast-cleaning and epoxy coating lines.'],
                ['text' => 'Every product—from safety-critical fire rated steel doors to ASME-compliant process tanks and high-tensile anchor bolts—undergoes non-destructive examination (NDE), hydrostatic verification, and strict dimensional audits before dispatch.'],
            ]),
            'overview_bullets' => $overview?->getSetting('bullets', [
                [
                    'icon' => 'fa-solid fa-microchip',
                    'title' => 'CNC Precision',
                    'description' => 'Sub-millimeter accuracy laser cutting and programmable bending.',
                    'accent_color' => 'teal',
                ],
                [
                    'icon' => 'fa-solid fa-shield-halved',
                    'title' => 'Certified Safety',
                    'description' => 'UL / CBRI / BIS compliant fire-rated assemblies up to 120 minutes.',
                    'accent_color' => 'amber',
                ],
            ]),

            // Infrastructure Card
            'infra_is_enabled' => $infrastructure?->isEnabled() ?? true,
            'infra_is_active' => $infrastructure?->isEnabled() ?? true,
            'infra_title' => $infrastructure?->title ?? 'Core Manufacturing Infrastructure',
            'infra_icon' => $infrastructure?->getSetting('icon', 'fa-solid fa-industry'),
            'infra_items' => $infrastructure?->getSetting('items', [
                ['label' => 'CNC Fiber Laser Cutting', 'spec' => 'Bed size up to 2m x 6m, sheet thickness up to 25mm mild steel / 16mm stainless.'],
                ['label' => 'CNC Hydraulic Brakes', 'spec' => '400-ton capacity with multi-axis backgauge for complex profiles.'],
                ['label' => 'Automated Welding Bays', 'spec' => 'GMAW, GTAW, and submerged arc welding qualified to ASME Section IX.'],
                ['label' => 'Rolling & Forming', 'spec' => 'Plate bending rolls up to 30mm thickness for vessel shells and ducting.'],
                ['label' => 'Surface Finishing', 'spec' => 'Automated grit blasting, 7-tank chemical pre-treatment, and electrostatic powder coating.'],
            ]),
            'infra_location_label' => $infrastructure?->getSetting('location_label', 'Facility Location:'),
            'infra_location_value' => $infrastructure?->getSetting('location_value', 'Indore, Madhya Pradesh, India'),

            // Stats & Clients
            'stats_is_enabled' => $stats?->isEnabled() ?? true,
            'stats_is_active' => $stats?->isEnabled() ?? true,
            'clients_is_enabled' => $clients?->isEnabled() ?? true,
            'clients_is_active' => $clients?->isEnabled() ?? true,
            'clients_heading' => $clients?->getSetting('heading', 'Trusted by Industry Leaders Across Key Sectors'),

            // Call to Action
            'cta_is_enabled' => $cta?->isEnabled() ?? true,
            'cta_is_active' => $cta?->isEnabled() ?? true,
            'cta_heading' => $cta?->title ?? 'Ready to Discuss Your Project Requirements?',
            'cta_description' => $cta?->subtitle ?? 'Our engineering desk is ready to review your specifications and provide competitive turnkey estimates with verified timelines.',
            'cta_btn1_text' => $cta?->getSetting('btn1_text', 'Request Custom Proposal'),
            'cta_btn1_url' => $cta?->getSetting('btn1_url', 'openRfqModal'),
            'cta_btn2_text' => $cta?->getSetting('btn2_text', 'Contact Engineering Team'),
            'cta_btn2_url' => $cta?->getSetting('btn2_url', '/contact-us'),
        ]);
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Tabs::make('About Us Page CMS')
                    ->tabs([
                        // Tab 1: Hero Banner
                        Forms\Components\Tabs\Tab::make('Hero Banner')
                            ->icon('heroicon-o-presentation-chart-bar')
                            ->schema([
                                Forms\Components\Toggle::make('hero_is_enabled')
                                    ->label('Show Hero Banner on Website')
                                    ->default(true)
                                    ->helperText('Enable to display this section on the frontend.')
                                    ->columnSpanFull(),

                                Forms\Components\TextInput::make('hero_badge_text')
                                    ->label('Accreditation Badge Text')
                                    ->default('ISO 9001:2015 Accredited Facility'),

                                IconPicker::make('hero_badge_icon')
                                    ->label('Badge Icon'),

                                Forms\Components\TextInput::make('hero_heading')
                                    ->label('Page Hero Title')
                                    ->required()
                                    ->maxLength(200)
                                    ->columnSpanFull(),

                                Forms\Components\Textarea::make('hero_description')
                                    ->label('Intro Description')
                                    ->rows(3)
                                    ->columnSpanFull(),
                            ])->columns(2),

                        // Tab 2: Company Overview & Story
                        Forms\Components\Tabs\Tab::make('Overview & Story')
                            ->icon('heroicon-o-document-text')
                            ->schema([
                                Forms\Components\Toggle::make('overview_is_enabled')
                                    ->label('Show Company Overview & Story on Website')
                                    ->default(true)
                                    ->helperText('Enable to display this section on the frontend.')
                                    ->columnSpanFull(),

                                Forms\Components\TextInput::make('overview_kicker')
                                    ->label('Section Kicker')
                                    ->default('Who We Are'),

                                Forms\Components\TextInput::make('overview_heading')
                                    ->label('Section Title')
                                    ->required()
                                    ->maxLength(200),

                                Forms\Components\Repeater::make('overview_paragraphs')
                                    ->label('Story Paragraphs')
                                    ->schema([
                                        Forms\Components\Textarea::make('text')
                                            ->label('Paragraph Content')
                                            ->rows(3)
                                            ->required(),
                                    ])
                                    ->collapsible()
                                    ->columnSpanFull(),

                                Forms\Components\Repeater::make('overview_bullets')
                                    ->label('Feature Cards')
                                    ->schema([
                                        IconPicker::make('icon')
                                            ->label('Icon')
                                            ->required(),
                                        Forms\Components\TextInput::make('title')
                                            ->label('Title')
                                            ->required(),
                                        Forms\Components\TextInput::make('description')
                                            ->label('Brief Note')
                                            ->required(),
                                        Forms\Components\Select::make('accent_color')
                                            ->label('Color Scheme')
                                            ->options([
                                                'teal' => 'Teal Theme',
                                                'amber' => 'Amber Theme',
                                                'red' => 'Red Theme',
                                                'cyan' => 'Cyan Theme',
                                            ])
                                            ->default('teal'),
                                    ])
                                    ->columns(2)
                                    ->collapsible()
                                    ->columnSpanFull(),
                            ])->columns(2),

                        // Tab 3: Manufacturing Infrastructure
                        Forms\Components\Tabs\Tab::make('Infrastructure Card')
                            ->icon('heroicon-o-cog-6-tooth')
                            ->schema([
                                Forms\Components\Toggle::make('infra_is_enabled')
                                    ->label('Show Core Manufacturing Infrastructure on Website')
                                    ->default(true)
                                    ->helperText('Enable to display this section on the frontend.')
                                    ->columnSpanFull(),

                                Forms\Components\TextInput::make('infra_title')
                                    ->label('Card Heading')
                                    ->default('Core Manufacturing Infrastructure'),

                                IconPicker::make('infra_icon')
                                    ->label('Card Icon'),

                                Forms\Components\Repeater::make('infra_items')
                                    ->label('Infrastructure Capabilities & Specifications')
                                    ->schema([
                                        Forms\Components\TextInput::make('label')
                                            ->label('Capability Name')
                                            ->placeholder('e.g. CNC Fiber Laser Cutting')
                                            ->required(),
                                        Forms\Components\Textarea::make('spec')
                                            ->label('Technical Specification')
                                            ->placeholder('Bed size up to 2m x 6m, sheet thickness up to 25mm...')
                                            ->rows(2)
                                            ->required(),
                                    ])
                                    ->collapsible()
                                    ->columnSpanFull(),

                                Forms\Components\TextInput::make('infra_location_label')
                                    ->label('Location Label')
                                    ->default('Facility Location:'),

                                Forms\Components\TextInput::make('infra_location_value')
                                    ->label('Location Text')
                                    ->default('Indore, Madhya Pradesh, India'),
                            ])->columns(2),

                        // Tab 4: Statistics & Clients
                        Forms\Components\Tabs\Tab::make('Stats & Clients')
                            ->icon('heroicon-o-user-group')
                            ->schema([
                                Forms\Components\Section::make('Statistics Counters')
                                    ->schema([
                                        Forms\Components\Toggle::make('stats_is_enabled')
                                            ->label('Show Metric Counters Strip on Website')
                                            ->default(true)
                                            ->helperText('Enable to display this section on the frontend.'),
                                    ]),

                                Forms\Components\Section::make('Clients Logo Grid')
                                    ->schema([
                                        Forms\Components\Toggle::make('clients_is_enabled')
                                            ->label('Show Clients Logo Grid on Website')
                                            ->default(true)
                                            ->helperText('Enable to display this section on the frontend.'),

                                        Forms\Components\TextInput::make('clients_heading')
                                            ->label('Showcase Title')
                                            ->default('Trusted by Industry Leaders Across Key Sectors')
                                            ->maxLength(150),
                                    ]),
                            ]),

                        // Tab 5: Call to Action
                        Forms\Components\Tabs\Tab::make('Call To Action')
                            ->icon('heroicon-o-megaphone')
                            ->schema([
                                Forms\Components\Toggle::make('cta_is_enabled')
                                    ->label('Show Call To Action Section on Website')
                                    ->default(true)
                                    ->helperText('Enable to display this section on the frontend.')
                                    ->columnSpanFull(),

                                Forms\Components\TextInput::make('cta_heading')
                                    ->label('Heading')
                                    ->required()
                                    ->maxLength(200)
                                    ->columnSpanFull(),

                                Forms\Components\Textarea::make('cta_description')
                                    ->label('Description')
                                    ->rows(3)
                                    ->columnSpanFull(),

                                Forms\Components\TextInput::make('cta_btn1_text')
                                    ->label('Primary Button Text')
                                    ->default('Request Custom Proposal'),

                                Forms\Components\TextInput::make('cta_btn1_url')
                                    ->label('Primary Button URL / Action')
                                    ->default('openRfqModal')
                                    ->helperText('Use openRfqModal to trigger the RFQ popup, or enter an internal / external URL.'),

                                Forms\Components\TextInput::make('cta_btn2_text')
                                    ->label('Secondary Button Text')
                                    ->default('Contact Engineering Team'),

                                Forms\Components\TextInput::make('cta_btn2_url')
                                    ->label('Secondary Button URL')
                                    ->default('/contact-us'),
                            ])->columns(2),

                        // Tab 6: SEO Metadata
                        Forms\Components\Tabs\Tab::make('SEO Metadata')
                            ->icon('heroicon-o-globe-alt')
                            ->schema([
                                Forms\Components\TextInput::make('meta_title')
                                    ->label('About Page Meta Title')
                                    ->placeholder('About Us | Metal Plus India')
                                    ->maxLength(200)
                                    ->columnSpanFull(),

                                Forms\Components\Textarea::make('meta_description')
                                    ->label('About Page Meta Description')
                                    ->rows(3)
                                    ->columnSpanFull(),

                                MediaUpload::image('og_image', 'images/pages')
                                    ->label('Social Share (OG) Image')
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

        // 1. Update Page record
        $page = Page::firstOrCreate(
            ['slug' => 'about'],
            ['title' => 'About Us', 'template' => 'about', 'is_active' => true]
        );

        $page->update([
            'meta_title' => $data['meta_title'] ?? null,
            'meta_description' => $data['meta_description'] ?? null,
            'og_image' => $data['og_image'] ?? null,
        ]);

        $heroEnabled = (bool) ($data['hero_is_enabled'] ?? $data['hero_is_active'] ?? true);
        $overviewEnabled = (bool) ($data['overview_is_enabled'] ?? $data['overview_is_active'] ?? true);
        $infraEnabled = (bool) ($data['infra_is_enabled'] ?? $data['infra_is_active'] ?? true);
        $statsEnabled = (bool) ($data['stats_is_enabled'] ?? $data['stats_is_active'] ?? true);
        $clientsEnabled = (bool) ($data['clients_is_enabled'] ?? $data['clients_is_active'] ?? true);
        $ctaEnabled = (bool) ($data['cta_is_enabled'] ?? $data['cta_is_active'] ?? true);

        // 2. Hero Section
        PageSection::updateOrCreate(
            ['page_id' => $page->id, 'section_key' => 'hero'],
            [
                'title' => $data['hero_heading'] ?? 'Engineering Excellence & Precision Fabrication',
                'subtitle' => $data['hero_badge_text'] ?? null,
                'content' => $data['hero_description'] ?? null,
                'is_active' => $heroEnabled,
                'sort_order' => 1,
                'data' => [
                    'is_enabled' => $heroEnabled,
                    'badge_text' => $data['hero_badge_text'] ?? null,
                    'badge_icon' => $data['hero_badge_icon'] ?? 'fa-solid fa-certificate',
                ],
            ]
        );

        // 3. Overview Section
        PageSection::updateOrCreate(
            ['page_id' => $page->id, 'section_key' => 'overview'],
            [
                'title' => $data['overview_heading'] ?? '25+ Years of Engineered Reliability for Critical Infrastructure',
                'subtitle' => $data['overview_kicker'] ?? 'Who We Are',
                'is_active' => $overviewEnabled,
                'sort_order' => 2,
                'data' => [
                    'is_enabled' => $overviewEnabled,
                    'kicker' => $data['overview_kicker'] ?? 'Who We Are',
                    'paragraphs' => $data['overview_paragraphs'] ?? [],
                    'bullets' => $data['overview_bullets'] ?? [],
                ],
            ]
        );

        // 4. Infrastructure Section
        PageSection::updateOrCreate(
            ['page_id' => $page->id, 'section_key' => 'infrastructure'],
            [
                'title' => $data['infra_title'] ?? 'Core Manufacturing Infrastructure',
                'is_active' => $infraEnabled,
                'sort_order' => 3,
                'data' => [
                    'is_enabled' => $infraEnabled,
                    'icon' => $data['infra_icon'] ?? 'fa-solid fa-industry',
                    'items' => $data['infra_items'] ?? [],
                    'location_label' => $data['infra_location_label'] ?? 'Facility Location:',
                    'location_value' => $data['infra_location_value'] ?? 'Indore, Madhya Pradesh, India',
                ],
            ]
        );

        // 5. Stats Section
        PageSection::updateOrCreate(
            ['page_id' => $page->id, 'section_key' => 'stats'],
            [
                'title' => 'Proven Statistics',
                'is_active' => $statsEnabled,
                'sort_order' => 4,
                'data' => [
                    'is_enabled' => $statsEnabled,
                ],
            ]
        );

        // 6. Clients Section
        PageSection::updateOrCreate(
            ['page_id' => $page->id, 'section_key' => 'clients'],
            [
                'title' => $data['clients_heading'] ?? 'Trusted by Industry Leaders Across Key Sectors',
                'is_active' => $clientsEnabled,
                'sort_order' => 5,
                'data' => [
                    'is_enabled' => $clientsEnabled,
                    'heading' => $data['clients_heading'] ?? 'Trusted by Industry Leaders Across Key Sectors',
                ],
            ]
        );

        // 7. CTA Section
        PageSection::updateOrCreate(
            ['page_id' => $page->id, 'section_key' => 'cta'],
            [
                'title' => $data['cta_heading'] ?? 'Ready to Discuss Your Project Requirements?',
                'subtitle' => $data['cta_description'] ?? null,
                'is_active' => $ctaEnabled,
                'sort_order' => 6,
                'data' => [
                    'is_enabled' => $ctaEnabled,
                    'btn1_text' => $data['cta_btn1_text'] ?? null,
                    'btn1_url' => $data['cta_btn1_url'] ?? null,
                    'btn2_text' => $data['cta_btn2_text'] ?? null,
                    'btn2_url' => $data['cta_btn2_url'] ?? null,
                ],
            ]
        );

        cache()->forget('page_content_about');

        Notification::make()
            ->title('About Us Page CMS updated successfully')
            ->success()
            ->send();
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('view_live')
                ->label('View Live About Page')
                ->icon('heroicon-o-arrow-top-right-on-square')
                ->color('gray')
                ->url(fn (): string => url('/' . (app()->getLocale() ?? 'en') . '/about-us'))
                ->openUrlInNewTab(),
            Action::make('save')
                ->label('Save Changes')
                ->icon('heroicon-o-check')
                ->action('save'),
        ];
    }
}
