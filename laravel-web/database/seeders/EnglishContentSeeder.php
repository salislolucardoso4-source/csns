<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EnglishContentSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        // 1. Services (5 Core Pillars)
        $services = [
            'software-development' => [
                'name' => 'Software Development',
                'short_description' => 'Custom web, mobile, ERP, and enterprise software engineering tailored to your business workflows.',
                'description' => 'We architect and build scalable enterprise applications using modern stacks (Laravel 12, Go Fiber, Flutter, React/Vue) with strict security standards and complete documentation.',
                'workflow' => json_encode([
                    ['step' => 1, 'title' => 'Requirement Analysis', 'desc' => 'Business workflow mapping and technical specifications (BRD/SRS).'],
                    ['step' => 2, 'title' => 'UI/UX & Architecture', 'desc' => 'Interactive prototyping, database design, and high-speed API architecture.'],
                    ['step' => 3, 'title' => 'Agile Development & QA', 'desc' => 'Iterative sprint delivery with automated testing and User Acceptance Testing.'],
                    ['step' => 4, 'title' => 'Deployment & Maintenance', 'desc' => 'Cloud or on-premise go-live backed by dedicated SLA support.'],
                ]),
                'deliverables' => json_encode(['Full Source Code', 'API & User Documentation', 'Team Onboarding & Training', '6-Month Bug Fix Warranty']),
            ],
            'network-engineering' => [
                'name' => 'Network Engineering',
                'short_description' => 'Enterprise office & data center cabling, MikroTik & Cisco configuration, firewall security, and 24/7 infrastructure maintenance.',
                'description' => 'Resilient network topology design covering VLAN segmentation, site-to-site VPN, multi-ISP failover & load balancing, bandwidth management, and proactive 24/7 monitoring.',
                'workflow' => json_encode([
                    ['step' => 1, 'title' => 'Site Survey & Audit', 'desc' => 'On-site inspection and network traffic bottleneck assessment.'],
                    ['step' => 2, 'title' => 'Topology Design', 'desc' => 'Redundant architecture, VLAN plan, and perimeter security blueprint.'],
                    ['step' => 3, 'title' => 'Installation & Config', 'desc' => 'Structured cabling, core router, managed switch, and firewall deployment.'],
                    ['step' => 4, 'title' => 'Testing & Managed Service', 'desc' => 'Failover stress testing and continuous preventive maintenance.'],
                ]),
                'deliverables' => json_encode(['Topology & IP Plan Docs', 'Configuration Backups', 'Monitoring Dashboard', 'Guaranteed SLA Response']),
            ],
            'it-supplies' => [
                'name' => 'IT Supplies & Procurement',
                'short_description' => 'Official warranty enterprise hardware procurement: servers, business laptops, routers, switches, CCTV, and biometric attendance.',
                'description' => 'Trusted B2B hardware procurement partner for corporations, schools, hospitals, and government agencies with official tax invoices, nationwide delivery, and optional pre-configuration.',
                'workflow' => json_encode([
                    ['step' => 1, 'title' => 'Spec Consultation', 'desc' => 'Hardware sizing recommendations aligned with performance & budget.'],
                    ['step' => 2, 'title' => 'Official Quotation', 'desc' => 'Transparent B2B quotation with lead time and warranty details.'],
                    ['step' => 3, 'title' => 'Delivery & QC', 'desc' => 'Quality verification of genuine distributor units prior to handover.'],
                    ['step' => 4, 'title' => 'Installation & RMA', 'desc' => 'Optional on-site setup and dedicated warranty claim support.'],
                ]),
                'deliverables' => json_encode(['Official Warranty Units', 'Tax Invoice & Handover Docs', 'Optional Pre-Configuration', 'RMA Claim Assistance']),
            ],
            'penjualan-aplikasi' => [
                'name' => 'Ready-to-Use Software',
                'short_description' => 'Turnkey business applications (POS, Cooperative Core System, HRIS, E-Commerce) with perpetual or subscription licensing.',
                'description' => 'Accelerate digital operations without building from scratch. Includes live product demos, light branding customization, data migration, and operator training.',
                'workflow' => json_encode([
                    ['step' => 1, 'title' => 'Live Product Demo', 'desc' => 'Guided feature walkthrough tailored to your operational workflows.'],
                    ['step' => 2, 'title' => 'License Selection', 'desc' => 'Choose perpetual on-premise licensing or monthly cloud SaaS.'],
                    ['step' => 3, 'title' => 'Setup & Data Migration', 'desc' => 'Server deployment, company branding, and master data import.'],
                    ['step' => 4, 'title' => 'Onboarding & Support', 'desc' => 'Staff training and continuous security updates.'],
                ]),
                'deliverables' => json_encode(['Live Demo Before Purchase', 'Fast < 7-Day Deployment', 'Regular Security Updates', 'Operator Training']),
            ],
            'it-consultant' => [
                'name' => 'IT Consultant & Training',
                'short_description' => 'Digital transformation advisory, security & system audits, IT master planning, and corporate technical training.',
                'description' => 'Helping leadership align technology roadmaps with business objectives, optimize IT spending, strengthen cybersecurity posture, and upskill internal teams.',
                'workflow' => json_encode([
                    ['step' => 1, 'title' => 'Assessment & Audit', 'desc' => 'Comprehensive review of existing systems, network, and security gaps.'],
                    ['step' => 2, 'title' => 'Blueprint & Roadmap', 'desc' => 'Actionable architecture recommendations and investment priorities.'],
                    ['step' => 3, 'title' => 'Implementation Oversight', 'desc' => 'Vendor quality control and migration supervision.'],
                    ['step' => 4, 'title' => 'In-House Training', 'desc' => 'Hands-on workshops for IT engineers and business users.'],
                ]),
                'deliverables' => json_encode(['System Audit Report', 'IT Master Plan / Blueprint', 'Executive Presentation', 'Training Certificates']),
            ],
        ];
        foreach ($services as $slug => $data) {
            DB::table('services')->where('slug', $slug)->update(array_merge($data, ['updated_at' => $now]));
        }

        // 2. Product Categories
        $categories = [
            'networking-router' => ['name' => 'Networking & Routers', 'description' => 'MikroTik Routers, Cisco Managed Switches, and Enterprise Access Points.'],
            'server-workstation' => ['name' => 'Servers & Workstations', 'description' => 'Rackmount/tower enterprise servers and corporate business laptops.'],
            'security-attendance' => ['name' => 'Security & Attendance', 'description' => 'IP CCTV Cameras, PoE NVR systems, and biometric attendance terminals.'],
            'aplikasi-bisnis' => ['name' => 'Business Software (SaaS / License)', 'description' => 'Ready-to-use POS, HRIS, Cooperative Core System, ERP, and E-Commerce platforms.'],
        ];
        foreach ($categories as $slug => $data) {
            DB::table('product_categories')->where('slug', $slug)->update(array_merge($data, ['updated_at' => $now]));
        }

        // 3. Products
        $products = [
            'mikrotik-ccr2004-1g-12s-2xs' => [
                'name' => 'MikroTik Cloud Core Router CCR2004-1G-12S+2XS',
                'short_description' => 'Enterprise core router with 12x 10G SFP+ and 2x 25G SFP28 ports for corporate backbones and ISPs.',
                'description' => 'Powered by Amazon Annapurna Labs Alpine v2 4-core 1.7GHz processor with dual redundant power supplies for maximum network reliability.',
                'billing_cycle' => '/unit',
                'features' => json_encode(['High-speed 10G/25G Fiber Routing', 'Dual Redundant Power Supplies', 'Ideal for Core Router & BGP']),
            ],
            'dell-poweredge-r450-1u' => [
                'name' => 'Dell PowerEdge R450 1U Rack Server',
                'short_description' => '1U Intel Xeon Silver rackmount server engineered for virtualization, ERP, and enterprise databases.',
                'description' => 'Designed for high density and consistent workloads featuring iDRAC9 Enterprise remote management and 3-year ProSupport warranty.',
                'billing_cycle' => '/unit',
                'features' => json_encode(['Proxmox & VMware Ready', 'iDRAC9 Remote Management', 'Includes Sliding Rail Kit']),
            ],
            'paket-cctv-ip-8ch-4mp' => [
                'name' => '8-Channel 4MP ColorVu IP CCTV Security Kit',
                'short_description' => 'Complete 8x 4MP ColorVu IP cameras, PoE NVR, 4TB surveillance HDD, and mobile live viewing.',
                'description' => '24/7 full-color surveillance solution for offices, warehouses, and retail stores even in ultra-low light environments.',
                'billing_cycle' => '/kit',
                'features' => json_encode(['24/7 Full-Color Night Vision', 'AI Human & Vehicle Detection', 'Optional On-Site Installation']),
            ],
            'nusapos-multi-cabang' => [
                'name' => 'NusaPOS — Multi-Branch Cashier & Inventory System',
                'short_description' => 'Cloud & offline-ready POS software for retail, F&B, and minimarkets with real-time profit & loss reports.',
                'description' => 'Manage all branches from one unified dashboard with barcode scanner support, Bluetooth/LAN thermal printing, dynamic QRIS, and automated stock audits.',
                'billing_cycle' => '/month',
                'features' => json_encode(['Multi-Outlet & Multi-Warehouse', 'Real-Time Profit & Loss Reports', 'Offline Mode Support', 'Cashier Shift Management']),
            ],
            'kopsys-sistem-koperasi' => [
                'name' => 'KopSys — Cooperative Banking & Savings-Loan System',
                'short_description' => 'Complete member management, savings, loans, installments, automated accounting ledger, and annual dividend calculation.',
                'description' => 'Engineered to cooperative accounting standards with a self-service member portal for checking balances and installment schedules transparently.',
                'billing_cycle' => '/license',
                'features' => json_encode(['Flat, Effective & Annuity Interest', 'Automated General Ledger & Balance Sheet', 'Annual Dividend (SHU) Calculation', 'WhatsApp Billing Reminders']),
            ],
            'workpulse-hris-payroll' => [
                'name' => 'WorkPulse HRIS — GPS Attendance & Automated Payroll',
                'short_description' => 'All-in-one HRIS: GPS selfie attendance, biometric device sync, leave approvals, overtime, tax, and payslips.',
                'description' => 'Automate attendance recaps through PDF payslip generation in minutes. Seamlessly integrates with ZKTeco and Fingerspot terminals.',
                'billing_cycle' => '/month',
                'features' => json_encode(['GPS & Face Recognition Check-In', 'Biometric Device Integration', 'Automated Payroll & PDF Payslips', 'Leave & Reimbursement Approvals']),
            ],
            'cisco-catalyst-2960x-24p' => [
                'name' => 'Cisco Catalyst 2960-X 24-Port Gigabit Managed Switch',
                'short_description' => 'Enterprise 24-port Gigabit managed switch with 4x 1G SFP uplinks for corporate offices and campuses.',
                'description' => 'Supports FlexStack-Plus stacking, Layer 2/3 lite routing, QoS, and enterprise port security.',
                'billing_cycle' => '/unit',
            ],
            'lenovo-thinkpad-t14-gen5-i7' => [
                'name' => 'Lenovo ThinkPad T14 Gen 5 Business Laptop (i7 / 32GB / 1TB)',
                'short_description' => 'MIL-STD-810H military-grade corporate laptop for engineers, executives, and B2B procurement.',
                'description' => 'Powered by Intel Core Ultra 7, 32GB DDR5 RAM, 1TB NVMe SSD, genuine Windows 11 Pro, and 3-year Premier Support warranty.',
                'billing_cycle' => '/unit',
            ],
            'shopcore-b2b-ecommerce' => [
                'name' => 'ShopCore B2B — Enterprise E-Commerce & Distributor Platform',
                'short_description' => 'Turnkey B2B & B2C e-commerce platform with tiered wholesale pricing, payment gateway, and automated shipping.',
                'description' => 'Built on hybrid Laravel 12 + Go Fiber architecture for high-traffic catalogs, multi-warehouse fulfillment, and reseller portals.',
                'billing_cycle' => '/license',
            ],
            'ubiquiti-unifi-u6-pro-ap' => [
                'name' => 'Ubiquiti UniFi U6 Pro Enterprise Access Point',
                'short_description' => 'Dual-band WiFi 6 Access Point supporting 300+ concurrent clients for offices, hotels, and campuses.',
                'description' => 'Delivers up to 5.3 Gbps aggregate throughput with PoE+ power and centralized UniFi Network Controller management.',
                'billing_cycle' => '/unit',
            ],
            'zkteco-speedface-v5l-biometric' => [
                'name' => 'ZKTeco SpeedFace-V5L Face & Fingerprint Terminal',
                'short_description' => 'High-speed biometric face & fingerprint attendance terminal natively integrated with WorkPulse HRIS.',
                'description' => 'Sub-0.3s facial recognition, 6,000 face capacity, TCP/IP & WiFi connectivity, and door access control support.',
                'billing_cycle' => '/unit',
            ],
            'coreerp-enterprise-suite' => [
                'name' => 'CoreERP Enterprise — Finance, Inventory & Manufacturing',
                'short_description' => 'Modular ERP suite for distribution, manufacturing, multi-entity accounting, and project management.',
                'description' => 'Includes Purchasing, Inventory, Sales, General Ledger, Fixed Assets, and Executive BI Dashboards.',
                'billing_cycle' => '/implementation',
            ],
        ];
        foreach ($products as $slug => $data) {
            DB::table('products')->where('slug', $slug)->update(array_merge($data, ['updated_at' => $now]));
        }

        // 4. Portfolios
        $portfolios = [
            'erp-distribusi-pt-maju-logistik' => [
                'title' => 'Multi-Branch Warehouse & Distribution ERP System',
                'industry' => 'Logistics & Distribution',
                'summary' => 'Real-time inventory integration across 14 regional warehouses, purchase orders, delivery notes, and automated financial reporting.',
            ],
            'network-core-rs-harapan-medika' => [
                'title' => 'Hospital Core Fiber Redesign & 3-ISP Automatic Failover',
                'industry' => 'Healthcare',
                'summary' => '6-floor hospital network modernization featuring medical VLAN segmentation, seamless WiFi roaming, and zero-downtime failover.',
            ],
            'digitalisasi-koperasi-kredit-sejahtera' => [
                'title' => '12-Branch Credit Cooperative Core System Digitalization',
                'industry' => 'Finance & Cooperative',
                'summary' => 'Centralized KopSys deployment serving 15,000+ active members with real-time online balance portal and automated ledgers.',
            ],
            'pengadaan-it-cctv-pt-baja-perkasa' => [
                'title' => 'Turnkey Supply of 45 Workstations, Servers & 32 IP CCTV Cameras',
                'industry' => 'Manufacturing',
                'summary' => 'End-to-end procurement and installation of Dell rack servers, 45 business laptops, and 32 ColorVu IP cameras for ISO compliance.',
            ],
            'it-master-plan-universitas-nusantara' => [
                'title' => 'University 5-Year IT Master Plan & Cybersecurity Audit',
                'industry' => 'Education',
                'summary' => 'Comprehensive digital transformation roadmap, ISO 27001 readiness security audit, and hands-on training for 25 IT staff.',
            ],
        ];
        foreach ($portfolios as $slug => $data) {
            DB::table('portfolios')->where('slug', $slug)->update(array_merge($data, ['updated_at' => $now]));
        }

        // 5. Testimonials
        $testimonials = [
            'Hendra Wijaya' => ['quote' => 'The custom ERP system is remarkably fast and reliable. The team understood our warehouse workflows thoroughly, making staff adoption effortless.'],
            'dr. Sinta Prameswari' => ['client_position' => 'Head of IT & Hospital Systems', 'quote' => 'Since our core network was redesigned, hospital system latency dropped dramatically. Their topology documentation and support response are top-notch.'],
            'Antonio Guterres Silva' => ['quote' => 'Their Network Engineering team excels in BGP, VLAN, and multi-ISP failover. Our headquarters connectivity is now rock-solid 24/7.'],
            'Rina Kartika' => ['quote' => 'WorkPulse HRIS cut our monthly payroll and tax processing from 3 days down to 20 minutes. Their support team is always responsive.'],
            'Yusuf Pranoto' => ['client_position' => 'Board Chairman', 'quote' => 'KopSys enabled all 12 of our branches to generate accurate, transparent financial statements and member dividend reports on time.'],
            'Bambang Suryanto' => ['quote' => 'Server procurement and 32-channel CCTV deployment were completed ahead of schedule with complete official warranty documentation.'],
        ];
        foreach ($testimonials as $name => $data) {
            DB::table('testimonials')->where('client_name', $name)->update(array_merge($data, ['updated_at' => $now]));
        }

        // 6. CMS Records (Pages, Blog, Careers, Teams, FAQs)
        $cmsUpdates = [
            ['pages', 'about-us', 'About Us', 'Corporate Profile', 'We are a full-spectrum IT solutions and networking specialist company delivering custom software engineering, enterprise network infrastructure, official hardware procurement, ready-to-use business applications, and strategic IT consulting.'],
            ['pages', 'privacy-policy', 'Privacy Policy', 'Legal & Compliance', 'We are committed to protecting client and visitor privacy. All RFQ inquiries, contact information, and business data are handled securely and never shared with unauthorized third parties.'],
            ['pages', 'terms-and-conditions', 'Terms & Conditions', 'Legal & Compliance', 'All hardware procurement carries official distributor warranties, and software implementations are governed by clear Service Level Agreements (SLA) and milestone deliverables.'],
            ['pages', 'sla-support-policy', 'SLA & Support Policy', 'Enterprise Support', 'Our managed service contracts guarantee 99.98% infrastructure uptime targets, proactive 24/7 monitoring, and rapid escalation response times for critical incidents.'],

            ['blog', 'arsitektur-hybrid-laravel-go', 'Hybrid Laravel 12 + Go Fiber Architecture for Enterprise Apps', 'Engineering • Admin', 'How decoupling a Laravel 12 Admin CMS from a high-performance Go Fiber REST API delivers sub-millisecond catalog queries and effortless scalability.'],
            ['blog', 'tips-memilih-router-mikrotik-ccr', 'Choosing the Right MikroTik CCR Core Router for 200+ Office Users', 'Networking • Network Team', 'A practical engineering guide to throughput sizing, 10G SFP+ fiber uplinks, VLAN segmentation, and automatic multi-ISP failover.'],
            ['blog', 'saas-vs-on-premise-aplikasi-bisnis', 'SaaS vs On-Premise: Choosing the Best Model for ERP & HRIS', 'Consulting • Solutions Architect', 'Comparing total cost of ownership, data sovereignty, customization flexibility, and maintenance for growing enterprises.'],
            ['blog', 'strategi-backup-3-2-1-ransomware', 'The 3-2-1 Backup Strategy to Protect Servers from Ransomware', 'Cybersecurity • Admin', 'Step-by-step automated backup architecture for Linux servers, Proxmox hypervisors, and MySQL 8 databases.'],
            ['blog', 'desain-wifi-6-enterprise-gedung', 'Designing Dead-Zone-Free Enterprise WiFi 6 for Multi-Floor Buildings', 'Networking • Network Team', 'Best practices for RF heatmap site surveys, channel planning, PoE+ switch budgeting, and seamless client roaming.'],

            ['careers', 'senior-network-engineer', 'Senior Network Engineer (MikroTik / Cisco)', 'Full-Time • On-Site / Hybrid', 'Seeking an experienced Network Engineer skilled in BGP routing, VLAN architecture, enterprise firewalls, and high-availability failover design.'],
            ['careers', 'fullstack-developer-laravel-go', 'Full-Stack Developer (Laravel 12 + Go)', 'Full-Time • Remote / Hybrid', 'Build scalable enterprise web platforms, admin CMS modules, and high-throughput Go REST APIs.'],
            ['careers', 'enterprise-it-sales-b2b', 'Enterprise IT Sales Executive (B2B)', 'Full-Time • Dili / Jakarta', 'Manage corporate client relationships, B2B hardware & software quotations, and enterprise project proposals.'],
            ['careers', 'devops-linux-sysadmin', 'DevOps & Linux System Administrator', 'Full-Time • Hybrid', 'Manage Docker clusters, Proxmox virtualization, Nginx reverse proxies, CI/CD pipelines, and Zabbix/Grafana monitoring.'],
            ['careers', 'field-technical-support-cctv', 'Field Technical Support & Infrastructure Technician', 'Full-Time • On-Site', 'Execute structured cabling, access point mounting, IP CCTV deployment, and on-site hardware commissioning.'],

            ['teams', 'salis-cardoso', 'Salis Cardoso', 'Founder & Managing Director', 'Leading digital transformation strategy, enterprise partnerships, and regional IT service expansion.'],
            ['teams', 'andi-pratama', 'Andi Pratama', 'Chief Technology Officer (CTO)', '12+ years designing enterprise software architectures, hybrid APIs, and mission-critical cloud systems.'],
            ['teams', 'nadia-kusuma', 'Nadia Kusuma', 'Head of Infrastructure & Networking', 'MTCNA, MTCRE, and CCNA certified lead engineer specializing in hospital and corporate core networks.'],
            ['teams', 'raka-wijaya', 'Raka Wijaya', 'Lead Solutions Architect', 'Specialist in modular ERP systems, legacy database migrations, and enterprise security audits.'],
            ['teams', 'dian-permata', 'Dian Permata', 'Enterprise Account Manager', 'Dedicated to B2B IT procurement advisory, government tenders, and corporate SLA management.'],
            ['teams', 'bagus-santoso', 'Bagus Santoso', 'Senior Cybersecurity & Cloud Engineer', 'Focused on perimeter firewall hardening, penetration testing readiness, and disaster recovery.'],

            ['faqs', 'faq-kustomisasi-aplikasi', 'Can your ready-to-use applications be customized for our company?', 'Software', 'Yes, all of our ready-to-use applications (POS, Cooperative System, HRIS, E-Commerce) support custom branding, workflow adjustments, and API integrations.'],
            ['faqs', 'faq-garansi-faktur-pajak', 'Do IT Supplies hardware orders include official warranties and B2B invoices?', 'IT Supplies', 'All enterprise hardware is sourced from authorized distributors with official manufacturer warranties and complete B2B tax documentation.'],
            ['faqs', 'faq-estimasi-instalasi-jaringan', 'How long does an office network installation project typically take?', 'Network Engineering', 'Most office network deployments take 3 to 10 business days depending on floor count, cabling points, and VLAN/firewall complexity.'],
            ['faqs', 'faq-live-demo-aplikasi', 'Is a live demo available before purchasing ready-to-use software?', 'Software', 'Absolutely. You can test our online demo links or book a free guided walkthrough with our solutions team.'],
            ['faqs', 'faq-managed-service-bulanan', 'Do you offer monthly IT Managed Service and Maintenance contracts?', 'Network & SLA', 'Yes, we provide flexible monthly and annual Managed Service SLAs covering 24/7 monitoring, backups, and on-site technical visits.'],
            ['faqs', 'faq-alur-rfq', 'How does the official Request for Quotation (RFQ) process work?', 'Procurement', 'Submit your requirements via any product page or the Contact form; our sales team will send an official quotation within 1 business day.'],
        ];

        foreach ($cmsUpdates as [$module, $slug, $title, $subtitle, $content]) {
            DB::table('cms_records')
                ->where('module', $module)
                ->where('slug', $slug)
                ->update([
                    'title' => $title,
                    'subtitle' => $subtitle,
                    'content' => $content,
                    'updated_at' => $now,
                ]);
        }

        // Normalize seeded .webp thumbnail paths to .jpg (matching bundled storage/app/public/*.jpg assets)
        foreach (['products', 'services', 'portfolios'] as $table) {
            DB::table($table)
                ->where('thumbnail', 'like', '%.webp')
                ->update([
                    'thumbnail' => DB::raw("REPLACE(thumbnail, '.webp', '.jpg')"),
                    'updated_at' => $now,
                ]);
        }

        // Ensure company branding & transparent logo are active
        DB::table('settings')->updateOrInsert(
            ['key' => 'company_name'],
            ['value' => 'Networking Specialist', 'group' => 'general', 'updated_at' => $now]
        );
        DB::table('settings')->updateOrInsert(
            ['key' => 'company_logo'],
            ['value' => 'settings/company-logo.png', 'group' => 'general', 'updated_at' => $now]
        );
    }
}
