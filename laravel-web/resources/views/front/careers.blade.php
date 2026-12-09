@extends('layouts.public')
@section('title', 'Careers — Join Our Team')

@section('content')
<section class="bg-[#eff6ff] border-b border-blue-100 py-14">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <p class="text-[#f97316] font-bold text-xs uppercase tracking-widest">Career</p>
        <h1 class="mt-2 text-3xl sm:text-4xl font-extrabold text-slate-900">Open Positions &amp; Career Listing</h1>
        <p class="mt-2 text-sm text-slate-600">Join our software engineering, network infrastructure, and enterprise sales team.</p>
    </div>
</section>

<section class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-14 space-y-4">
    @forelse($careers as $job)
        <div class="rounded-2xl border border-slate-200 bg-white p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4 hover:border-[#f97316] hover:shadow-md transition">
            <div>
                <span class="px-2.5 py-1 rounded-full bg-orange-50 text-[#f97316] text-xs font-bold">{{ $job->subtitle ?? 'Full-Time' }}</span>
                <h2 class="mt-2 text-lg font-bold text-slate-900">{{ $job->title }}</h2>
                <p class="mt-1 text-sm text-slate-600">{{ $job->content }}</p>
            </div>
            <a href="{{ route('front.consultation') }}" class="px-5 py-2.5 rounded-xl bg-[#f97316] hover:bg-[#ea580c] text-white text-xs font-bold shrink-0 text-center transition">
                Apply Now →
            </a>
        </div>
    @empty
        <p class="text-slate-500 text-sm">No open positions at the moment.</p>
    @endforelse
</section>
@endsection
