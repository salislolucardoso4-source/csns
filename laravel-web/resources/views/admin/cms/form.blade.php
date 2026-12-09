@extends('layouts.admin')
@section('title', ($record->exists ? 'Edit ' : 'Create ') . $config['singular'])
@section('breadcrumb', $config['label'] . ($record->exists ? ' / Edit' : ' / Create'))

@section('content')
<form method="POST"
      action="{{ $record->exists ? route('admin.cms.update', [$module, $record]) : route('admin.cms.store', $module) }}"
      enctype="multipart/form-data">
    @csrf
    @if($record->exists) @method('PUT') @endif

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">
        <div class="lg:col-span-8 tbl-card p-5 space-y-4">
            <h2 class="text-sm font-semibold text-white border-b border-[#263547] pb-2.5">{{ $config['singular'] }} Content</h2>
            <div>
                <label class="block text-xs font-medium text-slate-300 mb-1.5">Title <span class="text-rose-500">*</span></label>
                <input type="text" name="title" value="{{ old('title', $record->title) }}" required class="tbl-input">
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-medium text-slate-300 mb-1.5">{{ $config['subtitle_label'] }}</label>
                    <input type="text" name="subtitle" value="{{ old('subtitle', $record->subtitle) }}" class="tbl-input">
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-300 mb-1.5">Slug (Auto if blank)</label>
                    <input type="text" name="slug" value="{{ old('slug', $record->slug) }}" class="tbl-input">
                </div>
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-300 mb-1.5">Content / Details</label>
                <textarea name="content" rows="7" class="tbl-input">{{ old('content', $record->content) }}</textarea>
            </div>
        </div>

        <div class="lg:col-span-4 space-y-5">
            <div class="tbl-card p-5 space-y-4">
                <h2 class="text-sm font-semibold text-white border-b border-[#263547] pb-2.5">Publish</h2>
                <div class="flex gap-2">
                    <button type="submit" class="flex-1 py-2 rounded-[4px] bg-[#206bc4] hover:bg-[#1b5dab] text-white text-xs font-semibold">Save &amp; Exit</button>
                    <a href="{{ route('admin.cms.index', $module) }}" class="px-3.5 py-2 rounded-[4px] bg-[#101824] border border-[#263547] text-slate-300 text-xs">Cancel</a>
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-300 mb-1.5">Status</label>
                    <select name="status" class="tbl-input">
                        <option value="published" @selected(old('status', $record->status) === 'published')>Published</option>
                        <option value="draft" @selected(old('status', $record->status) === 'draft')>Draft</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-300 mb-1.5">Sort Order</label>
                    <input type="number" min="0" name="sort_order" value="{{ old('sort_order', $record->sort_order ?? 0) }}" class="tbl-input">
                </div>
            </div>

            <div class="tbl-card p-5 space-y-3">
                <h2 class="text-sm font-semibold text-white border-b border-[#263547] pb-2.5">Thumbnail</h2>
                @if($record->thumbnail)
                    <img src="{{ asset('storage/' . $record->thumbnail) }}" alt="Thumbnail" class="w-full h-32 object-cover rounded border border-[#263547]">
                @endif
                <input type="file" name="thumbnail" accept="image/*" class="w-full text-xs text-slate-400 file:mr-2 file:py-1.5 file:px-3 file:rounded-[4px] file:border-0 file:bg-[#243447] file:text-slate-200">
            </div>
        </div>
    </div>
</form>
@endsection
