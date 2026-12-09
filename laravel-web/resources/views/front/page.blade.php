@extends('layouts.public')
@section('title', $page->title)

@section('content')
<section class="bg-[#eff6ff] border-b border-blue-100 py-14">
    <div class="max-w-4xl mx-auto px-4">
        <p class="text-[#f97316] font-bold text-xs uppercase tracking-widest">{{ $page->subtitle ?? 'Page' }}</p>
        <h1 class="mt-2 text-3xl sm:text-4xl font-extrabold text-slate-900">{{ $page->title }}</h1>
    </div>
</section>

<section class="max-w-4xl mx-auto px-4 py-14">
    <div class="rounded-2xl border border-slate-200 bg-white p-8 text-slate-700 leading-relaxed whitespace-pre-line">
        {{ $page->content }}
    </div>
</section>
@endsection
