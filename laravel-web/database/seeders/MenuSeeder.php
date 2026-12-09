<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MenuSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        $menus = [
            [
                'name' => 'Main menu',
                'slug' => 'main-menu',
                'location' => 'header',
                'status' => 'published',
                'items' => json_encode([
                    ['label' => '5 Service Pillars', 'url' => '/#layanan', 'target' => '_self'],
                    ['label' => 'Product Catalog', 'url' => '/katalog', 'target' => '_self'],
                    ['label' => 'Portfolio', 'url' => '/#portfolio', 'target' => '_self'],
                    ['label' => 'Free Consultation', 'url' => '/konsultasi', 'target' => '_self'],
                ]),
            ],
            [
                'name' => 'About Us',
                'slug' => 'about-us',
                'location' => 'footer',
                'status' => 'published',
                'items' => json_encode([
                    ['label' => 'Company Profile', 'url' => '/#layanan', 'target' => '_self'],
                    ['label' => 'Our Teams', 'url' => '/#portfolio', 'target' => '_self'],
                    ['label' => 'Careers', 'url' => '/konsultasi', 'target' => '_self'],
                ]),
            ],
            [
                'name' => 'Support',
                'slug' => 'support',
                'location' => 'footer',
                'status' => 'published',
                'items' => json_encode([
                    ['label' => 'Request Quotation (RFQ)', 'url' => '/konsultasi', 'target' => '_self'],
                    ['label' => 'SLA & Maintenance', 'url' => '/layanan/network-engineering', 'target' => '_self'],
                    ['label' => 'Contact Sales', 'url' => '/konsultasi', 'target' => '_self'],
                ]),
            ],
            [
                'name' => 'Useful links',
                'slug' => 'useful-links',
                'location' => 'footer',
                'status' => 'published',
                'items' => json_encode([
                    ['label' => 'IT Supplies (Hardware)', 'url' => '/katalog?type=hardware', 'target' => '_self'],
                    ['label' => 'Ready-to-Use Software', 'url' => '/katalog?type=software', 'target' => '_self'],
                    ['label' => 'Case Studies', 'url' => '/#portfolio', 'target' => '_self'],
                ]),
            ],
            [
                'name' => 'Footer bottom menu',
                'slug' => 'footer-bottom-menu',
                'location' => 'footer_bottom',
                'status' => 'published',
                'items' => json_encode([
                    ['label' => 'Privacy Policy', 'url' => '/#', 'target' => '_self'],
                    ['label' => 'Terms of Service', 'url' => '/#', 'target' => '_self'],
                ]),
            ],
            [
                'name' => 'Resources',
                'slug' => 'resources',
                'location' => 'footer',
                'status' => 'published',
                'items' => json_encode([
                    ['label' => 'Product Catalog API', 'url' => '/api/v1/products', 'target' => '_blank'],
                    ['label' => 'IT Consultation', 'url' => '/konsultasi', 'target' => '_self'],
                ]),
            ],
            [
                'name' => 'We offer',
                'slug' => 'we-offer',
                'location' => 'footer',
                'status' => 'published',
                'items' => json_encode([
                    ['label' => 'Software Development', 'url' => '/layanan/software-development', 'target' => '_self'],
                    ['label' => 'Network Engineering', 'url' => '/layanan/network-engineering', 'target' => '_self'],
                    ['label' => 'IT Supplies', 'url' => '/layanan/it-supplies', 'target' => '_self'],
                    ['label' => 'Ready-to-Use Software', 'url' => '/layanan/penjualan-aplikasi', 'target' => '_self'],
                    ['label' => 'IT Consultant', 'url' => '/layanan/it-consultant', 'target' => '_self'],
                ]),
            ],
        ];

        foreach ($menus as &$m) {
            $m['created_at'] = $now;
            $m['updated_at'] = $now;
        }

        DB::table('menus')->upsert($menus, ['slug'], ['name', 'location', 'items', 'status', 'updated_at']);
    }
}
