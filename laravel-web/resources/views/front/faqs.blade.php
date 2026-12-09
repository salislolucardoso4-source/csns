@extends('layouts.public')
@section('title', 'Help Center & FAQs')

@section('content')
<section class="bg-[#eff6ff] border-b border-blue-100 py-14">
    <div class="max-w-4xl mx-auto px-4">
        <p class="text-[#f97316] font-bold text-xs uppercase tracking-widest">Help Center</p>
        <h1 class="mt-2 text-3xl sm:text-4xl font-extrabold text-slate-900">Frequently Asked Questions</h1>
    </div>
</section>

<section class="max-w-4xl mx-auto px-4 py-14 space-y-3" x-data="{ openIdx: 0 }">
    @foreach($faqs as $i => $faq)
        <div class="rounded-2xl border border-slate-200 bg-white overflow-hidden">
            <button type="button" @click="openIdx = openIdx === {{ $i }} ? null : {{ $i }}"
                    class="w-full px-6 py-4 text-left flex items-center justify-between gap-4 font-bold text-slate-900 text-sm hover:bg-slate-50">
                <span>{{ $faq->title }}</span>
                <span class="text-[#f97316] text-lg" x-text="openIdx === {{ $i }} ? '−' : '+'"></span>
            </button>
            <div x-show="openIdx === {{ $i }}" x-cloak class="px-6 pb-5 text-sm text-slate-600 leading-relaxed border-t border-slate-100 pt-3">
                {{ $faq->content }}
            </div>
        </div>
    @endforeach
</section>
@endsection
