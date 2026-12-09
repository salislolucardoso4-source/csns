@php
    $hasSettings = \Illuminate\Support\Facades\Schema::hasTable('settings');
    $companyName = $hasSettings ? (\App\Models\Setting::getValue('company_name') ?: config('app.name', 'CSNS')) : config('app.name', 'CSNS');
    $publicLogo = $hasSettings ? \App\Models\Setting::getValue('company_logo') : null;
    $contactEmail = $hasSettings ? (\App\Models\Setting::getValue('contact_email') ?: 'sales@company-it.test') : 'sales@company-it.test';
    $contactPhone = $hasSettings ? (\App\Models\Setting::getValue('contact_phone') ?: '+670 78743386') : '+670 78743386';
    $whatsappNumber = $hasSettings ? (\App\Models\Setting::getValue('whatsapp_number') ?: config('services.company.whatsapp', '6281200000001')) : config('services.company.whatsapp', '6281200000001');
    $officeAddress = $hasSettings ? (\App\Models\Setting::getValue('office_address') ?: 'Dili, Timor-Leste & Jakarta, Indonesia') : 'Dili, Timor-Leste';
    $seoTitle = $hasSettings ? (\App\Models\Setting::getValue('seo_meta_title') ?: $companyName) : $companyName;
    $seoDesc = $hasSettings ? (\App\Models\Setting::getValue('seo_meta_description') ?: 'Software Development, Network Engineering, IT Supplies, Ready-to-Use Software, and IT Consultant.') : 'Software Development, Network Engineering, IT Supplies, Ready-to-Use Software, and IT Consultant.';
@endphp
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', $seoTitle)</title>
    <meta name="description" content="@yield('meta_description', $seoDesc)">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        body { font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif; }
        [x-cloak] { display: none !important; }
    </style>
    <script>
        window.APP_CONFIG = {
            goApiUrl: @json(config('services.go_api.base_url', 'http://localhost:8080/api/v1')),
            whatsapp: @json($whatsappNumber),
        };
    </script>
    @if($hasSettings && ($customCss = \App\Models\Setting::getValue('custom_css')))
        <style>{!! $customCss !!}</style>
    @endif
    @if($hasSettings && ($customHtmlHead = \App\Models\Setting::getValue('custom_html_head')))
        {!! $customHtmlHead !!}
    @endif
