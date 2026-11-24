<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\UiString;

class UiStringSeeder extends Seeder
{
    public function run(): void
    {
        // Load extracted dictionary from extracted_content.json if available
        $jsonPath = base_path('extracted_content.json');
        $extractedDict = [];
        if (file_exists($jsonPath)) {
            $json = json_decode(file_get_contents($jsonPath), true);
            $extractedDict = $json['dictionary'] ?? [];
        }

        $strings = [
            // Navigation
            'nav_home' => [
                'en' => 'Home', 'hi' => 'होम', 'de' => 'Startseite', 'es' => 'Inicio', 'ar' => 'الرئيسية'
            ],
            'nav_about' => [
                'en' => 'About Us', 'hi' => 'हमारे बारे में', 'de' => 'Über uns', 'es' => 'Sobre Nosotros', 'ar' => 'معلومات عنا'
            ],
            'nav_services' => [
                'en' => 'Our Services', 'hi' => 'हमारी सेवाएँ', 'de' => 'Dienstleistungen', 'es' => 'Nuestros Servicios', 'ar' => 'خدماتنا'
            ],
            'nav_gallery' => [
                'en' => 'Gallery', 'hi' => 'गैलरी', 'de' => 'Galerie', 'es' => 'Galería', 'ar' => 'معرض الصور'
            ],
            'nav_clients' => [
                'en' => 'Clients', 'hi' => 'ग्राहक', 'de' => 'Kunden', 'es' => 'Clientes', 'ar' => 'العملاء'
            ],
            'nav_contact' => [
                'en' => 'Contact Us', 'hi' => 'संपर्क करें', 'de' => 'Kontakt', 'es' => 'Contáctenos', 'ar' => 'اتصل بنا'
            ],
            'btn_quote' => [
                'en' => 'REQUEST A QUOTE', 'hi' => 'कोटेशन का अनुरोध करें', 'de' => 'ANGEBOT ANFORDERN', 'es' => 'SOLICITAR COTIZACIÓN', 'ar' => 'طلب عرض أسعار'
            ],
            'btn_explore_products' => [
                'en' => 'Explore Products', 'hi' => 'उत्पाद देखें', 'de' => 'Produkte erkunden', 'es' => 'Explorar Productos', 'ar' => 'استكشف المنتجات'
            ],
            'btn_company_profile' => [
                'en' => 'Company Profile', 'hi' => 'कंपनी प्रोफाइल', 'de' => 'Unternehmensprofil', 'es' => 'Perfil de Empresa', 'ar' => 'ملف الشركة'
            ],
            'btn_read_more' => [
                'en' => 'Read More', 'hi' => 'अधिक पढ़ें', 'de' => 'Mehr lesen', 'es' => 'Leer Más', 'ar' => 'اقرأ المزيد'
            ],
            'btn_quick_rfq' => [
                'en' => 'Quick RFQ', 'hi' => 'त्वरित आरएफक्यू', 'de' => 'Schnelle Anfrage', 'es' => 'RFQ Rápido', 'ar' => 'طلب سريع'
            ],
            'btn_request_fast_quote' => [
                'en' => 'Request Fast Quote', 'hi' => 'त्वरित कोटेशन का अनुरोध करें', 'de' => 'Schnellangebot anfordern', 'es' => 'Solicitar Presupuesto Rápido', 'ar' => 'طلب عرض أسعار سريع'
            ],
            'btn_call_engineering' => [
                'en' => 'Call Engineering', 'hi' => 'इंजीनियरिंग को कॉल करें', 'de' => 'Technik anrufen', 'es' => 'Llamar a Ingeniería', 'ar' => 'الاتصال بالهندسة'
            ],
            'btn_whatsapp_spec' => [
                'en' => 'WhatsApp Spec Desk', 'hi' => 'व्हाट्सएप स्पेक डेस्क', 'de' => 'WhatsApp-Spezifikation', 'es' => 'Mesa de Especificaciones WhatsApp', 'ar' => 'مكتب المواصفات عبر واتساب'
            ],
            'live_manufacturing' => [
                'en' => 'Live Automated Manufacturing', 'hi' => 'लाइव स्वचालित विनिर्माण', 'de' => 'Automatisierte Live-Fertigung', 'es' => 'Fabricación Automatizada en Vivo', 'ar' => 'تصنيع آلي مباشر'
            ],
            'core_services_title' => [
                'en' => 'Our Core Services', 'hi' => 'हमारी मुख्य सेवाएँ', 'de' => 'Unsere Kernkompetenzen', 'es' => 'Nuestros Servicios Principales', 'ar' => 'خدماتنا الأساسية'
            ],
            'explore_all_services' => [
                'en' => 'Explore All Services', 'hi' => 'सभी सेवाएँ देखें', 'de' => 'Alle Dienstleistungen ansehen', 'es' => 'Ver Todos los Servicios', 'ar' => 'استكشف جميع الخدمات'
            ],
            'related_services' => [
                'en' => 'Related Services', 'hi' => 'संबंधित सेवाएँ', 'de' => 'Verwandte Dienstleistungen', 'es' => 'Servicios Relacionados', 'ar' => 'الخدمات ذات الصلة'
            ],
            'related_capabilities' => [
                'en' => 'Related Engineering Capabilities', 'hi' => 'संबंधित इंजीनियरिंग क्षमताएं', 'de' => 'Ähnliche Engineering-Lösungen', 'es' => 'Capacidades de Ingeniería Relacionadas', 'ar' => 'قدرات هندسية ذات صلة'
            ],
            'benchmarks_heading' => [
                'en' => 'PROVEN INDUSTRIAL BENCHMARKS & VERIFIED TRACK RECORD',
                'hi' => 'प्रमाणित औद्योगिक मानक और सत्यापित ट्रैक रिकॉर्ड',
                'de' => 'BEWÄHRTE INDUSTRIELLE MASSSTÄBE & VERIFIZIERTE ERFOLGE',
                'es' => 'PUNTOS DE REFERENCIA INDUSTRIALES COMPROBADOS Y TRAYECTORIA VERIFICADA',
                'ar' => 'معايير صناعية مثبتة وسجل حافل معتمد'
            ],
            'services_section_subtitle' => [
                'en' => 'ENGINEERING EXCELLENCE & PRODUCTION DIVISIONS',
                'hi' => 'इंजीनियरिंग उत्कृष्टता और उत्पादन प्रभाग',
                'de' => 'INGENIEURSKUNST & PRODUKTIONSBEREICHE',
                'es' => 'EXCELENCIA EN INGENIERÍA Y DIVISIONES DE PRODUCCIÓN',
                'ar' => 'التميز الهندسي وأقسام الإنتاج'
            ],
            'services_section_title' => [
                'en' => 'Precision Engineered Industrial Solutions',
                'hi' => 'सटीक इंजीनियर औद्योगिक समाधान',
                'de' => 'Präzisionsgefertigte Industrielösungen',
                'es' => 'Soluciones Industriales de Precisión',
                'ar' => 'حلول صناعية مصممة هندسياً بدقة'
            ],

            // Filter Tabs
            'filter_all' => [
                'en' => 'All Divisions', 'hi' => 'सभी प्रभाग', 'de' => 'Alle Bereiche', 'es' => 'Todas las Divisiones', 'ar' => 'جميع الأقسام'
            ],
            'filter_fire' => [
                'en' => 'Fire Protection', 'hi' => 'अग्नि सुरक्षा', 'de' => 'Brandschutz', 'es' => 'Protección Contra Incendios', 'ar' => 'الحماية من الحرائق'
            ],
            'filter_shutters' => [
                'en' => 'Rolling Shutters', 'hi' => 'रोलिंग शटर', 'de' => 'Rolltore', 'es' => 'Persianas Metálicas', 'ar' => 'الستائر الدوارة'
            ],
            'filter_doors' => [
                'en' => 'Gates & Doors', 'hi' => 'गेट और दरवाजे', 'de' => 'Tore & Türen', 'es' => 'Puertas y Accesos', 'ar' => 'الأبواب والمداخل'
            ],
            'filter_tanks' => [
                'en' => 'Tanks & Piping', 'hi' => 'टैंक और पाइपिंग', 'de' => 'Tanks & Rohrleitungen', 'es' => 'Tanques y Tuberías', 'ar' => 'الخزانات والأنابيب'
            ],
            'filter_bolts' => [
                'en' => 'Foundation Bolts', 'hi' => 'फाउंडेशन बोल्ट', 'de' => 'Ankerbolzen', 'es' => 'Pernos de Anclaje', 'ar' => 'مسامير التثبيت'
            ],

            // Service details labels
            'technical_data_matrix' => [
                'en' => 'Technical Data Matrix & Specifications',
                'hi' => 'तकनीकी डेटा मैट्रिक्स और विनिर्देश',
                'de' => 'Technische Datenmatrix & Spezifikationen',
                'es' => 'Matriz de Datos Técnicos y Especificaciones',
                'ar' => 'مصفوفة البيانات الفنية والمواصفات'
            ],
            'engineering_overview' => [
                'en' => 'Engineering & Operational Overview',
                'hi' => 'इंजीनियरिंग और परिचालन विवरण',
                'de' => 'Technischer & Betrieblicher Überblick',
                'es' => 'Resumen Operativo y de Ingeniería',
                'ar' => 'نظرة عامة هندسية وتشغيلية'
            ],
            'key_highlights' => [
                'en' => 'Key Engineering Highlights',
                'hi' => 'मुख्य इंजीनियरिंग विशेषताएं',
                'de' => 'Wichtigste technische Highlights',
                'es' => 'Aspectos Destacados de Ingeniería',
                'ar' => 'أبرز الملامح الهندسية'
            ],
            'system_components' => [
                'en' => 'System Components & Assemblies',
                'hi' => 'सिस्टम घटक और असेंबली',
                'de' => 'Systemkomponenten & Baugruppen',
                'es' => 'Componentes del Sistema y Ensamblajes',
                'ar' => 'مكونات النظام والتجميعات'
            ],
            'reference_standards' => [
                'en' => 'Applicable Engineering & Quality Standards',
                'hi' => 'लागू इंजीनियरिंग और गुणवत्ता मानक',
                'de' => 'Geltende Ingenieur- & Qualitätsnormen',
                'es' => 'Estándares Aplicables de Calidad e Ingeniería',
                'ar' => 'المعايير الهندسية ومعايير الجودة المطبقة'
            ],
            'target_applications' => [
                'en' => 'Industrial Applications & Sectors',
                'hi' => 'औद्योगिक अनुप्रयोग और क्षेत्र',
                'de' => 'Industrielle Anwendungen & Branchen',
                'es' => 'Aplicaciones y Sectores Industriales',
                'ar' => 'التطبيقات والقطاعات الصناعية'
            ],
            'sidebar_rfq_title' => [
                'en' => 'Direct Technical Consultation',
                'hi' => 'प्रत्यक्ष तकनीकी परामर्श',
                'de' => 'Direkte technische Beratung',
                'es' => 'Consulta Técnica Directa',
                'ar' => 'استشارة فنية مباشرة'
            ],
            'sidebar_rfq_desc' => [
                'en' => 'Submit your dimensional requirements, fabrication drawings or tender specifications for engineering evaluation.',
                'hi' => 'इंजीनियरिंग मूल्यांकन के लिए अपने आयाम आवश्यकताएं या चित्र जमा करें।',
                'de' => 'Reichen Sie Ihre Maßanforderungen oder Fertigungszeichnungen zur technischen Prüfung ein.',
                'es' => 'Envíe sus requisitos dimensionales o planos de fabricación para evaluación de ingeniería.',
                'ar' => 'أرسل متطلبات الأبعاد أو الرسومات الهندسية للتقييم الفني.'
            ],

            // Form fields
            'form_full_name' => [
                'en' => 'Full Name', 'hi' => 'पूरा नाम', 'de' => 'Vollständiger Name', 'es' => 'Nombre Completo', 'ar' => 'الاسم الكامل'
            ],
            'form_phone' => [
                'en' => 'Phone / WhatsApp', 'hi' => 'फ़ोन / व्हाट्सएप', 'de' => 'Telefon / WhatsApp', 'es' => 'Teléfono / WhatsApp', 'ar' => 'الهاتف / واتساب'
            ],
            'form_email' => [
                'en' => 'Work Email Address', 'hi' => 'ईमेल पता', 'de' => 'Geschäftliche E-Mail', 'es' => 'Correo Electrónico', 'ar' => 'البريد الإلكتروني للعمل'
            ],
            'form_company' => [
                'en' => 'Company Name', 'hi' => 'कंपनी का नाम', 'de' => 'Firmenname', 'es' => 'Nombre de la Empresa', 'ar' => 'اسم الشركة'
            ],
            'form_requirements' => [
                'en' => 'Project Requirements & Dimensions', 'hi' => 'परियोजना आवश्यकताएँ और आयाम', 'de' => 'Projektanforderungen & Abmessungen', 'es' => 'Requisitos del Proyecto y Dimensiones', 'ar' => 'متطلبات المشروع والأبعاد'
            ],
            'form_submit_rfq' => [
                'en' => 'Submit Technical RFQ', 'hi' => 'तकनीकी आरएफक्यू सबमिट करें', 'de' => 'Technische Anfrage absenden', 'es' => 'Enviar RFQ Técnico', 'ar' => 'إرسال طلب عروض الأسعار الفني'
            ],
            'form_success_msg' => [
                'en' => 'Your request has been submitted successfully. Our engineering desk will review and contact you within 2-4 business hours.',
                'hi' => 'आपका अनुरोध सफलतापूर्वक सबमिट हो गया है। हमारी इंजीनियरिंग टीम 2-4 घंटों में आपसे संपर्क करेगी।',
                'de' => 'Ihre Anfrage wurde erfolgreich übermittelt. Wir werden uns in Kürze bei Ihnen melden.',
                'es' => 'Su solicitud ha sido enviada con éxito. Nuestro equipo de ingeniería se comunicará con usted.',
                'ar' => 'تم إرسال طلبك بنجاح. سيقوم فريقنا الهندسي بمراجعته والاتصال بك في أقرب وقت.'
            ],
            'footer_corporate_office' => [
                'en' => 'Corporate Office & Works', 'hi' => 'कॉर्पोरेट कार्यालय और वर्क्स', 'de' => 'Hauptsitz & Werk', 'es' => 'Oficina Corporativa y Planta', 'ar' => 'المكتب الرئيسي والمصنع'
            ],
            'footer_quick_links' => [
                'en' => 'Quick Links', 'hi' => 'त्वरित लिंक', 'de' => 'Schnelllinks', 'es' => 'Enlaces Rápidos', 'ar' => 'روابط سريعة'
            ],
            'footer_our_services' => [
                'en' => 'Core Divisions', 'hi' => 'मुख्य प्रभाग', 'de' => 'Kernbereiche', 'es' => 'Divisiones Principales', 'ar' => 'الأقسام الرئيسية'
            ],
        ];

        // Merge with existing extracted dictionary if keys exist
        if (!empty($extractedDict)) {
            // Mapping existing keys
            $keyMap = [
                'h1Title' => 'hero_h1_title',
                'h1Desc' => 'hero_h1_desc',
                'btnH1' => 'btn_explore_products',
                'btnH2' => 'btn_company_profile',
                'stat1' => 'stat_card_1',
                'stat2' => 'stat_card_2',
                'stat3' => 'stat_card_3',
                'stat4' => 'stat_card_4',
                'secTitle' => 'services_section_title',
                'secSub' => 'services_section_subtitle',
            ];

            foreach ($keyMap as $oldKey => $newKey) {
                $translations = [];
                foreach (['en', 'hi', 'de', 'es', 'ar'] as $loc) {
                    if (isset($extractedDict[$loc][$oldKey])) {
                        $translations[$loc] = $extractedDict[$loc][$oldKey];
                    }
                }
                if (!empty($translations)) {
                    $strings[$newKey] = array_merge($strings[$newKey] ?? [], $translations);
                }
            }
        }

        foreach ($strings as $key => $values) {
            $record = UiString::firstOrNew(['key' => $key]);
            foreach ($values as $locale => $val) {
                $record->setTranslation('value', $locale, $val);
            }
            $record->save();
        }
    }
}
