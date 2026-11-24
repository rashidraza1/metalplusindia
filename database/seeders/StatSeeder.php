<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Stat;

class StatSeeder extends Seeder
{
    public function run(): void
    {
        Stat::truncate();

        $stats = [
            [
                'value' => '25',
                'suffix' => '+',
                'label' => [
                    'en' => 'Years of Engineering',
                    'hi' => 'वर्षों की इंजीनियरिंग',
                    'de' => 'Jahre Engineering',
                    'es' => 'Años de Ingeniería',
                    'ar' => 'سنوات من التميز الهندسي',
                ],
                'badge' => [
                    'en' => 'Since 1999',
                    'hi' => '1999 से',
                    'de' => 'Seit 1999',
                    'es' => 'Desde 1999',
                    'ar' => 'منذ عام 1999',
                ],
                'sub_label' => [
                    'en' => 'Ultra-Tight Tolerances',
                    'hi' => 'अल्ट्रा-टाइट टॉलरेंस',
                    'de' => 'Ultra-enge Toleranzen',
                    'es' => 'Tolerancias Ultra-Ajustadas',
                    'ar' => 'تفاوتات دقيقة للغاية',
                ],
                'description' => [
                    'en' => 'Heavy gauge sheet stamping & CNC turned precision shafts.',
                    'hi' => 'भारी गेज शीट मुद्रांकन और सीएनसी सटीक घटक।',
                    'de' => 'Schwere Blechstanzung & CNC-Präzisionsdrehteile.',
                    'es' => 'Estampación de chapa gruesa y ejes de precisión CNC.',
                    'ar' => 'تشكيل الصفائح المعدنية الثقيلة والمخارط الدقيقة CNC.',
                ],
                'icon' => 'fa-solid fa-clock-rotate-left',
                'sort_order' => 1,
            ],
            [
                'value' => '1200',
                'suffix' => '+',
                'label' => [
                    'en' => 'Catalog Components',
                    'hi' => 'कैटलॉग कंपोनेंट्स',
                    'de' => 'Katalogkomponenten',
                    'es' => 'Componentes en Catálogo',
                    'ar' => 'مكونات في الكتالوج',
                ],
                'badge' => [
                    'en' => 'ISO Certified Catalog',
                    'hi' => 'आईएसओ प्रमाणित कैटलॉग',
                    'de' => 'ISO-Zertifiziert',
                    'es' => 'Certificado ISO',
                    'ar' => 'كتالوج معتمد من ISO',
                ],
                'sub_label' => [
                    'en' => '100% In-House Tooling',
                    'hi' => '100% इन-हाउस टूलिंग',
                    'de' => '100% Eigener Werkzeugbau',
                    'es' => 'Herramental 100% Propio',
                    'ar' => 'أدوات داخلية 100%',
                ],
                'description' => [
                    'en' => 'Dies, jigs, fixtures & rapid turnaround production lines.',
                    'hi' => 'डाई, जिग्स, फिक्सर और त्वरित उत्पादन लाइनें।',
                    'de' => 'Werkzeuge, Vorrichtungen & schnelle Prototypenfertigung.',
                    'es' => 'Matrices, plantillas, accesorios y prototipado rápido.',
                    'ar' => 'قوالب وتركيبات وخطوط إنتاج سريعة التسليم.',
                ],
                'icon' => 'fa-solid fa-industry',
                'sort_order' => 2,
            ],
            [
                'value' => '100',
                'suffix' => '%',
                'label' => [
                    'en' => 'QA Compliance',
                    'hi' => 'क्यूए अनुपालन',
                    'de' => 'QS-Konformität',
                    'es' => 'Cumplimiento de Calidad',
                    'ar' => 'الامتثال لضمان الجودة',
                ],
                'badge' => [
                    'en' => 'Quality Assurance',
                    'hi' => 'गुणवत्ता आश्वासन',
                    'de' => 'Qualitätssicherung',
                    'es' => 'Garantía de Calidad',
                    'ar' => 'ضمان الجودة',
                ],
                'sub_label' => [
                    'en' => 'Rigorous Hydro-Testing',
                    'hi' => 'कठोर हाइड्रो-परीक्षण',
                    'de' => 'Strenge Druckprüfung',
                    'es' => 'Pruebas Hidrostáticas Rigurosas',
                    'ar' => 'اختبار هيدروستاتيكي صارم',
                ],
                'description' => [
                    'en' => 'Pressure vessel hydrostatic, fire rating & weld-leak certified.',
                    'hi' => 'दबाव पोत हाइड्रोस्टैटिक और वेल्ड-लीक प्रमाणित।',
                    'de' => 'Druckbehälter-, Brandschutz- & Schweißnaht-Prüfung.',
                    'es' => 'Tanques a presión, resistencia al fuego y soldaduras certificadas.',
                    'ar' => 'شهادات فحص الضغط الهيدروستاتيكي واختبار تسرب اللحام.',
                ],
                'icon' => 'fa-solid fa-shield-halved',
                'sort_order' => 3,
            ],
            [
                'value' => '30',
                'suffix' => '+',
                'label' => [
                    'en' => 'Export Regions',
                    'hi' => 'निर्यात क्षेत्र',
                    'de' => 'Exportregionen',
                    'es' => 'Regiones de Exportación',
                    'ar' => 'مناطق تصدير حول العالم',
                ],
                'badge' => [
                    'en' => 'Global Distribution',
                    'hi' => 'वैश्विक वितरण',
                    'de' => 'Globaler Vertrieb',
                    'es' => 'Distribución Global',
                    'ar' => 'توزيع عالمي',
                ],
                'sub_label' => [
                    'en' => 'Global Industrial Delivery',
                    'hi' => 'वैश्विक औद्योगिक वितरण',
                    'de' => 'Internationale Industrie-Logistik',
                    'es' => 'Entrega Industrial Global',
                    'ar' => 'تسليم صناعي موثوق عالمياً',
                ],
                'description' => [
                    'en' => 'Supplying heavy engineering plants across Middle East, Asia & Africa.',
                    'hi' => 'मध्य पूर्व, एशिया और अफ्रीका में भारी इंजीनियरिंग संयंत्रों को आपूर्ति।',
                    'de' => 'Belieferung von Industrieanlagen im Nahen Osten, Asien & Afrika.',
                    'es' => 'Suministro a plantas en Medio Oriente, Asia y África.',
                    'ar' => 'توريد المصانع الكبرى في الشرق الأوسط وآسيا وإفريقيا.',
                ],
                'icon' => 'fa-solid fa-earth-americas',
                'sort_order' => 4,
            ],
        ];

        foreach ($stats as $st) {
            $record = new Stat();
            $record->value = $st['value'];
            $record->suffix = $st['suffix'];
            $record->icon = $st['icon'];
            $record->sort_order = $st['sort_order'];
            $record->is_active = true;

            foreach ($st['label'] as $loc => $val) {
                $record->setTranslation('label', $loc, $val);
            }
            foreach ($st['badge'] as $loc => $val) {
                $record->setTranslation('badge', $loc, $val);
            }
            foreach ($st['sub_label'] as $loc => $val) {
                $record->setTranslation('sub_label', $loc, $val);
            }
            foreach ($st['description'] as $loc => $val) {
                $record->setTranslation('description', $loc, $val);
            }
            $record->save();
        }
    }
}
