<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Page;
use App\Models\PageSection;

class PageContentSeeder extends Seeder
{
    public function run(): void
    {
        // =========================================================================
        // 1. HOME PAGE
        // =========================================================================
        $homePage = Page::updateOrCreate(
            ['slug' => 'home'],
            [
                'template' => 'home',
                'title' => 'Home',
                'meta_title' => 'Metal Plus India | Precision Metal Manufacturing',
                'meta_description' => 'Premier destination for advanced metal fabrication, fire protection systems, rolling shutters, and industrial tanks in Indore, India.',
                'og_image' => 'images/fire-hydrant.png',
                'is_active' => true,
            ]
        );

        $homeSections = [
            [
                'section_key' => 'hero',
                'title' => 'Advanced Metal Fabrication & Turnkey Fire Protection',
                'subtitle' => 'Premier heavy engineering and certified manufacturing for critical infrastructure.',
                'content' => null,
                'sort_order' => 1,
                'is_active' => true,
                'data' => [
                    'badge_text' => 'LIVE AUTOMATED MANUFACTURING',
                    'badge_icon' => 'fa-solid fa-circle-dot',
                    'media_type' => 'video',
                    'video_file' => 'video/RR-PLAST-FRONT-PAGE-SLIDE-DESKTOP.mp4',
                    'video_poster' => 'images/fire-hydrant.png',
                    'image' => 'images/fire-hydrant.png',
                    'button1_text' => 'Explore Services',
                    'button1_url' => '#services',
                    'button2_text' => 'Quick RFQ',
                    'button2_url' => '#contact',
                ],
            ],
            [
                'section_key' => 'stats',
                'title' => 'Proven Industrial Benchmarks & Verified Track Record',
                'subtitle' => null,
                'content' => null,
                'sort_order' => 2,
                'is_active' => true,
                'data' => [
                    'kicker' => 'PROVEN INDUSTRIAL BENCHMARKS & VERIFIED TRACK RECORD',
                    'items' => [],
                ],
            ],
            [
                'section_key' => 'services',
                'title' => 'Specialized Industrial Services & Turnkey Solutions',
                'subtitle' => 'PREMIER DESTINATION FOR ADVANCED METAL FABRICATION, FIRE PROTECTION & INDUSTRIAL AUTOMATION',
                'content' => null,
                'sort_order' => 3,
                'is_active' => true,
                'data' => [
                    'badge_text' => 'PREMIER DESTINATION FOR ADVANCED METAL FABRICATION, FIRE PROTECTION & INDUSTRIAL AUTOMATION',
                    'title_highlight' => 'Services & Turnkey Solutions',
                    'portal_label' => 'Official Portal:',
                    'portal_text' => 'metalplusindia.com',
                    'portal_url' => 'https://metalplusindia.com/',
                    'display_limit' => 9,
                    'capability_ribbon' => [
                        [
                            'icon' => 'fa-solid fa-gears',
                            'title' => 'CNC Stamping & Forming',
                            'description' => 'Heavy gauge sheet profiling',
                            'accent_color' => 'teal',
                        ],
                        [
                            'icon' => 'fa-solid fa-fire-extinguisher',
                            'title' => 'Up to 240 Mins Fire Rated',
                            'description' => 'Certified life-safety barrier doors',
                            'accent_color' => 'red',
                        ],
                        [
                            'icon' => 'fa-solid fa-bolt',
                            'title' => 'Motorized Automation',
                            'description' => 'High-torque 0.2 m/s smart drives',
                            'accent_color' => 'amber',
                        ],
                        [
                            'icon' => 'fa-solid fa-database',
                            'title' => 'ASME & IS Tanks/Piping',
                            'description' => 'Hydrostatic test certified vessels',
                            'accent_color' => 'cyan',
                        ],
                    ],
                ],
            ],
            [
                'section_key' => 'consultation',
                'title' => 'Need Custom Drawings or Immediate RFQ Estimation?',
                'subtitle' => 'Our engineering cell in Indore reviews blueprints (.dwg, .step, .pdf) for rolling shutters, certified fire doors, pressure vessels, and specialized piping networks with direct factory quotations.',
                'content' => null,
                'sort_order' => 4,
                'is_active' => true,
                'data' => [
                    'badge_text' => 'Direct Engineering Consultation Desk',
                    'badge_icon' => 'fa-solid fa-headset',
                    'rfq_btn_text' => 'Request Fast Quote',
                    'phone' => '+91 93024 55550',
                    'whatsapp' => '+91 93024 55550',
                ],
            ],
            [
                'section_key' => 'about_intro',
                'title' => 'Your Trusted Partner in Engineered Metal Solutions',
                'subtitle' => 'About Metal Plus India',
                'content' => 'Metal Plus India has built an industrial reputation for manufacturing excellence, integrating advanced CNC machinery, specialized stamping presses, and rigorous laboratory quality checks.',
                'sort_order' => 5,
                'is_active' => true,
                'data' => [
                    'badge' => 'About Metal Plus India',
                    'features' => [
                        [
                            'title' => 'Ultra-Tight Tolerances',
                            'description' => 'Accuracy up to microns with automated CMM verification.',
                            'accent_color' => 'teal',
                        ],
                        [
                            'title' => 'In-House Tool Room',
                            'description' => 'Rapid prototyping, die maintenance, and custom tooling.',
                            'accent_color' => 'amber',
                        ],
                    ],
                    'proposal_title' => 'Request a Custom Proposal',
                    'proposal_subtitle' => 'Send us your technical drawings (.dwg, .dxf, .step, .pdf) for instant quotation.',
                    'proposal_button_text' => 'Send Inquiry',
                ],
            ],
        ];

        foreach ($homeSections as $secData) {
            PageSection::updateOrCreate(
                [
                    'page_id' => $homePage->id,
                    'section_key' => $secData['section_key'],
                ],
                $secData
            );
        }

        // =========================================================================
        // 2. ABOUT US PAGE
        // =========================================================================
        $aboutPage = Page::updateOrCreate(
            ['slug' => 'about'],
            [
                'template' => 'about',
                'title' => 'About Us',
                'meta_title' => 'About Us | Metal Plus India',
                'meta_description' => 'Learn about Metal Plus India - leading ISO 9001:2015 certified manufacturer of precision metal fabrication, fire protection systems, rolling shutters, and industrial tanks in Indore, India.',
                'og_image' => 'images/fire-hydrant.png',
                'is_active' => true,
            ]
        );

        $aboutSections = [
            [
                'section_key' => 'hero',
                'title' => 'Engineering Excellence & Precision Fabrication',
                'subtitle' => 'ISO 9001:2015 Accredited Facility',
                'content' => 'Metal Plus India is an Indore-based premier heavy engineering and manufacturing enterprise specializing in high-tolerance metal products, turnkey fire protection, motorized rolling access, cleanroom systems, and industrial pressure vessels.',
                'sort_order' => 1,
                'is_active' => true,
                'data' => [
                    'badge_text' => 'ISO 9001:2015 Accredited Facility',
                    'badge_icon' => 'fa-solid fa-certificate',
                ],
            ],
            [
                'section_key' => 'overview',
                'title' => '25+ Years of Engineered Reliability for Critical Infrastructure',
                'subtitle' => 'Who We Are',
                'content' => null,
                'sort_order' => 2,
                'is_active' => true,
                'data' => [
                    'kicker' => 'Who We Are',
                    'paragraphs' => [
                        [
                            'text' => 'Founded with a mission to bridge the gap between heavy structural strength and micrometer-precision fabrication, Metal Plus India has evolved into a trusted partner for aerospace, chemical, pharmaceutical, automotive, and commercial infrastructure projects across India and global export markets.',
                        ],
                        [
                            'text' => 'Operating from our state-of-the-art manufacturing works in Indore, Madhya Pradesh, our facility is equipped with multi-axis CNC fiber lasers, high-tonnage hydraulic press brakes, automated submerged arc welding, and complete blast-cleaning and epoxy coating lines.',
                        ],
                        [
                            'text' => 'Every product—from safety-critical fire rated steel doors to ASME-compliant process tanks and high-tensile anchor bolts—undergoes non-destructive examination (NDE), hydrostatic verification, and strict dimensional audits before dispatch.',
                        ],
                    ],
                    'bullets' => [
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
                    ],
                ],
            ],
            [
                'section_key' => 'infrastructure',
                'title' => 'Core Manufacturing Infrastructure',
                'subtitle' => null,
                'content' => null,
                'sort_order' => 3,
                'is_active' => true,
                'data' => [
                    'icon' => 'fa-solid fa-industry',
                    'items' => [
                        [
                            'label' => 'CNC Fiber Laser Cutting',
                            'spec' => 'Bed size up to 2m x 6m, sheet thickness up to 25mm mild steel / 16mm stainless.',
                        ],
                        [
                            'label' => 'CNC Hydraulic Brakes',
                            'spec' => '400-ton capacity with multi-axis backgauge for complex profiles.',
                        ],
                        [
                            'label' => 'Automated Welding Bays',
                            'spec' => 'GMAW, GTAW, and submerged arc welding qualified to ASME Section IX.',
                        ],
                        [
                            'label' => 'Rolling & Forming',
                            'spec' => 'Plate bending rolls up to 30mm thickness for vessel shells and ducting.',
                        ],
                        [
                            'label' => 'Surface Finishing',
                            'spec' => 'Automated grit blasting, 7-tank chemical pre-treatment, and electrostatic powder coating.',
                        ],
                    ],
                    'location_label' => 'Facility Location:',
                    'location_value' => 'Indore, Madhya Pradesh, India',
                ],
            ],
            [
                'section_key' => 'stats',
                'title' => 'Proven Statistics',
                'subtitle' => null,
                'content' => null,
                'sort_order' => 4,
                'is_active' => true,
                'data' => [],
            ],
            [
                'section_key' => 'clients',
                'title' => 'Trusted by Industry Leaders Across Key Sectors',
                'subtitle' => null,
                'content' => null,
                'sort_order' => 5,
                'is_active' => true,
                'data' => [
                    'heading' => 'Trusted by Industry Leaders Across Key Sectors',
                ],
            ],
            [
                'section_key' => 'cta',
                'title' => 'Ready to Discuss Your Project Requirements?',
                'subtitle' => 'Our engineering desk is ready to review your specifications and provide competitive turnkey estimates with verified timelines.',
                'content' => null,
                'sort_order' => 6,
                'is_active' => true,
                'data' => [
                    'btn1_text' => 'Request Custom Proposal',
                    'btn1_url' => 'openRfqModal',
                    'btn2_text' => 'Contact Engineering Team',
                    'btn2_url' => '/contact-us',
                ],
            ],
        ];

        foreach ($aboutSections as $secData) {
            PageSection::updateOrCreate(
                [
                    'page_id' => $aboutPage->id,
                    'section_key' => $secData['section_key'],
                ],
                $secData
            );
        }
    }
}
