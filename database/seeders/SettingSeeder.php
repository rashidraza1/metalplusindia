<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Setting;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            [
                'group' => 'general',
                'key' => 'site_name',
                'value' => [
                    'en' => 'Metal Plus India',
                    'hi' => 'मेटल प्लस इंडिया',
                    'de' => 'Metal Plus India',
                    'es' => 'Metal Plus India',
                    'ar' => 'ميتال بلس الهند',
                ],
                'is_public' => true,
            ],
            [
                'group' => 'general',
                'key' => 'site_tagline',
                'value' => [
                    'en' => 'Precision Metal Fabrication & Turned Components',
                    'hi' => 'प्रिसिजन मेटल फैब्रिकेशन और टर्न्ड कंपोनेंट्स',
                    'de' => 'Präzisionsmetallverarbeitung & Drehteile',
                    'es' => 'Fabricación de Metal de Precisión y Componentes Torneados',
                    'ar' => 'تصنيع المعادن الدقيقة والمكونات المخروطة',
                ],
                'is_public' => true,
            ],
            [
                'group' => 'contact',
                'key' => 'phone',
                'value' => ['en' => '+91 93024 55550'],
                'is_public' => true,
            ],
            [
                'group' => 'contact',
                'key' => 'email',
                'value' => ['en' => 'info@metalplusindia.com'],
                'is_public' => true,
            ],
            [
                'group' => 'contact',
                'key' => 'whatsapp',
                'value' => ['en' => '+919302455550'],
                'is_public' => true,
            ],
            [
                'group' => 'contact',
                'key' => 'whatsapp_message',
                'value' => [
                    'en' => 'Hello Metal Plus India, I would like to inquire about your engineering services and request a quotation.',
                    'hi' => 'नमस्ते मेटल प्लस इंडिया, मैं आपकी इंजीनियरिंग सेवाओं के बारे में पूछताछ करना चाहता हूँ।',
                    'de' => 'Hallo Metal Plus India, ich möchte mich über Ihre Ingenieurdienstleistungen erkundigen.',
                    'es' => 'Hola Metal Plus India, me gustaría consultar sobre sus servicios de ingeniería.',
                    'ar' => 'مرحبًا ميتال بلس الهند، أود الاستفسار عن خدماتكم الهندسية وطلب عرض أسعار.',
                ],
                'is_public' => true,
            ],
            [
                'group' => 'contact',
                'key' => 'address',
                'value' => [
                    'en' => 'Industrial Area, Sanwer Road, Indore, Madhya Pradesh 452015, India',
                    'hi' => 'इंडस्ट्रियल एरिया, सांवेर रोड, इंदौर, मध्य प्रदेश 452015, भारत',
                    'de' => 'Industriegebiet, Sanwer Road, Indore, Madhya Pradesh 452015, Indien',
                    'es' => 'Área Industrial, Sanwer Road, Indore, Madhya Pradesh 452015, India',
                    'ar' => 'المنطقة الصناعية، طريق سانور، إندور، ماديا براديش 452015، الهند',
                ],
                'is_public' => true,
            ],
            [
                'group' => 'contact',
                'key' => 'location_short',
                'value' => [
                    'en' => 'Indore, Madhya Pradesh, India',
                    'hi' => 'इंदौर, मध्य प्रदेश, भारत',
                    'de' => 'Indore, Madhya Pradesh, Indien',
                    'es' => 'Indore, Madhya Pradesh, India',
                    'ar' => 'إندور، ماديا براديش، الهند',
                ],
                'is_public' => true,
            ],
            [
                'group' => 'branding',
                'key' => 'iso_badge',
                'value' => [
                    'en' => 'ISO 9001:2015 Precision Engineering',
                    'hi' => 'ISO 9001:2015 प्रिसिजन इंजीनियरिंग',
                    'de' => 'ISO 9001:2015 Präzisionstechnik',
                    'es' => 'ISO 9001:2015 Ingeniería de Precisión',
                    'ar' => 'هندسة دقيقة معتمدة وفقًا لمعيار ISO 9001:2015',
                ],
                'is_public' => true,
            ],
            [
                'group' => 'branding',
                'key' => 'hero_video',
                'value' => ['en' => '/video/RR-PLAST-FRONT-PAGE-SLIDE-DESKTOP.mp4'],
                'is_public' => true,
            ],
            [
                'group' => 'branding',
                'key' => 'hero_poster',
                'value' => ['en' => '/images/fire-hydrant.png'],
                'is_public' => true,
            ],
            [
                'group' => 'footer',
                'key' => 'about_text',
                'value' => [
                    'en' => 'Precision metal fabrication, fire protection systems, heavy-duty industrial doors, rolling shutters, MS & SS process tanks, and CNC engineered components exceeding global industrial benchmarks.',
                    'hi' => 'प्रिसिजन मेटल फैब्रिकेशन, फायर प्रोटेक्शन सिस्टम्स, हेवी-ड्यूटी इंडस्ट्रियल दरवाजे, रोलिंग शटर, एमएस और एसएस प्रोसेस टैंक और सीएनसी इंजीनियर कंपोनेंट्स।',
                    'de' => 'Präzisionsmetallverarbeitung, Brandschutzsysteme, hochbelastbare Industrietore, Rolltore, Prozessbehälter aus Normal- und Edelstahl.',
                    'es' => 'Fabricación de metal de precisión, sistemas de protección contra incendios, puertas industriales de alta resistencia y tanques de proceso.',
                    'ar' => 'تصنيع المعادن بدقة، وأنظمة الحماية من الحرائق، والأبواب الصناعية للخدمة الشاقة، والستائر الدوارة، وخزانات المعالجة المصنوعة من الفولاذ المقاوم للصدأ.',
                ],
                'is_public' => true,
            ],
            [
                'group' => 'footer',
                'key' => 'copyright',
                'value' => [
                    'en' => '© ' . date('Y') . ' Metal Plus India. All rights reserved. ISO 9001:2015 Certified Precision Engineering.',
                    'hi' => '© ' . date('Y') . ' मेटल प्लस इंडिया। सर्वाधिकार सुरक्षित। ISO 9001:2015 प्रमाणित प्रिसिजन इंजीनियरिंग।',
                    'de' => '© ' . date('Y') . ' Metal Plus India. Alle Rechte vorbehalten.',
                    'es' => '© ' . date('Y') . ' Metal Plus India. Todos los derechos reservados.',
                    'ar' => '© ' . date('Y') . ' ميتال بلس الهند. جميع الحقوق محفوظة.',
                ],
                'is_public' => true,
            ],
            [
                'group' => 'seo',
                'key' => 'default_meta_title',
                'value' => [
                    'en' => 'Metal Plus India | Precision Metal Fabrication, Fire Doors & Turnkey Solutions',
                    'hi' => 'मेटल प्लस इंडिया | प्रिसिजन मेटल फैब्रिकेशन, फायर डोर्स और इंजीनियरिंग सोल्यूशंस',
                    'de' => 'Metal Plus India | Präzisionsmetallverarbeitung & Brandschutztüren',
                    'es' => 'Metal Plus India | Fabricación de Metal de Precisión y Puertas Cortafuego',
                    'ar' => 'ميتال بلس الهند | تصنيع المعادن الدقيقة وأبواب مقاومة للحريق',
                ],
                'is_public' => true,
            ],
            [
                'group' => 'seo',
                'key' => 'default_meta_description',
                'value' => [
                    'en' => 'Metal Plus India is an ISO 9001:2015 certified manufacturer of precision sheet metal components, fire protection systems, rolling shutters, certified fire doors, and MS/SS storage tanks in Indore, India.',
                    'hi' => 'मेटल प्लस इंडिया इंदौर, भारत में प्रिसिजन शीट मेटल कंपोनेंट्स, फायर प्रोटेक्शन सिस्टम्स, रोलिंग शटर, प्रमाणित फायर डोर्स और स्टोरेज टैंक का एक ISO 9001:2015 प्रमाणित निर्माता है।',
                    'de' => 'Metal Plus India ist ein nach ISO 9001:2015 zertifizierter Hersteller von Präzisionsblechteilen, Brandschutzsystemen und Edelstahltanks in Indore, Indien.',
                    'es' => 'Metal Plus India es un fabricante certificado ISO 9001:2015 de componentes de chapa de precisión, puertas contra incendios y tanques de proceso en Indore, India.',
                    'ar' => 'ميتال بلس الهند هي شركة حاصلة على شهادة ISO 9001:2015 لتصنيع مكونات الصفائح المعدنية الدقيقة وأنظمة الحماية من الحرائق في إندور، الهند.',
                ],
                'is_public' => true,
            ],
        ];

        foreach ($settings as $s) {
            $record = Setting::firstOrNew(['key' => $s['key']]);
            $record->group = $s['group'];
            $record->is_public = $s['is_public'];
            foreach ($s['value'] as $loc => $val) {
                $record->setTranslation('value', $loc, $val);
            }
            $record->save();
        }
    }
}
