@extends('layouts.admin')
@section('title', 'Plugins')
@section('breadcrumb', 'Plugins')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    @foreach($plugins as $plugin)
        <div class="tbl-card p-5 flex items-start justify-between gap-4">
            <div>
                <h2 class="text-sm font-semibold text-white">{{ $plugin['name'] }}</h2>
                <p class="text-xs text-slate-400 mt-1">{{ $plugin['desc'] }}</p>
                <p class="text-[11px] text-slate-500 mt-2">Version {{ $plugin['version'] }}</p>
            </div>
            <span class="px-2.5 py-1 rounded border bg-emerald-500/15 text-emerald-300 border-emerald-500/30 text-[11px] font-medium shrink-0">{{ $plugin['status'] }}</span>
        </div>
    @endforeach
</div>
@endsection
