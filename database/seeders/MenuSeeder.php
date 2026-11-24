<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Menu;
use App\Models\MenuItem;
use App\Models\ServiceCategory;

class MenuSeeder extends Seeder
{
    public function run(): void
    {
        \Illuminate\Support\Facades\Schema::disableForeignKeyConstraints();
        MenuItem::truncate();
        Menu::truncate();
        \Illuminate\Support\Facades\Schema::enableForeignKeyConstraints();

        // 1. Header Navigation Menu
        $headerMenu = Menu::create([
            'code' => 'main-header',
            'name' => 'Main Header Navigation',
            'location' => 'header',
            'is_active' => true,
        ]);

        $navItems = [
            [
                'label' => ['en' => 'Home', 'hi' => 'होम', 'de' => 'Startseite', 'es' => 'Inicio', 'ar' => 'الرئيسية'],
                'type' => 'route',
                'route_name' => 'home',
                'url' => '/',
                'sort_order' => 1,
            ],
            [
                'label' => ['en' => 'About Us', 'hi' => 'हमारे बारे में', 'de' => 'Über uns', 'es' => 'Sobre Nosotros', 'ar' => 'معلومات عنا'],
                'type' => 'route',
                'route_name' => 'about',
                'url' => '/about-us',
                'sort_order' => 2,
            ],
            [
                'label' => ['en' => 'Our Services', 'hi' => 'हमारी सेवाएँ', 'de' => 'Dienstleistungen', 'es' => 'Nuestros Servicios', 'ar' => 'خدماتنا'],
                'type' => 'route',
                'route_name' => 'services.index',
                'url' => '/services',
                'sort_order' => 3,
                'has_dropdown' => true,
            ],
            [
                'label' => ['en' => 'Gallery', 'hi' => 'गैलरी', 'de' => 'Galerie', 'es' => 'Galería', 'ar' => 'معرض الصور'],
                'type' => 'route',
                'route_name' => 'gallery',
                'url' => '/gallery',
                'sort_order' => 4,
            ],
            [
                'label' => ['en' => 'Clients', 'hi' => 'ग्राहक', 'de' => 'Kunden', 'es' => 'Clientes', 'ar' => 'العملاء'],
                'type' => 'route',
                'route_name' => 'clients',
                'url' => '/clients',
                'sort_order' => 5,
            ],
            [
                'label' => ['en' => 'Contact Us', 'hi' => 'संपर्क करें', 'de' => 'Kontakt', 'es' => 'Contáctenos', 'ar' => 'اتصل بنا'],
                'type' => 'route',
                'route_name' => 'contact',
                'url' => '/contact-us',
                'sort_order' => 6,
            ],
        ];

        foreach ($navItems as $itemData) {
            $hasDropdown = $itemData['has_dropdown'] ?? false;
            unset($itemData['has_dropdown']);

            $item = new MenuItem();
            $item->menu_id = $headerMenu->id;
            $item->type = $itemData['type'];
            $item->route_name = $itemData['route_name'];
            $item->url = $itemData['url'];
            $item->sort_order = $itemData['sort_order'];
            $item->is_active = true;

            foreach ($itemData['label'] as $loc => $lbl) {
                $item->setTranslation('label', $loc, $lbl);
            }
            $item->save();

            // Add categories as children for services dropdown
            if ($hasDropdown) {
                $categories = ServiceCategory::active()->get();
                $cOrder = 1;
                foreach ($categories as $cat) {
                    $child = new MenuItem();
                    $child->menu_id = $headerMenu->id;
                    $child->parent_id = $item->id;
                    $child->type = 'route';
                    $child->route_name = 'services.category';
                    $child->url = '/services/' . $cat->slug;
                    $child->target_id = $cat->id;
                    $child->sort_order = $cOrder++;
                    $child->is_active = true;

                    foreach (['en', 'hi', 'de', 'es', 'ar'] as $l) {
                        $child->setTranslation('label', $l, $cat->getTranslation('name', $l, false) ?: $cat->name);
                    }
                    $child->save();
                }
            }
        }

        // 2. Footer Quick Links Menu
        $footerQuick = Menu::create([
            'code' => 'footer-quick-links',
            'name' => 'Footer Quick Links',
            'location' => 'footer',
            'is_active' => true,
        ]);

        $quickLinks = [
            ['label' => ['en' => 'Precision Engineering', 'hi' => 'प्रिसिजन इंजीनियरिंग', 'de' => 'Präzisionstechnik', 'es' => 'Ingeniería de Precisión', 'ar' => 'هندسة دقيقة'], 'route' => 'about', 'url' => '/about-us'],
            ['label' => ['en' => 'Quality Certifications', 'hi' => 'गुणवत्ता प्रमाणपत्र', 'de' => 'Qualitätszertifikate', 'es' => 'Certificaciones de Calidad', 'ar' => 'شهادات الجودة'], 'route' => 'about', 'url' => '/about-us#certifications'],
            ['label' => ['en' => 'Infrastructure & Plant', 'hi' => 'बुनियादी ढाँचा और संयंत्र', 'de' => 'Infrastruktur & Werk', 'es' => 'Infraestructura y Planta', 'ar' => 'البنية التحتية والمصنع'], 'route' => 'about', 'url' => '/about-us#infrastructure'],
            ['label' => ['en' => 'Client Portfolio', 'hi' => 'क्लाइंट पोर्टफोलियो', 'de' => 'Kundenportfolio', 'es' => 'Portafolio de Clientes', 'ar' => 'ملف العملاء'], 'route' => 'clients', 'url' => '/clients'],
            ['label' => ['en' => 'Request Direct RFQ', 'hi' => 'प्रत्यक्ष आरएफक्यू अनुरोध', 'de' => 'Direktanfrage', 'es' => 'Solicitar RFQ Directo', 'ar' => 'طلب مباشر لعروض الأسعار'], 'route' => 'rfq.index', 'url' => '/request-quote'],
        ];

        $qOrder = 1;
        foreach ($quickLinks as $ql) {
            $mItem = new MenuItem();
            $mItem->menu_id = $footerQuick->id;
            $mItem->type = 'route';
            $mItem->route_name = $ql['route'];
            $mItem->url = $ql['url'];
            $mItem->sort_order = $qOrder++;
            $mItem->is_active = true;

            foreach ($ql['label'] as $loc => $txt) {
                $mItem->setTranslation('label', $loc, $txt);
            }
            $mItem->save();
        }
    }
}
