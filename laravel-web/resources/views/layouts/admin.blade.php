@php
    $hasSettings = \Illuminate\Support\Facades\Schema::hasTable('settings');
    $companyName = $hasSettings ? (\App\Models\Setting::getValue('company_name') ?: config('app.name', 'CSNS')) : config('app.name', 'CSNS');
    $companyLogo = $hasSettings ? \App\Models\Setting::getValue('company_logo') : null;
    $contactCount = \Illuminate\Support\Facades\Schema::hasTable('rfq_inquiries') ? \App\Models\RfqInquiry::count() : 0;
    $pendingNotifCount = \Illuminate\Support\Facades\Schema::hasTable('rfq_inquiries') ? \App\Models\RfqInquiry::where('status', 'pending')->count() : 0;
@endphp
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') | {{ $companyName }} Admin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background-color: #0b121c;
            color: #e2e8f0;
        }
        [x-cloak] { display: none !important; }
        .tbl-input {
            width: 100%;
            border-radius: 5px;
            background-color: #0d1624;
            border: 1px solid #24354d;
            padding: 0.5rem 0.75rem;
            font-size: 0.875rem;
            color: #f1f5f9;
            transition: border-color 0.15s, box-shadow 0.15s;
        }
        .tbl-input:focus {
            outline: none;
            border-color: #06b6d4;
            box-shadow: 0 0 0 2px rgba(6, 182, 212, 0.25);
        }
        .tbl-card {
            background-color: #121c2b;
            border: 1px solid #1f3047;
            border-radius: 8px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.25);
        }
        .nav-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            width: 100%;
            padding: 0.625rem 1rem;
            font-size: 0.84rem;
            font-weight: 400;
            color: #b8c7db;
            transition: background-color 0.15s, color 0.15s;
        }
        .nav-item:hover {
            background-color: #1c2a3e;
            color: #ffffff;
        }
        .nav-item.active {
            background: linear-gradient(90deg, #1d68c4 0%, #0891b2 100%);
            color: #ffffff;
            font-weight: 600;
            box-shadow: inset 3px 0 0 #22d3ee;
        }
        .nav-sub {
            display: block;
            padding: 0.45rem 1rem 0.45rem 2.75rem;
            font-size: 0.78rem;
            color: #94a9c4;
            background-color: #0e1622;
            transition: color 0.15s, background-color 0.15s;
        }
        .nav-sub:hover, .nav-sub.active {
            color: #22d3ee;
            background-color: #162233;
        }
    </style>
</head>
<body class="min-h-screen antialiased"
      @keydown.window.ctrl.k.prevent="cmdOpen = true"
      @keydown.window.meta.k.prevent="cmdOpen = true"
      @keydown.window.escape="cmdOpen = false"
      x-data="{
    sidebarOpen: false,
    userMenu: false,
    cmdOpen: false,
    cmdQuery: '',
    open: {
        ecommerce: {{ request()->routeIs('admin.products.*') ? 'true' : 'false' }},
        blog: {{ request()->is('admin/cms/blog*') ? 'true' : 'false' }},
        payments: {{ request()->is('admin/cms/payments*') ? 'true' : 'false' }},
        services: {{ request()->routeIs('admin.services.*', 'admin.portfolios.*') ? 'true' : 'false' }},
        contact: {{ request()->routeIs('admin.rfqs.*') ? 'true' : 'false' }},
        faqs: {{ request()->is('admin/cms/faqs*') ? 'true' : 'false' }},
        locations: {{ request()->is('admin/cms/locations*') ? 'true' : 'false' }},
        appearance: {{ request()->routeIs('admin.appearance.*', 'admin.menus.*') ? 'true' : 'false' }},
        plugins: {{ request()->routeIs('admin.plugins.*') ? 'true' : 'false' }},
        tools: {{ request()->routeIs('admin.tools.*') ? 'true' : 'false' }}
    }
}">
<div class="min-h-screen flex">
    <!-- Exact Botble / csns.tl Left Sidebar -->
    <aside class="fixed inset-y-0 left-0 z-40 w-[235px] bg-[#131d2b] border-r border-[#1f3047] flex flex-col transform transition-transform lg:translate-x-0 lg:static shrink-0"
           :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'">
        <!-- Top Brand Accent Strip (Blue -> Cyan -> Orange matching Logo) -->
        <div class="h-0.5 w-full bg-gradient-to-r from-[#2563eb] via-[#06b6d4] to-[#f97316]"></div>
        <!-- Brand Header -->
        <div class="h-14 px-4 flex items-center justify-between bg-[#0f1724] border-b border-[#1f3047]">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5 text-white font-bold tracking-tight">
                @if($companyLogo)
                    <img src="{{ asset('storage/' . $companyLogo) }}" alt="{{ $companyName }}" class="h-9 w-9 object-contain shrink-0">
                @else
                    <svg class="h-6 w-auto text-[#0ea5e9]" viewBox="0 0 64 48" fill="none">
                        <path d="M22 10C14.268 10 8 16.268 8 24C8 31.732 14.268 38 22 38C25.8 38 29.2 36.5 31.7 34" stroke="currentColor" stroke-width="5.5" stroke-linecap="round"/>
                        <path d="M48 16.5C46.2 12.6 42.3 10 37.8 10C32.4 10 28 13.8 28 18.5C28 23.2 32.2 24.8 37.8 26C43.4 27.2 47.5 29 47.5 33.8C47.5 38.4 43 42 37.2 42C32.2 42 28.2 39.2 26.8 35.5" stroke="#38bdf8" stroke-width="5" stroke-linecap="round"/>
                        <circle cx="54" cy="36" r="4" fill="#0ea5e9"/>
                    </svg>
                @endif
                <span class="text-sm font-semibold truncate">{{ $companyName }}</span>
            </a>
            <button @click="sidebarOpen = false" class="lg:hidden text-slate-400 hover:text-white">✕</button>
        </div>

        <!-- 20-Item Navigation Bar (Exact Order from csns.tl/admin) -->
        <nav class="flex-1 overflow-y-auto py-1">
            <!-- 1. Dashboard -->
            <a href="{{ route('admin.dashboard') }}" class="nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <span class="flex items-center gap-3">
                    <svg class="w-[17px] h-[17px] opacity-85" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M5 12l-2 0l9 -9l9 9l-2 0"/><path d="M5 12v7a2 2 0 0 0 2 2h10a2 2 0 0 0 2 -2v-7"/><path d="M9 21v-6a2 2 0 0 1 2 -2h2a2 2 0 0 1 2 2v6"/></svg>
                    <span>{{ __('app.admin.menu.dashboard') }}</span>
                </span>
            </a>

            <!-- 2. Ecommerce -->
            <div>
                <button type="button" @click="open.ecommerce = !open.ecommerce" class="nav-item {{ request()->routeIs('admin.products.*') ? 'active' : '' }}">
                    <span class="flex items-center gap-3">
                        <svg class="w-[17px] h-[17px] opacity-85" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M6.331 8h11.339a2 2 0 0 1 1.977 2.304l-1.255 8.152a3 3 0 0 1 -2.966 2.544h-6.852a3 3 0 0 1 -2.965 -2.544l-1.255 -8.152a2 2 0 0 1 1.977 -2.304z"/><path d="M9 11v-5a3 3 0 0 1 6 0v5"/></svg>
                        <span>{{ __('app.admin.menu.ecommerce') }}</span>
                    </span>
                    <svg class="w-3.5 h-3.5 opacity-60 transition-transform" :class="open.ecommerce ? 'rotate-180' : ''" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 9l6 6l6 -6"/></svg>
                </button>
                <div x-show="open.ecommerce" x-cloak>
                    <a href="{{ route('admin.products.index') }}" class="nav-sub {{ request()->routeIs('admin.products.index') && !request('type') ? 'active' : '' }}">All Products</a>
                    <a href="{{ route('admin.products.index', ['type' => 'hardware']) }}" class="nav-sub {{ request('type') === 'hardware' ? 'active' : '' }}">IT Supplies (Hardware)</a>
                    <a href="{{ route('admin.products.index', ['type' => 'software']) }}" class="nav-sub {{ request('type') === 'software' ? 'active' : '' }}">Ready-to-Use Software</a>
                </div>
            </div>

            <!-- 3. Pages -->
            <a href="{{ route('admin.cms.index', 'pages') }}" class="nav-item {{ request()->is('admin/cms/pages*') ? 'active' : '' }}">
                <span class="flex items-center gap-3">
                    <svg class="w-[17px] h-[17px] opacity-85" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M5 4m0 1a1 1 0 0 1 1 -1h12a1 1 0 0 1 1 1v14a1 1 0 0 1 -1 1h-12a1 1 0 0 1 -1 -1z"/><path d="M9 4v16"/><path d="M13 8h2"/><path d="M13 12h2"/></svg>
                    <span>{{ __('app.admin.menu.pages') }}</span>
                </span>
            </a>

            <!-- 4. Blog -->
            <div>
                <button type="button" @click="open.blog = !open.blog" class="nav-item {{ request()->is('admin/cms/blog*') ? 'active' : '' }}">
                    <span class="flex items-center gap-3">
                        <svg class="w-[17px] h-[17px] opacity-85" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M4 4m0 2a2 2 0 0 1 2 -2h12a2 2 0 0 1 2 2v12a2 2 0 0 1 -2 2h-12a2 2 0 0 1 -2 -2z"/><path d="M8 9h8"/><path d="M8 13h8"/><path d="M8 17h5"/></svg>
                        <span>{{ __('app.admin.menu.blog') }}</span>
                    </span>
                    <svg class="w-3.5 h-3.5 opacity-60 transition-transform" :class="open.blog ? 'rotate-180' : ''" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 9l6 6l6 -6"/></svg>
                </button>
                <div x-show="open.blog" x-cloak>
                    <a href="{{ route('admin.cms.index', 'blog') }}" class="nav-sub">Posts</a>
                    <a href="{{ route('admin.cms.create', 'blog') }}" class="nav-sub">Add New Post</a>
                </div>
            </div>

            <!-- 5. Payments -->
            <div>
                <button type="button" @click="open.payments = !open.payments" class="nav-item {{ request()->is('admin/cms/payments*') ? 'active' : '' }}">
                    <span class="flex items-center gap-3">
                        <svg class="w-[17px] h-[17px] opacity-85" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M3 5m0 3a3 3 0 0 1 3 -3h12a3 3 0 0 1 3 3v8a3 3 0 0 1 -3 3h-12a3 3 0 0 1 -3 -3z"/><path d="M3 10l18 0"/><path d="M7 15l.01 0"/><path d="M11 15l2 0"/></svg>
                        <span>{{ __('app.admin.menu.payments') }}</span>
                    </span>
                    <svg class="w-3.5 h-3.5 opacity-60 transition-transform" :class="open.payments ? 'rotate-180' : ''" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 9l6 6l6 -6"/></svg>
                </button>
                <div x-show="open.payments" x-cloak>
                    <a href="{{ route('admin.cms.index', 'payments') }}" class="nav-sub">Transactions</a>
                    <a href="{{ route('admin.cms.create', 'payments') }}" class="nav-sub">Record Payment</a>
                </div>
            </div>

            <!-- 6. Careers -->
            <a href="{{ route('admin.cms.index', 'careers') }}" class="nav-item {{ request()->is('admin/cms/careers*') ? 'active' : '' }}">
                <span class="flex items-center gap-3">
                    <svg class="w-[17px] h-[17px] opacity-85" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M16 6h3a1 1 0 0 1 1 1v11a2 2 0 0 1 -4 0v-13a1 1 0 0 0 -1 -1h-10a1 1 0 0 0 -1 1v12a3 3 0 0 0 3 3h11"/><path d="M8 8h4"/><path d="M8 12h4"/><path d="M8 16h4"/></svg>
                    <span>{{ __('app.admin.menu.careers') }}</span>
                </span>
            </a>

            <!-- 7. Teams -->
            <a href="{{ route('admin.cms.index', 'teams') }}" class="nav-item {{ request()->is('admin/cms/teams*') ? 'active' : '' }}">
                <span class="flex items-center gap-3">
                    <svg class="w-[17px] h-[17px] opacity-85" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M9 7m-4 0a4 4 0 1 0 8 0a4 4 0 1 0 -8 0"/><path d="M3 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/><path d="M21 21v-2a4 4 0 0 0 -3 -3.85"/></svg>
                    <span>{{ __('app.admin.menu.teams') }}</span>
                </span>
            </a>

            <!-- 8. Testimonials -->
            <a href="{{ route('admin.testimonials.index') }}" class="nav-item {{ request()->routeIs('admin.testimonials.*') ? 'active' : '' }}">
                <span class="flex items-center gap-3">
                    <svg class="w-[17px] h-[17px] opacity-85" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M8 7a4 4 0 1 0 8 0a4 4 0 0 0 -8 0"/><path d="M6 21v-2a4 4 0 0 1 4 -4h3"/><path d="M17.8 20.817l-2.172 1.138a.392 .392 0 0 1 -.568 -.41l.415 -2.411l-1.757 -1.707a.389 .389 0 0 1 .217 -.665l2.428 -.352l1.086 -2.193a.392 .392 0 0 1 .702 0l1.086 2.193l2.428 .352a.39 .39 0 0 1 .217 .665l-1.757 1.707l.414 2.41a.39 .39 0 0 1 -.567 .411l-2.172 -1.138z"/></svg>
                    <span>{{ __('app.admin.menu.testimonials') }}</span>
                </span>
            </a>

            <!-- 9. Announcements -->
            <a href="{{ route('admin.cms.index', 'announcements') }}" class="nav-item {{ request()->is('admin/cms/announcements*') ? 'active' : '' }}">
                <span class="flex items-center gap-3">
                    <svg class="w-[17px] h-[17px] opacity-85" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M18 8a3 3 0 0 1 0 6"/><path d="M10 8v11a1 1 0 0 1 -1 1h-1a1 1 0 0 1 -1 -1v-5"/><path d="M12 8h0l4.524 -3.77a.9 .9 0 0 1 1.476 .692v12.156a.9 .9 0 0 1 -1.476 .692l-4.524 -3.77h-8a1 1 0 0 1 -1 -1v-4a1 1 0 0 1 1 -1h8"/></svg>
                    <span>{{ __('app.admin.menu.announcements') }}</span>
                </span>
            </a>

            <!-- 10. Business Services -->
            <div>
                <button type="button" @click="open.services = !open.services" class="nav-item {{ request()->routeIs('admin.services.*', 'admin.portfolios.*') ? 'active' : '' }}">
                    <span class="flex items-center gap-3">
                        <svg class="w-[17px] h-[17px] opacity-85" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M7 17m-2 0a2 2 0 1 0 4 0a2 2 0 1 0 -4 0"/><path d="M17 17m-2 0a2 2 0 1 0 4 0a2 2 0 1 0 -4 0"/><path d="M5 17h-2v-11a1 1 0 0 1 1 -1h9v12m-4 0h6m4 0h2v-6h-8m0 -5h5l3 5"/></svg>
                        <span>{{ __('app.admin.menu.business_services') }}</span>
                    </span>
                    <svg class="w-3.5 h-3.5 opacity-60 transition-transform" :class="open.services ? 'rotate-180' : ''" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 9l6 6l6 -6"/></svg>
                </button>
                <div x-show="open.services" x-cloak>
                    <a href="{{ route('admin.services.index') }}" class="nav-sub {{ request()->routeIs('admin.services.*') ? 'active' : '' }}">5 Pilar Layanan</a>
                    <a href="{{ route('admin.portfolios.index') }}" class="nav-sub {{ request()->routeIs('admin.portfolios.*') ? 'active' : '' }}">Portfolios &amp; Cases</a>
                </div>
            </div>

            <!-- 11. Contact [badge] -->
            <div>
                <button type="button" @click="open.contact = !open.contact" class="nav-item {{ request()->routeIs('admin.rfqs.*') ? 'active' : '' }}">
                    <span class="flex items-center gap-3">
                        <svg class="w-[17px] h-[17px] opacity-85" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M3 7a2 2 0 0 1 2 -2h14a2 2 0 0 1 2 2v10a2 2 0 0 1 -2 2h-14a2 2 0 0 1 -2 -2v-10z"/><path d="M3 7l9 6l9 -6"/></svg>
                        <span>{{ __('app.admin.menu.contact') }}</span>
                        <span class="px-2 py-0.5 rounded-full text-[11px] font-bold bg-[#206bc4] text-white leading-none">{{ $contactCount }}</span>
                    </span>
                    <svg class="w-3.5 h-3.5 opacity-60 transition-transform" :class="open.contact ? 'rotate-180' : ''" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 9l6 6l6 -6"/></svg>
                </button>
                <div x-show="open.contact" x-cloak>
                    <a href="{{ route('admin.rfqs.index') }}" class="nav-sub {{ request()->routeIs('admin.rfqs.index') && !request('status') ? 'active' : '' }}">All Contacts / RFQs</a>
                    <a href="{{ route('admin.rfqs.index', ['status' => 'pending']) }}" class="nav-sub {{ request('status') === 'pending' ? 'active' : '' }}">Pending Leads</a>
                </div>
            </div>

            <!-- 12. FAQs -->
            <div>
                <button type="button" @click="open.faqs = !open.faqs" class="nav-item {{ request()->is('admin/cms/faqs*') ? 'active' : '' }}">
                    <span class="flex items-center gap-3">
                        <svg class="w-[17px] h-[17px] opacity-85" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M12 3l8 4.5v9l-8 4.5l-8 -4.5v-9l8 -4.5"/><path d="M12 16v.01"/><path d="M12 13a2 2 0 0 0 .914 -3.782a1.98 1.98 0 0 0 -2.414 .483"/></svg>
                        <span>{{ __('app.admin.menu.faqs') }}</span>
                    </span>
                    <svg class="w-3.5 h-3.5 opacity-60 transition-transform" :class="open.faqs ? 'rotate-180' : ''" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 9l6 6l6 -6"/></svg>
                </button>
                <div x-show="open.faqs" x-cloak>
                    <a href="{{ route('admin.cms.index', 'faqs') }}" class="nav-sub">All FAQs</a>
                    <a href="{{ route('admin.cms.create', 'faqs') }}" class="nav-sub">Add FAQ</a>
                </div>
            </div>

            <!-- 13. Newsletters -->
            <a href="{{ route('admin.cms.index', 'newsletters') }}" class="nav-item {{ request()->is('admin/cms/newsletters*') ? 'active' : '' }}">
                <span class="flex items-center gap-3">
                    <svg class="w-[17px] h-[17px] opacity-85" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M3 7a2 2 0 0 1 2 -2h14a2 2 0 0 1 2 2v10a2 2 0 0 1 -2 2h-14a2 2 0 0 1 -2 -2v-10z"/><path d="M3 7l9 6l9 -6"/></svg>
                    <span>{{ __('app.admin.menu.newsletters') }}</span>
                </span>
            </a>

            <!-- 14. Locations -->
            <div>
                <button type="button" @click="open.locations = !open.locations" class="nav-item {{ request()->is('admin/cms/locations*') ? 'active' : '' }}">
                    <span class="flex items-center gap-3">
                        <svg class="w-[17px] h-[17px] opacity-85" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M12 12m-9 0a9 9 0 1 0 18 0a9 9 0 1 0 -18 0"/><path d="M3.6 9h16.8"/><path d="M3.6 15h16.8"/><path d="M11.5 3a17 17 0 0 0 0 18"/><path d="M12.5 3a17 17 0 0 1 0 18"/></svg>
                        <span>{{ __('app.admin.menu.locations') }}</span>
                    </span>
                    <svg class="w-3.5 h-3.5 opacity-60 transition-transform" :class="open.locations ? 'rotate-180' : ''" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 9l6 6l6 -6"/></svg>
                </button>
                <div x-show="open.locations" x-cloak>
                    <a href="{{ route('admin.cms.index', 'locations') }}" class="nav-sub">Countries &amp; Cities</a>
                    <a href="{{ route('admin.cms.create', 'locations') }}" class="nav-sub">Add Location</a>
                </div>
            </div>

            <!-- 15. Media -->
            <a href="{{ route('admin.media.index') }}" class="nav-item {{ request()->routeIs('admin.media.*') ? 'active' : '' }}">
                <span class="flex items-center gap-3">
                    <svg class="w-[17px] h-[17px] opacity-85" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M5 4h4l3 3h7a2 2 0 0 1 2 2v8a2 2 0 0 1 -2 2h-14a2 2 0 0 1 -2 -2v-11a2 2 0 0 1 2 -2"/></svg>
                    <span>{{ __('app.admin.menu.media') }}</span>
                </span>
            </a>

            @if(auth()->user()?->hasRole('super_admin'))
                <!-- 16. Appearance (Exact 8 Submenus with ○ bullets) -->
                <div>
                    <button type="button" @click="open.appearance = !open.appearance" class="nav-item {{ request()->routeIs('admin.appearance.*') ? 'active' : '' }}">
                        <span class="flex items-center gap-3">
                            <svg class="w-[17px] h-[17px] opacity-85" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M3 21v-4a4 4 0 1 1 4 4h-4"/><path d="M21 3a16 16 0 0 0 -12.8 10.2"/><path d="M21 3a16 16 0 0 1 -10.2 12.8"/></svg>
                            <span>{{ __('app.admin.menu.appearance') }}</span>
                        </span>
                        <svg class="w-3.5 h-3.5 opacity-60 transition-transform" :class="open.appearance ? 'rotate-180' : ''" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 9l6 6l6 -6"/></svg>
                    </button>
                    <div x-show="open.appearance" x-cloak class="bg-[#0e1622] py-1">
                        @foreach(\App\Http\Controllers\Admin\AppearanceController::SECTIONS as $secKey => $secLabel)
                            @php
                                $secUrl = $secKey === 'menus' ? route('admin.menus.index') : route('admin.appearance.show', $secKey);
                                $isSecActive = $secKey === 'menus' ? request()->routeIs('admin.menus.*') : request()->route('section') === $secKey;
                            @endphp
                            <a href="{{ $secUrl }}"
                               class="flex items-center gap-3 pl-9 pr-4 py-2 text-[0.8rem] transition {{ $isSecActive ? 'text-cyan-400 font-semibold bg-[#162233]' : 'text-[#9cb0c9] hover:text-white hover:bg-[#162233]' }}">
                                <span class="w-2 h-2 rounded-full border {{ $isSecActive ? 'border-cyan-400 bg-cyan-400/30' : 'border-slate-500' }} shrink-0"></span>
                                <span>{{ $secLabel }}</span>
                            </a>
                        @endforeach
                    </div>
                </div>

                <!-- 17. Plugins -->
                <div>
                    <button type="button" @click="open.plugins = !open.plugins" class="nav-item {{ request()->routeIs('admin.plugins.*') ? 'active' : '' }}">
                        <span class="flex items-center gap-3">
                            <svg class="w-[17px] h-[17px] opacity-85" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M9.785 6l8.215 8.215l-2.054 2.054a5.81 5.81 0 1 1 -8.215 -8.215l2.054 -2.054z"/><path d="M4 20l3.5 -3.5"/><path d="M15 4l-3.5 3.5"/><path d="M20 9l-3.5 3.5"/></svg>
                            <span>{{ __('app.admin.menu.plugins') }}</span>
                        </span>
                        <svg class="w-3.5 h-3.5 opacity-60 transition-transform" :class="open.plugins ? 'rotate-180' : ''" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 9l6 6l6 -6"/></svg>
                    </button>
                    <div x-show="open.plugins" x-cloak>
                        <a href="{{ route('admin.plugins.index') }}" class="nav-sub">Installed Plugins</a>
                    </div>
                </div>

                <!-- 18. Tools -->
                <div>
                    <button type="button" @click="open.tools = !open.tools" class="nav-item {{ request()->routeIs('admin.tools.*') ? 'active' : '' }}">
                        <span class="flex items-center gap-3">
                            <svg class="w-[17px] h-[17px] opacity-85" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M7 10h3v-3l-3.5 -3.5a6 6 0 0 1 8 8l6 6a2 2 0 0 1 -3 3l-6 -6a6 6 0 0 1 -8 -8l3.5 3.5"/></svg>
                            <span>{{ __('app.admin.menu.tools') }}</span>
                        </span>
                        <svg class="w-3.5 h-3.5 opacity-60 transition-transform" :class="open.tools ? 'rotate-180' : ''" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 9l6 6l6 -6"/></svg>
                    </button>
                    <div x-show="open.tools" x-cloak>
                        <a href="{{ route('admin.tools.index') }}" class="nav-sub">Import / Export &amp; Cache</a>
                    </div>
                </div>

                <!-- 19. Settings -->
                <a href="{{ route('admin.settings.edit') }}" class="nav-item {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">
                    <span class="flex items-center gap-3">
                        <svg class="w-[17px] h-[17px] opacity-85" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M10.325 4.317c.426 -1.756 2.924 -1.756 3.35 0a1.724 1.724 0 0 0 2.573 1.066c1.543 -.94 3.31 .826 2.37 2.37a1.724 1.724 0 0 0 1.065 2.572c1.756 .426 1.756 2.924 0 3.35a1.724 1.724 0 0 0 -1.066 2.573c.94 1.543 -.826 3.31 -2.37 2.37a1.724 1.724 0 0 0 -2.572 1.065c-.426 1.756 -2.924 1.756 -3.35 0a1.724 1.724 0 0 0 -2.573 -1.066c-1.543 .94 -3.31 -.826 -2.37 -2.37a1.724 1.724 0 0 0 -1.065 -2.572c-1.756 -.426 -1.756 -2.924 0 -3.35a1.724 1.724 0 0 0 1.066 -2.573c-.94 -1.543 .826 -3.31 2.37 -2.37c1 .608 2.296 .07 2.572 -1.065z"/><path d="M9 12a3 3 0 1 0 6 0a3 3 0 0 0 -6 0"/></svg>
                        <span>{{ __('app.admin.menu.settings') }}</span>
                    </span>
                </a>

                <!-- 20. Platform Administration -->
                <a href="{{ route('admin.administration.index') }}" class="nav-item {{ request()->routeIs('admin.administration.*') ? 'active' : '' }}">
                    <span class="flex items-center gap-3">
                        <svg class="w-[17px] h-[17px] opacity-85" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M8 7a4 4 0 1 0 8 0a4 4 0 0 0 -8 0"/><path d="M6 21v-2a4 4 0 0 1 4 -4h2"/><path d="M22 16c0 4 -2.5 6 -3.5 6s-3.5 -2 -3.5 -6c1 0 2.5 -.5 3.5 -1.5c1 1 2.5 1.5 3.5 1.5z"/></svg>
                        <span>{{ __('app.admin.menu.platform_admin') }}</span>
                    </span>
                </a>
            @endif
        </nav>
    </aside>

    <!-- Main Area -->
    <div class="flex-1 flex flex-col min-w-0">
        <!-- Top Header Bar (Exact Botble / Tabler Dark Design + Brand Accent) -->
        <div class="h-0.5 w-full bg-gradient-to-r from-[#2563eb] via-[#06b6d4] to-[#f97316]"></div>
        <header class="h-14 bg-[#0f1724]/95 backdrop-blur border-b border-[#1f3047] px-4 lg:px-6 flex items-center justify-between gap-4 sticky top-0 z-30">
            <!-- Left: Mobile Toggle & Breadcrumb -->
            <div class="flex items-center gap-3 min-w-0">
                <button @click="sidebarOpen = !sidebarOpen" class="lg:hidden p-1.5 rounded bg-[#101824] border border-[#263547] text-slate-300">☰</button>
                <div class="hidden xl:flex items-center gap-2 text-xs text-slate-400 truncate">
                    <a href="{{ route('admin.dashboard') }}" class="hover:text-white">Dashboard</a>
                    @hasSection('breadcrumb')
                        <span>/</span>
                        <span class="text-slate-200 font-medium truncate">@yield('breadcrumb')</span>
                    @endif
                </div>
            </div>

            <!-- Right: Search (ctrl/cmd + k), View website, Moon, Bell(blue), Mail(red), Green Square User Profile -->
            <div class="flex items-center gap-3.5 ml-auto">
                <!-- Search Trigger Box -->
                <button type="button" @click="cmdOpen = true"
                        class="hidden md:flex items-center justify-between w-56 lg:w-64 h-9 px-3 rounded-[4px] bg-[#111923] border border-[#263547] hover:border-[#374b63] text-xs transition">
                    <span class="text-[#708094]">{{ __('app.admin.search') }}</span>
                    <kbd class="px-2 py-0.5 rounded-[3px] bg-[#1d2939] border border-[#2e3e52] text-[11px] font-mono text-slate-300">ctrl/cmd + k</kbd>
                </button>

                <!-- 4-Language Flag Dropdown (EN default, TET, PT, ID) -->
                <x-lang-switcher />

                <!-- View website Button -->
                <a href="{{ route('front.home') }}" target="_blank"
                   class="hidden sm:inline-flex items-center gap-2 h-9 px-3.5 rounded-[4px] bg-[#151f2c] hover:bg-[#1c293a] border border-[#2c3d52] text-[13px] font-medium text-slate-100 transition">
                    <svg class="w-4 h-4 text-slate-300" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path d="M12 12m-9 0a9 9 0 1 0 18 0a9 9 0 1 0 -18 0"/>
                        <path d="M3.6 9h16.8"/><path d="M3.6 15h16.8"/>
                        <path d="M11.5 3a17 17 0 0 0 0 18"/><path d="M12.5 3a17 17 0 0 1 0 18"/>
                    </svg>
                    <span>{{ __('app.admin.view_website') }}</span>
                </a>

                <!-- Action Icons: Moon, Bell (Blue Badge), Mail (Red Badge) -->
                <div class="flex items-center gap-3.5 px-1">
                    <!-- Moon (Dark Mode Indicator) -->
                    <button type="button" title="Dark Mode Active" class="text-slate-300 hover:text-white transition">
                        <svg class="w-[18px] h-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <path d="M12 3c.132 0 .263 0 .393 0a7.5 7.5 0 0 0 7.92 12.446a9 9 0 1 1 -8.313 -12.454z"/>
                        </svg>
                    </button>

                    <!-- Bell Notification with Blue Badge -->
                    <a href="{{ route('admin.rfqs.index', ['status' => 'pending']) }}" title="Notifications" class="relative text-slate-300 hover:text-white transition">
                        <svg class="w-[18px] h-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <path d="M10 5a2 2 0 1 1 4 0a7 7 0 0 1 4 6v3a4 4 0 0 0 2 3h-16a4 4 0 0 0 2 -3v-3a7 7 0 0 1 4 -6"/>
                            <path d="M9 17v1a3 3 0 0 0 6 0v-1"/>
                        </svg>
                        <span class="absolute -top-2 -right-2 min-w-[18px] h-[18px] px-1 rounded-full bg-[#206bc4] text-white text-[10px] font-bold flex items-center justify-center leading-none">
                            {{ $pendingNotifCount }}
                        </span>
                    </a>

                    <!-- Mail / Contact with Red Badge -->
                    <a href="{{ route('admin.rfqs.index') }}" title="Contact / RFQ Messages" class="relative text-slate-300 hover:text-white transition">
                        <svg class="w-[18px] h-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <path d="M3 7a2 2 0 0 1 2 -2h14a2 2 0 0 1 2 2v10a2 2 0 0 1 -2 2h-14a2 2 0 0 1 -2 -2v-10z"/>
                            <path d="M3 7l9 6l9 -6"/>
                        </svg>
                        <span class="absolute -top-2 -right-2.5 min-w-[18px] h-[18px] px-1 rounded-full bg-[#d63939] text-white text-[10px] font-bold flex items-center justify-center leading-none">
                            {{ $contactCount }}
                        </span>
                    </a>
                </div>

                <!-- User Profile (Green Rounded Square + Name & Email) -->
                <div class="relative">
                    <button @click="userMenu = !userMenu" class="flex items-center gap-2.5 py-1 pl-1 pr-2 rounded-[4px] hover:bg-[#1d2a3a] transition">
                        <span class="w-8 h-8 rounded-[4px] bg-[#74b816] text-white text-xs font-bold flex items-center justify-center shrink-0 shadow-sm">
                            {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
                        </span>
                        <div class="text-left hidden sm:block leading-tight">
                            <p class="text-[13px] font-medium text-slate-100">{{ auth()->user()->name ?? 'Admin' }}</p>
                            <p class="text-[11px] text-slate-400">{{ auth()->user()->email ?? 'admin@company-it.test' }}</p>
                        </div>
                    </button>

                    <div x-show="userMenu" x-cloak @click.away="userMenu = false"
                         class="absolute right-0 mt-2 w-52 rounded-md bg-[#182433] border border-[#263547] shadow-xl py-1 text-xs z-50">
                        <div class="px-3 py-2 border-b border-[#263547]">
                            <p class="font-semibold text-white">{{ auth()->user()->name ?? 'Admin' }}</p>
                            <p class="text-[10px] uppercase text-[#4299e1] mt-0.5">{{ auth()->user()->role ?? 'super_admin' }}</p>
                        </div>
                        @if(auth()->user()?->hasRole('super_admin'))
                            <a href="{{ route('admin.settings.edit') }}" class="block px-3 py-2 text-slate-300 hover:bg-[#1e2c3d] hover:text-white">Settings</a>
                        @endif
                        <form method="POST" action="{{ route('admin.logout') }}">
                            @csrf
                            <button type="submit" class="w-full text-left px-3 py-2 text-rose-400 hover:bg-[#1e2c3d] font-medium">Logout</button>
                        </form>
                    </div>
                </div>
            </div>
        </header>

        <!-- Quick Search Command Modal (ctrl/cmd + k) -->
        <div x-show="cmdOpen" x-cloak class="fixed inset-0 z-50 bg-black/70 flex items-start justify-center pt-20 p-4">
            <div @click.away="cmdOpen = false" class="w-full max-w-lg rounded-lg bg-[#182433] border border-[#2c3d52] shadow-2xl overflow-hidden">
                <div class="p-3 border-b border-[#263547] flex items-center gap-2">
                    <input type="text" x-model="cmdQuery" x-init="$watch('cmdOpen', v => v && $nextTick(() => $el.focus()))"
                           placeholder="Type menu name (Products, Services, Contact, Settings...)"
                           class="w-full bg-transparent text-sm text-white placeholder-slate-500 focus:outline-none">
                    <button @click="cmdOpen = false" class="text-xs text-slate-400 hover:text-white px-2 py-1 rounded bg-[#101824]">ESC</button>
                </div>
                <div class="max-h-72 overflow-y-auto divide-y divide-[#243244] text-xs">
                    @foreach([
                        ['label' => 'Dashboard Overview', 'url' => route('admin.dashboard')],
                        ['label' => 'Ecommerce — Products (IT Supplies & Software)', 'url' => route('admin.products.index')],
                        ['label' => 'Pages', 'url' => route('admin.cms.index', 'pages')],
                        ['label' => 'Blog Posts', 'url' => route('admin.cms.index', 'blog')],
                        ['label' => 'Payments', 'url' => route('admin.cms.index', 'payments')],
                        ['label' => 'Careers', 'url' => route('admin.cms.index', 'careers')],
                        ['label' => 'Teams', 'url' => route('admin.cms.index', 'teams')],
                        ['label' => 'Testimonials', 'url' => route('admin.testimonials.index')],
                        ['label' => 'Announcements', 'url' => route('admin.cms.index', 'announcements')],
                        ['label' => 'Business Services (5 Pilar Layanan)', 'url' => route('admin.services.index')],
                        ['label' => 'Portfolios & Case Studies', 'url' => route('admin.portfolios.index')],
                        ['label' => 'Contact / RFQ Leads', 'url' => route('admin.rfqs.index')],
                        ['label' => 'FAQs', 'url' => route('admin.cms.index', 'faqs')],
                        ['label' => 'Newsletters', 'url' => route('admin.cms.index', 'newsletters')],
                        ['label' => 'Locations', 'url' => route('admin.cms.index', 'locations')],
                        ['label' => 'Media Library', 'url' => route('admin.media.index')],
                        ['label' => 'Tools (Import / Export JSON & Cache)', 'url' => route('admin.tools.index')],
                        ['label' => 'Settings', 'url' => route('admin.settings.edit')],
                    ] as $shortcut)
                        <a href="{{ $shortcut['url'] }}"
                           x-show="!cmdQuery || '{{ strtolower($shortcut['label']) }}'.includes(cmdQuery.toLowerCase())"
                           class="block px-4 py-2.5 text-slate-200 hover:bg-[#206bc4] hover:text-white transition">
                            {{ $shortcut['label'] }}
                        </a>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Page Body -->
        <main class="flex-1 p-5 lg:p-7">
            @if(session('success'))
                <div class="mb-5 rounded-[4px] border border-emerald-500/40 bg-emerald-500/10 px-4 py-3 text-xs text-emerald-300">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="mb-5 rounded-[4px] border border-rose-500/40 bg-rose-500/10 px-4 py-3 text-xs text-rose-300">
                    <ul class="list-disc pl-4 space-y-1">
                        @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</div>
</body>
</html>
