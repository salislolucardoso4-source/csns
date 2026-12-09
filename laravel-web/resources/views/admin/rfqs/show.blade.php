@extends('layouts.admin')
@section('title', 'RFQ ' . $rfq->reference_code)
@section('breadcrumb', 'RFQ & Leads / ' . $rfq->reference_code)

@section('content')
<div class="flex flex-wrap items-center justify-between gap-4 mb-5">
    <div>
        <h1 class="text-xl font-bold text-white font-mono">{{ $rfq->reference_code }}</h1>
        <p class="text-xs text-slate-400 mt-0.5">Submitted on {{ $rfq->created_at->format('d M Y, H:i') }} via {{ strtoupper($rfq->source) }}</p>
    </div>
    <div class="flex gap-2">
        <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $rfq->phone_whatsapp) }}?text={{ urlencode("Halo {$rfq->customer_name}, kami dari tim sales menindaklanjuti RFQ {$rfq->reference_code}.") }}"
           target="_blank"
           class="px-3.5 py-2 rounded-[4px] bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold transition">
            Chat WhatsApp ↗
        </a>
        <a href="{{ route('admin.rfqs.index') }}" class="px-3.5 py-2 rounded-[4px] bg-[#182433] border border-[#263547] text-slate-300 text-xs">← Back</a>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">
    <div class="lg:col-span-8 tbl-card p-5 space-y-5">
        <h2 class="text-sm font-semibold text-white border-b border-[#263547] pb-2.5">Inquiry Details</h2>
        <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
            <div><dt class="text-slate-400 mb-0.5">Customer Name</dt><dd class="font-semibold text-white">{{ $rfq->customer_name }}</dd></div>
            <div><dt class="text-slate-400 mb-0.5">Company</dt><dd class="font-semibold text-white">{{ $rfq->company_name ?? '-' }}</dd></div>
            <div><dt class="text-slate-400 mb-0.5">Email</dt><dd class="font-semibold text-white">{{ $rfq->email }}</dd></div>
            <div><dt class="text-slate-400 mb-0.5">WhatsApp</dt><dd class="font-semibold text-white">{{ $rfq->phone_whatsapp }}</dd></div>
            <div><dt class="text-slate-400 mb-0.5">Product / Service</dt><dd class="font-semibold text-[#4299e1]">{{ $rfq->product?->name ?? $rfq->service?->name ?? 'Konsultasi Umum' }}</dd></div>
            <div><dt class="text-slate-400 mb-0.5">Qty &amp; Budget Range</dt><dd class="font-semibold text-white">{{ $rfq->quantity }} unit • {{ $rfq->budget_range ?? '-' }}</dd></div>
        </dl>
        <div>
            <p class="text-[11px] uppercase font-semibold text-slate-400 mb-1.5">Customer Message</p>
            <div class="p-4 rounded-[4px] bg-[#101824] border border-[#263547] text-xs text-slate-200 leading-relaxed whitespace-pre-line">{{ $rfq->message }}</div>
        </div>
    </div>

    <div class="lg:col-span-4 tbl-card p-5">
        <h2 class="text-sm font-semibold text-white border-b border-[#263547] pb-2.5 mb-4">Sales Follow-Up</h2>
        <form method="POST" action="{{ route('admin.rfqs.update-status', $rfq) }}" class="space-y-4 text-xs">
            @csrf @method('PATCH')
            <div>
                <label class="block font-medium text-slate-300 mb-1.5">Status</label>
                <select name="status" class="tbl-input">
                    @foreach($statuses as $key => $label)
                        <option value="{{ $key }}" @selected($rfq->status === $key)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block font-medium text-slate-300 mb-1.5">Assign to Sales PIC</label>
                <select name="assigned_to" class="tbl-input">
                    <option value="">-- Unassigned --</option>
                    @foreach($salesUsers as $sales)
                        <option value="{{ $sales->id }}" @selected($rfq->assigned_to === $sales->id)>{{ $sales->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block font-medium text-slate-300 mb-1.5">Internal Notes</label>
                <textarea name="admin_notes" rows="4" class="tbl-input">{{ old('admin_notes', $rfq->admin_notes) }}</textarea>
            </div>
            <label class="flex items-center gap-2 text-slate-300">
                <input type="checkbox" name="notify_customer" value="1" class="accent-[#206bc4]">
                <span>Send SMTP email update to customer</span>
            </label>
            <button type="submit" class="w-full py-2.5 rounded-[4px] bg-[#206bc4] hover:bg-[#1b5dab] text-white font-semibold transition">
                Save Changes
            </button>
        </form>
    </div>
</div>
@endsection
