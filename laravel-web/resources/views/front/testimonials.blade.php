@extends('layouts.public')
@section('title', 'Client Testimonials')

@section('content')
<section class="bg-[#eff6ff] border-b border-blue-100 py-14">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <p class="text-[#f97316] font-bold text-xs uppercase tracking-widest">Pages / Testimonials</p>
        <h1 class="mt-2 text-3xl sm:text-4xl font-extrabold text-slate-900">What Our Clients Say</h1>
    </div>
</section>

<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    @foreach($testimonials as $t)
        <blockquote class="rounded-2xl border border-slate-200 bg-white p-6 flex flex-col justify-between hover:shadow-lg transition">
            <div>
                <p class="text-amber-500 text-sm mb-3">{{ str_repeat('★', $t->rating) }}</p>
                <p class="text-sm text-slate-700 italic leading-relaxed">"{{ $t->quote }}"</p>
            </div>
            <footer class="mt-5 pt-4 border-t border-slate-100 text-xs">
                <strong class="block text-slate-900 text-sm">{{ $t->client_name }}</strong>
                <span class="text-slate-500">{{ $t->client_position }} — {{ $t->company_name }}</span>
            </footer>
        </blockquote>
    @endforeach
</section>
@endsection
