@extends('layouts.public')
@section('title', __('app.consult.title'))

@section('content')
<div class="bg-[#0b1320] text-white py-14">
    <div class="max-w-3xl mx-auto px-4 text-center">
        <h1 class="text-3xl font-extrabold">{{ __('app.consult.title') }}</h1>
        <p class="mt-2 text-slate-300 text-sm">{{ __('app.consult.subtitle') }}</p>
    </div>
</div>

<div class="max-w-2xl mx-auto px-4 py-12"
     x-data="{
        submitting: false,
        errorMsg: '',
        successCode: '',
        form: { inquiry_type: 'service', service_id: '', customer_name: '', company_name: '', email: '', phone_whatsapp: '', quantity: 1, budget_range: '', message: '', source: 'web' },
        async submit() {
            this.submitting = true;
            this.errorMsg = '';
            const payload = { ...this.form, service_id: this.form.service_id ? Number(this.form.service_id) : null };
            try {
                const res = await fetch(`${window.APP_CONFIG.goApiUrl}/rfq`, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                    body: JSON.stringify(payload),
                });
                const json = await res.json();
                if (!res.ok) {
                    this.errorMsg = json.message || 'Validasi gagal, periksa kembali isian Anda.';
                    return;
                }
                this.successCode = json.data.reference_code;
            } catch {
                this.errorMsg = 'Gagal terhubung ke Go API Server.';
            } finally {
                this.submitting = false;
            }
        }
     }">

    <template x-if="successCode">
        <div class="p-6 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-900">
            <h2 class="text-lg font-bold">Permintaan Konsultasi Terkirim!</h2>
            <p class="mt-2 text-sm">Kode Referensi: <span class="font-mono font-bold" x-text="successCode"></span></p>
            <p class="mt-1 text-sm">Tim kami akan menghubungi Anda maksimal 1x24 jam kerja.</p>
        </div>
    </template>

    <form x-show="!successCode" @submit.prevent="submit" class="bg-white rounded-2xl border border-slate-200 p-8 shadow-sm space-y-4 text-sm">
        <div x-show="errorMsg" class="p-3 rounded-lg bg-rose-50 text-rose-700 text-xs" x-text="errorMsg"></div>

        <div>
            <label class="block font-medium mb-1">{{ __('app.consult.select_service') }}</label>
            <select x-model="form.service_id" class="w-full rounded-xl border border-slate-300 px-3 py-2.5">
                <option value="">{{ __('app.consult.general_option') }}</option>
                @foreach($services as $svc)
                    <option value="{{ $svc->id }}">{{ $svc->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <input type="text" x-model="form.customer_name" required placeholder="Nama Lengkap *" class="rounded-xl border border-slate-300 px-3 py-2.5">
            <input type="text" x-model="form.company_name" placeholder="Nama Perusahaan / Instansi" class="rounded-xl border border-slate-300 px-3 py-2.5">
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <input type="email" x-model="form.email" required placeholder="Email Kantor *" class="rounded-xl border border-slate-300 px-3 py-2.5">
            <input type="text" x-model="form.phone_whatsapp" required placeholder="WhatsApp (628...) *" class="rounded-xl border border-slate-300 px-3 py-2.5">
        </div>

        <input type="text" x-model="form.budget_range" placeholder="Estimasi Anggaran (misal: 25 - 50 Juta)" class="w-full rounded-xl border border-slate-300 px-3 py-2.5">
        <textarea x-model="form.message" required rows="4" placeholder="Ceritakan kebutuhan sistem, infrastruktur, atau perangkat yang Anda cari *" class="w-full rounded-xl border border-slate-300 px-3 py-2.5"></textarea>

        <button type="submit" :disabled="submitting" class="w-full py-3 rounded-xl bg-gradient-to-r from-[#06b6d4] to-[#2563eb] hover:from-[#22d3ee] hover:to-[#3b82f6] text-white font-semibold transition disabled:opacity-50">
            <span x-text="submitting ? '{{ __('app.consult.submitting') }}' : '{{ __('app.consult.submit') }}'"></span>
        </button>
    </form>
</div>
@endsection
