@extends('layouts.admin')
@section('title', $product->exists ? 'Edit Product' : 'Create Product')
@section('breadcrumb', $product->exists ? 'Products / Edit' : 'Products / Create')

@section('content')
@php
    $initialSpecs = collect($product->specifications ?? ['' => ''])
        ->map(fn ($v, $k) => ['key' => (string) $k, 'val' => (string) $v])
        ->values()->all();
    if (empty($initialSpecs)) $initialSpecs = [['key' => '', 'val' => '']];
@endphp

<form method="POST"
      action="{{ $product->exists ? route('admin.products.update', $product) : route('admin.products.store') }}"
      enctype="multipart/form-data"
      x-data="{ specs: @js($initialSpecs) }">
    @csrf
    @if($product->exists) @method('PUT') @endif

    <!-- Botble 2-Column Layout: 8-col Main Form + 4-col Publish Sidebar -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">
        <!-- Main Column (8 cols) -->
        <div class="lg:col-span-8 space-y-5">
            <div class="tbl-card p-5 space-y-4">
                <h2 class="text-sm font-semibold text-white border-b border-[#263547] pb-2.5">General Information</h2>

                <div>
                    <label class="block text-xs font-medium text-slate-300 mb-1.5">Product Name <span class="text-rose-500">*</span></label>
                    <input type="text" name="name" value="{{ old('name', $product->name) }}" required class="tbl-input">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-medium text-slate-300 mb-1.5">SKU</label>
                        <input type="text" name="sku" value="{{ old('sku', $product->sku) }}" placeholder="HW-MTK-01" class="tbl-input">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-300 mb-1.5">Brand</label>
                        <input type="text" name="brand" value="{{ old('brand', $product->brand) }}" placeholder="MikroTik / In-House" class="tbl-input">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-300 mb-1.5">Demo URL (Software)</label>
                        <input type="url" name="demo_url" value="{{ old('demo_url', $product->demo_url) }}" placeholder="https://demo..." class="tbl-input">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-medium text-slate-300 mb-1.5">Short Description <span class="text-rose-500">*</span></label>
                    <textarea name="short_description" rows="2" required class="tbl-input">{{ old('short_description', $product->short_description) }}</textarea>
                </div>

                <div>
                    <label class="block text-xs font-medium text-slate-300 mb-1.5">Full Description</label>
                    <textarea name="description" rows="4" class="tbl-input">{{ old('description', $product->description) }}</textarea>
                </div>
            </div>

            <!-- Pricing & Inventory -->
            <div class="tbl-card p-5 space-y-4">
                <h2 class="text-sm font-semibold text-white border-b border-[#263547] pb-2.5">Pricing &amp; Inventory</h2>
                <div class="grid grid-cols-1 sm:grid-cols-4 gap-4">
                    <div>
                        <label class="block text-xs font-medium text-slate-300 mb-1.5">Pricing Model</label>
                        <select name="pricing_model" class="tbl-input">
                            <option value="one_time" @selected(old('pricing_model', $product->pricing_model) === 'one_time')>One Time</option>
                            <option value="subscription" @selected(old('pricing_model', $product->pricing_model) === 'subscription')>Subscription</option>
                            <option value="custom_quote" @selected(old('pricing_model', $product->pricing_model) === 'custom_quote')>Custom Quote</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-300 mb-1.5">Price (Rp) <span class="text-rose-500">*</span></label>
                        <input type="number" step="0.01" name="price" value="{{ old('price', $product->price ?? 0) }}" required class="tbl-input">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-300 mb-1.5">Discount Price</label>
                        <input type="number" step="0.01" name="discount_price" value="{{ old('discount_price', $product->discount_price) }}" class="tbl-input">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-300 mb-1.5">Unit / Cycle</label>
                        <input type="text" name="billing_cycle" value="{{ old('billing_cycle', $product->billing_cycle) }}" placeholder="/unit, /bulan" class="tbl-input">
                    </div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-medium text-slate-300 mb-1.5">Stock Status</label>
                        <select name="stock_status" class="tbl-input">
                            <option value="in_stock" @selected(old('stock_status', $product->stock_status) === 'in_stock')>In Stock</option>
                            <option value="pre_order" @selected(old('stock_status', $product->stock_status) === 'pre_order')>Pre-Order</option>
                            <option value="out_of_stock" @selected(old('stock_status', $product->stock_status) === 'out_of_stock')>Out of Stock</option>
                            <option value="digital_license" @selected(old('stock_status', $product->stock_status) === 'digital_license')>Digital License</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-300 mb-1.5">Stock Quantity</label>
                        <input type="number" min="0" name="stock_qty" value="{{ old('stock_qty', $product->stock_qty) }}" class="tbl-input">
                    </div>
                </div>
            </div>

            <!-- Technical Specifications & Features -->
            <div class="tbl-card p-5 space-y-4">
                <div class="flex items-center justify-between border-b border-[#263547] pb-2.5">
                    <h2 class="text-sm font-semibold text-white">Technical Specifications (JSON)</h2>
                    <button type="button" @click="specs.push({ key: '', val: '' })" class="px-2.5 py-1 rounded-[4px] bg-[#206bc4]/20 text-[#4299e1] hover:bg-[#206bc4]/30 text-xs font-medium">
                        + Add Row
                    </button>
                </div>
                <div class="space-y-2">
                    <template x-for="(row, idx) in specs" :key="idx">
                        <div class="flex gap-2">
                            <input type="text" name="spec_keys[]" x-model="row.key" placeholder="Key (e.g. CPU)" class="tbl-input !w-1/3">
                            <input type="text" name="spec_values[]" x-model="row.val" placeholder="Value (e.g. Intel Xeon)" class="tbl-input flex-1">
                            <button type="button" @click="specs.splice(idx, 1)" class="px-3 rounded-[4px] bg-rose-600/20 text-rose-400 hover:bg-rose-600 hover:text-white text-xs">✕</button>
                        </div>
                    </template>
                </div>

                <div class="pt-2">
                    <label class="block text-xs font-medium text-slate-300 mb-1.5">Highlight Features (1 per line)</label>
                    <textarea name="features_text" rows="3" class="tbl-input">{{ old('features_text', is_array($product->features) ? implode("\n", $product->features) : '') }}</textarea>
                </div>
            </div>
        </div>

        <!-- Right Sidebar Column (4 cols — Botble Publish Panel) -->
        <div class="lg:col-span-4 space-y-5">
            <!-- Publish Actions Card -->
            <div class="tbl-card p-5 space-y-4">
                <h2 class="text-sm font-semibold text-white border-b border-[#263547] pb-2.5">Publish</h2>
                <div class="flex gap-2">
                    <button type="submit" class="flex-1 py-2 rounded-[4px] bg-[#206bc4] hover:bg-[#1b5dab] text-white text-xs font-semibold transition">
                        Save &amp; Exit
                    </button>
                    <a href="{{ route('admin.products.index') }}" class="px-3.5 py-2 rounded-[4px] bg-[#101824] border border-[#263547] text-slate-300 hover:text-white text-xs font-medium">
                        Cancel
                    </a>
                </div>
                <div class="space-y-2.5 pt-2 text-xs text-slate-300">
                    <label class="flex items-center gap-2"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $product->is_active ?? true)) class="accent-[#206bc4]"> Published (Active in Catalog)</label>
                    <label class="flex items-center gap-2"><input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $product->is_featured)) class="accent-[#206bc4]"> Featured Product</label>
                    <label class="flex items-center gap-2"><input type="checkbox" name="show_price" value="1" @checked(old('show_price', $product->show_price ?? true)) class="accent-[#206bc4]"> Show Public Price</label>
                </div>
            </div>

            <!-- Category & Type -->
            <div class="tbl-card p-5 space-y-4">
                <h2 class="text-sm font-semibold text-white border-b border-[#263547] pb-2.5">Classification</h2>
                <div>
                    <label class="block text-xs font-medium text-slate-300 mb-1.5">Category <span class="text-rose-500">*</span></label>
                    <select name="category_id" required class="tbl-input">
                        <option value="">-- Select Category --</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" @selected(old('category_id', $product->category_id) == $cat->id)>{{ $cat->name }} ({{ strtoupper($cat->type) }})</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-300 mb-1.5">Product Type <span class="text-rose-500">*</span></label>
                    <select name="product_type" required class="tbl-input">
                        <option value="hardware" @selected(old('product_type', $product->product_type) === 'hardware')>Hardware (IT Supplies)</option>
                        <option value="software" @selected(old('product_type', $product->product_type) === 'software')>Software (Ready-to-Use)</option>
                    </select>
                </div>
            </div>

            <!-- Thumbnail Image -->
            <div class="tbl-card p-5 space-y-3">
                <h2 class="text-sm font-semibold text-white border-b border-[#263547] pb-2.5">Thumbnail Image</h2>
                @if($product->thumbnail)
                    <img src="{{ asset('storage/' . $product->thumbnail) }}" alt="Thumbnail" class="w-full h-36 object-cover rounded border border-[#263547]">
                @endif
                <input type="file" name="thumbnail" accept="image/*" class="w-full text-xs text-slate-400 file:mr-3 file:py-1.5 file:px-3 file:rounded-[4px] file:border-0 file:bg-[#243447] file:text-slate-200 hover:file:bg-[#2f4259]">
            </div>
        </div>
    </div>
</form>
@endsection
