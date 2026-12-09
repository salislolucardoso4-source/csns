@extends('layouts.admin')
@section('title', $config['label'])
@section('breadcrumb', $config['label'])

@section('content')
<div class="tbl-card overflow-hidden">
    <div class="p-4 border-b border-[#263547] flex flex-col lg:flex-row lg:items-center justify-between gap-3">
        <form method="GET" class="flex flex-wrap items-center gap-2">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search {{ strtolower($config['label']) }}..."
                   class="tbl-input !w-56 !py-1.5 !text-xs">
            <select name="status" class="tbl-input !w-36 !py-1.5 !text-xs">
                <option value="">All Status</option>
                <option value="published" @selected(request('status') === 'published')>Published</option>
                <option value="draft" @selected(request('status') === 'draft')>Draft</option>
            </select>
            <button type="submit" class="px-3 py-1.5 rounded-[4px] bg-[#243447] hover:bg-[#2f4259] text-xs font-medium text-white border border-[#32465e]">Filter</button>
        </form>

        <div class="flex items-center gap-2">
            <a href="{{ route('admin.cms.create', $module) }}" class="px-3.5 py-1.5 rounded-[4px] bg-[#206bc4] hover:bg-[#1b5dab] text-white text-xs font-medium transition">+ Create</a>
            <a href="{{ route('admin.cms.index', $module) }}" class="px-3 py-1.5 rounded-[4px] bg-[#101824] border border-[#263547] text-slate-300 hover:text-white text-xs">↻ Reload</a>
        </div>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-xs text-left">
            <thead class="bg-[#1d2b3a] text-slate-300 uppercase text-[11px] border-b border-[#263547]">
                <tr>
                    <th class="px-4 py-3 w-14">ID</th>
                    <th class="px-4 py-3">Title</th>
                    <th class="px-4 py-3">{{ $config['subtitle_label'] }}</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3">Updated</th>
                    <th class="px-4 py-3 text-right">Operations</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#243244]">
                @forelse($records as $record)
                    <tr class="hover:bg-[#1c2938] transition">
                        <td class="px-4 py-3 font-mono text-slate-400">{{ $record->id }}</td>
                        <td class="px-4 py-3">
                            <a href="{{ route('admin.cms.edit', [$module, $record]) }}" class="font-semibold text-white hover:text-[#4299e1]">{{ $record->title }}</a>
                            @if($record->slug)<p class="text-[11px] text-slate-500">/{{ $record->slug }}</p>@endif
                        </td>
                        <td class="px-4 py-3 text-slate-300">{{ $record->subtitle ?? '-' }}</td>
                        <td class="px-4 py-3">
                            <span class="px-2 py-0.5 rounded border text-[11px] font-medium {{ $record->status === 'published' ? 'bg-emerald-500/15 text-emerald-300 border-emerald-500/30' : 'bg-slate-600/20 text-slate-400 border-slate-600/30' }}">
                                {{ ucfirst($record->status) }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-slate-400">{{ $record->updated_at->format('d M Y') }}</td>
                        <td class="px-4 py-3 text-right whitespace-nowrap">
                            <div class="inline-flex items-center gap-1.5">
                                <a href="{{ route('admin.cms.edit', [$module, $record]) }}" class="p-1.5 rounded-[4px] bg-[#206bc4] hover:bg-[#1b5dab] text-white" title="Edit">
                                    <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M7 7h-1a2 2 0 0 0 -2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2 -2v-1"/><path d="M20.385 6.585a2.1 2.1 0 0 0 -2.97 -2.97l-8.415 8.385v3h3l8.385 -8.415z"/></svg>
                                </a>
                                <form method="POST" action="{{ route('admin.cms.destroy', [$module, $record]) }}" class="inline" onsubmit="return confirm('Hapus data ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="p-1.5 rounded-[4px] bg-rose-600 hover:bg-rose-700 text-white" title="Delete">
                                        <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 7l16 0"/><path d="M10 11l0 6"/><path d="M14 11l0 6"/><path d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2l1 -12"/><path d="M9 7v-3a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v3"/></svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-4 py-8 text-center text-slate-500">Belum ada data pada modul {{ $config['label'] }}.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($records->hasPages())<div class="px-4 py-3 border-t border-[#263547]">{{ $records->links() }}</div>@endif
</div>
@endsection
