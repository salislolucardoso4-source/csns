<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DummyDataSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();
        $catIds = DB::table('product_categories')->pluck('id', 'slug');
        $serviceIds = DB::table('services')->pluck('id', 'slug');
        $salesId = DB::table('users')->where('role', 'sales')->value('id');
        $adminId = DB::table('users')->where('role', 'super_admin')->value('id');

        // 1. Additional Dummy Products (reusing crisp generated product images)
        $extraProducts = [
            [
                'category_id' => $catIds['networking-router'],
                'name' => 'Cisco Catalyst 2960-X 24-Port Gigabit Managed Switch',
                'slug' => 'cisco-catalyst-2960x-24p',
                'sku' => 'HW-CSC-2960X',
                'brand' => 'Cisco',
                'product_type' => 'hardware',
                'pricing_model' => 'one_time',
                'billing_cycle' => '/unit',
                'price' => 14500000,
                'discount_price' => 13800000,
                'show_price' => true,
                'stock_status' => 'in_stock',
                'stock_qty' => 8,
                'short_description' => 'Managed switch enterprise 24x Gigabit + 4x SFP uplink untuk gedung kantor dan kampus.',
                'description' => 'Mendukung FlexStack-Plus, VLAN L2/L3 lite, QoS, dan keamanan port tingkat enterprise.',
                'specifications' => json_encode(['Ports' => '24x 10/100/1000 + 4x 1G SFP', 'Forwarding' => '71.4 Mpps', 'Stacking' => 'FlexStack-Plus 80 Gbps', 'Garansi' => 'Resmi Cisco 1 Tahun']),
                'features' => json_encode(['Enterprise VLAN & Security', 'Energy Efficient Ethernet', 'CLI & Web GUI Management']),
                'thumbnail' => 'products/mikrotik-ccr2004.webp',
                'gallery' => json_encode(['products/mikrotik-ccr2004.webp']),
                'demo_url' => null,
                'brochure_url' => null,
                'meta_title' => 'Cisco Catalyst 2960-X 24-Port Managed Switch',
                'meta_description' => 'Switch managed Cisco Catalyst 2960-X bergaransi resmi.',
                'is_featured' => false,
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'category_id' => $catIds['server-workstation'],
                'name' => 'Lenovo ThinkPad T14 Gen 5 Business Laptop (i7 / 32GB / 1TB)',
                'slug' => 'lenovo-thinkpad-t14-gen5-i7',
                'sku' => 'HW-LNV-T14G5',
                'brand' => 'Lenovo',
                'product_type' => 'hardware',
                'pricing_model' => 'one_time',
                'billing_cycle' => '/unit',
                'price' => 23900000,
                'discount_price' => 22500000,
                'show_price' => true,
                'stock_status' => 'in_stock',
                'stock_qty' => 20,
                'short_description' => 'Laptop bisnis standar militer MIL-STD-810H untuk developer, manajemen, dan pengadaan korporasi.',
                'description' => 'Ditenagai Intel Core Ultra 7, RAM 32GB DDR5, SSD NVMe 1TB, Windows 11 Pro Original, dan garansi Premier Support 3 Tahun.',
                'specifications' => json_encode(['CPU' => 'Intel Core Ultra 7 155U', 'RAM' => '32 GB DDR5', 'Storage' => '1 TB PCIe Gen4 NVMe SSD', 'OS' => 'Windows 11 Pro Original']),
                'features' => json_encode(['Garansi Premier 3 Tahun On-Site', 'Fingerprint & IR Camera', 'Siap Pengadaan B2B & Faktur Pajak']),
                'thumbnail' => 'products/dell-r450.webp',
                'gallery' => json_encode(['products/dell-r450.webp']),
                'demo_url' => null,
                'brochure_url' => null,
                'meta_title' => 'Lenovo ThinkPad T14 Gen 5 Korporasi',
                'meta_description' => 'Pengadaan laptop bisnis Lenovo ThinkPad T14 Gen 5 garansi resmi.',
                'is_featured' => true,
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'category_id' => $catIds['aplikasi-bisnis'],
                'name' => 'ShopCore B2B — Platform E-Commerce & Katalog Distributor',
                'slug' => 'shopcore-b2b-ecommerce',
                'sku' => 'SW-ECOM-B2B',
                'brand' => 'In-House',
                'product_type' => 'software',
                'pricing_model' => 'one_time',
                'billing_cycle' => '/lisensi',
                'price' => 24000000,
                'discount_price' => 19500000,
                'show_price' => true,
                'stock_status' => 'digital_license',
                'stock_qty' => null,
                'short_description' => 'Platform e-commerce B2B & B2C siap pakai dengan harga bertingkat grosir, payment gateway, dan ongkir otomatis.',
                'description' => 'Dibangun dengan arsitektur Laravel + Go API untuk trafik tinggi. Mendukung Midtrans/Xendit, multi-gudang, dan portal reseller.',
                'specifications' => json_encode(['Stack' => 'Laravel 12 + Go Fiber + MySQL 8', 'Payment' => 'QRIS, Virtual Account, Kartu Kredit', 'Shipping' => 'RajaOngkir / Kurir Internal']),
                'features' => json_encode(['Harga Bertingkat Reseller & Grosir', 'Integrasi Payment Gateway Otomatis', 'SEO-Friendly & High Speed']),
                'thumbnail' => 'products/nusapos.webp',
                'gallery' => json_encode(['products/nusapos.webp']),
                'demo_url' => 'https://demo.company-it.test/shopcore',
                'brochure_url' => null,
                'meta_title' => 'ShopCore B2B - Software E-Commerce Siap Pakai',
                'meta_description' => 'Aplikasi E-Commerce B2B & B2C dengan payment gateway dan manajemen reseller.',
                'is_featured' => false,
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ];

        DB::table('products')->upsert($extraProducts, ['slug'], ['price', 'discount_price', 'thumbnail', 'updated_at']);

        // 2. Additional Dummy RFQs across all statuses
        $productIds = DB::table('products')->pluck('id', 'slug');
        $rfqs = [
            [
                'reference_code' => 'RFQ-20261206-A102',
                'inquiry_type' => 'product',
                'product_id' => $productIds['dell-poweredge-r450-1u'] ?? null,
                'service_id' => null,
                'assigned_to' => $salesId,
                'customer_name' => 'Budi Hartono',
                'company_name' => 'PT Sinar Manufaktur Abadi',
                'email' => 'budi.hartono@sinarmanufaktur.co.id',
                'phone_whatsapp' => '6281211223344',
                'quantity' => 2,
                'budget_range' => '80 - 100 Juta',
                'message' => 'Kami butuh 2 unit Dell PowerEdge R450 beserta jasa instalasi Proxmox dan migrasi database ERP.',
                'status' => 'contacted',
                'admin_notes' => 'Sudah dihubungi via WA, menunggu jadwal site survey minggu depan.',
                'source' => 'web',
                'ip_address' => '103.28.11.42',
                'created_at' => $now->copy()->subDays(2),
                'updated_at' => $now->copy()->subDay(),
            ],
            [
                'reference_code' => 'RFQ-20261206-B204',
                'inquiry_type' => 'service',
                'product_id' => null,
                'service_id' => $serviceIds['network-engineering'] ?? null,
                'assigned_to' => $salesId,
                'customer_name' => 'Maria Soares',
                'company_name' => 'Timor Global Logistics',
                'email' => 'maria@timorlogistics.tl',
                'phone_whatsapp' => '67077123456',
                'quantity' => 1,
                'budget_range' => '50 - 75 Juta',
                'message' => 'Permintaan audit dan redesign jaringan kantor pusat 4 lantai dengan MikroTik failover dual ISP.',
                'status' => 'proposal_sent',
                'admin_notes' => 'Proposal teknis & RAB v1 sudah dikirim via email.',
                'source' => 'web',
                'ip_address' => '180.244.12.9',
                'created_at' => $now->copy()->subDays(4),
                'updated_at' => $now->copy()->subDays(1),
            ],
            [
                'reference_code' => 'RFQ-20261206-C309',
                'inquiry_type' => 'product',
                'product_id' => $productIds['workpulse-hris-payroll'] ?? null,
                'service_id' => null,
                'assigned_to' => $adminId,
                'customer_name' => 'Dewi Lestari',
                'company_name' => 'CV Karya Mandiri Retail',
                'email' => 'hrd@karyamandiri.id',
                'phone_whatsapp' => '6281577889900',
                'quantity' => 1,
                'budget_range' => '10 - 15 Juta / tahun',
                'message' => 'Ingin berlangganan WorkPulse HRIS untuk 85 karyawan beserta integrasi 3 mesin fingerprint.',
                'status' => 'closed',
                'admin_notes' => 'Deal paket tahunan! Invoice sudah terbit.',
                'source' => 'web',
                'ip_address' => '114.122.45.88',
                'created_at' => $now->copy()->subDays(6),
                'updated_at' => $now->copy()->subDays(2),
            ],
            [
                'reference_code' => 'RFQ-20261206-D415',
                'inquiry_type' => 'service',
                'product_id' => null,
                'service_id' => $serviceIds['it-consultant'] ?? null,
                'assigned_to' => null,
                'customer_name' => 'Reza Mahendra',
                'company_name' => 'Yayasan Pendidikan Cendekia',
                'email' => 'reza@cendekia.sch.id',
                'phone_whatsapp' => '6281900112233',
                'quantity' => 1,
                'budget_range' => '25 - 40 Juta',
                'message' => 'Membutuhkan konsultasi IT Master Plan dan training keamanan siber untuk tim IT kampus.',
                'status' => 'pending',
                'admin_notes' => null,
                'source' => 'web',
                'ip_address' => '36.72.19.101',
                'created_at' => $now->copy()->subHours(3),
                'updated_at' => $now->copy()->subHours(3),
            ],
        ];

        DB::table('rfq_inquiries')->upsert($rfqs, ['reference_code'], ['status', 'admin_notes', 'updated_at']);

        // 3. Additional CMS Records (Blog, Careers, Teams, FAQs, Locations)
        $extraCms = [
            ['module' => 'blog', 'title' => 'Tips Memilih Core Router MikroTik CCR untuk Kantor 200+ User', 'slug' => 'tips-memilih-router-mikrotik-ccr', 'subtitle' => 'Networking • Network Team', 'content' => 'Panduan memilih kapasitas throughput, port SFP+, dan konfigurasi failover multi-ISP.', 'status' => 'published', 'sort_order' => 2],
            ['module' => 'blog', 'title' => 'SaaS vs On-Premise: Mana yang Cocok untuk Aplikasi Koperasi & HRIS?', 'slug' => 'saas-vs-on-premise-aplikasi-bisnis', 'subtitle' => 'Consulting • Solutions Architect', 'content' => 'Perbandingan biaya lisensi, keamanan data, dan fleksibilitas kustomisasi.', 'status' => 'published', 'sort_order' => 3],
            ['module' => 'careers', 'title' => 'Full-Stack Developer (Laravel 12 + Go)', 'slug' => 'fullstack-developer-laravel-go', 'subtitle' => 'Full-Time • Remote / Hybrid', 'content' => 'Membangun aplikasi web enterprise dengan arsitektur hybrid Laravel dan Go Fiber.', 'status' => 'published', 'sort_order' => 2],
            ['module' => 'teams', 'title' => 'Nadia Kusuma', 'slug' => 'nadia-kusuma', 'subtitle' => 'Head of Infrastructure & Networking', 'content' => 'MTCNA, MTCRE, CCNA certified engineer untuk proyek jaringan rumah sakit & korporasi.', 'status' => 'published', 'sort_order' => 2],
            ['module' => 'teams', 'title' => 'Raka Wijaya', 'slug' => 'raka-wijaya', 'subtitle' => 'Lead Solutions Architect', 'content' => 'Spesialis sistem ERP, migrasi cloud, dan audit arsitektur perangkat lunak.', 'status' => 'published', 'sort_order' => 3],
            ['module' => 'faqs', 'title' => 'Apakah pengadaan hardware IT Supplies disertai faktur pajak & garansi resmi?', 'slug' => 'faq-garansi-faktur-pajak', 'subtitle' => 'IT Supplies', 'content' => 'Seluruh perangkat keras bergaransi resmi distributor Indonesia/regional dan dapat diterbitkan faktur pajak PPN.', 'status' => 'published', 'sort_order' => 2],
            ['module' => 'faqs', 'title' => 'Berapa lama estimasi pengerjaan proyek instalasi jaringan kantor?', 'slug' => 'faq-estimasi-instalasi-jaringan', 'subtitle' => 'Network Engineering', 'content' => 'Rata-rata 3–10 hari kerja tergantung jumlah titik kabel, lantai, dan kompleksitas VLAN/firewall.', 'status' => 'published', 'sort_order' => 3],
            ['module' => 'newsletters', 'title' => 'it.manager@rsharapanmedika.id', 'slug' => 'sub-rs-harapan', 'subtitle' => 'Subscribed via Catalog', 'content' => null, 'status' => 'published', 'sort_order' => 2],
            ['module' => 'newsletters', 'title' => 'finance@majulogistik.co.id', 'slug' => 'sub-maju-logistik', 'subtitle' => 'Subscribed via Footer', 'content' => null, 'status' => 'published', 'sort_order' => 3],
        ];

        foreach ($extraCms as $row) {
            DB::table('cms_records')->updateOrInsert(
                ['module' => $row['module'], 'slug' => $row['slug']],
                array_merge($row, ['created_at' => $now, 'updated_at' => $now])
            );
        }
    }
}
