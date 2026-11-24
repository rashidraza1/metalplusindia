<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\HeroSlide;
use App\Models\HeroMiniCard;

class HeroSeeder extends Seeder
{
    public function run(): void
    {
        HeroSlide::truncate();
        HeroMiniCard::truncate();

        // Main Hero Slide with Video background
        $hero = new HeroSlide();
        $hero->setTranslation('badge_text', 'en', 'Live Automated Manufacturing');
        $hero->setTranslation('badge_text', 'hi', 'लाइव स्वचालित विनिर्माण');
        $hero->setTranslation('badge_text', 'de', 'Automatisierte Live-Fertigung');
        $hero->setTranslation('badge_text', 'es', 'Fabricación Automatizada en Vivo');
        $hero->setTranslation('badge_text', 'ar', 'تصنيع آلي مباشر');

        $hero->setTranslation('title', 'en', 'High Performance <br><span class="text-transparent bg-clip-text bg-gradient-to-r from-teal-400 to-amber-300">Metal Fabrication &</span> Turned Components');
        $hero->setTranslation('title', 'hi', 'उच्च प्रदर्शन <br><span class="text-transparent bg-clip-text bg-gradient-to-r from-teal-400 to-amber-300">मेटल फैब्रिकेशन और</span> टर्न्ड कंपोनेंट्स');
        $hero->setTranslation('title', 'de', 'Hochleistungs- <br><span class="text-transparent bg-clip-text bg-gradient-to-r from-teal-400 to-amber-300">Metallverarbeitung &</span> Drehteile');
        $hero->setTranslation('title', 'es', 'Alto Rendimiento en <br><span class="text-transparent bg-clip-text bg-gradient-to-r from-teal-400 to-amber-300">Fabricación de Metal y</span> Componentes');
        $hero->setTranslation('title', 'ar', 'عالي الأداء <br><span class="text-transparent bg-clip-text bg-gradient-to-r from-teal-400 to-amber-300">تصنيع المعادن و</span> المكونات المخروطة');

        $hero->setTranslation('description', 'en', 'Delivering high-tolerance custom sheet metal, CNC precision components, and heavy engineering solutions designed to exceed global industrial standards.');
        $hero->setTranslation('description', 'hi', 'वैश्विक औद्योगिक मानकों को पार करने के लिए डिज़ाइन किए गए उच्च-सहनशीलता कस्टम शीट मेटल, सीएनसी सटीक घटक और भारी इंजीनियरिंग समाधान प्रदान करना।');
        $hero->setTranslation('description', 'de', 'Lieferung hochpräziser Blechteile, CNC-Präzisionskomponenten und schwerer technischer Lösungen nach weltweiten Industriestandards.');
        $hero->setTranslation('description', 'es', 'Entrega de chapa metálica personalizada de alta tolerancia, componentes CNC de precisión y soluciones de ingeniería pesada.');
        $hero->setTranslation('description', 'ar', 'تقديم صفائح معدنية مخصصة عالية التحمل، ومكونات دقيقة باستخدام الحاسب الآلي (CNC)، وحلول هندسية ثقيلة.');

        $hero->setTranslation('button1_label', 'en', 'Explore Products');
        $hero->button1_url = '#services';

        $hero->setTranslation('button2_label', 'en', 'Company Profile');
        $hero->button2_url = '#about';

        $hero->media_type = 'video';
        $hero->video_file = '/video/RR-PLAST-FRONT-PAGE-SLIDE-DESKTOP.mp4';
        $hero->video_poster = '/images/fire-hydrant.png';
        $hero->image = '/images/fire-hydrant.png';
        $hero->overlay_opacity = 75;
        $hero->sort_order = 1;
        $hero->is_active = true;
        $hero->save();

        // 4 Core Service Mini Cards
        $miniCards = [
            [
                'icon' => 'fa-solid fa-fire-extinguisher',
                'title' => [
                    'en' => 'Fire Fighting & Gas Suppression',
                    'hi' => 'अग्नि सुरक्षा और गैस सप्रेशन',
                    'de' => 'Brandschutz & Gaslöschanlagen',
                    'es' => 'Extinción de Incendios y Gas',
                    'ar' => 'مكافحة الحرائق وإخماد الغاز',
                ],
                'subtitle' => [
                    'en' => 'Turnkey active fire fitting & LOT systems',
                    'hi' => 'टर्नकी सक्रिय फायर फिटिंग सिस्टम',
                    'de' => 'Schlüsselfertige Brandschutzsysteme',
                    'es' => 'Sistemas integrales de extinción',
                    'ar' => 'أنظمة إطفاء الحرائق المتكاملة',
                ],
                'url' => '#services',
                'sort_order' => 1,
            ],
            [
                'icon' => 'fa-solid fa-warehouse',
                'title' => [
                    'en' => 'Rolling Shutters & Sliding Gates',
                    'hi' => 'रोलिंग शटर और स्लाइडिंग गेट',
                    'de' => 'Rolltore & Schiebetore',
                    'es' => 'Persianas y Puertas Correderas',
                    'ar' => 'ستائر دوارة وبوابات منزلقة',
                ],
                'subtitle' => [
                    'en' => 'Motorized heavy-gauge steel automation',
                    'hi' => 'मोटराइज्ड हेवी-गेज स्टील ऑटोमेशन',
                    'de' => 'Motorisierte Hochleistungs-Stahlautomation',
                    'es' => 'Automatización de acero pesado motorizada',
                    'ar' => 'أتمتة فولاذية ثقيلة بمحركات',
                ],
                'url' => '#services',
                'sort_order' => 2,
            ],
            [
                'icon' => 'fa-solid fa-door-open',
                'title' => [
                    'en' => 'Certified Fire & Clean Room Doors',
                    'hi' => 'प्रमाणित फायर और क्लीन रूम दरवाजे',
                    'de' => 'Zertifizierte Brand- & Reinraumtüren',
                    'es' => 'Puertas Cortafuego y Salas Limpias',
                    'ar' => 'أبواب معتمدة ومقاومة للحريق',
                ],
                'subtitle' => [
                    'en' => 'Up to 240 mins rating & pharma finish',
                    'hi' => '240 मिनट तक रेटिंग और फार्मा फिनिश',
                    'de' => 'Bis zu 240 Min. Rating & Pharma-Finish',
                    'es' => 'Hasta 240 min de clasificación y acabado farmacéutico',
                    'ar' => 'تصنيف يصل إلى 240 دقيقة وتشطيب دوائي',
                ],
                'url' => '#services',
                'sort_order' => 3,
            ],
            [
                'icon' => 'fa-solid fa-database',
                'title' => [
                    'en' => 'MS & SS Tanks & Industrial Pipelines',
                    'hi' => 'एमएस और एसएस टैंक और पाइपलाइन',
                    'de' => 'Tanks & Industrie-Rohrleitungen',
                    'es' => 'Tanques MS/SS y Tuberías',
                    'ar' => 'خزانات وأنابيب صناعية',
                ],
                'subtitle' => [
                    'en' => 'Pressure vessels & utility distribution',
                    'hi' => 'प्रेशर वेसल्स और यूटिलिटी वितरण',
                    'de' => 'Druckbehälter & Versorgungsverteilung',
                    'es' => 'Recipientes a presión y distribución de servicios',
                    'ar' => 'أوعية الضغط وتوزيع المرافق',
                ],
                'url' => '#services',
                'sort_order' => 4,
            ],
        ];

        foreach ($miniCards as $mc) {
            $card = new HeroMiniCard();
            $card->icon = $mc['icon'];
            $card->url = $mc['url'];
            $card->sort_order = $mc['sort_order'];
            $card->is_active = true;
            foreach ($mc['title'] as $loc => $t) {
                $card->setTranslation('title', $loc, $t);
            }
            foreach ($mc['subtitle'] as $loc => $st) {
                $card->setTranslation('subtitle', $loc, $st);
            }
            $card->save();
        }
    }
}
