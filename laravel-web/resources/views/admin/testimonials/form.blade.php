@extends('layouts.admin')
@section('title', $testimonial->exists ? 'Edit Testimonial' : 'Create Testimonial')
@section('breadcrumb', $testimonial->exists ? 'Testimonials / Edit' : 'Testimonials / Create')

@section('content')
<form method="POST"
      action="{{ $testimonial->exists ? route('admin.testimonials.update', $testimonial) : route('admin.testimonials.store') }}"
      enctype="multipart/form-data">
    @csrf
    @if($testimonial->exists) @method('PUT') @endif

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">
        <div class="lg:col-span-8 tbl-card p-5 space-y-4">
            <h2 class="text-sm font-semibold text-white border-b border-[#263547] pb-2.5">Testimonial Content</h2>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-medium text-slate-300 mb-1.5">Client Name <span class="text-rose-500">*</span></label>
                    <input type="text" name="client_name" value="{{ old('client_name', $testimonial->client_name) }}" required class="tbl-input">
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-300 mb-1.5">Position</label>
                    <input type="text" name="client_position" value="{{ old('client_position', $testimonial->client_position) }}" class="tbl-input">
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-300 mb-1.5">Company <span class="text-rose-500">*</span></label>
                    <input type="text" name="company_name" value="{{ old('company_name', $testimonial->company_name) }}" required class="tbl-input">
                </div>
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-300 mb-1.5">Quote <span class="text-rose-500">*</span></label>
                <textarea name="quote" rows="4" required class="tbl-input">{{ old('quote', $testimonial->quote) }}</textarea>
            </div>
        </div>

        <div class="lg:col-span-4 space-y-5">
            <div class="tbl-card p-5 space-y-4">
                <h2 class="text-sm font-semibold text-white border-b border-[#263547] pb-2.5">Publish</h2>
                <div class="flex gap-2">
                    <button type="submit" class="flex-1 py-2 rounded-[4px] bg-[#206bc4] hover:bg-[#1b5dab] text-white text-xs font-semibold">Save &amp; Exit</button>
                    <a href="{{ route('admin.testimonials.index') }}" class="px-3.5 py-2 rounded-[4px] bg-[#101824] border border-[#263547] text-slate-300 text-xs">Cancel</a>
                </div>
                <div class="space-y-2 text-xs text-slate-300 pt-1">
                    <label class="flex items-center gap-2"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $testimonial->is_active ?? true)) class="accent-[#206bc4]"> Published</label>
                    <label class="flex items-center gap-2"><input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $testimonial->is_featured)) class="accent-[#206bc4]"> Featured on Homepage</label>
                </div>
            </div>

            <div class="tbl-card p-5 space-y-4">
                <h2 class="text-sm font-semibold text-white border-b border-[#263547] pb-2.5">Options</h2>
                <div>
                    <label class="block text-xs font-medium text-slate-300 mb-1.5">Rating (1-5)</label>
                    <select name="rating" class="tbl-input">
                        @for($i = 5; $i >= 1; $i--)
                            <option value="{{ $i }}" @selected(old('rating', $testimonial->rating ?? 5) == $i)>{{ $i }} Stars</option>
                        @endfor
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-300 mb-1.5">Related Portfolio</label>
                    <select name="portfolio_id" class="tbl-input">
                        <option value="">-- Optional --</option>
                        @foreach($portfolios as $p)
                            <option value="{{ $p->id }}" @selected(old('portfolio_id', $testimonial->portfolio_id) == $p->id)>{{ $p->title }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-300 mb-1.5">Sort Order</label>
                    <input type="number" min="0" name="sort_order" value="{{ old('sort_order', $testimonial->sort_order ?? 0) }}" class="tbl-input">
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-300 mb-1.5">Avatar</label>
                    <input type="file" name="avatar" accept="image/*" class="w-full text-xs text-slate-400 file:mr-2 file:py-1.5 file:px-3 file:rounded-[4px] file:border-0 file:bg-[#243447] file:text-slate-200">
                </div>
            </div>
        </div>
    </div>
</form>
@endsection
