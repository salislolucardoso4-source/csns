<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class FullDummyDataSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        // 1. Extra Staff Users (Total 5 users)
        DB::table('users')->upsert([
            [
                'name' => 'Carlos Mendes (Sales B2B)',
                'email' => 'carlos.sales@company-it.test',
                'password' => Hash::make('password123'),
                'role' => 'sales',
                'phone' => '67077234567',
                'is_active' => true,
                'email_verified_at' => $now,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'Siti Rahma (Content Editor)',
                'email' => 'siti.editor@company-it.test',
                'password' => Hash::make('password123'),
                'role' => 'editor',
                'phone' => '6281299881122',
                'is_active' => true,
                'email_verified_at' => $now,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ], ['email'], ['name', 'role', 'phone', 'is_active', 'updated_at']);

        $catIds = DB::table('product_categories')->pluck('id', 'slug');
        $serviceIds = DB::table('services')->pluck('id', 'slug');
        $salesId = DB::table('users')->where('role', 'sales')->value('id');
        $adminId = DB::table('users')->where('role', 'super_admin')->value('id');

        // 2. Extra Products (Total 12 products, all with valid .jpg thumbnails)
        $moreProducts = [
            [
                'category_id' => $catIds['networking-router'],
                'name' => 'Ubiquiti UniFi U6 Pro Enterprise Access Point',
                'slug' => 'ubiquiti-unifi-u6-pro-ap',
                'sku' => 'HW-UBNT-U6PRO',
                'brand' => 'Ubiquiti',
                'product_type' => 'hardware',
                'pricing_model' => 'one_time',
                'billing_cycle' => '/unit',
                'price' => 3250000,
                'discount_price' => 2950000,
                'show_price' => true,
                'stock_status' => 'in_stock',
                'stock_qty' => 35,
                'short_description' => 'Dual-band WiFi 6 Access Point hingga 300+ perangkat serentak untuk kantor, hotel, dan kampus.',
                'description' => 'Kecepatan agregat hingga 5.3 Gbps dengan PoE+ dan manajemen terpusat UniFi Network Controller.',
                'specifications' => json_encode(['WiFi Standard' => 'WiFi 6 (802.11ax)', 'Max Clients' => '300+ Concurrent', 'Power' => '802.3at PoE+', 'Throughput' => '5.3 Gbps']),
                'features' => json_encode(['Seamless Roaming', 'Guest Portal Hotspot', 'Cloud & Local Controller']),
                'thumbnail' => 'products/mikrotik-ccr2004.jpg',
                'gallery' => json_encode(['products/mikrotik-ccr2004.jpg']),
                'demo_url' => null,
                'brochure_url' => null,
                'meta_title' => 'Ubiquiti UniFi U6 Pro WiFi 6 Enterprise',
                'meta_description' => 'Access point WiFi 6 enterprise resmi bergaransi.',
                'is_featured' => false,
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'category_id' => $catIds['security-attendance'],
                'name' => 'ZKTeco SpeedFace-V5L Face & Fingerprint Attendance',
                'slug' => 'zkteco-speedface-v5l-biometric',
                'sku' => 'HW-ZKT-SFV5L',
                'brand' => 'ZKTeco',
                'product_type' => 'hardware',
                'pricing_model' => 'one_time',
                'billing_cycle' => '/unit',
                'price' => 5800000,
                'discount_price' => 5450000,
                'show_price' => true,
                'stock_status' => 'in_stock',
                'stock_qty' => 14,
                'short_description' => 'Mesin absensi biometrik pengenalan wajah & sidik jari terintegrasi otomatis dengan WorkPulse HRIS.',
                'description' => 'Kecepatan verifikasi wajah < 0.3 detik, kapasitas 6.000 wajah, mendukung TCP/IP, WiFi, dan kontrol akses pintu.',
                'specifications' => json_encode(['Face Capacity' => '6,000', 'Fingerprint' => '10,000', 'Connectivity' => 'TCP/IP, WiFi, RS485', 'Display' => '5-inch Touch Screen']),
                'features' => json_encode(['Anti-Spoofing Face Recognition', 'Integrasi Langsung HRIS & Payroll', 'Door Access Control Ready']),
                'thumbnail' => 'products/cctv-8ch.jpg',
                'gallery' => json_encode(['products/cctv-8ch.jpg']),
                'demo_url' => null,
                'brochure_url' => null,
                'meta_title' => 'ZKTeco SpeedFace-V5L Mesin Absensi Wajah',
                'meta_description' => 'Mesin absensi biometrik wajah dan sidik jari korporasi.',
                'is_featured' => false,
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'category_id' => $catIds['aplikasi-bisnis'],
                'name' => 'CoreERP Enterprise — Keuangan, Gudang & Manufaktur',
                'slug' => 'coreerp-enterprise-suite',
                'sku' => 'SW-ERP-ENT',
                'brand' => 'In-House',
                'product_type' => 'software',
                'pricing_model' => 'custom_quote',
                'billing_cycle' => '/implementasi',
                'price' => 65000000,
                'discount_price' => null,
                'show_price' => false,
                'stock_status' => 'digital_license',
                'stock_qty' => null,
                'short_description' => 'Sistem ERP modular untuk distribusi, manufaktur, akuntansi multi-entity, dan manajemen proyek.',
                'description' => 'Mencakup modul Purchasing, Inventory, Sales, General Ledger, Aset Tetap, dan Executive BI Dashboard.',
                'specifications' => json_encode(['Architecture' => 'Laravel 12 + Go Fiber API', 'Database' => 'MySQL 8 / PostgreSQL', 'Deployment' => 'On-Premise / Private Cloud']),
                'features' => json_encode(['Multi-Company & Multi-Currency', 'Approval Workflow Bertingkat', 'API Integration Ready']),
                'thumbnail' => 'products/kopsys.jpg',
                'gallery' => json_encode(['products/kopsys.jpg']),
                'demo_url' => 'https://demo.company-it.test/coreerp',
                'brochure_url' => null,
                'meta_title' => 'CoreERP Enterprise - Sistem ERP Modular Indonesia',
                'meta_description' => 'Solusi ERP lengkap untuk keuangan, inventory, dan operasional perusahaan.',
                'is_featured' => true,
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ];
        DB::table('products')->upsert($moreProducts, ['slug'], ['price', 'discount_price', 'thumbnail', 'updated_at']);

        // 3. Extra Portfolios (Total 5 case studies)
        $morePortfolios = [
            [
                'service_id' => $serviceIds['penjualan-aplikasi'] ?? null,
                'title' => 'Digitalisasi Core System 12 Cabang Koperasi Kredit',
                'slug' => 'digitalisasi-koperasi-kredit-sejahtera',
                'client_name' => 'KSP Kredit Sejahtera',
                'industry' => 'Keuangan & Koperasi',
                'summary' => 'Implementasi KopSys untuk 15.000+ anggota aktif dengan integrasi portal saldo online dan akuntansi real-time.',
                'challenge' => 'Laporan neraca bulanan antar cabang sebelumnya membutuhkan waktu 2 minggu.',
                'solution' => 'Deployment KopSys terpusat di private cloud dengan backup harian terenkripsi.',
                'results' => json_encode(['Laporan neraca selesai H+1', '15.000+ anggota terlayani', 'Zero selisih kas cabang']),
                'tech_stack' => json_encode(['Laravel 12', 'MySQL 8', 'Docker', 'Nginx']),
                'thumbnail' => 'portfolios/erp-logistik.jpg',
                'gallery' => json_encode(['portfolios/erp-logistik.jpg']),
                'project_url' => null,
                'completed_at' => '2025-04-10',
                'is_featured' => true,
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'service_id' => $serviceIds['it-supplies'] ?? null,
                'title' => 'Pengadaan 45 Unit Workstation, Server & 32 Titik CCTV Pabrik',
                'slug' => 'pengadaan-it-cctv-pt-baja-perkasa',
                'client_name' => 'PT Baja Perkasa Industri',
                'industry' => 'Manufaktur',
                'summary' => 'Pengadaan turnkey server Dell, 45 laptop bisnis, dan instalasi 32 kamera IP CCTV ColorVu area pabrik.',
                'challenge' => 'Kebutuhan pengadaan serentak dengan timeline ketat 14 hari sebelum audit ISO.',
                'solution' => 'Pre-configuration perangkat di workshop kami sebelum pengiriman dan pemasangan on-site.',
                'results' => json_encode(['Selesai 2 hari lebih cepat', '100% unit bergaransi resmi', 'Lulus audit keamanan ISO']),
                'tech_stack' => json_encode(['Dell PowerEdge', 'Lenovo ThinkPad', 'Hikvision ColorVu']),
                'thumbnail' => 'products/cctv-8ch.jpg',
                'gallery' => json_encode(['products/cctv-8ch.jpg']),
                'project_url' => null,
                'completed_at' => '2025-06-18',
                'is_featured' => false,
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'service_id' => $serviceIds['it-consultant'] ?? null,
                'title' => 'IT Master Plan & Audit Keamanan Infrastruktur Kampus',
                'slug' => 'it-master-plan-universitas-nusantara',
                'client_name' => 'Universitas Teknologi Nusantara',
                'industry' => 'Pendidikan',
                'summary' => 'Penyusunan roadmap transformasi digital 5 tahun, audit keamanan jaringan, dan pelatihan 25 staf IT.',
                'challenge' => 'Sistem akademik, keuangan, dan WiFi kampus berjalan terpisah tanpa standar keamanan baku.',
                'solution' => 'Audit menyeluruh ISO 27001 readiness, konsolidasi SSO, dan workshop keamanan jaringan.',
                'results' => json_encode(['Roadmap IT 5 tahun disetujui rektorat', '25 staf IT tersertifikasi internal', 'Insiden downtime turun 85%']),
                'tech_stack' => json_encode(['ISO 27001', 'SSO', 'MikroTik', 'Proxmox']),
                'thumbnail' => 'portfolios/network-rs.jpg',
                'gallery' => json_encode(['portfolios/network-rs.jpg']),
                'project_url' => null,
                'completed_at' => '2025-09-05',
                'is_featured' => false,
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ];
        DB::table('portfolios')->upsert($morePortfolios, ['slug'], ['title', 'summary', 'thumbnail', 'updated_at']);

        // 4. Extra Testimonials (Total 6)
        $existingTestimonials = DB::table('testimonials')->pluck('client_name')->all();
        $moreTestimonials = [
            ['client_name' => 'Antonio Guterres Silva', 'client_position' => 'IT Director', 'company_name' => 'Timor Global Logistics', 'quote' => 'Tim Network Engineering sangat menguasai BGP, VLAN, dan failover multi-ISP. Jaringan kantor pusat kami kini stabil 24/7.', 'rating' => 5, 'sort_order' => 3, 'is_featured' => true, 'is_active' => true],
            ['client_name' => 'Rina Kartika', 'client_position' => 'HR Manager', 'company_name' => 'CV Karya Mandiri Retail', 'quote' => 'WorkPulse HRIS memotong waktu hitung payroll dan PPh 21 dari 3 hari menjadi hanya 20 menit. Support-nya juga sangat responsif!', 'rating' => 5, 'sort_order' => 4, 'is_featured' => true, 'is_active' => true],
            ['client_name' => 'Yusuf Pranoto', 'client_position' => 'Ketua Pengurus', 'company_name' => 'KSP Kredit Sejahtera', 'quote' => 'KopSys membantu seluruh cabang kami menyajikan laporan keuangan dan SHU secara transparan dan akurat.', 'rating' => 5, 'sort_order' => 5, 'is_featured' => false, 'is_active' => true],
            ['client_name' => 'Bambang Suryanto', 'client_position' => 'Plant Manager', 'company_name' => 'PT Baja Perkasa Industri', 'quote' => 'Pengadaan server dan 32 titik CCTV selesai tepat waktu dengan dokumen BAST dan faktur pajak yang rapi.', 'rating' => 5, 'sort_order' => 6, 'is_featured' => false, 'is_active' => true],
        ];
        foreach ($moreTestimonials as $t) {
            if (! in_array($t['client_name'], $existingTestimonials, true)) {
                DB::table('testimonials')->insert(array_merge($t, ['created_at' => $now, 'updated_at' => $now]));
            }
        }

        // 5. Extra RFQs (Total 10 leads across all statuses)
        $productIds = DB::table('products')->pluck('id', 'slug');
        $moreRfqs = [
            ['reference_code' => 'RFQ-20261206-E510', 'inquiry_type' => 'product', 'product_id' => $productIds['ubiquiti-unifi-u6-pro-ap'] ?? null, 'service_id' => null, 'assigned_to' => $salesId, 'customer_name' => 'Lukas Pereira', 'company_name' => 'Hotel Dili Bay', 'email' => 'it@dilibayhotel.tl', 'phone_whatsapp' => '67077889900', 'quantity' => 18, 'budget_range' => '55 - 65 Juta', 'message' => 'Permintaan penawaran 18 unit UniFi U6 Pro + instalasi WiFi roaming untuk 5 lantai hotel.', 'status' => 'pending', 'admin_notes' => 'Prioritas tinggi, perlu penawaran hari ini.', 'source' => 'web', 'ip_address' => '103.55.12.4'],
            ['reference_code' => 'RFQ-20261206-F612', 'inquiry_type' => 'product', 'product_id' => $productIds['coreerp-enterprise-suite'] ?? null, 'service_id' => null, 'assigned_to' => $adminId, 'customer_name' => 'Herry Gunawan', 'company_name' => 'PT Distribusi Prima', 'email' => 'herry@distribusiprima.co.id', 'phone_whatsapp' => '6281188776655', 'quantity' => 1, 'budget_range' => '> 100 Juta', 'message' => 'Mohon jadwal presentasi eksekutif untuk CoreERP Enterprise multi-cabang.', 'status' => 'proposal_sent', 'admin_notes' => 'Demo dijadwalkan Kamis pukul 10:00 WIB.', 'source' => 'web', 'ip_address' => '118.96.22.15'],
            ['reference_code' => 'RFQ-20261206-G721', 'inquiry_type' => 'product', 'product_id' => $productIds['zkteco-speedface-v5l-biometric'] ?? null, 'service_id' => null, 'assigned_to' => $salesId, 'customer_name' => 'Novi Andriani', 'company_name' => 'Klinik Sehat Sentosa', 'email' => 'novi@kliniksentosa.id', 'phone_whatsapp' => '6281722334455', 'quantity' => 4, 'budget_range' => '20 - 25 Juta', 'message' => 'Beli 4 unit ZKTeco SpeedFace-V5L untuk 4 cabang klinik.', 'status' => 'closed', 'admin_notes' => 'PO diterima & unit sudah dikirim.', 'source' => 'web', 'ip_address' => '182.2.40.19'],
            ['reference_code' => 'RFQ-20261206-H830', 'inquiry_type' => 'service', 'product_id' => null, 'service_id' => $serviceIds['software-development'] ?? null, 'assigned_to' => $salesId, 'customer_name' => 'Fajar Nugroho', 'company_name' => 'PT Logam Jaya', 'email' => 'fajar@logamjaya.co.id', 'phone_whatsapp' => '6285611220099', 'quantity' => 1, 'budget_range' => '40 - 60 Juta', 'message' => 'Pembuatan aplikasi web monitoring produksi & QC barcode pabrik.', 'status' => 'contacted', 'admin_notes' => 'Sudah kirim kuesioner BRD.', 'source' => 'web', 'ip_address' => '110.137.88.2'],
            ['reference_code' => 'RFQ-20261206-J944', 'inquiry_type' => 'general', 'product_id' => null, 'service_id' => null, 'assigned_to' => null, 'customer_name' => 'Tomi Setiawan', 'company_name' => 'Personal', 'email' => 'tomi.test@example.com', 'phone_whatsapp' => '6289900001111', 'quantity' => 1, 'budget_range' => '< 5 Juta', 'message' => 'Hanya cek estimasi harga pembuatan website sederhana.', 'status' => 'rejected', 'admin_notes' => 'Di luar scope enterprise.', 'source' => 'web', 'ip_address' => '125.160.12.9'],
        ];
        foreach ($moreRfqs as $r) {
            DB::table('rfq_inquiries')->upsert([array_merge($r, ['created_at' => $now, 'updated_at' => $now])], ['reference_code'], ['status', 'admin_notes', 'updated_at']);
        }

        // 6. Comprehensive CMS Records across ALL 9 CMS modules
        $cmsRows = [
            // Pages (total 6)
            ['module' => 'pages', 'title' => 'Home', 'slug' => 'home', 'subtitle' => 'Main Landing Page', 'content' => 'Halaman utama company profile dan e-catalog.', 'status' => 'published', 'sort_order' => 0],
            ['module' => 'pages', 'title' => 'Services Overview', 'slug' => 'services-overview', 'subtitle' => '5 Pillars Page', 'content' => 'Penjelasan menyeluruh 5 pilar layanan teknologi perusahaan.', 'status' => 'published', 'sort_order' => 3],
            ['module' => 'pages', 'title' => 'Terms & Conditions', 'slug' => 'terms-and-conditions', 'subtitle' => 'Legal Page', 'content' => 'Syarat dan ketentuan layanan serta garansi pengadaan.', 'status' => 'published', 'sort_order' => 4],
            ['module' => 'pages', 'title' => 'SLA & Support Policy', 'slug' => 'sla-support-policy', 'subtitle' => 'Enterprise Support', 'content' => 'Komitmen response time dan uptime jaringan 99.98%.', 'status' => 'published', 'sort_order' => 5],

            // Blog (total 6)
            ['module' => 'blog', 'title' => 'Strategi Backup 3-2-1 untuk Melindungi Server dari Ransomware', 'slug' => 'strategi-backup-3-2-1-ransomware', 'subtitle' => 'Cybersecurity • Admin', 'content' => 'Panduan praktis backup otomatis server Linux, Proxmox, dan MySQL.', 'status' => 'published', 'sort_order' => 4, 'thumbnail' => 'products/dell-r450.jpg'],
            ['module' => 'blog', 'title' => 'Desain WiFi 6 Enterprise untuk Gedung Bertingkat Tanpa Dead-Zone', 'slug' => 'desain-wifi-6-enterprise-gedung', 'subtitle' => 'Networking • Network Team', 'content' => 'Cara melakukan site survey heatmap, channel planning, dan roaming VLAN.', 'status' => 'published', 'sort_order' => 5, 'thumbnail' => 'products/mikrotik-ccr2004.jpg'],
            ['module' => 'blog', 'title' => 'Checklist Audit Infrastruktur IT Sebelum Ekspansi Cabang Baru', 'slug' => 'checklist-audit-infrastruktur-it', 'subtitle' => 'IT Consultant • Architect', 'content' => '7 poin krusial yang wajib diaudit sebelum menambah kantor cabang.', 'status' => 'draft', 'sort_order' => 6, 'thumbnail' => 'products/workpulse-hris.jpg'],

            // Payments (total 6)
            ['module' => 'payments', 'title' => 'INV-2026-002 — Dell PowerEdge R450 (2 Units)', 'slug' => 'inv-2026-002', 'subtitle' => 'Rp 85.000.000 • Wire Transfer', 'content' => 'DP 50% pengadaan 2 unit server Dell PowerEdge R450 PT Sinar Manufaktur.', 'status' => 'published', 'sort_order' => 2],
            ['module' => 'payments', 'title' => 'INV-2026-003 — WorkPulse HRIS Annual Plan', 'slug' => 'inv-2026-003', 'subtitle' => 'Rp 9.000.000 • Virtual Account', 'content' => 'Langganan tahunan WorkPulse HRIS CV Karya Mandiri Retail.', 'status' => 'published', 'sort_order' => 3],
            ['module' => 'payments', 'title' => 'INV-2026-004 — ZKTeco SpeedFace-V5L (4 Units)', 'slug' => 'inv-2026-004', 'subtitle' => 'Rp 21.800.000 • Bank Transfer', 'content' => 'Pelunasan 4 unit mesin absensi biometrik Klinik Sehat Sentosa.', 'status' => 'published', 'sort_order' => 4],
            ['module' => 'payments', 'title' => 'INV-2026-005 — Network Redesign RS Harapan Medika', 'slug' => 'inv-2026-005', 'subtitle' => 'Rp 62.500.000 • Bank Transfer', 'content' => 'Termin akhir proyek core fiber & failover 3 ISP.', 'status' => 'published', 'sort_order' => 5],
            ['module' => 'payments', 'title' => 'INV-2026-006 — NusaPOS Multi-Branch Setup', 'slug' => 'inv-2026-006', 'subtitle' => 'Rp 3.588.000 • QRIS Corporate', 'content' => 'Menunggu konfirmasi pembayaran perpanjangan tahunan.', 'status' => 'draft', 'sort_order' => 6],

            // Careers (total 5)
            ['module' => 'careers', 'title' => 'Enterprise IT Sales Executive (B2B)', 'slug' => 'enterprise-it-sales-b2b', 'subtitle' => 'Full-Time • Dili / Jakarta', 'content' => 'Mengelola relasi klien korporasi, tender pengadaan IT, dan follow-up RFQ.', 'status' => 'published', 'sort_order' => 3],
            ['module' => 'careers', 'title' => 'DevOps & Linux System Administrator', 'slug' => 'devops-linux-sysadmin', 'subtitle' => 'Full-Time • Hybrid', 'content' => 'Mengelola server Docker, Proxmox, Nginx, CI/CD, dan monitoring Zabbix/Grafana.', 'status' => 'published', 'sort_order' => 4],
            ['module' => 'careers', 'title' => 'Field Technical Support & CCTV Installer', 'slug' => 'field-technical-support-cctv', 'subtitle' => 'Full-Time • On-Site', 'content' => 'Instalasi perangkat jaringan, cabling terstruktur, CCTV IP, dan mesin absensi.', 'status' => 'published', 'sort_order' => 5],

            // Teams (total 6)
            ['module' => 'teams', 'title' => 'Salis Cardoso', 'slug' => 'salis-cardoso', 'subtitle' => 'Founder & Managing Director', 'content' => 'Memimpin visi transformasi digital dan ekspansi layanan IT regional.', 'status' => 'published', 'sort_order' => 0],
            ['module' => 'teams', 'title' => 'Dian Permata', 'slug' => 'dian-permata', 'subtitle' => 'Enterprise Account Manager', 'content' => 'Spesialis konsultasi pengadaan B2B, pemerintahan, dan SLA korporasi.', 'status' => 'published', 'sort_order' => 4],
            ['module' => 'teams', 'title' => 'Bagus Santoso', 'slug' => 'bagus-santoso', 'subtitle' => 'Senior Cybersecurity & Cloud Engineer', 'content' => 'Berpengalaman audit keamanan jaringan, firewall enterprise, dan disaster recovery.', 'status' => 'published', 'sort_order' => 5],

            // Announcements (total 4)
            ['module' => 'announcements', 'title' => 'Rilis WorkPulse HRIS v3.2 — Dukungan PPh 21 TER & Face Sync', 'slug' => 'rilis-workpulse-hris-v32', 'subtitle' => 'Product Update • All Clients', 'content' => 'Pembaruan gratis bagi seluruh pelanggan aktif WorkPulse HRIS.', 'status' => 'published', 'sort_order' => 2],
            ['module' => 'announcements', 'title' => 'Layanan Dukungan On-Site Regional Timor-Leste & Indonesia', 'slug' => 'dukungan-onsite-regional', 'subtitle' => 'Company News • Active', 'content' => 'Kini tersedia layanan pengiriman perangkat resmi dan instalasi langsung di Dili & Jakarta.', 'status' => 'published', 'sort_order' => 3],
            ['module' => 'announcements', 'title' => 'Jadwal Pemeliharaan Server Demo (Minggu 02:00 - 03:00)', 'slug' => 'maintenance-server-demo', 'subtitle' => 'Maintenance • Scheduled', 'content' => 'Upgrade kernel keamanan rutin pada cluster demo aplikasi.', 'status' => 'draft', 'sort_order' => 4],

            // FAQs (total 6)
            ['module' => 'faqs', 'title' => 'Apakah tersedia sesi live demo sebelum membeli aplikasi siap pakai?', 'slug' => 'faq-live-demo-aplikasi', 'subtitle' => 'Software', 'content' => 'Ya, Anda dapat mencoba link demo langsung atau menjadwalkan presentasi online gratis bersama tim kami.', 'status' => 'published', 'sort_order' => 4],
            ['module' => 'faqs', 'title' => 'Apakah menyediakan kontrak Managed Service / Maintenance IT bulanan?', 'slug' => 'faq-managed-service-bulanan', 'subtitle' => 'Network & SLA', 'content' => 'Kami menyediakan paket Managed Service bulanan & tahunan mencakup monitoring 24/7, backup, dan kunjungan on-site.', 'status' => 'published', 'sort_order' => 5],
            ['module' => 'faqs', 'title' => 'Bagaimana alur permintaan penawaran resmi (RFQ)?', 'slug' => 'faq-alur-rfq', 'subtitle' => 'Procurement', 'content' => 'Isi form RFQ di halaman produk atau Konsultasi; tim sales akan mengirimkan Quotation resmi maksimal 1x24 jam kerja.', 'status' => 'published', 'sort_order' => 6],

            // Newsletters (total 8)
            ['module' => 'newsletters', 'title' => 'cto@timorlogistics.tl', 'slug' => 'sub-timor-logistics', 'subtitle' => 'Subscribed via Homepage', 'content' => null, 'status' => 'published', 'sort_order' => 4],
            ['module' => 'newsletters', 'title' => 'purchasing@sinarmanufaktur.co.id', 'slug' => 'sub-sinar-manufaktur', 'subtitle' => 'Subscribed via Catalog', 'content' => null, 'status' => 'published', 'sort_order' => 5],
            ['module' => 'newsletters', 'title' => 'admin@dilibayhotel.tl', 'slug' => 'sub-dili-bay', 'subtitle' => 'Subscribed via Footer', 'content' => null, 'status' => 'published', 'sort_order' => 6],
            ['module' => 'newsletters', 'title' => 'it@cendekia.sch.id', 'slug' => 'sub-cendekia', 'subtitle' => 'Subscribed via Blog', 'content' => null, 'status' => 'published', 'sort_order' => 7],
            ['module' => 'newsletters', 'title' => 'ops@bajaperkasa.co.id', 'slug' => 'sub-baja-perkasa', 'subtitle' => 'Subscribed via RFQ', 'content' => null, 'status' => 'published', 'sort_order' => 8],

            // Locations (total 5)
            ['module' => 'locations', 'title' => 'Dili Headquarters — Timor-Leste', 'slug' => 'dili-headquarters-tl', 'subtitle' => 'Timor-Leste • Main Office', 'content' => 'Av. Presidente Nicolau Lobato, Dili, Timor-Leste. Pusat operasional & network engineering.', 'status' => 'published', 'sort_order' => 2],
            ['module' => 'locations', 'title' => 'Jakarta Selatan Branch — Indonesia', 'slug' => 'jakarta-selatan-id', 'subtitle' => 'Indonesia • Regional Office', 'content' => 'Jl. Jend. Sudirman Kav. 52-53, Jakarta Selatan. Software development & B2B procurement hub.', 'status' => 'published', 'sort_order' => 3],
            ['module' => 'locations', 'title' => 'Surabaya Service Center — Indonesia', 'slug' => 'surabaya-service-center', 'subtitle' => 'Indonesia • Technical Support', 'content' => 'Layanan instalasi hardware, server rack, dan dukungan teknis Jawa Timur & Indonesia Timur.', 'status' => 'published', 'sort_order' => 4],
            ['module' => 'locations', 'title' => 'Singapore Distribution Partner', 'slug' => 'singapore-partner-hub', 'subtitle' => 'Singapore • Supply Chain', 'content' => 'Mitra distribusi perangkat enterprise Cisco, Dell, MikroTik, dan Ubiquiti.', 'status' => 'published', 'sort_order' => 5],
        ];

        foreach ($cmsRows as $row) {
            DB::table('cms_records')->updateOrInsert(
                ['module' => $row['module'], 'slug' => $row['slug']],
                array_merge($row, ['created_at' => $now, 'updated_at' => $now])
            );
        }
    }
}
