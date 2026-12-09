@extends('layouts.public')
@section('title', $product->meta_title ?? $product->name)
@section('meta_description', $product->meta_description ?? $product->short_description)

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12"
     x-data="rfqModal({ inquiryType: 'product', productId: {{ $product->id }} })">
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-10">
        <div class="rounded-2xl bg-slate-900 overflow-hidden border border-slate-200 aspect-video flex items-center justify-center">
            @if($product->thumbnail)
                <img src="{{ asset('storage/' . $product->thumbnail) }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
            @else
                <span class="text-slate-500 text-sm">Preview Produk</span>
            @endif
        </div>

        <div>
            <span class="px-3 py-1 rounded-full text-xs font-semibold bg-cyan-50 text-cyan-700 border border-cyan-200">
                {{ $product->category->name }} • {{ strtoupper($product->product_type) }}
            </span>
            <h1 class="mt-3 text-3xl font-extrabold text-slate-900">{{ $product->name }}</h1>
            <p class="mt-2 text-sm text-slate-500">SKU: {{ $product->sku ?? '-' }} • Brand: {{ $product->brand ?? '-' }}</p>

            <div class="mt-5 p-4 rounded-xl bg-slate-50 border border-slate-200">
                @if($product->show_price)
                    <p class="text-3xl font-extrabold text-slate-900">
                        Rp {{ number_format($product->discount_price ?? $product->price, 0, ',', '.') }}
                        <span class="text-sm font-normal text-slate-500">{{ $product->billing_cycle }}</span>
                    </p>
                @else
                    <p class="text-xl font-bold text-slate-900">Custom Pricing (Request Quotation)</p>
                @endif
            </div>

            <p class="mt-5 text-slate-600 leading-relaxed">{{ $product->description ?? $product->short_description }}</p>

            <div class="mt-7 flex flex-wrap gap-3">
                <button @click="open = true" class="px-6 py-3 rounded-xl bg-slate-900 hover:bg-cyan-600 text-white font-semibold text-sm transition">Request Quotation (RFQ)</button>
                <a href="https://wa.me/{{ config('services.company.whatsapp', '6281200000001') }}?text={{ urlencode("Hello sales team, I am interested in {$product->name} (SKU: {$product->sku}). Please share quotation details.") }}"
                   target="_blank"
                   class="px-6 py-3 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-semibold text-sm transition">Order via WhatsApp</a>
                @if($product->demo_url)
                    <a href="{{ $product->demo_url }}" target="_blank" class="px-5 py-3 rounded-xl border border-cyan-500 text-cyan-700 hover:bg-cyan-50 font-semibold text-sm transition">Live App Demo ↗</a>
                @endif
            </div>
        </div>
    </div>

    <div class="mt-12 grid grid-cols-1 lg:grid-cols-2 gap-8">
        @if($product->specifications)
            <div class="bg-white rounded-2xl border border-slate-200 p-6">
                <h2 class="text-lg font-bold text-slate-900 mb-4">Technical Specifications</h2>
                <dl class="divide-y divide-slate-100 text-sm">
                    @foreach($product->specifications as $key => $val)
                        <div class="py-2.5 flex justify-between gap-4">
                            <dt class="text-slate-500">{{ $key }}</dt>
                            <dd class="font-medium text-slate-900 text-right">{{ $val }}</dd>
                        </div>
                    @endforeach
                </dl>
            </div>
        @endif

        @if($product->features)
            <div class="bg-white rounded-2xl border border-slate-200 p-6">
                <h2 class="text-lg font-bold text-slate-900 mb-4">Key Features &amp; Benefits</h2>
                <ul class="space-y-2.5 text-sm text-slate-700">
                    @foreach($product->features as $feat)
                        <li class="flex items-start gap-2"><span class="text-cyan-600 font-bold">✓</span><span>{{ $feat }}</span></li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>

    <div x-show="open" x-cloak class="fixed inset-0 z-50 bg-slate-950/70 flex items-center justify-center p-4">
        <div @click.away="open = false" class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-2xl">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-bold text-slate-900">Request Official Quotation (RFQ)</h3>
                <button @click="open = false" class="text-slate-400 hover:text-slate-700">✕</button>
            </div>

            <template x-if="successCode">
                <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm">
                    <p class="font-bold">RFQ Submitted Successfully!</p>
                    <p class="mt-1">Your Reference Code: <span class="font-mono font-bold" x-text="successCode"></span></p>
                    <p class="mt-1">Our sales team will contact you shortly via WhatsApp or Email.</p>
                </div>
            </template>

            <form x-show="!successCode" @submit.prevent="submitRfq" class="space-y-3 text-sm">
                <div x-show="errorMsg" class="p-3 rounded-lg bg-rose-50 text-rose-700 text-xs" x-text="errorMsg"></div>
                <div class="grid grid-cols-2 gap-3">
                    <input type="text" x-model="form.customer_name" required placeholder="Full Name *" class="rounded-lg border border-slate-300 px-3 py-2">
                    <input type="text" x-model="form.company_name" placeholder="Company Name" class="rounded-lg border border-slate-300 px-3 py-2">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <input type="email" x-model="form.email" required placeholder="Work Email *" class="rounded-lg border border-slate-300 px-3 py-2">
                    <input type="text" x-model="form.phone_whatsapp" required placeholder="WhatsApp Number *" class="rounded-lg border border-slate-300 px-3 py-2">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <input type="number" min="1" x-model.number="form.quantity" placeholder="Quantity" class="rounded-lg border border-slate-300 px-3 py-2">
                    <input type="text" x-model="form.budget_range" placeholder="Estimated Budget (Optional)" class="rounded-lg border border-slate-300 px-3 py-2">
                </div>
                <textarea x-model="form.message" required rows="3" placeholder="Describe your requirements, delivery location, or preferred demo schedule *" class="w-full rounded-lg border border-slate-300 px-3 py-2"></textarea>
                <button type="submit" :disabled="submitting" class="w-full py-2.5 rounded-xl bg-cyan-600 hover:bg-cyan-700 text-white font-semibold disabled:opacity-50">
                    <span x-text="submitting ? 'Submitting...' : 'Submit Quotation Request'"></span>
                </button>
            </form>
        </div>
    </div>
</div>

<script>
function rfqModal({ inquiryType, productId = null, serviceId = null }) {
    return {
        open: false,
        submitting: false,
        errorMsg: '',
        successCode: '',
        form: {
            inquiry_type: inquiryType,
            product_id: productId,
            service_id: serviceId,
            customer_name: '',
            company_name: '',
            email: '',
            phone_whatsapp: '',
            quantity: 1,
            budget_range: '',
            message: '',
            source: 'web',
        },
        async submitRfq() {
            this.submitting = true;
            this.errorMsg = '';
            try {
                const res = await fetch(`${window.APP_CONFIG.goApiUrl}/rfq`, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                    body: JSON.stringify(this.form),
                });
                const json = await res.json();
                if (!res.ok) {
                    this.errorMsg = json.message || 'Failed to submit RFQ. Please check your input and try again.';
                    return;
                }
                this.successCode = json.data.reference_code;
            } catch (e) {
                this.errorMsg = 'Unable to connect to the API server. Please contact us via WhatsApp.';
            } finally {
                this.submitting = false;
            }
        }
    };
}
</script>
@endsection
