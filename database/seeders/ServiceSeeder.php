<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ServiceCategory;
use App\Models\Service;
use App\Models\ServiceHighlight;
use App\Models\ServiceComponent;
use App\Models\ServiceSpec;
use App\Models\ServiceStandard;
use App\Models\ServiceApplication;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        $categoriesData = [
            'fire' => [
                'slug' => 'fire',
                'name' => [
                    'en' => 'Fire Protection Systems',
                    'hi' => 'अग्नि सुरक्षा प्रणाली',
                    'de' => 'Brandschutzsysteme',
                    'es' => 'Sistemas de Protección Contra Incendios',
                    'ar' => 'أنظمة الحماية من الحرائق',
                ],
                'description' => [
                    'en' => 'Turnkey certified active fire fighting networks, deluge sprinklers, hydrant valves & clean agent total flooding suppression systems.',
                    'hi' => 'प्रमाणित अग्नि सुरक्षा नेटवर्क, स्प्रिंकलर और गैस सप्रेशन सिस्टम।',
                    'de' => 'Zertifizierte Brandschutznetzwerke, Sprinkler und Gaslöschanlagen.',
                    'es' => 'Redes certificadas de extinción de incendios, rociadores y sistemas de supresión de gas.',
                    'ar' => 'شبكات مكافحة الحرائق المعتمدة ورشاشات المياه وأنظمة إخماد الغاز النظيف.',
                ],
                'icon' => 'fa-solid fa-fire-extinguisher',
                'badge_color' => 'bg-red-600',
                'sort_order' => 1,
            ],
            'shutters' => [
                'slug' => 'shutters',
                'name' => [
                    'en' => 'Industrial Rolling Shutters',
                    'hi' => 'औद्योगिक रोलिंग शटर',
                    'de' => 'Industrierolltore',
                    'es' => 'Persianas Enrollables Industriales',
                    'ar' => 'الستائر الدوارة الصناعية',
                ],
                'description' => [
                    'en' => 'Heavy gauge galvanized steel motorized rolling shutters, wind-locked slats and automated barrier systems.',
                    'hi' => 'हेवी गेज गैल्वेनाइज्ड स्टील मोटराइज्ड रोलिंग शटर।',
                    'de' => 'Motorisierte Rolltore aus verzinktem Stahl mit hoher Windlastbeständigkeit.',
                    'es' => 'Persianas enrollables motorizadas de acero galvanizado de gran calibre.',
                    'ar' => 'ستائر دوارة فولاذية مجلفنة ومزودة بمحركات عالية التحمل.',
                ],
                'icon' => 'fa-solid fa-warehouse',
                'badge_color' => 'bg-amber-600',
                'sort_order' => 2,
            ],
            'doors' => [
                'slug' => 'doors',
                'name' => [
                    'en' => 'Industrial Doors & Access Systems',
                    'hi' => 'औद्योगिक दरवाजे और एक्सेस सिस्टम',
                    'de' => 'Industrietore & Zugangssysteme',
                    'es' => 'Puertas Industriales y Sistemas de Acceso',
                    'ar' => 'الأبواب الصناعية وأنظمة الدخول',
                ],
                'description' => [
                    'en' => 'Up to 240 mins certified fire rated steel doors, high-speed roll-up doors, pharmaceutical clean room flush doors and shaft doors.',
                    'hi' => '240 मिनट तक प्रमाणित फायर रेटेड स्टील दरवाजे, हाई-स्पीड दरवाजे और क्लीन रूम दरवाजे।',
                    'de' => 'Brandschutztüren bis 240 Min., Schnelllauftore und Reinraumtüren.',
                    'es' => 'Puertas cortafuego certificadas de hasta 240 min, puertas rápidas y puertas para salas limpias.',
                    'ar' => 'أبواب فولاذية مقاومة للحريق حتى 240 دقيقة، وأبواب سريعة، وأبواب غرف نظيفة معتمدة.',
                ],
                'icon' => 'fa-solid fa-door-open',
                'badge_color' => 'bg-teal-600',
                'sort_order' => 3,
            ],
            'tanks' => [
                'slug' => 'tanks',
                'name' => [
                    'en' => 'Industrial Tanks & Piping Solutions',
                    'hi' => 'औद्योगिक टैंक और पाइपिंग समाधान',
                    'de' => 'Industrietanks & Rohrleitungslösungen',
                    'es' => 'Tanques Industriales y Soluciones de Tuberías',
                    'ar' => 'الخزانات الصناعية وحلول الأنابيب',
                ],
                'description' => [
                    'en' => 'ASME compliant MS & SS process tanks, atmospheric storage vessels, high-pressure utility pipelines and turnkey pipe spool fabrication.',
                    'hi' => 'एएसएमई अनुरूप एमएस और एसएस प्रोसेस टैंक और उच्च दबाव पाइपलाइन।',
                    'de' => 'ASME-konforme Tanks aus Baustahl und Edelstahl sowie Hochdruckrohrleitungen.',
                    'es' => 'Tanques de proceso de acero al carbono e inoxidable y tuberías de alta presión según ASME.',
                    'ar' => 'خزانات معالجة صناعية مطابقة لمعايير ASME وشبكات أنابيب الضغط العالي.',
                ],
                'icon' => 'fa-solid fa-database',
                'badge_color' => 'bg-blue-600',
                'sort_order' => 4,
            ],
            'bolts' => [
                'slug' => 'bolts',
                'name' => [
                    'en' => 'Industrial Fabrication & Foundation Bolts',
                    'hi' => 'औद्योगिक फैब्रिकेशन और फाउंडेशन बोल्ट',
                    'de' => 'Industriefertigung & Ankerbolzen',
                    'es' => 'Fabricación Industrial y Pernos de Anclaje',
                    'ar' => 'التصنيع الصناعي ومسامير التثبيت الأساسية',
                ],
                'description' => [
                    'en' => 'High-tensile Grade 4.6/8.8/10.9 & SS anchor foundation bolts, J-bolts, L-bolts and heavy CNC profiled base plates.',
                    'hi' => 'हाई-टेन्साइल फाउंडेशन बोल्ट, जे-बोल्ट और सीएनसी बेस प्लेट।',
                    'de' => 'Hochfeste Ankerbolzen der Güteklassen 4.6/8.8/10.9 und schwere Fußplatten.',
                    'es' => 'Pernos de anclaje de alta resistencia grados 4.6/8.8/10.9 y placas base mecanizadas por CNC.',
                    'ar' => 'مسامير تثبيت أساسية عالية القوة من الدرجة 4.6 و 8.8 و 10.9 وألواح قاعدة ثقيلة بتقنية CNC.',
                ],
                'icon' => 'fa-solid fa-screwdriver-wrench',
                'badge_color' => 'bg-yellow-600',
                'sort_order' => 5,
            ],
        ];

        $categories = [];
        foreach ($categoriesData as $key => $catData) {
            $cat = ServiceCategory::firstOrNew(['slug' => $catData['slug']]);
            $cat->icon = $catData['icon'];
            $cat->badge_color = $catData['badge_color'];
            $cat->sort_order = $catData['sort_order'];
            $cat->is_active = true;
            foreach ($catData['name'] as $loc => $name) {
                $cat->setTranslation('name', $loc, $name);
            }
            foreach ($catData['description'] as $loc => $desc) {
                $cat->setTranslation('description', $loc, $desc);
            }
            $cat->save();
            $categories[$key] = $cat;
        }

        // Load extracted services
        $jsonPath = base_path('extracted_content.json');
        if (!file_exists($jsonPath)) {
            $this->command->error("extracted_content.json not found!");
            return;
        }

        $data = json_decode(file_get_contents($jsonPath), true);
        $servicesData = $data['servicesData'] ?? [];

        $sort = 1;
        foreach ($servicesData as $slug => $s) {
            // Apply category correction: fire-fighting-solutions must belong to 'fire'
            $catSlug = $s['category'] ?? 'fire';
            if ($slug === 'fire-fighting-solutions') {
                $catSlug = 'fire';
            }
            if (!isset($categories[$catSlug])) {
                $catSlug = 'fire';
            }

            $category = $categories[$catSlug];

            // Normalize image path: /images/fire-hydrant.png -> /images/fire-hydrant.png
            $imagePath = $s['image'] ?? '/images/fire-hydrant.png';
            if (empty($imagePath) || $imagePath === '/images/fire-hydrant.png') {
                $imagePath = '/images/fire-hydrant.png';
            }

            $service = Service::firstOrNew(['slug' => $slug]);
            $service->category_id = $category->id;
            $service->icon = $s['categoryIcon'] ?? $category->icon;
            $service->badge_color = $s['badgeColor'] ?? $category->badge_color;
            $service->image = $imagePath;
            $service->card_image = $imagePath;
            $service->external_url = $s['externalUrl'] ?? null;
            $service->is_featured = true;
            $service->show_on_home = true;
            $service->sort_order = $sort++;
            $service->is_active = true;

            // Multilingual fields (English base + fallbacks)
            $service->setTranslation('title', 'en', $s['title'] ?? ucfirst(str_replace('-', ' ', $slug)));
            $service->setTranslation('short_name', 'en', $s['shortName'] ?? $s['title'] ?? '');
            $service->setTranslation('subtitle', 'en', $s['subtitle'] ?? '');
            $service->setTranslation('card_description', 'en', $s['subtitle'] ?? '');
            $service->setTranslation('rfq_name', 'en', $s['rfqName'] ?? $s['title'] ?? '');
            $service->setTranslation('image_caption', 'en', $s['imageCaption'] ?? ($s['title'] . ' Engineering View'));
            $service->setTranslation('meta_title', 'en', ($s['title'] . ' | Metal Plus India'));
            $service->setTranslation('meta_description', 'en', ($s['subtitle'] ?? $s['title']));

            // Set overview paragraphs as JSON array
            $overview = $s['overview'] ?? [];
            $service->overview = $overview;
            $service->save();

            // Clear old children on reseed
            $service->highlights()->delete();
            $service->components()->delete();
            $service->specs()->delete();
            $service->standards()->delete();
            $service->applications()->delete();

            // Seed Highlights
            if (!empty($s['highlights']) && is_array($s['highlights'])) {
                $hSort = 1;
                foreach ($s['highlights'] as $h) {
                    $highlight = new ServiceHighlight();
                    $highlight->service_id = $service->id;
                    $highlight->icon = $h['icon'] ?? 'fa-solid fa-check';
                    $highlight->setTranslation('title', 'en', $h['title'] ?? '');
                    $highlight->setTranslation('description', 'en', $h['desc'] ?? '');
                    $highlight->sort_order = $hSort++;
                    $highlight->save();
                }
            }

            // Seed Components
            if (!empty($s['components']) && is_array($s['components'])) {
                $cSort = 1;
                foreach ($s['components'] as $comp) {
                    $component = new ServiceComponent();
                    $component->service_id = $service->id;
                    $component->setTranslation('text', 'en', is_string($comp) ? $comp : json_encode($comp));
                    $component->sort_order = $cSort++;
                    $component->save();
                }
            }

            // Seed Specs (Technical Data Matrix)
            if (!empty($s['specs']) && is_array($s['specs'])) {
                $specSort = 1;
                foreach ($s['specs'] as $spec) {
                    $serviceSpec = new ServiceSpec();
                    $serviceSpec->service_id = $service->id;
                    $serviceSpec->setTranslation('label', 'en', $spec['label'] ?? '');
                    $serviceSpec->setTranslation('value', 'en', $spec['value'] ?? '');
                    $serviceSpec->sort_order = $specSort++;
                    $serviceSpec->save();
                }
            }

            // Seed Standards
            $standards = [];
            if ($slug === 'fire-hydrant') {
                $standards = ['IS:3844 Code of practice for installation of internal fire hydrants', 'IS:5290 Specification for landing valves (internal hydrants)', 'BS:5041 Fire hydrant systems equipment specification', 'NFPA 14 Standard for the Installation of Standpipe and Hose Systems'];
            } elseif ($slug === 'fire-sprinklers') {
                $standards = ['IS:15105 Design and installation of fixed automatic sprinkler systems', 'NFPA 13 Standard for the Installation of Sprinkler Systems', 'UL 199 Standard for Automatic Sprinklers for Fire-Protection Service', 'FM Class 2000 Automatic Sprinklers approval standard'];
            } elseif ($slug === 'certified-fire-rated-doors') {
                $standards = ['IS:3614 Fire check doors – specification for construction & testing', 'BS:476 Part 20 & 22 Methods for determination of the fire resistance of loadbearing/non-loadbearing elements', 'UL 10C Positive Pressure Fire Tests of Door Assemblies', 'CBRI Roorkee fire rating certification report'];
            } elseif ($slug === 'ms-ss-industrial-tanks') {
                $standards = ['ASME Boiler and Pressure Vessel Code Section VIII Div. 1', 'API 650 Welded Steel Tanks for Oil Storage', 'IS:2825 Code for unfired pressure vessels', 'Good Manufacturing Practice (GMP) & FDA compliance for pharma vessels'];
            } elseif ($slug === 'foundation-bolts-plates') {
                $standards = ['IS:5624 Foundation bolts specification', 'IS:1367 Technical supply conditions for threaded fasteners', 'ASTM A36 / IS:2062 Grade E250/E350 structural steel base plates', 'ISO 898-1 Mechanical properties of fasteners made of carbon steel and alloy steel'];
            } else {
                $standards = ['ISO 9001:2015 Precision Engineering & Quality Management', 'Bureau of Indian Standards (BIS) relevant industrial standards', 'CE & OSHA compliant industrial manufacturing practices'];
            }

            $stSort = 1;
            foreach ($standards as $st) {
                $standard = new ServiceStandard();
                $standard->service_id = $service->id;
                $standard->setTranslation('text', 'en', $st);
                $standard->sort_order = $stSort++;
                $standard->save();
            }

            // Seed Applications
            if (!empty($s['applications']) && is_array($s['applications'])) {
                $aSort = 1;
                foreach ($s['applications'] as $app) {
                    $application = new ServiceApplication();
                    $application->service_id = $service->id;
                    $application->setTranslation('text', 'en', is_string($app) ? $app : json_encode($app));
                    $application->sort_order = $aSort++;
                    $application->save();
                }
            }
        }
    }
}
