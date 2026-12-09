<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CmsRecord;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CmsRecordController extends Controller
{
    private function resolveModule(string $module): array
    {
        abort_unless(isset(CmsRecord::MODULES[$module]), 404);
        return CmsRecord::MODULES[$module];
    }

    public function index(Request $request, string $module): View
    {
        $config = $this->resolveModule($module);

        $records = CmsRecord::where('module', $module)
            ->when($request->search, fn ($q, $s) => $q->where('title', 'like', "%{$s}%")->orWhere('subtitle', 'like', "%{$s}%"))
            ->when($request->status, fn ($q, $st) => $q->where('status', $st))
            ->orderBy('sort_order')
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        return view('admin.cms.index', compact('module', 'config', 'records'));
    }

    public function create(string $module): View
    {
        $config = $this->resolveModule($module);
        return view('admin.cms.form', [
            'module' => $module,
            'config' => $config,
            'record' => new CmsRecord(['module' => $module, 'status' => 'published']),
        ]);
    }

    public function store(Request $request, string $module): RedirectResponse
    {
        $config = $this->resolveModule($module);
        $data = $this->validated($request);
        $data['module'] = $module;
        $data['slug'] = filled($data['slug'] ?? null) ? Str::slug($data['slug']) : Str::slug($data['title']);

        if ($request->hasFile('thumbnail')) {
            $data['thumbnail'] = $request->file('thumbnail')->store("cms/{$module}", 'public');
        }

        CmsRecord::create($data);
        return redirect()->route('admin.cms.index', $module)->with('success', "{$config['singular']} berhasil ditambahkan.");
    }

    public function edit(string $module, CmsRecord $record): View
    {
        abort_unless($record->module === $module, 404);
        $config = $this->resolveModule($module);
        return view('admin.cms.form', compact('module', 'config', 'record'));
    }

    public function update(Request $request, string $module, CmsRecord $record): RedirectResponse
    {
        abort_unless($record->module === $module, 404);
        $config = $this->resolveModule($module);
        $data = $this->validated($request);

        if ($request->hasFile('thumbnail')) {
            if ($record->thumbnail) {
                Storage::disk('public')->delete($record->thumbnail);
            }
            $data['thumbnail'] = $request->file('thumbnail')->store("cms/{$module}", 'public');
        }

        $record->update($data);
        return redirect()->route('admin.cms.index', $module)->with('success', "{$config['singular']} berhasil diperbarui.");
    }

    public function destroy(string $module, CmsRecord $record): RedirectResponse
    {
        abort_unless($record->module === $module, 404);
        $record->delete();
        return back()->with('success', 'Data berhasil dihapus.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'slug' => ['nullable', 'string', 'max:220'],
            'subtitle' => ['nullable', 'string', 'max:255'],
            'content' => ['nullable', 'string'],
            'status' => ['required', 'in:published,draft'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'thumbnail' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);
    }
}
