@extends('layouts.admin')
@section('title', $portfolio->exists ? 'Edit Portfolio' : 'Create Portfolio')
@section('breadcrumb', $portfolio->exists ? 'Portfolios / Edit' : 'Portfolios / Create')

@section('content')
<form method="POST"
      action="{{ $portfolio->exists ? route('admin.portfolios.update', $portfolio) : route('admin.portfolios.store') }}"
      enctype="multipart/form-data">
    @csrf
    @if($portfolio->exists) @method('PUT') @endif

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">
        <div class="lg:col-span-8 tbl-card p-5 space-y-4">
            <h2 class="text-sm font-semibold text-white border-b border-[#263547] pb-2.5">Case Study Details</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-medium text-slate-300 mb-1.5">Project Title <span class="text-rose-500">*</span></label>
                    <input type="text" name="title" value="{{ old('title', $portfolio->title) }}" required class="tbl-input">
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-300 mb-1.5">Client Name <span class="text-rose-500">*</span></label>
                    <input type="text" name="client_name" value="{{ old('client_name', $portfolio->client_name) }}" required class="tbl-input">
                </div>
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-300 mb-1.5">Summary <span class="text-rose-500">*</span></label>
                <textarea name="summary" rows="2" required class="tbl-input">{{ old('summary', $portfolio->summary) }}</textarea>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-medium text-slate-300 mb-1.5">Challenge</label>
                    <textarea name="challenge" rows="3" class="tbl-input">{{ old('challenge', $portfolio->challenge) }}</textarea>
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-300 mb-1.5">Solution</label>
                    <textarea name="solution" rows="3" class="tbl-input">{{ old('solution', $portfolio->solution) }}</textarea>
                </div>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-medium text-slate-300 mb-1.5">Key Results (1 per line)</label>
                    <textarea name="results_text" rows="3" class="tbl-input">{{ old('results_text', is_array($portfolio->results) ? implode("\n", $portfolio->results) : '') }}</textarea>
                </div>
                <div class="space-y-3">
                    <div>
                        <label class="block text-xs font-medium text-slate-300 mb-1.5">Tech Stack (comma separated)</label>
                        <input type="text" name="tech_stack_text" value="{{ old('tech_stack_text', is_array($portfolio->tech_stack) ? implode(', ', $portfolio->tech_stack) : '') }}" class="tbl-input">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-300 mb-1.5">Project URL</label>
                        <input type="url" name="project_url" value="{{ old('project_url', $portfolio->project_url) }}" class="tbl-input">
                    </div>
                </div>
            </div>
        </div>

        <div class="lg:col-span-4 space-y-5">
            <div class="tbl-card p-5 space-y-4">
                <h2 class="text-sm font-semibold text-white border-b border-[#263547] pb-2.5">Publish</h2>
                <div class="flex gap-2">
                    <button type="submit" class="flex-1 py-2 rounded-[4px] bg-[#206bc4] hover:bg-[#1b5dab] text-white text-xs font-semibold">Save &amp; Exit</button>
                    <a href="{{ route('admin.portfolios.index') }}" class="px-3.5 py-2 rounded-[4px] bg-[#101824] border border-[#263547] text-slate-300 text-xs">Cancel</a>
                </div>
                <div class="space-y-2 text-xs text-slate-300 pt-1">
                    <label class="flex items-center gap-2"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $portfolio->is_active ?? true)) class="accent-[#206bc4]"> Published</label>
                    <label class="flex items-center gap-2"><input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $portfolio->is_featured)) class="accent-[#206bc4]"> Featured</label>
                </div>
            </div>

            <div class="tbl-card p-5 space-y-4">
                <h2 class="text-sm font-semibold text-white border-b border-[#263547] pb-2.5">Metadata</h2>
                <div>
                    <label class="block text-xs font-medium text-slate-300 mb-1.5">Related Service</label>
                    <select name="service_id" class="tbl-input">
                        <option value="">-- Select Service --</option>
                        @foreach($services as $svc)
                            <option value="{{ $svc->id }}" @selected(old('service_id', $portfolio->service_id) == $svc->id)>{{ $svc->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-300 mb-1.5">Industry</label>
                    <input type="text" name="industry" value="{{ old('industry', $portfolio->industry) }}" class="tbl-input">
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-300 mb-1.5">Completed Date</label>
                    <input type="date" name="completed_at" value="{{ old('completed_at', $portfolio->completed_at?->format('Y-m-d')) }}" class="tbl-input">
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
