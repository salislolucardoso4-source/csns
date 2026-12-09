@extends('layouts.admin')
@section('title', 'Menus')
@section('breadcrumb', 'Appearance / Menus')

@section('content')
@php
    $nextDir = fn (string $col) => ($sort === $col && $dir === 'asc') ? 'desc' : 'asc';
    $allIds = $menus->pluck('id')->all();
@endphp

<div class="tbl-card overflow-hidden"
     x-data="{
        selected: [],
        bulkOpen: false,
        filterOpen: {{ request()->hasAny(['status', 'location']) ? 'true' : 'false' }},
        allIds: @js($allIds),
        toggleAll(checked) {
            this.selected = checked ? [...this.allIds] : [];
        },
        submitBulk(action) {
            if (this.selected.length === 0) {
                alert('Pilih minimal 1 menu terlebih dahulu.');
                return;
            }
            if (action === 'delete' && !confirm(`Hapus ${this.selected.length} menu terpilih?`)) {
                return;
            }
            this.$refs.bulkActionInput.value = action;
            this.$refs.bulkForm.submit();
        }
     }">

    <!-- Top Toolbar (Exact Botble Layout: Bulk Actions, Filters, Search | + Create, Reload) -->
    <div class="p-4 border-b border-[#1f3047] flex flex-col lg:flex-row lg:items-center justify-between gap-3">
        <div class="flex flex-wrap items-center gap-2">
            <!-- Bulk Actions Dropdown -->
            <div class="relative">
                <button type="button" @click="bulkOpen = !bulkOpen"
                        class="inline-flex items-center gap-1.5 h-9 px-3 rounded-[4px] bg-[#0e1622] hover:bg-[#19273a] border border-[#24354d] text-xs font-medium text-slate-200 transition">
                    <span>Bulk Actions</span>
                    <span x-show="selected.length > 0" class="px-1.5 py-0.5 rounded bg-cyan-500/20 text-cyan-300 text-[10px] font-bold" x-text="selected.length"></span>
                    <svg class="w-3.5 h-3.5 opacity-60" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 9l6 6l6 -6"/></svg>
                </button>
                <div x-show="bulkOpen" x-cloak @click.away="bulkOpen = false"
                     class="absolute left-0 mt-1.5 w-44 rounded-md bg-[#131d2b] border border-[#2a3b52] shadow-xl py-1 text-xs z-40">
                    <button type="button" @click="submitBulk('publish')" class="w-full text-left px-3 py-2 text-emerald-300 hover:bg-[#1e2d42]">Set Published</button>
                    <button type="button" @click="submitBulk('draft')" class="w-full text-left px-3 py-2 text-slate-300 hover:bg-[#1e2d42]">Set Draft</button>
                    <button type="button" @click="submitBulk('delete')" class="w-full text-left px-3 py-2 text-rose-400 hover:bg-[#1e2d42] border-t border-[#24354d]">Delete Selected</button>
                </div>
            </div>

            <!-- Filters Toggle Button -->
            <button type="button" @click="filterOpen = !filterOpen"
                    class="inline-flex items-center gap-1.5 h-9 px-3 rounded-[4px] bg-[#0e1622] hover:bg-[#19273a] border border-[#24354d] text-xs font-medium text-slate-200 transition">
                <span>Filters</span>
            </button>

            <!-- Search Input with Magnifying Glass -->
            <form method="GET" action="{{ route('admin.menus.index') }}" class="relative">
                @if(request('status'))<input type="hidden" name="status" value="{{ request('status') }}">@endif
                @if(request('location'))<input type="hidden" name="location" value="{{ request('location') }}">@endif
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search..."
                       class="tbl-input !h-9 !w-56 !pr-8 !text-xs">
                <button type="submit" class="absolute right-2.5 top-1/2 -translate-y-1/2 text-slate-400 hover:text-cyan-400">
                    <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M10 10m-7 0a7 7 0 1 0 14 0a7 7 0 1 0 -14 0"/><path d="M21 21l-6 -6"/></svg>
                </button>
            </form>
        </div>

        <!-- Right: + Create & Reload -->
        <div class="flex items-center gap-2">
            <a href="{{ route('admin.menus.create') }}"
               class="inline-flex items-center gap-1.5 h-9 px-4 rounded-[4px] bg-[#1d68c4] hover:bg-[#1859aa] text-white text-xs font-semibold shadow-sm transition">
                <span>+ Create</span>
            </a>
            <a href="{{ route('admin.menus.index') }}"
               class="inline-flex items-center gap-1.5 h-9 px-3.5 rounded-[4px] bg-[#0e1622] hover:bg-[#19273a] border border-[#24354d] text-slate-200 text-xs font-medium transition">
                <span>↻ Reload</span>
            </a>
        </div>
    </div>

    <!-- Collapsible Filter Bar -->
    <div x-show="filterOpen" x-cloak class="px-4 py-3 bg-[#0e1622] border-b border-[#1f3047]">
        <form method="GET" action="{{ route('admin.menus.index') }}" class="flex flex-wrap items-center gap-2 text-xs">
            @if(request('search'))<input type="hidden" name="search" value="{{ request('search') }}">@endif
            <select name="status" class="tbl-input !w-40 !py-1.5 !text-xs">
                <option value="">All Status</option>
                <option value="published" @selected(request('status') === 'published')>Published</option>
                <option value="draft" @selected(request('status') === 'draft')>Draft</option>
            </select>
            <select name="location" class="tbl-input !w-52 !py-1.5 !text-xs">
                <option value="">All Locations</option>
                @foreach(\App\Models\Menu::LOCATIONS as $k => $lbl)
                    <option value="{{ $k }}" @selected(request('location') === $k)>{{ $lbl }}</option>
                @endforeach
            </select>
            <button type="submit" class="px-3.5 py-1.5 rounded-[4px] bg-[#1d68c4] hover:bg-[#1859aa] text-white font-medium">Apply Filter</button>
            @if(request()->hasAny(['status', 'location', 'search']))
                <a href="{{ route('admin.menus.index') }}" class="px-2.5 py-1.5 text-slate-400 hover:text-white">Reset</a>
            @endif
        </form>
    </div>

    <!-- Hidden Bulk Action Form -->
    <form x-ref="bulkForm" method="POST" action="{{ route('admin.menus.bulk') }}" class="hidden">
        @csrf
        <input type="hidden" name="action" x-ref="bulkActionInput">
        <template x-for="id in selected" :key="id">
            <input type="hidden" name="ids[]" :value="id">
        </template>
    </form>

    <!-- Data Table -->
    <div class="overflow-x-auto">
        <table class="w-full text-xs text-left">
            <thead class="bg-[#182436] text-slate-400 uppercase text-[11px] border-b border-[#1f3047]">
                <tr>
                    <th class="px-4 py-3 w-10">
                        <input type="checkbox" @change="toggleAll($event.target.checked)"
                               :checked="allIds.length > 0 && selected.length === allIds.length"
                               class="rounded border-[#2d4059] bg-[#0e1622] accent-[#1d68c4]">
                    </th>
                    <th class="px-4 py-3 w-20">
                        <a href="{{ request()->fullUrlWithQuery(['sort' => 'id', 'dir' => $nextDir('id')]) }}" class="inline-flex items-center gap-1 hover:text-white">
                            ID <span class="opacity-60">⇅</span>
                        </a>
                    </th>
                    <th class="px-4 py-3">
                        <a href="{{ request()->fullUrlWithQuery(['sort' => 'name', 'dir' => $nextDir('name')]) }}" class="inline-flex items-center gap-1 hover:text-white">
                            NAME <span class="opacity-60">⇅</span>
                        </a>
                    </th>
                    <th class="px-4 py-3">
                        <a href="{{ request()->fullUrlWithQuery(['sort' => 'created_at', 'dir' => $nextDir('created_at')]) }}" class="inline-flex items-center gap-1 hover:text-white">
                            CREATED AT <span class="opacity-60">⇅</span>
                        </a>
                    </th>
                    <th class="px-4 py-3">
                        <a href="{{ request()->fullUrlWithQuery(['sort' => 'status', 'dir' => $nextDir('status')]) }}" class="inline-flex items-center gap-1 hover:text-white">
                            STATUS <span class="opacity-60">⇅</span>
                        </a>
                    </th>
                    <th class="px-4 py-3 text-right">OPERATIONS</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#1f3047]">
                @forelse($menus as $menu)
                    <tr class="hover:bg-[#172334] transition">
                        <td class="px-4 py-3.5">
                            <input type="checkbox" :value="{{ $menu->id }}" x-model.number="selected"
                                   class="rounded border-[#2d4059] bg-[#0e1622] accent-[#1d68c4]">
                        </td>
                        <td class="px-4 py-3.5 font-mono text-slate-300">{{ $menu->id }}</td>
                        <td class="px-4 py-3.5">
                            <a href="{{ route('admin.menus.edit', $menu) }}" class="text-[13px] font-medium text-[#3b9eff] hover:text-cyan-300 hover:underline">
                                {{ $menu->name }}
                            </a>
                            <span class="ml-2 text-[10px] text-slate-500">({{ count($menu->items ?? []) }} items)</span>
                        </td>
                        <td class="px-4 py-3.5 text-slate-300 font-mono text-xs">{{ $menu->created_at?->format('Y-m-d') }}</td>
                        <td class="px-4 py-3.5">
                            @if($menu->status === 'published')
                                <span class="inline-block px-2.5 py-1 rounded-[4px] bg-[#2fb344] text-white text-[11px] font-semibold leading-none">
                                    Published
                                </span>
                            @else
                                <span class="inline-block px-2.5 py-1 rounded-[4px] bg-slate-600 text-slate-100 text-[11px] font-semibold leading-none">
                                    Draft
                                </span>
                            @endif
                        </td>
                        <td class="px-4 py-3.5 text-right whitespace-nowrap">
                            <div class="inline-flex items-center gap-1.5">
                                <a href="{{ route('admin.menus.edit', $menu) }}" title="Edit"
                                   class="p-2 rounded-[4px] bg-[#1d68c4] hover:bg-[#1755a1] text-white transition">
                                    <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M7 7h-1a2 2 0 0 0 -2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2 -2v-1"/><path d="M20.385 6.585a2.1 2.1 0 0 0 -2.97 -2.97l-8.415 8.385v3h3l8.385 -8.415z"/><path d="M16 5l3 3"/></svg>
                                </a>
                                <form method="POST" action="{{ route('admin.menus.destroy', $menu) }}" class="inline" onsubmit="return confirm('Hapus menu {{ $menu->name }}?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" title="Delete" class="p-2 rounded-[4px] bg-[#d63939] hover:bg-[#b82d2d] text-white transition">
                                        <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 7l16 0"/><path d="M10 11l0 6"/><path d="M14 11l0 6"/><path d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2l1 -12"/><path d="M9 7v-3a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v3"/></svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-4 py-8 text-center text-slate-500">No menus found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($menus->hasPages())
        <div class="px-4 py-3 border-t border-[#1f3047]">{{ $menus->links() }}</div>
    @endif
</div>
@endsection
