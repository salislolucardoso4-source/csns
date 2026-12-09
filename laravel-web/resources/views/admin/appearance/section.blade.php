@extends('layouts.admin')
@section('title', $title)
@section('breadcrumb', 'Appearance / ' . $title)

@section('content')
<div class="mb-5 flex flex-wrap items-center justify-between gap-3">
    <div>
        <h1 class="text-xl font-bold text-white">{{ $title }}</h1>
        <p class="text-xs text-slate-400 mt-0.5">Appearance Management — perubahan langsung diterapkan ke website publik.</p>
    </div>
</div>

<form method="POST" action="{{ route('admin.appearance.update', $section) }}" class="max-w-4xl">
    @csrf @method('PUT')

    <div class="tbl-card p-6 space-y-5 text-sm">
        @switch($section)
            @case('themes')
                @php $activeTheme = $settings['active_theme'] ?? 'cyber-tech'; @endphp
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    @foreach([
                        'cyber-tech' => ['name' => 'Cyber Tech Navy', 'desc' => 'Midnight Navy + Electric Cyan + Orange accent (Logo Matched)', 'colors' => ['#0b1320', '#06b6d4', '#f97316']],
                        'corporate-slate' => ['name' => 'Corporate Slate', 'desc' => 'Clean Enterprise Slate & Royal Blue', 'colors' => ['#0f172a', '#2563eb', '#64748b']],
                        'ocean-blue' => ['name' => 'Ocean Blue Pro', 'desc' => 'Deep Ocean Navy & Emerald Teal', 'colors' => ['#082f49', '#0ea5e9', '#10b981']],
                    ] as $key => $theme)
                        <label class="cursor-pointer rounded-lg border p-4 transition {{ $activeTheme === $key ? 'border-cyan-400 bg-[#172638]' : 'border-[#24354d] bg-[#0e1622] hover:border-slate-500' }}">
                            <div class="flex items-center justify-between mb-3">
                                <input type="radio" name="active_theme" value="{{ $key }}" @checked($activeTheme === $key) class="accent-[#06b6d4]">
                                @if($activeTheme === $key)
                                    <span class="px-2 py-0.5 rounded bg-emerald-500/15 text-emerald-300 text-[10px] font-semibold">Active</span>
                                @endif
                            </div>
                            <div class="flex gap-1.5 mb-3">
                                @foreach($theme['colors'] as $c)
                                    <span class="w-6 h-6 rounded border border-white/10" style="background:{{ $c }}"></span>
                                @endforeach
                            </div>
                            <p class="font-semibold text-white text-sm">{{ $theme['name'] }}</p>
                            <p class="text-xs text-slate-400 mt-1">{{ $theme['desc'] }}</p>
                        </label>
                    @endforeach
                </div>
                @break

            @case('menus')
                <div>
                    <label class="block text-xs font-medium text-slate-300 mb-2">Public Navigation Menu Structure (JSON)</label>
                    <textarea name="public_menu_json" rows="10" class="tbl-input font-mono text-xs">{{ old('public_menu_json', $settings['public_menu_json'] ?? json_encode([
                        ['label' => '5 Service Pillars', 'url' => '/#layanan'],
                        ['label' => 'Product Catalog', 'url' => '/katalog'],
                        ['label' => 'Portfolio', 'url' => '/#portfolio'],
                        ['label' => 'Free Consultation', 'url' => '/konsultasi'],
                    ], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES)) }}</textarea>
                </div>
                @break

            @case('widgets')
                <div class="space-y-3 text-xs text-slate-200">
                    <label class="flex items-center justify-between p-3.5 rounded-lg bg-[#0e1622] border border-[#24354d]">
                        <span><strong class="block text-white">Hero Trust Metrics Strip</strong><span class="text-slate-400">Menampilkan metrik 5 Pilar, 99.98% Uptime, Garansi Resmi, 24/7 SLA.</span></span>
                        <input type="checkbox" name="widget_hero_metrics" value="1" @checked(($settings['widget_hero_metrics'] ?? '1') === '1') class="w-4 h-4 accent-[#06b6d4]">
                    </label>
                    <label class="flex items-center justify-between p-3.5 rounded-lg bg-[#0e1622] border border-[#24354d]">
                        <span><strong class="block text-white">Featured Products (Go Fiber API)</strong><span class="text-slate-400">Menampilkan 6 produk unggulan secara real-time di Homepage.</span></span>
                        <input type="checkbox" name="widget_featured_products" value="1" @checked(($settings['widget_featured_products'] ?? '1') === '1') class="w-4 h-4 accent-[#06b6d4]">
                    </label>
                    <label class="flex items-center justify-between p-3.5 rounded-lg bg-[#0e1622] border border-[#24354d]">
                        <span><strong class="block text-white">Portfolio &amp; Client Testimonials</strong><span class="text-slate-400">Menampilkan studi kasus proyek &amp; kutipan klien di Homepage.</span></span>
                        <input type="checkbox" name="widget_portfolio_testimonials" value="1" @checked(($settings['widget_portfolio_testimonials'] ?? '1') === '1') class="w-4 h-4 accent-[#06b6d4]">
                    </label>
                    <label class="flex items-center justify-between p-3.5 rounded-lg bg-[#0e1622] border border-[#24354d]">
                        <span><strong class="block text-white">Floating WhatsApp Button</strong><span class="text-slate-400">Tombol chat WhatsApp melayang di pojok kanan bawah halaman publik.</span></span>
                        <input type="checkbox" name="widget_whatsapp_float" value="1" @checked(($settings['widget_whatsapp_float'] ?? '1') === '1') class="w-4 h-4 accent-[#06b6d4]">
                    </label>
                </div>
                @break

            @case('theme-options')
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-medium text-slate-300 mb-1.5">Primary Color (Hex)</label>
                        <input type="text" name="theme_primary_color" value="{{ old('theme_primary_color', $settings['theme_primary_color'] ?? '#06b6d4') }}" class="tbl-input font-mono">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-300 mb-1.5">Accent Color (Hex)</label>
                        <input type="text" name="theme_accent_color" value="{{ old('theme_accent_color', $settings['theme_accent_color'] ?? '#f97316') }}" class="tbl-input font-mono">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-300 mb-1.5">Footer Copyright Text</label>
                    <input type="text" name="footer_copyright" value="{{ old('footer_copyright', $settings['footer_copyright'] ?? 'Hybrid Architecture: Laravel 12 + Go Fiber.') }}" class="tbl-input">
                </div>
                @break

            @case('custom-css')
                <div>
                    <label class="block text-xs font-medium text-slate-300 mb-2">Custom CSS (otomatis di-inject ke &lt;head&gt; halaman publik)</label>
                    <textarea name="custom_css" rows="12" placeholder="/* Contoh: .hero-title { letter-spacing: -0.02em; } */" class="tbl-input font-mono text-xs">{{ old('custom_css', $settings['custom_css'] ?? '') }}</textarea>
                </div>
                @break

            @case('custom-js')
                <div>
                    <label class="block text-xs font-medium text-slate-300 mb-2">Custom JavaScript (otomatis di-inject sebelum &lt;/body&gt; halaman publik)</label>
                    <textarea name="custom_js" rows="12" placeholder="// Contoh: console.log('Custom JS loaded');" class="tbl-input font-mono text-xs">{{ old('custom_js', $settings['custom_js'] ?? '') }}</textarea>
                </div>
                @break

            @case('custom-html')
                <div class="space-y-4">
                    <div>
                        <label class="block text-xs font-medium text-slate-300 mb-2">Header HTML (sebelum &lt;/head&gt; — cocok untuk Google Analytics / Meta Pixel)</label>
                        <textarea name="custom_html_head" rows="6" placeholder="<!-- Google Analytics / Verification Meta -->" class="tbl-input font-mono text-xs">{{ old('custom_html_head', $settings['custom_html_head'] ?? '') }}</textarea>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-300 mb-2">Footer / Body HTML (sebelum &lt;/body&gt; — cocok untuk Tawk.to / Live Chat)</label>
                        <textarea name="custom_html_body" rows="6" placeholder="<!-- Live Chat / Custom Footer Widget -->" class="tbl-input font-mono text-xs">{{ old('custom_html_body', $settings['custom_html_body'] ?? '') }}</textarea>
                    </div>
                </div>
                @break

            @case('robots-txt')
                <div>
                    <label class="block text-xs font-medium text-slate-300 mb-2">Edit File <code>public/robots.txt</code></label>
                    <textarea name="robots_txt" rows="12" class="tbl-input font-mono text-xs">{{ old('robots_txt', $robotsContent) }}</textarea>
                    <p class="text-[11px] text-slate-400 mt-1.5">Dapat diakses publik di <a href="{{ url('/robots.txt') }}" target="_blank" class="text-cyan-400 hover:underline">{{ url('/robots.txt') }} ↗</a></p>
                </div>
                @break
        @endswitch

        <div class="pt-4 border-t border-[#1f3047] flex justify-end">
            <button type="submit" class="px-5 py-2 rounded-[4px] bg-gradient-to-r from-[#1d68c4] to-[#0891b2] hover:from-[#2563eb] hover:to-[#06b6d4] text-white text-xs font-semibold shadow-md transition">
                Save Changes
            </button>
        </div>
    </div>
</form>
@endsection
