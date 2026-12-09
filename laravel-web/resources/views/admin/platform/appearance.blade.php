@extends('layouts.admin')
@section('title', 'Appearance')
@section('breadcrumb', 'Appearance')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-2 gap-5">
    <div class="tbl-card p-5 space-y-2">
        <h2 class="text-sm font-semibold text-white">Active Admin Theme</h2>
        <p class="text-xs text-slate-400">Botble / Tabler Dark UI (`#151f2c` / `#29323e`, Primary `#206bc4`).</p>
        <span class="inline-block px-2 py-0.5 rounded bg-emerald-500/15 text-emerald-300 text-[11px]">Active</span>
    </div>
    <div class="tbl-card p-5 space-y-2">
        <h2 class="text-sm font-semibold text-white">Active Public Theme</h2>
        <p class="text-xs text-slate-400">Corporate Tech (Navy Blue, Slate, White, Cyan Accent) terhubung ke Go Fiber API.</p>
        <a href="{{ route('admin.settings.edit') }}" class="inline-block text-xs text-[#4299e1] hover:underline">Ubah Logo &amp; Identitas di Settings →</a>
    </div>
</div>
@endsection
