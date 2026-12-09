@extends('layouts.admin')
@section('title', 'Media Library')
@section('breadcrumb', 'Media')

@section('content')
<div class="tbl-card p-5 mb-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
    <div>
        <h1 class="text-base font-semibold text-white">Media Library</h1>
        <p class="text-xs text-slate-400">File disimpan di `storage/app/public` dan otomatis tersedia untuk Laravel Web &amp; Go API.</p>
    </div>
    <form method="POST" action="{{ route('admin.media.upload') }}" enctype="multipart/form-data" class="flex items-center gap-2">
        @csrf
        <input type="file" name="file" required class="text-xs text-slate-300 file:mr-2 file:py-1.5 file:px-3 file:rounded-[4px] file:border-0 file:bg-[#243447] file:text-slate-200">
        <button type="submit" class="px-3.5 py-1.5 rounded-[4px] bg-[#206bc4] hover:bg-[#1b5dab] text-white text-xs font-medium">Upload</button>
    </form>
</div>

<div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-5 gap-4">
    @forelse($files as $file)
        <div class="tbl-card p-2.5 flex flex-col">
            <div class="h-28 bg-[#101824] rounded flex items-center justify-center overflow-hidden mb-2">
                @if(preg_match('/\.(jpg|jpeg|png|webp|gif|svg)$/i', $file))
                    <img src="{{ asset('storage/' . $file) }}" alt="{{ basename($file) }}" class="w-full h-full object-cover">
                @else
                    <span class="text-xs text-slate-400 font-mono uppercase">{{ pathinfo($file, PATHINFO_EXTENSION) }}</span>
                @endif
            </div>
            <p class="text-[11px] text-slate-200 truncate" title="{{ $file }}">{{ basename($file) }}</p>
            <a href="{{ asset('storage/' . $file) }}" target="_blank" class="text-[10px] text-[#4299e1] hover:underline mt-0.5">Open URL ↗</a>
        </div>
    @empty
        <div class="col-span-full tbl-card p-8 text-center text-xs text-slate-500">Belum ada file di Media Library. Upload gambar pertama Anda di atas.</div>
    @endforelse
</div>
@endsection
