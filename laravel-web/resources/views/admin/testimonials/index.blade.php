@extends('layouts.admin')
@section('title', 'Testimonials')
@section('breadcrumb', 'Testimonials')

@section('content')
<div class="tbl-card overflow-hidden">
    <div class="p-4 border-b border-[#263547] flex items-center justify-between gap-3">
        <h2 class="text-sm font-semibold text-white">Client Testimonials</h2>
        <div class="flex items-center gap-2">
            <a href="{{ route('admin.testimonials.create') }}" class="px-3.5 py-1.5 rounded-[4px] bg-[#206bc4] hover:bg-[#1b5dab] text-white text-xs font-medium transition">+ Create</a>
            <a href="{{ route('admin.testimonials.index') }}" class="px-3 py-1.5 rounded-[4px] bg-[#101824] border border-[#263547] text-slate-300 hover:text-white text-xs">↻ Reload</a>
        </div>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-xs text-left">
            <thead class="bg-[#1d2b3a] text-slate-300 uppercase text-[11px] border-b border-[#263547]">
                <tr>
                    <th class="px-4 py-3">Client</th>
                    <th class="px-4 py-3">Quote</th>
                    <th class="px-4 py-3">Rating</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3 text-right">Operations</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#243244]">
                @forelse($testimonials as $item)
                    <tr class="hover:bg-[#1c2938] transition">
                        <td class="px-4 py-3">
                            <a href="{{ route('admin.testimonials.edit', $item) }}" class="font-semibold text-white hover:text-[#4299e1]">{{ $item->client_name }}</a>
                            <p class="text-[11px] text-slate-400">{{ $item->client_position }} • {{ $item->company_name }}</p>
                        </td>
                        <td class="px-4 py-3 text-slate-300 max-w-md"><span class="line-clamp-2">"{{ $item->quote }}"</span></td>
                        <td class="px-4 py-3 text-amber-400">{{ str_repeat('★', $item->rating) }}</td>
                        <td class="px-4 py-3">
                            <span class="px-2 py-0.5 rounded border text-[11px] font-medium {{ $item->is_active ? 'bg-emerald-500/15 text-emerald-300 border-emerald-500/30' : 'bg-slate-600/20 text-slate-400 border-slate-600/30' }}">
                                {{ $item->is_active ? 'Published' : 'Draft' }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-right whitespace-nowrap">
                            <div class="inline-flex items-center gap-1.5">
                                <a href="{{ route('admin.testimonials.edit', $item) }}" class="p-1.5 rounded-[4px] bg-[#206bc4] hover:bg-[#1b5dab] text-white" title="Edit">
                                    <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M7 7h-1a2 2 0 0 0 -2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2 -2v-1"/><path d="M20.385 6.585a2.1 2.1 0 0 0 -2.97 -2.97l-8.415 8.385v3h3l8.385 -8.415z"/></svg>
                                </a>
                                <form method="POST" action="{{ route('admin.testimonials.destroy', $item) }}" class="inline" onsubmit="return confirm('Hapus testimoni ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="p-1.5 rounded-[4px] bg-rose-600 hover:bg-rose-700 text-white" title="Delete">
                                        <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 7l16 0"/><path d="M10 11l0 6"/><path d="M14 11l0 6"/><path d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2l1 -12"/><path d="M9 7v-3a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v3"/></svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-4 py-8 text-center text-slate-500">No testimonials found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($testimonials->hasPages())<div class="px-4 py-3 border-t border-[#263547]">{{ $testimonials->links() }}</div>@endif
</div>
@endsection
