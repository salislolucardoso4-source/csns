@extends('layouts.public')

@section('content')
@php
    $logo = \Illuminate\Support\Facades\Schema::hasTable('settings') ? \App\Models\Setting::getValue('company_logo') : null;
    $companyName = \Illuminate\Support\Facades\Schema::hasTable('settings') ? (\App\Models\Setting::getValue('company_name') ?: config('app.name', 'CSNS')) : config('app.name', 'CSNS');
@endphp

<!-- 1. HERO BANNER (csns.tl Pale-Blue + Orange Headline Style) -->
<section class="relative bg-gradient-to-br from-[#eff6ff] via-[#f0f9ff] to-[#fff7ed] border-b border-slate-200/70 overflow-hidden">
    <div class="pointer-events-none absolute -top-24 -right-24 w-96 h-96 rounded-full bg-orange-400/15 blur-3xl"></div>
    <div class="pointer-events-none absolute -bottom-24 -left-24 w-96 h-96 rounded-full bg-cyan-400/15 blur-3xl"></div>

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 lg:py-24 grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
        <div class="lg:col-span-7">
            <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white border border-cyan-200 text-cyan-700 text-xs font-semibold shadow-sm">
                <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                Software, Web &amp; Mobile Development | Cybersecurity | Advanced Networking
            </span>
            <h1 class="mt-5 text-4xl sm:text-5xl font-extrabold text-[#f97316] tracking-tight leading-tight">
                Transforming Visions into <span class="text-slate-900">Secure Digital Reality.</span>
            </h1>
            <p class="mt-5 text-base sm:text-lg text-slate-600 leading-relaxed max-w-2xl">
                {{ __('app.home.hero_desc') }}
            </p>
            <div class="mt-8 flex flex-wrap gap-3.5">
                <a href="{{ route('front.consultation') }}" class="px-6 py-3.5 rounded-xl bg-[#f97316] hover:bg-[#ea580c] text-white font-bold text-sm shadow-lg shadow-orange-500/25 transition">
                    {{ __('app.home.cta_consult') }}
                </a>
                <a href="{{ route('front.catalog') }}" class="px-6 py-3.5 rounded-xl bg-white hover:bg-slate-50 border border-slate-300 text-slate-800 font-semibold text-sm shadow-sm transition">
                    {{ __('app.home.cta_products') }}
                </a>
            </div>
        </div>

        <!-- Right Hero Visual Card -->
        <div class="lg:col-span-5">
            <div class="rounded-3xl bg-[#0b1320] p-8 text-white shadow-2xl border border-cyan-500/20 relative overflow-hidden">
                <div class="absolute -top-10 -right-10 w-40 h-40 rounded-full bg-cyan-500/20 blur-2xl"></div>
                <div class="flex items-center gap-4 mb-6">
                    @if($logo)
                        <img src="{{ asset('storage/' . $logo) }}" alt="{{ $companyName }}" class="h-16 w-16 object-contain">
                    @endif
                    <div>
                        <p class="text-xs uppercase tracking-wider text-cyan-400 font-semibold">{{ __('app.home.badge') }}</p>
                        <p class="text-xl font-extrabold">{{ $companyName }}</p>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-3 text-xs">
                    <div class="p-3.5 rounded-xl bg-white/5 border border-white/10"><p class="text-xl font-extrabold text-cyan-400">{{ __('app.home.metric_1_val') }}</p><p class="text-slate-300 mt-0.5">{{ __('app.home.metric_1_lbl') }}</p></div>
                    <div class="p-3.5 rounded-xl bg-white/5 border border-white/10"><p class="text-xl font-extrabold text-orange-400">{{ __('app.home.metric_2_val') }}</p><p class="text-slate-300 mt-0.5">{{ __('app.home.metric_2_lbl') }}</p></div>
                    <div class="p-3.5 rounded-xl bg-white/5 border border-white/10"><p class="text-xl font-extrabold text-emerald-400">{{ __('app.home.metric_3_val') }}</p><p class="text-slate-300 mt-0.5">{{ __('app.home.metric_3_lbl') }}</p></div>
                    <div class="p-3.5 rounded-xl bg-white/5 border border-white/10"><p class="text-xl font-extrabold text-sky-400">{{ __('app.home.metric_4_val') }}</p><p class="text-slate-300 mt-0.5">{{ __('app.home.metric_4_lbl') }}</p></div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 2. CORE SERVICES (We Provide Services — 5 Pillars) -->
