@extends('layouts.public')
@section('title', $service->name . ' — NusaTech Solutions')
@section('meta_description', $service->short_description)

@section('content')
<section class="bg-slate-950 text-white py-16">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        <span class="px-3 py-1 rounded-full bg-cyan-500/15 border border-cyan-400/30 text-cyan-300 text-xs font-semibold uppercase">
            {{ str_replace('_', ' ', $service->pillar) }}
        </span>
        <h1 class="mt-4 text-3xl sm:text-4xl font-extrabold">{{ $service->name }}</h1>
        <p class="mt-4 text-slate-300 max-w-2xl leading-relaxed">{{ $service->short_description }}</p>
        <div class="mt-7">
            <a href="{{ route('front.consultation') }}" class="px-6 py-3 rounded-xl bg-cyan-500 hover:bg-cyan-400 text-slate-950 font-bold text-sm transition">
                Schedule Consultation for This Service
            </a>
        </div>
    </div>
</section>

<section class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-14 space-y-12">
    @if($service->description)
        <div class="prose max-w-none text-slate-700 leading-relaxed">
            <h2 class="text-2xl font-bold text-slate-900 mb-3">About This Service</h2>
            <p>{{ $service->description }}</p>
        </div>
    @endif

    @if($service->workflow)
        <div>
            <h2 class="text-2xl font-bold text-slate-900 mb-6">Implementation Workflow</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                @foreach($service->workflow as $step)
                    <div class="rounded-2xl border border-slate-200 p-5 bg-white">
                        <span class="inline-flex w-8 h-8 rounded-lg bg-slate-900 text-cyan-400 font-bold text-sm items-center justify-center">
                            {{ $step['step'] ?? $loop->iteration }}
                        </span>
                        <h3 class="mt-3 font-bold text-slate-900">{{ $step['title'] ?? '' }}</h3>
                        <p class="mt-1 text-sm text-slate-600">{{ $step['desc'] ?? '' }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    @if($service->deliverables)
        <div class="rounded-2xl bg-slate-50 border border-slate-200 p-6">
            <h2 class="text-xl font-bold text-slate-900 mb-4">Deliverables &amp; Guarantees</h2>
            <ul class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-sm text-slate-700">
                @foreach($service->deliverables as $item)
                    <li class="flex items-center gap-2"><span class="text-cyan-600 font-bold">✓</span> {{ $item }}</li>
                @endforeach
            </ul>
        </div>
    @endif
</section>
@endsection
