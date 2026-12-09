@extends('layouts.admin')
@section('title', 'Dashboard')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
    <div>
        <h1 class="text-xl font-bold text-white">{{ __('app.admin.dashboard_overview') }}</h1>
        <p class="text-xs text-slate-400 mt-0.5">Ringkasan Katalog IT, 5 Pilar Layanan, dan RFQ Leads (Shared MySQL + Go API).</p>
    </div>
    <div class="flex gap-2">
        @if(auth()->user()?->hasRole('super_admin', 'editor'))
            <a href="{{ route('admin.products.create') }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-[4px] bg-[#206bc4] hover:bg-[#1b5dab] text-white text-xs font-medium transition">
                <span>{{ __('app.admin.create_product') }}</span>
            </a>
        @endif
    </div>
</div>

<!-- Eye-Catching Cyber Tech KPI Stat Cards -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    <div class="tbl-card p-5 border-t-2 border-t-[#06b6d4] hover:border-[#06b6d4]/60 transition">
        <p class="text-[11px] uppercase tracking-wider font-semibold text-cyan-400">{{ __('app.admin.total_products') }}</p>
        <p class="text-3xl font-extrabold text-white mt-1.5">{{ $stats['total_products'] }}</p>
        <p class="text-xs text-slate-400 mt-1">{{ $stats['hardware_count'] }} Hardware • {{ $stats['software_count'] }} Software</p>
    </div>
    <div class="tbl-card p-5 border-t-2 border-t-[#f97316] hover:border-[#f97316]/60 transition">
        <p class="text-[11px] uppercase tracking-wider font-semibold text-orange-400">{{ __('app.admin.pending_rfqs') }}</p>
        <p class="text-3xl font-extrabold text-orange-400 mt-1.5">{{ $stats['rfq_pending'] }}</p>
        <p class="text-xs text-slate-400 mt-1">Menunggu follow-up sales</p>
    </div>
    <div class="tbl-card p-5 border-t-2 border-t-[#3b82f6] hover:border-[#3b82f6]/60 transition">
        <p class="text-[11px] uppercase tracking-wider font-semibold text-blue-400">{{ __('app.admin.total_leads') }}</p>
        <p class="text-3xl font-extrabold text-white mt-1.5">{{ $stats['rfq_total'] }}</p>
        <p class="text-xs text-slate-400 mt-1">{{ $stats['active_services'] }} Layanan Aktif</p>
    </div>
    <div class="tbl-card p-5 border-t-2 border-t-[#10b981] hover:border-[#10b981]/60 transition">
        <p class="text-[11px] uppercase tracking-wider font-semibold text-emerald-400">{{ __('app.admin.closed_deals') }}</p>
        <p class="text-3xl font-extrabold text-emerald-400 mt-1.5">{{ $stats['rfq_closed'] }}</p>
        <p class="text-xs text-slate-400 mt-1">Penawaran berhasil deal</p>
    </div>
</div>

<!-- Recent RFQs Table -->
<div class="tbl-card overflow-hidden">
    <div class="px-5 py-3.5 border-b border-[#263547] flex items-center justify-between">
        <h2 class="text-sm font-semibold text-white">{{ __('app.admin.recent_rfqs') }}</h2>
        <a href="{{ route('admin.rfqs.index') }}" class="text-xs text-[#4299e1] hover:underline">{{ __('app.admin.view_all') }}</a>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-xs text-left">
            <thead class="bg-[#1d2b3a] text-slate-300 uppercase text-[11px] border-b border-[#263547]">
                <tr>
                    <th class="px-5 py-3">Ref Code</th>
                    <th class="px-5 py-3">Customer / Company</th>
                    <th class="px-5 py-3">Product / Service</th>
                    <th class="px-5 py-3">Status</th>
                    <th class="px-5 py-3 text-right">Date</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#243244]">
                @forelse($latestRfqs as $rfq)
                    <tr class="hover:bg-[#1c2938] transition">
                        <td class="px-5 py-3 font-mono font-semibold">
                            <a href="{{ route('admin.rfqs.show', $rfq) }}" class="text-[#4299e1] hover:underline">{{ $rfq->reference_code }}</a>
                        </td>
                        <td class="px-5 py-3">
                            <div class="font-medium text-white">{{ $rfq->customer_name }}</div>
                            <div class="text-slate-400">{{ $rfq->company_name ?? '-' }}</div>
                        </td>
                        <td class="px-5 py-3 text-slate-300">{{ $rfq->product?->name ?? $rfq->service?->name ?? 'Konsultasi Umum' }}</td>
                        <td class="px-5 py-3">
                            @php
                                $badge = match($rfq->status) {
                                    'pending' => 'bg-amber-500/15 text-amber-300 border-amber-500/30',
                                    'contacted' => 'bg-sky-500/15 text-sky-300 border-sky-500/30',
                                    'proposal_sent' => 'bg-indigo-500/15 text-indigo-300 border-indigo-500/30',
                                    'closed' => 'bg-emerald-500/15 text-emerald-300 border-emerald-500/30',
                                    default => 'bg-rose-500/15 text-rose-300 border-rose-500/30',
                                };
                            @endphp
                            <span class="px-2 py-0.5 rounded border text-[11px] font-medium {{ $badge }}">
                                {{ \App\Models\RfqInquiry::STATUSES[$rfq->status] ?? $rfq->status }}
                            </span>
                        </td>
                        <td class="px-5 py-3 text-right text-slate-400">{{ $rfq->created_at->format('d M Y H:i') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-5 py-8 text-center text-slate-500">Belum ada RFQ masuk.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
