@extends('layouts.admin')
@section('title', 'Products')
@section('breadcrumb', 'Products')

@section('content')
<div class="tbl-card overflow-hidden">
    <!-- Botble Table Header Toolbar -->
    <div class="p-4 border-b border-[#263547] flex flex-col lg:flex-row lg:items-center justify-between gap-3">
        <form method="GET" class="flex flex-wrap items-center gap-2">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search name or SKU..."
                   class="tbl-input !w-56 !py-1.5 !text-xs">
            <select name="type" class="tbl-input !w-44 !py-1.5 !text-xs">
                <option value="">All Types</option>
                <option value="hardware" @selected(request('type') === 'hardware')>Hardware (IT Supplies)</option>
                <option value="software" @selected(request('type') === 'software')>Software (Ready Apps)</option>
            </select>
            <button type="submit" class="px-3 py-1.5 rounded-[4px] bg-[#243447] hover:bg-[#2f4259] text-xs font-medium text-white border border-[#32465e] transition">
                Filter
            </button>
            @if(request()->hasAny(['search', 'type']))
                <a href="{{ route('admin.products.index') }}" class="px-2.5 py-1.5 text-xs text-slate-400 hover:text-white">Reset</a>
            @endif
        </form>

        <div class="flex items-center gap-2">
            <a href="{{ route('admin.products.create') }}"
               class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-[4px] bg-[#206bc4] hover:bg-[#1b5dab] text-white text-xs font-medium transition">
                <span>+ Create</span>
            </a>
            <a href="{{ route('admin.products.index') }}"
               class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-[4px] bg-[#101824] hover:bg-[#1e2c3d] border border-[#263547] text-slate-300 text-xs font-medium transition">
                <span>↻ Reload</span>
            </a>
        </div>
    </div>

    <!-- Data Table -->
    <div class="overflow-x-auto">
        <table class="w-full text-xs text-left">
            <thead class="bg-[#1d2b3a] text-slate-300 uppercase text-[11px] border-b border-[#263547]">
                <tr>
                    <th class="px-4 py-3 w-12">ID</th>
                    <th class="px-4 py-3">Product</th>
                    <th class="px-4 py-3">Category / Type</th>
                    <th class="px-4 py-3">Price</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3 text-right">Operations</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#243244]">
                @forelse($products as $product)
                    <tr class="hover:bg-[#1c2938] transition">
                        <td class="px-4 py-3 font-mono text-slate-400">{{ $product->id }}</td>
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded bg-[#101824] border border-[#263547] overflow-hidden shrink-0 flex items-center justify-center text-[10px] text-slate-500">
                                    @if($product->thumbnail)
                                        <img src="{{ asset('storage/' . $product->thumbnail) }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                                    @else
                                        IMG
                                    @endif
                                </div>
                                <div>
                                    <a href="{{ route('admin.products.edit', $product) }}" class="font-semibold text-white hover:text-[#4299e1]">{{ $product->name }}</a>
                                    <p class="text-[11px] text-slate-400">SKU: {{ $product->sku ?? '-' }} • {{ $product->brand ?? '-' }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-3">
                            <span class="px-2 py-0.5 rounded text-[10px] font-semibold uppercase {{ $product->product_type === 'software' ? 'bg-cyan-500/15 text-cyan-300' : 'bg-slate-600/30 text-slate-300' }}">
                                {{ $product->product_type }}
                            </span>
                            <p class="text-[11px] text-slate-400 mt-1">{{ $product->category?->name ?? '-' }}</p>
                        </td>
                        <td class="px-4 py-3">
                            <p class="font-semibold text-white">Rp {{ number_format($product->discount_price ?? $product->price, 0, ',', '.') }}</p>
                            @if($product->discount_price)
                                <p class="text-[11px] text-slate-500 line-through">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                            @endif
                        </td>
                        <td class="px-4 py-3">
                            <span class="px-2 py-0.5 rounded border text-[11px] font-medium {{ $product->is_active ? 'bg-emerald-500/15 text-emerald-300 border-emerald-500/30' : 'bg-slate-600/20 text-slate-400 border-slate-600/30' }}">
                                {{ $product->is_active ? 'Published' : 'Draft' }}
                            </span>
                            @if($product->is_featured)
                                <span class="ml-1 px-1.5 py-0.5 rounded text-[10px] bg-amber-500/15 text-amber-300">Featured</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-right whitespace-nowrap">
                            <div class="inline-flex items-center gap-1.5">
                                <a href="{{ route('admin.products.edit', $product) }}" title="Edit"
                                   class="p-1.5 rounded-[4px] bg-[#206bc4] hover:bg-[#1b5dab] text-white transition">
                                    <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M7 7h-1a2 2 0 0 0 -2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2 -2v-1"/><path d="M20.385 6.585a2.1 2.1 0 0 0 -2.97 -2.97l-8.415 8.385v3h3l8.385 -8.415z"/><path d="M16 5l3 3"/></svg>
                                </a>
                                <form method="POST" action="{{ route('admin.products.destroy', $product) }}" class="inline" onsubmit="return confirm('Hapus produk ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" title="Delete" class="p-1.5 rounded-[4px] bg-rose-600 hover:bg-rose-700 text-white transition">
                                        <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 7l16 0"/><path d="M10 11l0 6"/><path d="M14 11l0 6"/><path d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2l1 -12"/><path d="M9 7v-3a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v3"/></svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-4 py-8 text-center text-slate-500">No products found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($products->hasPages())
        <div class="px-4 py-3 border-t border-[#263547]">{{ $products->links() }}</div>
    @endif
</div>
@endsection
