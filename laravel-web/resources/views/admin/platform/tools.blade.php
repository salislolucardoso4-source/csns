@extends('layouts.admin')
@section('title', 'Tools — Import / Export & Cache')
@section('breadcrumb', 'Tools')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
    <!-- Export / Import JSON (Clone Data) -->
    <div class="tbl-card p-5 space-y-4">
        <h2 class="text-sm font-semibold text-white border-b border-[#263547] pb-2.5">Import / Export Data (JSON)</h2>
        <p class="text-xs text-slate-400 leading-relaxed">
            Gunakan fitur ini untuk memindahkan/clone data CMS (Pages, Blog, Careers, Teams, FAQs, Locations, dll) dari ekspor JSON.
        </p>

        <div class="pt-1">
            <a href="{{ route('admin.tools.export-json') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-[4px] bg-[#243447] hover:bg-[#2f4259] text-white text-xs font-medium border border-[#32465e]">
                ↓ Download Export JSON
            </a>
        </div>

        <form method="POST" action="{{ route('admin.tools.import-json') }}" enctype="multipart/form-data" class="pt-3 border-t border-[#263547] space-y-3">
            @csrf
            <label class="block text-xs font-medium text-slate-300">Import File JSON</label>
            <input type="file" name="json_file" accept=".json,application/json" required class="w-full text-xs text-slate-300 file:mr-2 file:py-1.5 file:px-3 file:rounded-[4px] file:border-0 file:bg-[#243447] file:text-slate-200">
            <button type="submit" class="px-4 py-2 rounded-[4px] bg-[#206bc4] hover:bg-[#1b5dab] text-white text-xs font-semibold">
                ↑ Import &amp; Sinkronkan Data
            </button>
        </form>
    </div>

    <!-- Cache Management -->
    <div class="tbl-card p-5 space-y-4">
        <h2 class="text-sm font-semibold text-white border-b border-[#263547] pb-2.5">Cache Management</h2>
        <p class="text-xs text-slate-400">Bersihkan cache aplikasi dan compiled Blade views jika ada perubahan konfigurasi atau template.</p>
        <form method="POST" action="{{ route('admin.tools.cache-clear') }}">
            @csrf
            <button type="submit" class="px-4 py-2 rounded-[4px] bg-amber-600 hover:bg-amber-700 text-white text-xs font-semibold">
                Clear Application &amp; View Cache
            </button>
        </form>
    </div>
</div>
@endsection
