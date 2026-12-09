@extends('layouts.public')
@section('title', $post->title)

@section('content')
<article class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
    <a href="{{ route('front.blog') }}" class="text-xs font-bold text-[#f97316] hover:underline">← Back to Blog</a>
    <p class="mt-4 text-xs font-semibold text-cyan-700">{{ $post->subtitle ?? 'Article' }} • {{ $post->updated_at->format('d M Y') }}</p>
    <h1 class="mt-2 text-3xl sm:text-4xl font-extrabold text-slate-900">{{ $post->title }}</h1>

    @if($post->thumbnail)
        <img src="{{ asset('storage/' . $post->thumbnail) }}" alt="{{ $post->title }}" class="mt-8 w-full max-h-96 object-cover rounded-2xl border border-slate-200">
    @endif

    <div class="mt-8 text-slate-700 leading-relaxed whitespace-pre-line text-base">
        {{ $post->content }}
    </div>
</article>
@endsection
