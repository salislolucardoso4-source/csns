@extends('layouts.public')
@section('title', __('app.catalog.title'))

@section('content')
<div class="bg-[#0b1320] text-white py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-3xl font-extrabold">{{ __('app.catalog.title') }}</h1>
        <p class="mt-2 text-slate-300 text-sm">{{ __('app.catalog.subtitle') }}</p>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10" x-data="catalogApp()" x-init="init()">
    <div class="bg-white rounded-2xl border border-slate-200 p-4 mb-8 grid grid-cols-1 md:grid-cols-5 gap-3 shadow-sm">
        <input type="text" x-model="filters.q" @input.debounce.350ms="fetchProducts(1)"
               placeholder="{{ __('app.catalog.search_placeholder') }}"
               class="md:col-span-2 rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:ring-2 focus:ring-cyan-500 focus:outline-none">

        <select x-model="filters.type" @change="fetchCategories(); fetchProducts(1)" class="rounded-xl border border-slate-300 px-3 py-2.5 text-sm">
            <option value="">{{ __('app.catalog.all_types') }}</option>
            <option value="hardware">{{ __('app.catalog.hardware') }}</option>
            <option value="software">{{ __('app.catalog.software') }}</option>
        </select>

        <select x-model="filters.category" @change="fetchProducts(1)" class="rounded-xl border border-slate-300 px-3 py-2.5 text-sm">
            <option value="">{{ __('app.catalog.all_categories') }}</option>
            <template x-for="cat in categories" :key="cat.id">
                <option :value="cat.slug" x-text="cat.name"></option>
            </template>
        </select>

        <select x-model="filters.sort" @change="fetchProducts(1)" class="rounded-xl border border-slate-300 px-3 py-2.5 text-sm">
            <option value="latest">{{ __('app.catalog.sort_latest') }}</option>
            <option value="price_asc">{{ __('app.catalog.sort_price_asc') }}</option>
            <option value="price_desc">{{ __('app.catalog.sort_price_desc') }}</option>
            <option value="popular">{{ __('app.catalog.sort_popular') }}</option>
        </select>
    </div>

    <div class="flex justify-between items-center mb-4 text-sm text-slate-600">
        <span x-text="`Menampilkan ${products.length} dari ${meta.total} produk`"></span>
        <span x-show="loading" class="text-cyan-600 font-medium">Memuat dari Go API...</span>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        <template x-for="item in products" :key="item.id">
            <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden hover:border-cyan-400 hover:shadow-lg transition flex flex-col">
                <a :href="`/katalog/${item.slug}`" class="block h-44 bg-slate-900 relative overflow-hidden">
                    <img x-show="item.thumbnail_url" :src="item.thumbnail_url" :alt="item.name" class="w-full h-full object-cover">
                    <span class="absolute top-3 left-3 px-2.5 py-1 rounded-full text-xs font-semibold"
                          :class="item.product_type === 'software' ? 'bg-cyan-500 text-slate-950' : 'bg-slate-800 text-white'"
                          x-text="item.category?.name || item.product_type"></span>
                </a>
                <div class="p-5 flex-1 flex flex-col">
                    <a :href="`/katalog/${item.slug}`" class="font-bold text-slate-900 hover:text-cyan-700" x-text="item.name"></a>
                    <p class="mt-2 text-xs text-slate-600 flex-1" x-text="item.short_description"></p>
                    <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between">
                        <div>
                            <p class="text-lg font-extrabold text-slate-900" x-text="item.show_price ? formatRp(item.discount_price || item.price) : 'Custom Quote'"></p>
                            <p class="text-xs text-slate-400" x-text="item.billing_cycle || ''"></p>
                        </div>
                        <a :href="`/katalog/${item.slug}`" class="px-3.5 py-2 rounded-lg bg-slate-900 hover:bg-cyan-600 text-white text-xs font-semibold transition">Spesifikasi</a>
                    </div>
                </div>
            </div>
        </template>
    </div>

    <div x-show="meta.total_pages > 1" class="mt-10 flex justify-center gap-2">
        <button @click="fetchProducts(meta.page - 1)" :disabled="meta.page <= 1" class="px-4 py-2 rounded-lg border border-slate-300 text-sm disabled:opacity-40">← Prev</button>
        <span class="px-4 py-2 text-sm font-semibold" x-text="`Hal ${meta.page} / ${meta.total_pages}`"></span>
        <button @click="fetchProducts(meta.page + 1)" :disabled="meta.page >= meta.total_pages" class="px-4 py-2 rounded-lg border border-slate-300 text-sm disabled:opacity-40">Next →</button>
    </div>
</div>

<script>
function catalogApp() {
    return {
        products: [],
        categories: [],
        loading: false,
        meta: { page: 1, per_page: 9, total: 0, total_pages: 1 },
        filters: {
            q: '',
            type: new URLSearchParams(window.location.search).get('type') || '',
            category: '',
            sort: 'latest',
        },
        async init() {
            await this.fetchCategories();
            await this.fetchProducts(1);
        },
        async fetchCategories() {
            const params = new URLSearchParams();
            if (this.filters.type) params.set('type', this.filters.type);
            const res = await fetch(`${window.APP_CONFIG.goApiUrl}/categories?${params}`);
            const json = await res.json();
            this.categories = json.data || [];
        },
        async fetchProducts(page = 1) {
            this.loading = true;
            const params = new URLSearchParams({ page, per_page: 9, sort: this.filters.sort });
            if (this.filters.q) params.set('q', this.filters.q);
            if (this.filters.type) params.set('type', this.filters.type);
            if (this.filters.category) params.set('category', this.filters.category);
            try {
                const res = await fetch(`${window.APP_CONFIG.goApiUrl}/products?${params}`);
                const json = await res.json();
                this.products = json.data || [];
                this.meta = json.meta || this.meta;
            } finally {
                this.loading = false;
            }
        },
        formatRp(n) {
            return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 }).format(n);
        }
    };
}
</script>
@endsection