<section id="layanan" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
    <div class="text-center max-w-2xl mx-auto mb-12">
        <p class="text-[#f97316] font-bold text-xs uppercase tracking-widest">Core Services</p>
        <h2 class="mt-2 text-3xl sm:text-4xl font-extrabold text-slate-900">We Provide Services</h2>
        <p class="mt-2 text-sm text-slate-500">{{ __('app.home.pillars_title') }}</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($services as $service)
            <div class="group rounded-2xl border border-slate-200 bg-white p-7 hover:border-[#f97316] hover:shadow-xl transition flex flex-col">
                <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center font-extrabold text-lg mb-5 group-hover:bg-[#f97316] group-hover:text-white transition">
                    0{{ $loop->iteration }}
                </div>
                <h3 class="text-xl font-bold text-slate-900 group-hover:text-[#f97316] transition">{{ $service->name }}</h3>
                <p class="mt-2.5 text-sm text-slate-600 leading-relaxed flex-1">{{ $service->short_description }}</p>
                <a href="{{ route('front.service.show', $service->slug) }}" class="mt-5 inline-flex items-center text-sm font-bold text-emerald-600 group-hover:text-[#f97316] transition">
                    View Details →
                </a>
            </div>
        @endforeach
    </div>
</section>

<!-- 3. FEATURED PRODUCTS (Real-time from Go Fiber API) -->
<section class="bg-slate-50 border-y border-slate-200 py-20"
         x-data="{
            products: [],
            loading: true,
            async init() {
                try {
                    const res = await fetch(`${window.APP_CONFIG.goApiUrl}/products?featured=true&per_page=6`);
                    const json = await res.json();
                    this.products = json.data || [];
                } finally {
                    this.loading = false;
                }
            },
            formatRp(n) {
                return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 }).format(n);
            }
         }">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between mb-10 gap-4">
            <div>
                <p class="text-[#f97316] font-bold text-xs uppercase tracking-widest">{{ __('app.home.featured_eyebrow') }}</p>
                <h2 class="mt-1 text-3xl font-extrabold text-slate-900">{{ __('app.home.featured_title') }}</h2>
            </div>
            <a href="{{ route('front.catalog') }}" class="text-sm font-bold text-[#f97316] hover:underline">{{ __('app.home.explore_all') }}</a>
        </div>

        <div x-show="loading" class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="h-72 rounded-2xl bg-slate-200 animate-pulse"></div>
            <div class="h-72 rounded-2xl bg-slate-200 animate-pulse"></div>
            <div class="h-72 rounded-2xl bg-slate-200 animate-pulse"></div>
        </div>

        <div x-show="!loading" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <template x-for="item in products" :key="item.id">
                <a :href="`/products/${item.slug}`" class="group bg-white rounded-2xl border border-slate-200 overflow-hidden hover:shadow-xl hover:border-[#f97316] transition flex flex-col">
                    <div class="h-44 bg-[#0b1320] flex items-center justify-center overflow-hidden relative">
                        <img x-show="item.thumbnail_url" :src="item.thumbnail_url" :alt="item.name" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                        <span class="absolute top-3 left-3 px-2.5 py-1 rounded-full text-xs font-bold"
                              :class="item.product_type === 'software' ? 'bg-cyan-500 text-slate-950' : 'bg-[#f97316] text-white'"
                              x-text="item.product_type === 'software' ? 'Software' : 'IT Supplies'"></span>
                    </div>
                    <div class="p-5 flex-1 flex flex-col">
                        <h3 class="font-bold text-slate-900 group-hover:text-[#f97316] line-clamp-2" x-text="item.name"></h3>
                        <p class="mt-2 text-xs text-slate-600 line-clamp-2 flex-1" x-text="item.short_description"></p>
                        <div class="mt-4 pt-3 border-t border-slate-100 flex items-baseline justify-between">
                            <div>
                                <span class="text-lg font-extrabold text-slate-900" x-text="item.show_price ? formatRp(item.discount_price || item.price) : 'Custom Quote'"></span>
                                <span class="text-xs text-slate-500" x-text="item.billing_cycle || ''"></span>
                            </div>
                            <span class="text-xs font-bold text-[#f97316]">{{ __('app.home.details') }}</span>
                        </div>
                    </div>
                </a>
            </template>
        </div>
    </div>
