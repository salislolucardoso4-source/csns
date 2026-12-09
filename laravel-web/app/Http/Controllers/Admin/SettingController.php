<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function edit(): View
    {
        $settings = Setting::pluck('value', 'key')->all();
        return view('admin.settings.edit', compact('settings'));
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'company_name' => ['required', 'string', 'max:150'],
            'company_tagline' => ['nullable', 'string', 'max:200'],
            'company_logo' => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp,svg', 'max:1024'],
            'contact_email' => ['required', 'email', 'max:150'],
            'contact_phone' => ['nullable', 'string', 'max:40'],
            'whatsapp_number' => ['required', 'string', 'max:30'],
            'office_address' => ['nullable', 'string', 'max:500'],
            'seo_meta_title' => ['nullable', 'string', 'max:180'],
            'seo_meta_description' => ['nullable', 'string', 'max:320'],
        ]);

        if ($request->hasFile('company_logo')) {
            $oldLogo = Setting::getValue('company_logo');
            if ($oldLogo) {
                Storage::disk('public')->delete($oldLogo);
            }
            $logoPath = $request->file('company_logo')->store('settings', 'public');
            Setting::setValue('company_logo', $logoPath, 'general');
        }

        $groups = [
            'company_name' => 'general',
            'company_tagline' => 'general',
            'contact_email' => 'contact',
            'contact_phone' => 'contact',
            'whatsapp_number' => 'contact',
            'office_address' => 'contact',
            'seo_meta_title' => 'seo',
            'seo_meta_description' => 'seo',
        ];

        foreach ($groups as $key => $group) {
            Setting::setValue($key, $validated[$key] ?? null, $group);
        }

        return back()->with('success', 'Pengaturan website berhasil disimpan.');
    }
}