</head>
<body class="bg-white text-slate-800 antialiased selection:bg-orange-500 selection:text-white" x-data="{ mobileMenu: false }">

    <!-- 1. Orange Utility Top Bar (Exact csns.tl Style) -->
    <div class="bg-gradient-to-r from-[#f97316] to-[#ea580c] text-white text-xs">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-11 flex items-center justify-between gap-4">
            <div class="flex items-center gap-5">
                <a href="tel:{{ preg_replace('/[^0-9+]/', '', $contactPhone) }}" class="inline-flex items-center gap-1.5 font-medium hover:underline">
                    <span>📞</span>
                    <span>{{ $contactPhone }}</span>
                </a>
                <a href="{{ route('front.consultation') }}" class="hidden sm:inline-flex items-center gap-1.5 hover:underline">
                    <span>📦</span>
                    <span>RFQ &amp; Order Tracking</span>
                </a>
            </div>
            <div class="flex items-center gap-3">
                <a href="{{ route('front.catalog') }}" class="hidden md:inline-flex items-center gap-1 hover:underline">
                    <span>Catalog</span>
                </a>
                <span class="hidden md:inline opacity-40">|</span>
                <x-lang-switcher compact />
                <a href="{{ route('login') }}" class="inline-flex items-center gap-1 px-2.5 py-1 rounded bg-white/15 hover:bg-white/25 font-semibold transition">
                    <span>Login</span>
                </a>
            </div>
        </div>
    </div>

    <!-- 3. Main Sticky Navigation Bar (Exact 7 csns.tl Menu Items + Dropdowns) -->
    <header class="sticky top-0 z-40 bg-white/95 backdrop-blur border-b border-slate-200/80 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-[72px] flex items-center justify-between gap-4">
            <!-- Left: Brand Logo -->
            <a href="{{ route('front.home') }}" class="flex items-center gap-2.5 shrink-0">
                @if($publicLogo)
                    <img src="{{ asset('storage/' . $publicLogo) }}" alt="{{ $companyName }}" class="h-11 w-11 object-contain">
                @else
                    <span class="w-9 h-9 rounded-lg bg-gradient-to-br from-blue-600 to-cyan-500 text-white flex items-center justify-center font-extrabold">CS</span>
                @endif
                <div class="leading-tight">
                    <span class="block text-base font-extrabold text-slate-900 tracking-tight">{{ $companyName }}</span>
                    <span class="block text-[10px] font-semibold text-cyan-600 uppercase tracking-wider">IT &amp; Network Solutions</span>
                </div>
            </a>

            <!-- Center: 7 Main Menus (Home, Company, Career, Pages, Blog, Products, Contact) -->
            <nav class="hidden lg:flex items-center gap-1 text-[13.5px] font-semibold text-slate-700">
                <!-- 1. Home -->
                <a href="{{ route('front.home') }}"
                   class="inline-flex items-center gap-1.5 px-3 py-2 rounded-lg transition {{ request()->routeIs('front.home') ? 'text-emerald-600 bg-emerald-50' : 'hover:text-orange-600 hover:bg-slate-50' }}">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12l-2 0l9 -9l9 9l-2 0"/><path d="M5 12v7a2 2 0 0 0 2 2h10a2 2 0 0 0 2 -2v-7"/></svg>
                    <span>Home</span>
                </a>

                <!-- 2. Company Dropdown -->
                <div class="relative group">
                    <button type="button" class="inline-flex items-center gap-1 px-3 py-2 rounded-lg hover:text-orange-600 hover:bg-slate-50 transition {{ request()->routeIs('front.services*', 'front.teams', 'front.faqs') ? 'text-orange-600' : '' }}">
                        <span>Company</span>
                        <svg class="w-3.5 h-3.5 opacity-60" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 9l6 6l6 -6"/></svg>
                    </button>
                    <div class="invisible opacity-0 group-hover:visible group-hover:opacity-100 transition-all duration-150 absolute left-0 top-full pt-2 w-52 z-50">
                        <div class="rounded-xl bg-white border border-slate-200 shadow-xl py-2 text-xs font-medium text-slate-700">
                            <a href="{{ route('front.services') }}" class="block px-4 py-2 hover:bg-orange-50 hover:text-orange-600">Our Services (5 Pillars)</a>
                            <a href="{{ route('front.teams') }}" class="block px-4 py-2 hover:bg-orange-50 hover:text-orange-600">Meet Our Team</a>
                            <a href="{{ route('front.faqs') }}" class="block px-4 py-2 hover:bg-orange-50 hover:text-orange-600">Help Center / FAQs</a>
                            <a href="{{ route('front.page', 'terms-and-conditions') }}" class="block px-4 py-2 hover:bg-orange-50 hover:text-orange-600">Terms &amp; Conditions</a>
                            <a href="{{ route('front.page', 'sla-support-policy') }}" class="block px-4 py-2 hover:bg-orange-50 hover:text-orange-600">SLA &amp; Support Policy</a>
                        </div>
                    </div>
                </div>

                <!-- 3. Career Dropdown -->
                <div class="relative group">
                    <a href="{{ route('front.careers') }}" class="inline-flex items-center gap-1 px-3 py-2 rounded-lg hover:text-orange-600 hover:bg-slate-50 transition {{ request()->routeIs('front.careers') ? 'text-orange-600' : '' }}">
                        <span>Career</span>
                        <svg class="w-3.5 h-3.5 opacity-60" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 9l6 6l6 -6"/></svg>
                    </a>
                    <div class="invisible opacity-0 group-hover:visible group-hover:opacity-100 transition-all duration-150 absolute left-0 top-full pt-2 w-48 z-50">
                        <div class="rounded-xl bg-white border border-slate-200 shadow-xl py-2 text-xs font-medium text-slate-700">
                            <a href="{{ route('front.careers') }}" class="block px-4 py-2 hover:bg-orange-50 hover:text-orange-600">Career Listing</a>
                            <a href="{{ route('front.teams') }}" class="block px-4 py-2 hover:bg-orange-50 hover:text-orange-600">Life at {{ $companyName }}</a>
                        </div>
                    </div>
                </div>

                <!-- 4. Pages Dropdown -->
                <div class="relative group">
                    <button type="button" class="inline-flex items-center gap-1 px-3 py-2 rounded-lg hover:text-orange-600 hover:bg-slate-50 transition {{ request()->routeIs('front.page', 'front.testimonials') ? 'text-orange-600' : '' }}">
                        <span>Pages</span>
                        <svg class="w-3.5 h-3.5 opacity-60" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 9l6 6l6 -6"/></svg>
                    </button>
                    <div class="invisible opacity-0 group-hover:visible group-hover:opacity-100 transition-all duration-150 absolute left-0 top-full pt-2 w-48 z-50">
                        <div class="rounded-xl bg-white border border-slate-200 shadow-xl py-2 text-xs font-medium text-slate-700">
                            <a href="{{ route('front.page', 'about-us') }}" class="block px-4 py-2 hover:bg-orange-50 hover:text-orange-600">About Us</a>
                            <a href="{{ route('front.testimonials') }}" class="block px-4 py-2 hover:bg-orange-50 hover:text-orange-600">Testimonials</a>
                            <a href="{{ route('front.page', 'privacy-policy') }}" class="block px-4 py-2 hover:bg-orange-50 hover:text-orange-600">Privacy Policy</a>
                        </div>
                    </div>
                </div>

                <!-- 5. Blog Dropdown -->
                <div class="relative group">
                    <a href="{{ route('front.blog') }}" class="inline-flex items-center gap-1 px-3 py-2 rounded-lg hover:text-orange-600 hover:bg-slate-50 transition {{ request()->routeIs('front.blog*') ? 'text-orange-600' : '' }}">
                        <span>Blog</span>
                        <svg class="w-3.5 h-3.5 opacity-60" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 9l6 6l6 -6"/></svg>
                    </a>
                    <div class="invisible opacity-0 group-hover:visible group-hover:opacity-100 transition-all duration-150 absolute left-0 top-full pt-2 w-44 z-50">
                        <div class="rounded-xl bg-white border border-slate-200 shadow-xl py-2 text-xs font-medium text-slate-700">
                            <a href="{{ route('front.blog') }}" class="block px-4 py-2 hover:bg-orange-50 hover:text-orange-600">Blog Listing</a>
                        </div>
                    </div>
                </div>

                <!-- 6. Products Dropdown -->
                <div class="relative group">
                    <a href="{{ route('front.catalog') }}" class="inline-flex items-center gap-1 px-3 py-2 rounded-lg hover:text-orange-600 hover:bg-slate-50 transition {{ request()->routeIs('front.catalog', 'front.product.*') ? 'text-orange-600' : '' }}">
                        <span>Products</span>
                        <svg class="w-3.5 h-3.5 opacity-60" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 9l6 6l6 -6"/></svg>
                    </a>
                    <div class="invisible opacity-0 group-hover:visible group-hover:opacity-100 transition-all duration-150 absolute left-0 top-full pt-2 w-56 z-50">
                        <div class="rounded-xl bg-white border border-slate-200 shadow-xl py-2 text-xs font-medium text-slate-700">
                            <a href="{{ route('front.catalog') }}" class="block px-4 py-2 hover:bg-orange-50 hover:text-orange-600">All Products (Go API)</a>
                            <a href="{{ route('front.catalog', ['type' => 'hardware']) }}" class="block px-4 py-2 hover:bg-orange-50 hover:text-orange-600">IT Supplies (Hardware)</a>
                            <a href="{{ route('front.catalog', ['type' => 'software']) }}" class="block px-4 py-2 hover:bg-orange-50 hover:text-orange-600">Ready-to-Use Software</a>
                        </div>
                    </div>
                </div>

                <!-- 7. Contact -->
                <a href="{{ route('front.consultation') }}"
                   class="px-3 py-2 rounded-lg transition {{ request()->routeIs('front.consultation') ? 'text-orange-600 bg-orange-50' : 'hover:text-orange-600 hover:bg-slate-50' }}">
                    Contact
                </a>
            </nav>

            <!-- Right: Search Icon + Orange Get Started CTA -->
            <div class="flex items-center gap-2.5">
                <a href="{{ route('front.catalog') }}" title="Search Catalog" class="p-2 rounded-lg text-slate-600 hover:text-orange-600 hover:bg-slate-100 transition">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M10 10m-7 0a7 7 0 1 0 14 0a7 7 0 1 0 -14 0"/><path d="M21 21l-6 -6"/></svg>
                </a>
                <a href="{{ route('front.consultation') }}" class="hidden sm:inline-flex items-center px-5 py-2.5 rounded-lg bg-[#f97316] hover:bg-[#ea580c] text-white text-xs font-bold shadow-md shadow-orange-500/25 transition">
                    Get Started
                </a>
                <button type="button" @click="mobileMenu = !mobileMenu" class="lg:hidden p-2 rounded-lg border border-slate-200 text-slate-700">☰</button>
            </div>
        </div>

        <!-- Mobile Drawer -->
        <div x-show="mobileMenu" x-cloak class="lg:hidden border-t border-slate-200 bg-white px-4 py-3 space-y-1 text-sm font-medium text-slate-700">
            <a href="{{ route('front.home') }}" class="block py-2 hover:text-orange-600">Home</a>
            <a href="{{ route('front.services') }}" class="block py-2 hover:text-orange-600">Our Services</a>
            <a href="{{ route('front.teams') }}" class="block py-2 hover:text-orange-600">Meet Our Team</a>
            <a href="{{ route('front.careers') }}" class="block py-2 hover:text-orange-600">Careers</a>
            <a href="{{ route('front.blog') }}" class="block py-2 hover:text-orange-600">Blog</a>
            <a href="{{ route('front.catalog') }}" class="block py-2 hover:text-orange-600">Products</a>
            <a href="{{ route('front.faqs') }}" class="block py-2 hover:text-orange-600">FAQs</a>
            <a href="{{ route('front.consultation') }}" class="block py-2 text-orange-600 font-bold">Contact / Get Started</a>
        </div>
    </header>

    <main>@yield('content')</main>

    <!-- 5-Column Footer (Mapped to csns.tl Structure) -->
    <footer class="bg-slate-50 border-t border-slate-200 mt-20 text-slate-600">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-8 text-xs">
            <!-- Col 1: Brand & Address -->
            <div class="lg:col-span-1 space-y-3">
                <a href="{{ route('front.home') }}" class="flex items-center gap-2">
                    @if($publicLogo)
                        <img src="{{ asset('storage/' . $publicLogo) }}" alt="{{ $companyName }}" class="h-10 w-10 object-contain">
                    @endif
                    <span class="font-extrabold text-base text-slate-900">{{ $companyName }}</span>
                </a>
                <p class="leading-relaxed text-slate-500">{{ $officeAddress }}</p>
                <p class="text-slate-500"><strong>Working hours:</strong> 08:00 - 17:00</p>
                <p class="text-slate-500"><strong>Email:</strong> {{ $contactEmail }}</p>
                <p class="text-slate-500"><strong>WhatsApp:</strong> +{{ $whatsappNumber }}</p>
            </div>

            <!-- Col 2: About Us -->
            <div>
                <h4 class="text-sm font-bold text-[#f97316] mb-4">About Us</h4>
                <ul class="space-y-2.5">
                    <li><a href="{{ route('front.page', 'about-us') }}" class="hover:text-orange-600">Mission &amp; Vision</a></li>
                    <li><a href="{{ route('front.teams') }}" class="hover:text-orange-600">Our Team</a></li>
                    <li><a href="{{ route('front.testimonials') }}" class="hover:text-orange-600">Testimonials</a></li>
                    <li><a href="{{ route('front.page', 'sla-support-policy') }}" class="hover:text-orange-600">SLA &amp; Support</a></li>
                </ul>
            </div>

            <!-- Col 3: Resources -->
            <div>
                <h4 class="text-sm font-bold text-[#f97316] mb-4">Resources</h4>
                <ul class="space-y-2.5">
                    <li><a href="{{ route('front.services') }}" class="hover:text-orange-600">Solutions &amp; Cases</a></li>
                    <li><a href="{{ route('front.blog') }}" class="hover:text-orange-600">News &amp; Blog</a></li>
                    <li><a href="{{ route('front.careers') }}" class="hover:text-orange-600">Careers</a></li>
                    <li><a href="{{ route('front.faqs') }}" class="hover:text-orange-600">Help Center / FAQs</a></li>
                    <li><a href="{{ route('front.consultation') }}" class="hover:text-orange-600">Contact Support</a></li>
                </ul>
            </div>

            <!-- Col 4: We offer -->
            <div>
                <h4 class="text-sm font-bold text-[#f97316] mb-4">We offer</h4>
                <ul class="space-y-2.5">
                    <li><a href="{{ route('front.service.show', 'software-development') }}" class="hover:text-orange-600">Software Development</a></li>
                    <li><a href="{{ route('front.service.show', 'network-engineering') }}" class="hover:text-orange-600">Network Engineering</a></li>
                    <li><a href="{{ route('front.catalog', ['type' => 'hardware']) }}" class="hover:text-orange-600">IT Supplies (Hardware)</a></li>
                    <li><a href="{{ route('front.catalog', ['type' => 'software']) }}" class="hover:text-orange-600">Ready-to-Use Software</a></li>
                    <li><a href="{{ route('front.service.show', 'it-consultant') }}" class="hover:text-orange-600">IT Consultant</a></li>
                </ul>
            </div>

            <!-- Col 5: Quick Inquiry -->
            <div>
                <h4 class="text-sm font-bold text-[#f97316] mb-4">Enterprise RFQ</h4>
                <p class="leading-relaxed text-slate-500 mb-4">Need official B2B quotation, live software demo, or network site survey?</p>
                <a href="{{ route('front.consultation') }}" class="inline-flex items-center justify-center w-full py-2.5 px-4 rounded-lg bg-[#0b1320] hover:bg-[#f97316] text-white font-semibold transition">
                    Request Quotation →
                </a>
                <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $whatsappNumber) }}" target="_blank" class="mt-2 inline-flex items-center justify-center w-full py-2.5 px-4 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white font-semibold transition">
                    Chat via WhatsApp
                </a>
            </div>
        </div>

        <!-- Footer Bottom Bar -->
        <div class="border-t border-slate-200 bg-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-5 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-slate-500">
                <div class="flex items-center gap-5">
                    <a href="{{ route('front.page', 'privacy-policy') }}" class="hover:text-orange-600">Privacy Policy</a>
                    <a href="{{ route('front.page', 'terms-and-conditions') }}" class="hover:text-orange-600">Terms of Service</a>
                    <a href="{{ route('front.faqs') }}" class="hover:text-orange-600">FAQs</a>
                </div>
                <p>&copy; {{ date('Y') }} {{ $companyName }}. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <!-- Floating Back-to-Top Orange Button (csns.tl style) -->
    <a href="#" title="Back to Top" class="fixed bottom-6 right-6 z-40 w-10 h-10 rounded-full bg-[#f97316] hover:bg-[#ea580c] text-white shadow-lg flex items-center justify-center font-bold transition">
        ↑
    </a>

    @if($hasSettings && ($customHtmlBody = \App\Models\Setting::getValue('custom_html_body')))
        {!! $customHtmlBody !!}
    @endif
    @if($hasSettings && ($customJs = \App\Models\Setting::getValue('custom_js')))
        <script>{!! $customJs !!}</script>
    @endif
</body>
</html>