</section>

<!-- 4. OUR VISION AND MISSION (csns.tl Pale-Blue Rounded Card) -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <div class="rounded-3xl bg-[#eef6ff] border border-blue-100 p-8 lg:p-12 grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
        <div class="lg:col-span-4 text-center">
            @if($logo)
                <img src="{{ asset('storage/' . $logo) }}" alt="{{ $companyName }}" class="h-44 w-44 object-contain mx-auto drop-shadow-md">
            @endif
            <h3 class="mt-4 text-xl font-extrabold text-slate-900">{{ $companyName }}</h3>
            <p class="text-xs text-slate-500 mt-1">Our Vision &amp; Mission</p>
        </div>
        <div class="lg:col-span-8 space-y-5">
            <h2 class="text-3xl font-extrabold text-[#f97316]">Our Vision and Mission</h2>
            <div class="flex gap-4 items-start bg-white rounded-2xl p-5 border border-blue-100">
                <span class="w-8 h-8 rounded-full bg-[#f97316] text-white font-bold text-sm flex items-center justify-center shrink-0">1</span>
                <div><h4 class="font-bold text-slate-900">Vision</h4><p class="text-sm text-slate-600 mt-1">To be the most trusted regional partner in information technology, enterprise networking, and software engineering for sustainable digital transformation.</p></div>
            </div>
            <div class="flex gap-4 items-start bg-white rounded-2xl p-5 border border-blue-100">
                <span class="w-8 h-8 rounded-full bg-[#f97316] text-white font-bold text-sm flex items-center justify-center shrink-0">2</span>
                <div><h4 class="font-bold text-slate-900">Mission</h4><p class="text-sm text-slate-600 mt-1">To deliver custom software solutions, enterprise-grade network infrastructure, official IT hardware procurement, and strategic IT consulting with measurable results.</p></div>
            </div>
            <div class="flex gap-4 items-start bg-white rounded-2xl p-5 border border-blue-100">
                <span class="w-8 h-8 rounded-full bg-[#f97316] text-white font-bold text-sm flex items-center justify-center shrink-0">3</span>
                <div><h4 class="font-bold text-slate-900">Goals</h4><p class="text-sm text-slate-600 mt-1">Achieve 99.98% infrastructure uptime, responsive 24/7 SLA support, and tangible operational efficiency for every corporate and government client.</p></div>
            </div>
        </div>
    </div>
</section>

<!-- 5. OUR TEAM (Live from Admin -> Teams) -->
@if($teams->isNotEmpty())
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
    <div class="flex items-end justify-between mb-10">
        <div>
            <p class="text-[#f97316] font-bold text-xs uppercase tracking-widest">Our Expertise Team</p>
            <h2 class="mt-1 text-3xl font-extrabold text-slate-900">Our Team</h2>
        </div>
        <a href="{{ route('front.teams') }}" class="text-sm font-bold text-[#f97316] hover:underline">Meet All Team →</a>
    </div>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        @foreach($teams as $member)
            <div class="rounded-2xl border border-slate-200 bg-white p-6 text-center hover:shadow-lg hover:border-cyan-400 transition">
                <div class="w-20 h-20 rounded-2xl bg-gradient-to-br from-[#0b1320] to-[#1d68c4] text-cyan-300 font-extrabold text-2xl flex items-center justify-center mx-auto mb-4 shadow">
                    {{ strtoupper(substr($member->title, 0, 2)) }}
                </div>
                <h3 class="font-bold text-slate-900">{{ $member->title }}</h3>
                <p class="text-xs font-semibold text-[#f97316] mt-1">{{ $member->subtitle }}</p>
                <p class="text-xs text-slate-500 mt-2 line-clamp-2">{{ $member->content }}</p>
            </div>
        @endforeach
    </div>
