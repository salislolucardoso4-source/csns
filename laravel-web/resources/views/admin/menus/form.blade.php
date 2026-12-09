@extends('layouts.admin')
@section('title', $menu->exists ? 'Edit Menu' : 'Create Menu')
@section('breadcrumb', 'Appearance / Menus / ' . ($menu->exists ? 'Edit' : 'Create'))

@section('content')
@php
    $initialItems = $menu->items ?: [['label' => '', 'url' => '/', 'target' => '_self']];
@endphp

<form method="POST"
      action="{{ $menu->exists ? route('admin.menus.update', $menu) : route('admin.menus.store') }}"
      x-data="{ items: @js($initialItems) }">
    @csrf
    @if($menu->exists) @method('PUT') @endif

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">
        <!-- Left: Menu Info & Interactive Links Builder -->
        <div class="lg:col-span-8 space-y-5">
            <div class="tbl-card p-5 space-y-4">
                <h2 class="text-sm font-semibold text-white border-b border-[#1f3047] pb-2.5">Menu Details</h2>
                <div>
                    <label class="block text-xs font-medium text-slate-300 mb-1.5">Menu Name <span class="text-rose-500">*</span></label>
                    <input type="text" name="name" value="{{ old('name', $menu->name) }}" required placeholder="e.g. Main menu, Useful links, We offer" class="tbl-input">
                </div>
            </div>

            <!-- Interactive Menu Structure Builder -->
            <div class="tbl-card p-5 space-y-4">
                <div class="flex items-center justify-between border-b border-[#1f3047] pb-2.5">
                    <div>
                        <h2 class="text-sm font-semibold text-white">Menu Structure (Links)</h2>
                        <p class="text-[11px] text-slate-400">Tambah atau ubah daftar tautan di dalam menu ini.</p>
                    </div>
                    <button type="button" @click="items.push({ label: '', url: '/', target: '_self' })"
                            class="px-3 py-1.5 rounded-[4px] bg-[#1d68c4]/25 text-cyan-300 hover:bg-[#1d68c4]/40 text-xs font-semibold transition">
                        + Add Link
                    </button>
                </div>

                <div class="space-y-2.5">
                    <template x-for="(item, idx) in items" :key="idx">
                        <div class="grid grid-cols-1 sm:grid-cols-12 gap-2 items-center p-2.5 rounded bg-[#0e1622] border border-[#1f3047]">
                            <div class="sm:col-span-4">
                                <input type="text" name="item_labels[]" x-model="item.label" placeholder="Label (e.g. About Us)" class="tbl-input !py-1.5 !text-xs">
                            </div>
                            <div class="sm:col-span-5">
                                <input type="text" name="item_urls[]" x-model="item.url" placeholder="URL (e.g. /katalog)" class="tbl-input !py-1.5 !text-xs font-mono">
                            </div>
                            <div class="sm:col-span-2">
                                <select name="item_targets[]" x-model="item.target" class="tbl-input !py-1.5 !text-xs">
                                    <option value="_self">Same Tab</option>
                                    <option value="_blank">New Tab</option>
                                </select>
                            </div>
                            <div class="sm:col-span-1 text-right">
                                <button type="button" @click="items.splice(idx, 1)" class="p-1.5 rounded bg-rose-600/20 text-rose-400 hover:bg-rose-600 hover:text-white text-xs">✕</button>
                            </div>
                        </div>
                    </template>
                </div>
            </div>
        </div>

        <!-- Right: Publish & Display Location -->
        <div class="lg:col-span-4 space-y-5">
            <div class="tbl-card p-5 space-y-4">
                <h2 class="text-sm font-semibold text-white border-b border-[#1f3047] pb-2.5">Publish</h2>
                <div class="flex gap-2">
                    <button type="submit" class="flex-1 py-2 rounded-[4px] bg-[#1d68c4] hover:bg-[#1755a1] text-white text-xs font-semibold transition">
                        Save &amp; Exit
                    </button>
                    <a href="{{ route('admin.menus.index') }}" class="px-3.5 py-2 rounded-[4px] bg-[#0e1622] border border-[#24354d] text-slate-300 text-xs">Cancel</a>
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-300 mb-1.5">Status</label>
                    <select name="status" class="tbl-input">
                        <option value="published" @selected(old('status', $menu->status) === 'published')>Published</option>
                        <option value="draft" @selected(old('status', $menu->status) === 'draft')>Draft</option>
                    </select>
                </div>
            </div>

            <div class="tbl-card p-5 space-y-3">
                <h2 class="text-sm font-semibold text-white border-b border-[#1f3047] pb-2.5">Display Location</h2>
                @foreach(\App\Models\Menu::LOCATIONS as $key => $label)
                    <label class="flex items-center gap-2 text-xs text-slate-300 cursor-pointer">
                        <input type="radio" name="location" value="{{ $key }}" @checked(old('location', $menu->location) === $key) class="accent-[#06b6d4]">
                        <span>{{ $label }}</span>
                    </label>
                @endforeach
            </div>
        </div>
    </div>
</form>
@endsection
