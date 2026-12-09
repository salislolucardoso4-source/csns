@php
    $hasSettings = \Illuminate\Support\Facades\Schema::hasTable('settings');
    $companyName = $hasSettings ? (\App\Models\Setting::getValue('company_name') ?: config('app.name', 'CSNS')) : config('app.name', 'CSNS');
    $logo = $hasSettings ? \App\Models\Setting::getValue('company_logo') : null;
@endphp
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin | {{ $companyName }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background-color: #151f2c;
            color: #e2e8f0;
        }
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="min-h-screen antialiased" x-data="{ showResetModal: false }">
    <div class="min-h-screen grid grid-cols-1 lg:grid-cols-12">
        <!-- Left Column: Flat Dark Navy Login Panel (1/3 width on xl) -->
        <div class="lg:col-span-6 xl:col-span-4 bg-[#151f2c] border-t-2 border-[#206bc4] flex flex-col justify-center px-6 sm:px-10 lg:px-12 py-12">
            <div class="w-full max-w-[340px] mx-auto">
                <!-- Centered Brand Emblem -->
                <div class="text-center mb-6">
                    <a href="{{ route('front.home') }}" class="inline-flex flex-col items-center group" title="{{ $companyName }}">
                        @if($logo)
                            <img src="{{ asset('storage/' . $logo) }}" alt="{{ $companyName }}" class="h-16 w-auto mx-auto object-contain">
                        @else
                            <svg class="h-10 w-auto text-[#0ea5e9] group-hover:text-[#38bdf8] transition" viewBox="0 0 64 48" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M22 10C14.268 10 8 16.268 8 24C8 31.732 14.268 38 22 38C25.8 38 29.2 36.5 31.7 34" stroke="currentColor" stroke-width="5.5" stroke-linecap="round"/>
                                <path d="M48 16.5C46.2 12.6 42.3 10 37.8 10C32.4 10 28 13.8 28 18.5C28 23.2 32.2 24.8 37.8 26C43.4 27.2 47.5 29 47.5 33.8C47.5 38.4 43 42 37.2 42C32.2 42 28.2 39.2 26.8 35.5" stroke="#38bdf8" stroke-width="5" stroke-linecap="round"/>
                                <circle cx="54" cy="36" r="4" fill="#0ea5e9"/>
                            </svg>
                        @endif
                    </a>
                </div>

                <!-- Heading -->
                <h2 class="text-center text-[1.125rem] font-semibold text-white tracking-tight mb-4">
                    {{ __('app.admin.sign_in_below') }}
                </h2>

                <!-- 4-Language Flag Dropdown -->
                <div class="flex justify-center mb-5">
                    <x-lang-switcher align="center" />
                </div>

                <!-- Flash & Validation Messages -->
                @if(session('success'))
                    <div class="mb-4 rounded border border-emerald-500/40 bg-emerald-500/10 px-3.5 py-2.5 text-xs text-emerald-300">
                        {{ session('success') }}
                    </div>
                @endif

                @if($errors->any())
                    <div class="mb-4 rounded border border-rose-500/40 bg-rose-500/10 px-3.5 py-2.5 text-xs text-rose-300">
                        {{ $errors->first() }}
                    </div>
                @endif

                <!-- Login Form -->
                <form method="POST" action="{{ route('admin.login.submit') }}" class="space-y-4">
                    @csrf

                    <!-- Email / Username -->
                    <div>
                        <label for="email" class="block text-[0.8125rem] font-medium text-slate-200 mb-1.5">
                            {{ __('app.admin.email_username') }} <span class="text-rose-500">*</span>
                        </label>
                        <input
                            id="email"
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
                            required
                            autofocus
                            autocomplete="username"
                            placeholder="{{ __('app.admin.email_placeholder') }}"
                            class="w-full rounded-[4px] bg-[#101824] border border-[#263547] px-3 py-2 text-[0.875rem] text-slate-100 placeholder-[#667382] focus:border-[#206bc4] focus:ring-2 focus:ring-[#206bc4]/25 focus:outline-none transition"
                        >
                    </div>

                    <!-- Password + Lost your password? -->
                    <div>
                        <div class="flex items-center justify-between mb-1.5">
                            <label for="password" class="block text-[0.8125rem] font-medium text-slate-200">
                                {{ __('app.admin.password') }} <span class="text-rose-500">*</span>
                            </label>
                            <button
                                type="button"
                                @click="showResetModal = true"
                                class="text-[0.8125rem] text-[#3b82f6] hover:text-[#60a5fa] hover:underline transition"
                            >
                                {{ __('app.admin.lost_password') }}
                            </button>
                        </div>
                        <input
                            id="password"
                            type="password"
                            name="password"
                            required
                            autocomplete="current-password"
                            placeholder="{{ __('app.admin.password_placeholder') }}"
                            class="w-full rounded-[4px] bg-[#101824] border border-[#263547] px-3 py-2 text-[0.875rem] text-slate-100 placeholder-[#667382] focus:border-[#206bc4] focus:ring-2 focus:ring-[#206bc4]/25 focus:outline-none transition"
                        >
                    </div>

                    <!-- Remember me? -->
                    <div class="pt-0.5">
                        <label for="remember" class="inline-flex items-center gap-2 cursor-pointer select-none">
                            <input
                                id="remember"
                                type="checkbox"
                                name="remember"
                                value="1"
                                checked
                                class="h-4 w-4 rounded-[3px] border-[#2c3e55] bg-[#101824] text-[#206bc4] focus:ring-[#206bc4]/30 focus:ring-offset-0 accent-[#206bc4]"
                            >
                            <span class="text-[0.8125rem] text-slate-200">{{ __('app.admin.remember_me') }}</span>
                        </label>
                    </div>

                    <!-- Submit Button -->
                    <div class="pt-2">
                        <button
                            type="submit"
                            class="w-full inline-flex items-center justify-center gap-2 rounded-[4px] bg-[#206bc4] hover:bg-[#1b5dab] active:bg-[#174f93] px-4 py-2.5 text-[0.875rem] font-medium text-white shadow-sm transition"
                        >
                            <!-- Tabler Login Icon -->
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                <path d="M15 8v-2a2 2 0 0 0 -2 -2h-7a2 2 0 0 0 -2 2v12a2 2 0 0 0 2 2h7a2 2 0 0 0 2 -2v-2" />
                                <path d="M21 12h-13l3 -3" />
                                <path d="M11 15l-3 -3" />
                            </svg>
                            <span>{{ __('app.admin.sign_in') }}</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Right Column: Full-Height Cover Photo (2/3 width on xl) -->
        <div class="hidden lg:block lg:col-span-6 xl:col-span-8 relative min-h-screen bg-[#1e293b]">
            <div
                class="absolute inset-0 bg-cover bg-center"
                style="background-image: url('{{ asset('images/admin-login-bg.jpg') }}');"
            ></div>
            <!-- Subtle bottom-right legibility vignette -->
            <div class="absolute inset-0 bg-gradient-to-t from-black/55 via-transparent to-transparent"></div>

            <!-- Bottom-Right Brand & Version Overlay -->
            <div class="absolute bottom-6 right-8 text-right text-white drop-shadow">
                <h1 class="text-2xl font-bold tracking-tight mb-1">{{ $companyName }}</h1>
                <p class="text-xs text-white/90">
                    Copyright {{ date('Y') }} &copy; {{ $companyName }}. Version 1.0.0
                </p>
            </div>
        </div>
    </div>

    <!-- Lost Password Modal -->
    <div x-show="showResetModal" x-cloak class="fixed inset-0 z-50 bg-black/70 flex items-center justify-center p-4">
        <div @click.away="showResetModal = false" class="w-full max-w-sm rounded-lg bg-[#182433] border border-[#263547] p-6 shadow-2xl">
            <div class="flex items-center justify-between mb-3">
                <h3 class="text-base font-semibold text-white">Reset Password</h3>
                <button @click="showResetModal = false" class="text-slate-400 hover:text-white text-sm">✕</button>
            </div>
            <p class="text-xs text-slate-300 leading-relaxed mb-4">
                Silakan hubungi Super Administrator untuk melakukan reset password akun CMS Anda.
            </p>
            <button @click="showResetModal = false" class="w-full rounded-[4px] bg-[#206bc4] hover:bg-[#1b5dab] py-2 text-xs font-medium text-white transition">
                Tutup
            </button>
        </div>
    </div>
</body>
</html>