</section>
@endif

<!-- 6. CORE VALUES (csns.tl Warm Peach Band) -->
<section class="bg-[#fff7ed] border-y border-orange-100 py-16 my-10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
        <div class="lg:col-span-4">
            <h2 class="text-3xl sm:text-4xl font-extrabold text-[#f97316]">Core Values</h2>
            <p class="mt-3 text-sm text-slate-600 leading-relaxed">The core principles guiding {{ $companyName }} across every software engineering, networking, and IT consulting engagement.</p>
            <a href="{{ route('front.consultation') }}" class="mt-6 inline-flex px-5 py-3 rounded-xl bg-[#f97316] hover:bg-[#ea580c] text-white text-xs font-bold shadow transition">
                Get Started Now
            </a>
        </div>
        <div class="lg:col-span-8 grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
            @foreach([
                ['Security First', 'Every system and network architecture is engineered with enterprise-grade security standards.'],
                ['Reliability & SLA', 'Committed to 99.98% uptime and rapid technical support response times.'],
                ['Innovation', 'Adopting modern, high-performance stacks (Laravel 12 + Go Fiber, MikroTik/Cisco).'],
                ['Transparency', 'Clear B2B quotations, official distributor warranties, and zero hidden fees.'],
                ['Client-Centric', 'Tailored solutions aligned with your real operational workflows and business goals.'],
                ['Continuous Excellence', 'Complete documentation, team knowledge transfer, and ongoing maintenance.'],
            ] as [$vTitle, $vDesc])
                <div class="flex gap-3 items-start bg-white rounded-xl p-4 border border-orange-100">
                    <span class="w-6 h-6 rounded-full bg-emerald-100 text-emerald-600 font-bold text-xs flex items-center justify-center shrink-0 mt-0.5">✓</span>
                    <div><h4 class="font-bold text-slate-900">{{ $vTitle }}</h4><p class="text-xs text-slate-600 mt-0.5">{{ $vDesc }}</p></div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- 7. PORTFOLIO & TESTIMONIALS -->
<section id="portfolio" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
    <div class="flex items-end justify-between mb-8">
        <div>
            <p class="text-[#f97316] font-bold text-xs uppercase tracking-widest">Proven Track Record</p>
            <h2 class="mt-1 text-3xl font-extrabold text-slate-900">{{ __('app.home.portfolio_title') }}</h2>
        </div>
        <a href="{{ route('front.testimonials') }}" class="text-sm font-bold text-[#f97316] hover:underline">All Testimonials →</a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-10">
        @foreach($portfolios as $p)
            <div class="rounded-2xl border border-slate-200 p-6 bg-white hover:shadow-md transition">
                <span class="text-xs font-bold text-cyan-700 uppercase">{{ $p->industry }} • {{ $p->client_name }}</span>
                <h3 class="mt-2 text-lg font-bold text-slate-900">{{ $p->title }}</h3>
                <p class="mt-2 text-sm text-slate-600">{{ $p->summary }}</p>
            </div>
        @endforeach
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        @foreach($testimonials->take(2) as $t)
            <blockquote class="rounded-2xl bg-[#0b1320] text-slate-200 p-6 border border-cyan-500/20">
                <p class="text-amber-400 text-xs mb-2">{{ str_repeat('★', $t->rating) }}</p>
                <p class="text-sm italic leading-relaxed">"{{ $t->quote }}"</p>
                <footer class="mt-4 text-xs">
                    <strong class="text-white">{{ $t->client_name }}</strong> — {{ $t->client_position }}, {{ $t->company_name }}
                </footer>
            </blockquote>
        @endforeach
    </div>
</section>

