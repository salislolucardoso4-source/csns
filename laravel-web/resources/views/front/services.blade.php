@extends('layouts.public')
@section('title', 'Our Services — 5 Business Pillars')

@section('content')
<section class="bg-[#eff6ff] border-b border-blue-100 py-14">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <p class="text-[#f97316] font-bold text-xs uppercase tracking-widest">Company / Services</p>
        <h1 class="mt-2 text-3xl sm:text-4xl font-extrabold text-slate-900">Our Services (5 Core Pillars)</h1>
        <p class="mt-2 text-sm text-slate-600 max-w-2xl">End-to-end enterprise solutions covering Software Development, Network Engineering, IT Supplies, Ready-to-Use Software, and IT Consulting.</p>
    </div>
</section>

<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-16">
        @foreach($services as $service)
            <div class="rounded-2xl border border-slate-200 bg-white p-6 hover:border-[#f97316] hover:shadow-lg transition flex flex-col">
                <span class="text-xs font-bold uppercase text-cyan-700">{{ str_replace('_', ' ', $service->pillar) }}</span>
                <h2 class="mt-2 text-xl font-bold text-slate-900">{{ $service->name }}</h2>
                <p class="mt-2 text-sm text-slate-600 flex-1">{{ $service->short_description }}</p>
                <a href="{{ route('front.service.show', $service->slug) }}" class="mt-5 text-sm font-bold text-[#f97316] hover:underline">View Details &amp; Workflow →</a>
            </div>
        @endforeach
    </div>

    <h2 class="text-2xl font-extrabold text-slate-900 mb-6">Case Studies &amp; Portfolios</h2>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        @foreach($portfolios as $p)
            <div class="rounded-2xl border border-slate-200 bg-white p-6">
                <span class="text-xs font-bold text-[#f97316] uppercase">{{ $p->industry }} • {{ $p->client_name }}</span>
                <h3 class="mt-1 text-lg font-bold text-slate-900">{{ $p->title }}</h3>
                <p class="mt-2 text-sm text-slate-600">{{ $p->summary }}</p>
            </div>
        @endforeach
    </div>
</section>
@endsection
