<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CmsRecord;
use App\Models\Product;
use App\Models\Service;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PlatformController extends Controller
{
    public function media(): View
    {
        $files = collect(Storage::disk('public')->allFiles())
            ->reject(fn ($f) => str_starts_with(basename($f), '.'))
            ->values();

        return view('admin.platform.media', compact('files'));
    }

    public function uploadMedia(Request $request): RedirectResponse
    {
        $request->validate(['file' => ['required', 'file', 'max:5120']]);
        $request->file('file')->store('uploads', 'public');

        return back()->with('success', 'File berhasil di-upload ke Media Library.');
    }

    public function appearance(): View
    {
        return view('admin.platform.appearance');
    }

    public function plugins(): View
    {
        $plugins = [
            ['name' => 'Ecommerce Catalog & Go API Bridge', 'version' => '1.0.0', 'status' => 'Active', 'desc' => 'Sinkronisasi katalog IT Supplies & Software ke Go Fiber API.'],
            ['name' => 'Business Services (5 Pillars)', 'version' => '1.0.0', 'status' => 'Active', 'desc' => 'Manajemen 5 pilar layanan & studi kasus portfolio.'],
            ['name' => 'Contact & RFQ Lead Manager', 'version' => '1.0.0', 'status' => 'Active', 'desc' => 'Formulir RFQ rate-limited + notifikasi email SMTP.'],
            ['name' => 'CMS Modules (Pages, Blog, FAQ, Careers)', 'version' => '1.0.0', 'status' => 'Active', 'desc' => 'Modul konten lengkap bergaya Botble CMS.'],
        ];

        return view('admin.platform.plugins', compact('plugins'));
    }

    public function tools(): View
    {
        return view('admin.platform.tools');
    }

    public function clearCache(): RedirectResponse
    {
        Artisan::call('cache:clear');
        Artisan::call('view:clear');

        return back()->with('success', 'Cache aplikasi & view berhasil dibersihkan.');
    }

    public function exportJson(): StreamedResponse
    {
        $payload = [
            'exported_at' => now()->toIso8601String(),
            'services' => Service::all()->toArray(),
            'products' => Product::all()->toArray(),
            'cms_records' => CmsRecord::all()->toArray(),
        ];

        return response()->streamDownload(function () use ($payload) {
            echo json_encode($payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        }, 'cms-export-' . now()->format('Ymd-His') . '.json', [
            'Content-Type' => 'application/json',
        ]);
    }

    public function importJson(Request $request): RedirectResponse
    {
        $request->validate(['json_file' => ['required', 'file', 'mimes:json,txt', 'max:5120']]);
        $decoded = json_decode(file_get_contents($request->file('json_file')->getRealPath()), true);

        if (! is_array($decoded)) {
            return back()->withErrors(['json_file' => 'Format file JSON tidak valid.']);
        }

        $imported = 0;
        foreach ($decoded['cms_records'] ?? [] as $row) {
            if (! empty($row['module']) && ! empty($row['title']) && isset(CmsRecord::MODULES[$row['module']])) {
                CmsRecord::updateOrCreate(
                    ['module' => $row['module'], 'title' => $row['title']],
                    [
                        'slug' => $row['slug'] ?? null,
                        'subtitle' => $row['subtitle'] ?? null,
                        'content' => $row['content'] ?? null,
                        'status' => in_array($row['status'] ?? 'published', ['published', 'draft']) ? $row['status'] : 'published',
                        'sort_order' => (int) ($row['sort_order'] ?? 0),
                    ]
                );
                $imported++;
            }
        }

        return back()->with('success', "Berhasil mengimpor {$imported} data CMS dari file JSON.");
    }

    public function administration(): View
    {
        $users = User::orderBy('id')->get();
        return view('admin.platform.administration', compact('users'));
    }
}