<!-- 8. CONTACT CTA ("Want to talk to an expert?") -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="rounded-3xl bg-gradient-to-r from-[#0b1320] to-[#17253a] text-white p-8 lg:p-12 flex flex-col lg:flex-row items-center justify-between gap-8 shadow-xl">
        <div class="max-w-xl">
            <span class="px-3 py-1 rounded-full bg-orange-500/20 text-orange-300 text-xs font-bold uppercase">Get In Touch</span>
            <h2 class="mt-3 text-3xl font-extrabold">Want to talk to an expert?</h2>
            <p class="mt-2 text-sm text-slate-300">Consult with our specialists on network architecture, custom software development, or enterprise IT hardware procurement.</p>
        </div>
        <div class="flex flex-wrap gap-3 shrink-0">
            <a href="{{ route('front.consultation') }}" class="px-6 py-3.5 rounded-xl bg-[#f97316] hover:bg-[#ea580c] text-white font-bold text-sm transition">Contact Us</a>
            <a href="{{ route('front.faqs') }}" class="px-6 py-3.5 rounded-xl bg-white/10 hover:bg-white/20 text-white font-semibold text-sm transition">Support Center →</a>
        </div>
    </div>
</section>

<!-- 9. FROM OUR BLOG ("Our Updated Notice" — Live from Admin -> Blog) -->
@if($blogs->isNotEmpty())
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
    <div class="flex items-end justify-between mb-8">
        <div>
            <p class="text-[#f97316] font-bold text-xs uppercase tracking-widest">From our blog</p>
            <h2 class="mt-1 text-3xl font-extrabold text-slate-900">Our Updated Notice</h2>
        </div>
        <a href="{{ route('front.blog') }}" class="text-sm font-bold text-[#f97316] hover:underline">View all →</a>
    </div>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        @foreach($blogs as $post)
            <a href="{{ route('front.blog.show', $post->slug) }}" class="group rounded-2xl border border-slate-200 bg-white overflow-hidden hover:shadow-lg hover:border-[#f97316] transition flex flex-col">
                <div class="h-36 bg-[#0b1320] overflow-hidden">
                    @if($post->thumbnail)
                        <img src="{{ asset('storage/' . $post->thumbnail) }}" alt="{{ $post->title }}" class="w-full h-full object-cover group-hover:scale-105 transition">
                    @endif
                </div>
                <div class="p-4 flex-1 flex flex-col">
                    <span class="text-[11px] font-semibold text-cyan-700">{{ $post->subtitle ?? 'Article' }}</span>
                    <h3 class="mt-1 font-bold text-sm text-slate-900 group-hover:text-[#f97316] line-clamp-2">{{ $post->title }}</h3>
                    <p class="mt-2 text-xs text-slate-500 line-clamp-2 flex-1">{{ $post->content }}</p>
                </div>
            </a>
        @endforeach
    </div>
</section>
@endif

<!-- 10. NEWSLETTER (Saves directly to Admin -> Newsletters) -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-6 pb-4">
    <div class="rounded-3xl bg-[#eef6ff] border border-blue-100 p-8 lg:p-10 flex flex-col lg:flex-row items-center justify-between gap-6">
        <div>
            <p class="text-[#f97316] font-bold text-xs uppercase tracking-widest">Newsletter</p>
            <h2 class="mt-1 text-2xl font-extrabold text-slate-900">Subscribe to our newsletter</h2>
            <p class="text-xs text-slate-600 mt-1">Receive IT procurement promos, new software releases, and enterprise cybersecurity insights.</p>
        </div>
        <div class="w-full lg:w-auto">
            @if(session('newsletter_success'))
                <div class="px-4 py-3 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-semibold">
                    {{ session('newsletter_success') }}
                </div>
            @else
                <form method="POST" action="{{ route('front.newsletter.subscribe') }}" class="flex flex-col sm:flex-row gap-2">
                    @csrf
                    <input type="email" name="email" required placeholder="Enter Your Email"
                           class="sm:w-72 rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm focus:ring-2 focus:ring-orange-500 focus:outline-none">
                    <button type="submit" class="px-6 py-3 rounded-xl bg-[#f97316] hover:bg-[#ea580c] text-white font-bold text-sm transition shrink-0">
                        Subscribe
                    </button>
                </form>
            @endif
        </div>
    </div>
</section>
@endsection
