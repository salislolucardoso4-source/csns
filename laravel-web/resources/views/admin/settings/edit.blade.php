@extends('layouts.admin')
@section('title', 'Settings')
@section('breadcrumb', 'Settings')

@section('content')
<form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data">
    @csrf @method('PUT')

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">
        <div class="lg:col-span-8 space-y-5">
            <div class="tbl-card p-5 space-y-4">
                <h2 class="text-sm font-semibold text-white border-b border-[#263547] pb-2.5">Company Identity</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-medium text-slate-300 mb-1.5">Company Name <span class="text-rose-500">*</span></label>
                        <input type="text" name="company_name" value="{{ old('company_name', $settings['company_name'] ?? 'NusaTech Solutions') }}" required class="tbl-input">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-300 mb-1.5">Tagline</label>
                        <input type="text" name="company_tagline" value="{{ old('company_tagline', $settings['company_tagline'] ?? '') }}" class="tbl-input">
                    </div>
                </div>
            </div>

            <div class="tbl-card p-5 space-y-4">
                <h2 class="text-sm font-semibold text-white border-b border-[#263547] pb-2.5">Contact &amp; WhatsApp</h2>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-medium text-slate-300 mb-1.5">Official Email <span class="text-rose-500">*</span></label>
                        <input type="email" name="contact_email" value="{{ old('contact_email', $settings['contact_email'] ?? '') }}" required class="tbl-input">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-300 mb-1.5">Phone</label>
                        <input type="text" name="contact_phone" value="{{ old('contact_phone', $settings['contact_phone'] ?? '') }}" class="tbl-input">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-300 mb-1.5">Default WhatsApp (628...) <span class="text-rose-500">*</span></label>
                        <input type="text" name="whatsapp_number" value="{{ old('whatsapp_number', $settings['whatsapp_number'] ?? '6281200000001') }}" required class="tbl-input">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-300 mb-1.5">Office Address</label>
                    <textarea name="office_address" rows="2" class="tbl-input">{{ old('office_address', $settings['office_address'] ?? '') }}</textarea>
                </div>
            </div>

            <div class="tbl-card p-5 space-y-4">
                <h2 class="text-sm font-semibold text-white border-b border-[#263547] pb-2.5">SEO Metadata Defaults</h2>
                <div>
                    <label class="block text-xs font-medium text-slate-300 mb-1.5">Default Meta Title</label>
                    <input type="text" name="seo_meta_title" value="{{ old('seo_meta_title', $settings['seo_meta_title'] ?? '') }}" class="tbl-input">
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-300 mb-1.5">Default Meta Description</label>
                    <textarea name="seo_meta_description" rows="3" class="tbl-input">{{ old('seo_meta_description', $settings['seo_meta_description'] ?? '') }}</textarea>
                </div>
            </div>
        </div>

        <div class="lg:col-span-4 space-y-5">
            <div class="tbl-card p-5 space-y-4">
                <h2 class="text-sm font-semibold text-white border-b border-[#263547] pb-2.5">Save Settings</h2>
                <button type="submit" class="w-full py-2.5 rounded-[4px] bg-[#206bc4] hover:bg-[#1b5dab] text-white text-xs font-semibold transition">
                    Save Changes
                </button>
            </div>

            <div class="tbl-card p-5 space-y-3">
                <h2 class="text-sm font-semibold text-white border-b border-[#263547] pb-2.5">Company Logo</h2>
                @if(!empty($settings['company_logo']))
                    <img src="{{ asset('storage/' . $settings['company_logo']) }}" alt="Logo" class="h-14 rounded border border-[#263547] p-1 bg-[#101824]">
                @endif
                <input type="file" name="company_logo" accept="image/*" class="w-full text-xs text-slate-400 file:mr-2 file:py-1.5 file:px-3 file:rounded-[4px] file:border-0 file:bg-[#243447] file:text-slate-200">
            </div>
        </div>
    </div>
</form>
@endsection
