@extends('layouts.public')
@section('title', 'Blog & Tech Insights')

@section('content')
<section class="bg-[#eff6ff] border-b border-blue-100 py-14">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <p class="text-[#f97316] font-bold text-xs uppercase tracking-widest">Blog</p>
        <h1 class="mt-2 text-3xl sm:text-4xl font-extrabold text-slate-900">Our Updated Notice &amp; Articles</h1>
    </div>
</section>

<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($posts as $post)
            <a href="{{ route('front.blog.show', $post->slug) }}" class="group rounded-2xl border border-slate-200 bg-white overflow-hidden hover:shadow-lg hover:border-[#f97316] transition flex flex-col">
                <div class="h-44 bg-[#0b1320] overflow-hidden">
                    @if($post->thumbnail)
                        <img src="{{ asset('storage/' . $post->thumbnail) }}" alt="{{ $post->title }}" class="w-full h-full object-cover group-hover:scale-105 transition">
                    @endif
                </div>
                <div class="p-5 flex-1 flex flex-col">
                    <span class="text-xs font-bold text-cyan-700">{{ $post->subtitle ?? 'Article' }}</span>
                    <h2 class="mt-1.5 text-lg font-bold text-slate-900 group-hover:text-[#f97316]">{{ $post->title }}</h2>
                    <p class="mt-2 text-sm text-slate-600 line-clamp-3 flex-1">{{ $post->content }}</p>
                    <span class="mt-4 text-xs font-bold text-[#f97316]">Read More →</span>
                </div>
            </a>
        @endforeach
    </div>
    <div class="mt-8">{{ $posts->links() }}</div>
</section>
@endsection
