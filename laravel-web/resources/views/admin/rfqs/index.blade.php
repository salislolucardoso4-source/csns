@extends('layouts.admin')
@section('title', 'RFQ & Leads')
@section('breadcrumb', 'RFQ & Leads')

@section('content')
<div class="tbl-card overflow-hidden">
    <div class="p-4 border-b border-[#263547] flex flex-col lg:flex-row lg:items-center justify-between gap-3">
        <form method="GET" class="flex flex-wrap items-center gap-2">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search ref code, name, company..."
                   class="tbl-input !w-64 !py-1.5 !text-xs">
            <select name="status" class="tbl-input !w-40 !py-1.5 !text-xs">
                <option value="">All Status</option>
                @foreach($statuses as $key => $label)
                    <option value="{{ $key }}" @selected(request('status') === $key)>{{ $label }}</option>
                @endforeach
            </select>
            <button type="submit" class="px-3 py-1.5 rounded-[4px] bg-[#243447] hover:bg-[#2f4259] text-xs font-medium text-white border border-[#32465e]">Filter</button>
            @if(request()->hasAny(['search', 'status']))
                <a href="{{ route('admin.rfqs.index') }}" class="px-2 py-1.5 text-xs text-slate-400 hover:text-white">Reset</a>
            @endif
        </form>
        <a href="{{ route('admin.rfqs.index') }}" class="px-3 py-1.5 rounded-[4px] bg-[#101824] border border-[#263547] text-slate-300 hover:text-white text-xs self-start lg:self-auto">↻ Reload</a>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-xs text-left">
            <thead class="bg-[#1d2b3a] text-slate-300 uppercase text-[11px] border-b border-[#263547]">
                <tr>
                    <th class="px-4 py-3">Ref Code</th>
                    <th class="px-4 py-3">Customer / Company</th>
                    <th class="px-4 py-3">Item / Service</th>
                    <th class="px-4 py-3">PIC Sales</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3 text-right">Operations</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#243244]">
                @forelse($rfqs as $rfq)
                    <tr class="hover:bg-[#1c2938] transition">
                        <td class="px-4 py-3 font-mono font-semibold text-[#4299e1]">{{ $rfq->reference_code }}</td>
                        <td class="px-4 py-3">
                            <p class="font-semibold text-white">{{ $rfq->customer_name }}</p>
                            <p class="text-[11px] text-slate-400">{{ $rfq->company_name ?? '-' }} • {{ $rfq->phone_whatsapp }}</p>
                        </td>
                        <td class="px-4 py-3">
                            <p class="text-slate-200">{{ $rfq->product?->name ?? $rfq->service?->name ?? 'Konsultasi Umum' }}</p>
                            <p class="text-[11px] text-slate-400">Qty: {{ $rfq->quantity }} • Budget: {{ $rfq->budget_range ?? '-' }}</p>
                        </td>
                        <td class="px-4 py-3 text-slate-400">{{ $rfq->assignee?->name ?? 'Unassigned' }}</td>
                        <td class="px-4 py-3">
                            @php
                                $badge = match($rfq->status) {
                                    'pending' => 'bg-amber-500/15 text-amber-300 border-amber-500/30',
                                    'contacted' => 'bg-sky-500/15 text-sky-300 border-sky-500/30',
                                    'proposal_sent' => 'bg-indigo-500/15 text-indigo-300 border-indigo-500/30',
                                    'closed' => 'bg-emerald-500/15 text-emerald-300 border-emerald-500/30',
                                    default => 'bg-rose-500/15 text-rose-300 border-rose-500/30',
                                };
                            @endphp
                            <span class="px-2 py-0.5 rounded border text-[11px] font-medium {{ $badge }}">{{ $statuses[$rfq->status] ?? $rfq->status }}</span>
                        </td>
                        <td class="px-4 py-3 text-right">
                            <a href="{{ route('admin.rfqs.show', $rfq) }}" class="inline-flex items-center gap-1 px-3 py-1.5 rounded-[4px] bg-[#206bc4] hover:bg-[#1b5dab] text-white text-xs font-medium">
                                Manage →
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-4 py-8 text-center text-slate-500">No RFQ inquiries found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($rfqs->hasPages())<div class="px-4 py-3 border-t border-[#263547]">{{ $rfqs->links() }}</div>@endif
</div>
@endsection
