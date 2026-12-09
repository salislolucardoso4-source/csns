<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CmsRecordSeeder extends Seeder
{
    public function run(): void
    {
        if (DB::table('cms_records')->count() > 0) {
            return;
        }

        $now = now();
        $rows = [
            ['module' => 'pages', 'title' => 'About Us', 'slug' => 'about-us', 'subtitle' => 'Corporate Profile Page', 'content' => 'Profil lengkap perusahaan IT & solusi teknologi enterprise.', 'status' => 'published', 'sort_order' => 1],
            ['module' => 'pages', 'title' => 'Privacy Policy', 'slug' => 'privacy-policy', 'subtitle' => 'Legal Page', 'content' => 'Kebijakan privasi dan perlindungan data pelanggan.', 'status' => 'published', 'sort_order' => 2],
            ['module' => 'blog', 'title' => 'Arsitektur Hybrid Laravel 12 + Go untuk Aplikasi Enterprise', 'slug' => 'arsitektur-hybrid-laravel-go', 'subtitle' => 'Engineering • Admin', 'content' => 'Bagaimana memisahkan CMS Laravel dan REST API Go untuk performa maksimal.', 'status' => 'published', 'sort_order' => 1],
            ['module' => 'payments', 'title' => 'INV-2026-001 — KopSys Perpetual License', 'slug' => 'inv-2026-001', 'subtitle' => 'Rp 15.000.000 • Bank Transfer', 'content' => 'Pembayaran lunas lisensi KopSys untuk Koperasi Sejahtera.', 'status' => 'published', 'sort_order' => 1],
            ['module' => 'careers', 'title' => 'Senior Network Engineer (MikroTik / Cisco)', 'slug' => 'senior-network-engineer', 'subtitle' => 'Full-Time • On-Site / Hybrid', 'content' => 'Dicari Network Engineer berpengalaman konfigurasi BGP, VLAN, dan Firewall.', 'status' => 'published', 'sort_order' => 1],
            ['module' => 'teams', 'title' => 'Andi Pratama', 'slug' => 'andi-pratama', 'subtitle' => 'Chief Technology Officer (CTO)', 'content' => 'Berpengalaman 12+ tahun di arsitektur sistem enterprise dan infrastruktur jaringan.', 'status' => 'published', 'sort_order' => 1],
            ['module' => 'announcements', 'title' => 'Promo Pengadaan Server & CCTV Q1 2026', 'slug' => 'promo-q1-2026', 'subtitle' => 'All Visitors • Active', 'content' => 'Diskon hingga 15% untuk paket pengadaan server Dell & instalasi CCTV.', 'status' => 'published', 'sort_order' => 1],
            ['module' => 'faqs', 'title' => 'Apakah aplikasi siap pakai bisa dikustomisasi?', 'slug' => 'faq-kustomisasi-aplikasi', 'subtitle' => 'Software', 'content' => 'Ya, seluruh aplikasi siap pakai kami mendukung penyesuaian modul dan branding perusahaan.', 'status' => 'published', 'sort_order' => 1],
            ['module' => 'newsletters', 'title' => 'procurement@mitrakorporat.co.id', 'slug' => null, 'subtitle' => 'Subscribed via Homepage', 'content' => null, 'status' => 'published', 'sort_order' => 1],
            ['module' => 'locations', 'title' => 'Dili — Timor-Leste / Jakarta — Indonesia', 'slug' => 'dili-jakarta', 'subtitle' => 'Regional Office', 'content' => 'Layanan pengiriman perangkat IT dan dukungan on-site regional.', 'status' => 'published', 'sort_order' => 1],
        ];

        foreach ($rows as &$r) {
            $r['created_at'] = $now;
            $r['updated_at'] = $now;
        }

        DB::table('cms_records')->insert($rows);
    }
}
