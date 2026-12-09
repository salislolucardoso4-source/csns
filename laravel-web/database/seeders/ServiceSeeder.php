<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        $services = [
            [
                'name' => 'Software Development',
                'slug' => 'software-development',
                'pillar' => 'software_dev',
                'icon' => 'code-2',
                'short_description' => 'Jasa pengembangan aplikasi web, mobile, ERP, dan sistem custom yang scalable sesuai proses bisnis perusahaan Anda.',
                'description' => 'Kami membangun aplikasi enterprise menggunakan arsitektur modern (Laravel, Go, Flutter, React/Vue) dengan standar keamanan tinggi dan dokumentasi lengkap.',
                'workflow' => json_encode([
                    ['step' => 1, 'title' => 'Requirement Analysis', 'desc' => 'Pemetaan alur bisnis & spesifikasi teknis (BRD/SRS).'],
                    ['step' => 2, 'title' => 'UI/UX & Architecture', 'desc' => 'Desain prototipe interaktif dan arsitektur database/API.'],
                    ['step' => 3, 'title' => 'Agile Development & QA', 'desc' => 'Pengembangan per sprint disertai pengujian otomatis & UAT.'],
                    ['step' => 4, 'title' => 'Deployment & Maintenance', 'desc' => 'Go-live di cloud/on-premise beserta SLA support.'],
                ]),
                'deliverables' => json_encode(['Full Source Code', 'Dokumentasi API & User Guide', 'Training Tim', 'Garansi Bug Fix 6 Bulan']),
                'thumbnail' => 'services/software-dev.webp',
                'sort_order' => 1,
                'is_featured' => true,
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'Network Engineering',
                'slug' => 'network-engineering',
                'pillar' => 'network_engineering',
                'icon' => 'network',
                'short_description' => 'Instalasi jaringan kantor/data center, konfigurasi MikroTik & Cisco, keamanan firewall, serta maintenance infrastruktur.',
                'description' => 'Layanan perancangan topologi jaringan yang stabil dan aman, mencakup VLAN, VPN site-to-site, load balancing multi-ISP, manajemen bandwidth, dan monitoring 24/7.',
                'workflow' => json_encode([
                    ['step' => 1, 'title' => 'Site Survey & Audit', 'desc' => 'Inspeksi lokasi dan analisis kebutuhan trafik jaringan.'],
                    ['step' => 2, 'title' => 'Topology Design', 'desc' => 'Perancangan skema jaringan, redundansi, dan keamanan.'],
                    ['step' => 3, 'title' => 'Installation & Config', 'desc' => 'Cabling terstruktur, konfigurasi router, switch, dan server.'],
                    ['step' => 4, 'title' => 'Testing & Managed Service', 'desc' => 'Stress-test jaringan dan pemeliharaan berkala.'],
                ]),
                'deliverables' => json_encode(['Dokumen Topologi & IP Plan', 'Backup Konfigurasi', 'Monitoring Dashboard', 'SLA Response Time']),
                'thumbnail' => 'services/network-engineering.webp',
                'sort_order' => 2,
                'is_featured' => true,
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'IT Supplies & Procurement',
                'slug' => 'it-supplies',
                'pillar' => 'it_supplies',
                'icon' => 'server',
                'short_description' => 'Pengadaan perangkat keras IT resmi bergaransi: server, laptop bisnis, router, switch, CCTV, dan mesin absensi.',
                'description' => 'Partner pengadaan perangkat keras untuk korporasi, sekolah, rumah sakit, dan instansi dengan dukungan faktur pajak, pengiriman nasional, serta opsi jasa instalasi.',
                'workflow' => json_encode([
                    ['step' => 1, 'title' => 'Konsultasi Spesifikasi', 'desc' => 'Rekomendasi perangkat sesuai kebutuhan & anggaran.'],
                    ['step' => 2, 'title' => 'Penawaran Resmi (Quotation)', 'desc' => 'Pengiriman penawaran harga dan estimasi lead time.'],
                    ['step' => 3, 'title' => 'Pengiriman & QC', 'desc' => 'Pengecekan unit bergaransi resmi sebelum serah terima.'],
                    ['step' => 4, 'title' => 'Instalasi & After-Sales', 'desc' => 'Opsi pemasangan dan bantuan klaim garansi resmi.'],
                ]),
                'deliverables' => json_encode(['Unit Bergaransi Resmi', 'Faktur Pajak & BAST', 'Opsi Pre-Configuration', 'Dukungan Klaim RMA']),
                'thumbnail' => 'services/it-supplies.webp',
                'sort_order' => 3,
                'is_featured' => true,
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'Ready-to-Use Software',
                'slug' => 'penjualan-aplikasi',
                'pillar' => 'ready_software',
                'icon' => 'layers',
                'short_description' => 'Produk aplikasi bisnis siap pakai (POS, Sistem Koperasi, HRIS, E-Commerce) dengan skema beli putus atau langganan.',
                'description' => 'Percepat digitalisasi operasional tanpa menunggu pengembangan dari nol. Tersedia demo langsung, kustomisasi modul ringan, dan dukungan migrasi data.',
                'workflow' => json_encode([
                    ['step' => 1, 'title' => 'Live Demo Produk', 'desc' => 'Presentasi fitur aplikasi sesuai kebutuhan operasional.'],
                    ['step' => 2, 'title' => 'Pemilihan Skema Lisensi', 'desc' => 'Opsi beli putus (on-premise) atau langganan (SaaS).'],
                    ['step' => 3, 'title' => 'Setup & Migrasi Data', 'desc' => 'Konfigurasi server, branding, dan impor data master.'],
                    ['step' => 4, 'title' => 'Onboarding & Support', 'desc' => 'Pelatihan operator dan dukungan teknis berkelanjutan.'],
                ]),
                'deliverables' => json_encode(['Akses Demo Sebelum Beli', 'Setup Cepat < 7 Hari', 'Update Keamanan Berkala', 'Training Pengguna']),
                'thumbnail' => 'services/ready-software.webp',
                'sort_order' => 4,
                'is_featured' => true,
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'IT Consultant & Training',
                'slug' => 'it-consultant',
                'pillar' => 'it_consultant',
                'icon' => 'briefcase',
                'short_description' => 'Konsultasi transformasi digital, audit sistem & keamanan, perencanaan arsitektur IT, serta pelatihan tim internal.',
                'description' => 'Membantu manajemen menyusun roadmap teknologi yang selaras dengan target bisnis, menghindari pemborosan investasi IT, dan meningkatkan kapabilitas SDM.',
                'workflow' => json_encode([
                    ['step' => 1, 'title' => 'Assessment & Audit', 'desc' => 'Evaluasi sistem, infrastruktur, dan celah keamanan saat ini.'],
                    ['step' => 2, 'title' => 'Blueprint & Roadmap', 'desc' => 'Penyusunan rekomendasi arsitektur dan prioritas investasi.'],
                    ['step' => 3, 'title' => 'Pendampingan Implementasi', 'desc' => 'Quality control vendor dan supervisi migrasi sistem.'],
                    ['step' => 4, 'title' => 'In-House Training', 'desc' => 'Workshop teknis untuk tim IT dan end-user perusahaan.'],
                ]),
                'deliverables' => json_encode(['Laporan Audit Sistem', 'IT Master Plan / Blueprint', 'Executive Presentation', 'Sertifikat Pelatihan']),
                'thumbnail' => 'services/it-consultant.webp',
                'sort_order' => 5,
                'is_featured' => true,
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ];

        DB::table('services')->upsert($services, ['slug'], [
            'name', 'pillar', 'icon', 'short_description', 'description',
            'workflow', 'deliverables', 'thumbnail', 'sort_order', 'is_featured', 'is_active', 'updated_at',
        ]);
    }
}
