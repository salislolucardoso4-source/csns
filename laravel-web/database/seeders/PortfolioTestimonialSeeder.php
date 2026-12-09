<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PortfolioTestimonialSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();
        $serviceIds = DB::table('services')->pluck('id', 'slug');

        $portfolios = [
            [
                'service_id' => $serviceIds['software-development'] ?? null,
                'title' => 'Sistem ERP Distribusi & Gudang Multi-Cabang',
                'slug' => 'erp-distribusi-pt-maju-logistik',
                'client_name' => 'PT Maju Logistik Nusantara',
                'industry' => 'Logistik & Distribusi',
                'summary' => 'Integrasi stok 14 gudang regional, purchase order, surat jalan, dan pelaporan keuangan secara real-time.',
                'challenge' => 'Rekonsiliasi stok antar cabang sebelumnya memakan waktu 4 hari kerja secara manual menggunakan spreadsheet.',
                'solution' => 'Membangun ERP berbasis Laravel 12 dan API Go untuk sinkronisasi barcode scanner gudang berkecepatan tinggi.',
                'results' => json_encode(['Waktu tutup buku turun 70%', 'Akurasi stok mencapai 99.4%', 'Digunakan 180+ staf operasional']),
                'tech_stack' => json_encode(['Laravel 12', 'Go Fiber', 'MySQL 8', 'Alpine.js', 'Redis']),
                'thumbnail' => 'portfolios/erp-logistik.webp',
                'gallery' => json_encode(['portfolios/erp-logistik.webp']),
                'project_url' => null,
                'completed_at' => '2025-01-15',
                'is_featured' => true,
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'service_id' => $serviceIds['network-engineering'] ?? null,
                'title' => 'Redesign Jaringan Core Fiber & Failover 3 ISP Rumah Sakit',
                'slug' => 'network-core-rs-harapan-medika',
                'client_name' => 'RS Harapan Medika',
                'industry' => 'Kesehatan',
                'summary' => 'Modernisasi infrastruktur jaringan 6 lantai dengan segmentasi VLAN medis, WiFi roaming, dan failover otomatis.',
                'challenge' => 'SIMRS sering mengalami lag dan terputus saat jam sibuk pendaftaran pasien.',
                'solution' => 'Implementasi MikroTik CCR2004 sebagai core router, switch managed PoE antar lantai, dan monitoring Grafana/Zabbix.',
                'results' => json_encode(['Uptime jaringan 99.98%', 'Zero downtime saat 1 ISP gangguan', 'Segmentasi keamanan VLAN SIMRS & publik']),
                'tech_stack' => json_encode(['MikroTik CCR', 'Cisco Catalyst', 'VLAN', 'Zabbix']),
                'thumbnail' => 'portfolios/network-rs.webp',
                'gallery' => json_encode(['portfolios/network-rs.webp']),
                'project_url' => null,
                'completed_at' => '2024-11-20',
                'is_featured' => true,
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ];

        DB::table('portfolios')->upsert($portfolios, ['slug'], [
            'service_id', 'title', 'client_name', 'industry', 'summary', 'challenge', 'solution',
            'results', 'tech_stack', 'thumbnail', 'completed_at', 'is_featured', 'is_active', 'updated_at',
        ]);

        $portfolioIds = DB::table('portfolios')->pluck('id', 'slug');

        if (DB::table('testimonials')->count() === 0) {
            DB::table('testimonials')->insert([
                [
                    'portfolio_id' => $portfolioIds['erp-distribusi-pt-maju-logistik'] ?? null,
                    'client_name' => 'Hendra Wijaya',
                    'client_position' => 'Operations Director',
                    'company_name' => 'PT Maju Logistik Nusantara',
                    'company_logo' => null,
                    'avatar' => null,
                    'quote' => 'Sistem ERP custom yang dibangun sangat cepat dan stabil. Tim memahami alur gudang kami dengan baik sehingga adopsi oleh karyawan berjalan mulus.',
                    'rating' => 5,
                    'sort_order' => 1,
                    'is_featured' => true,
                    'is_active' => true,
                    'created_at' => $now,
                    'updated_at' => $now,
                ],
                [
                    'portfolio_id' => $portfolioIds['network-core-rs-harapan-medika'] ?? null,
                    'client_name' => 'dr. Sinta Prameswari',
                    'client_position' => 'Kepala Divisi IT & SIMRS',
                    'company_name' => 'RS Harapan Medika',
                    'company_logo' => null,
                    'avatar' => null,
                    'quote' => 'Sejak jaringan kami ditata ulang, keluhan koneksi SIMRS turun drastis. Dokumentasi topologi dan respons tim support sangat profesional.',
                    'rating' => 5,
                    'sort_order' => 2,
                    'is_featured' => true,
                    'is_active' => true,
                    'created_at' => $now,
                    'updated_at' => $now,
                ],
            ]);
        }

        $sampleProductId = DB::table('products')->where('slug', 'kopsys-sistem-koperasi')->value('id');
        $salesUserId = DB::table('users')->where('role', 'sales')->value('id');

        DB::table('rfq_inquiries')->upsert([
            [
                'reference_code' => 'RFQ-20250201-DEMO',
                'inquiry_type' => 'product',
                'product_id' => $sampleProductId,
                'service_id' => null,
                'assigned_to' => $salesUserId,
                'customer_name' => 'Ahmad Fauzi',
                'company_name' => 'Koperasi Sejahtera Bersama',
                'email' => 'ahmad@kopsejahtera.co.id',
                'phone_whatsapp' => '6281399887766',
                'quantity' => 1,
                'budget_range' => '15 - 30 Juta',
                'message' => 'Mohon penawaran resmi untuk KopSys lisensi sekali beli beserta jadwal demo untuk pengurus koperasi kami.',
                'status' => 'pending',
                'admin_notes' => 'Perlu dijadwalkan Zoom demo minggu ini.',
                'source' => 'web',
                'ip_address' => '127.0.0.1',
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ], ['reference_code'], ['status', 'admin_notes', 'updated_at']);
    }
}
