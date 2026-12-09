@extends('layouts.public')
@section('title', 'Meet Our Team')

@section('content')
<section class="bg-[#eff6ff] border-b border-blue-100 py-14">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <p class="text-[#f97316] font-bold text-xs uppercase tracking-widest">Company / Team</p>
        <h1 class="mt-2 text-3xl sm:text-4xl font-extrabold text-slate-900">Meet Our Expert Team</h1>
        <p class="mt-2 text-sm text-slate-600">Experienced software engineers, network specialists, solutions architects, and IT consultants.</p>
    </div>
</section>

<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
    @foreach($teams as $member)
        <div class="rounded-2xl border border-slate-200 bg-white p-7 text-center hover:shadow-lg transition">
            <div class="w-20 h-20 rounded-2xl bg-gradient-to-br from-[#0b1320] to-[#1d68c4] text-cyan-300 font-extrabold text-2xl flex items-center justify-center mx-auto mb-4">
                {{ strtoupper(substr($member->title, 0, 2)) }}
            </div>
            <h2 class="text-lg font-bold text-slate-900">{{ $member->title }}</h2>
            <p class="text-xs font-bold text-[#f97316] mt-1">{{ $member->subtitle }}</p>
            <p class="text-sm text-slate-600 mt-3 leading-relaxed">{{ $member->content }}</p>
        </div>
    @endforeach
</section>
@endsection
