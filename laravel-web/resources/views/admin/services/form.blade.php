@extends('layouts.admin')
@section('title', $service->exists ? 'Edit Service' : 'Create Service')
@section('breadcrumb', $service->exists ? 'Services / Edit' : 'Services / Create')

@section('content')
<form method="POST"
      action="{{ $service->exists ? route('admin.services.update', $service) : route('admin.services.store') }}"
      enctype="multipart/form-data">
    @csrf
    @if($service->exists) @method('PUT') @endif

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">
        <div class="lg:col-span-8 tbl-card p-5 space-y-4">
            <h2 class="text-sm font-semibold text-white border-b border-[#263547] pb-2.5">Service Details</h2>
            <div>
                <label class="block text-xs font-medium text-slate-300 mb-1.5">Service Name <span class="text-rose-500">*</span></label>
                <input type="text" name="name" value="{{ old('name', $service->name) }}" required class="tbl-input">
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-300 mb-1.5">Short Description <span class="text-rose-500">*</span></label>
                <textarea name="short_description" rows="2" required class="tbl-input">{{ old('short_description', $service->short_description) }}</textarea>
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-300 mb-1.5">Full Description</label>
                <textarea name="description" rows="5" class="tbl-input">{{ old('description', $service->description) }}</textarea>
            </div>
        </div>

        <div class="lg:col-span-4 space-y-5">
            <div class="tbl-card p-5 space-y-4">
                <h2 class="text-sm font-semibold text-white border-b border-[#263547] pb-2.5">Publish</h2>
                <div class="flex gap-2">
                    <button type="submit" class="flex-1 py-2 rounded-[4px] bg-[#206bc4] hover:bg-[#1b5dab] text-white text-xs font-semibold">Save &amp; Exit</button>
                    <a href="{{ route('admin.services.index') }}" class="px-3.5 py-2 rounded-[4px] bg-[#101824] border border-[#263547] text-slate-300 text-xs">Cancel</a>
                </div>
                <div class="space-y-2 text-xs text-slate-300 pt-1">
                    <label class="flex items-center gap-2"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $service->is_active ?? true)) class="accent-[#206bc4]"> Published</label>
                    <label class="flex items-center gap-2"><input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $service->is_featured)) class="accent-[#206bc4]"> Featured</label>
                </div>
            </div>

            <div class="tbl-card p-5 space-y-4">
                <h2 class="text-sm font-semibold text-white border-b border-[#263547] pb-2.5">Pillar &amp; Order</h2>
                <div>
                    <label class="block text-xs font-medium text-slate-300 mb-1.5">Business Pillar <span class="text-rose-500">*</span></label>
                    <select name="pillar" required class="tbl-input">
                        @foreach([
                            'software_dev' => '1. Software Development',
                            'network_engineering' => '2. Network Engineering',
                            'it_supplies' => '3. IT Supplies',
                            'ready_software' => '4. Ready-to-Use Software',
                            'it_consultant' => '5. IT Consultant',
                        ] as $key => $label)
                            <option value="{{ $key }}" @selected(old('pillar', $service->pillar) === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-300 mb-1.5">Sort Order</label>
                    <input type="number" min="0" name="sort_order" value="{{ old('sort_order', $service->sort_order ?? 0) }}" class="tbl-input">
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-300 mb-1.5">Thumbnail</label>
                    <input type="file" name="thumbnail" accept="image/*" class="w-full text-xs text-slate-400 file:mr-2 file:py-1.5 file:px-3 file:rounded-[4px] file:border-0 file:bg-[#243447] file:text-slate-200">
                </div>
            </div>
        </div>
    </div>
</form>
@endsection
