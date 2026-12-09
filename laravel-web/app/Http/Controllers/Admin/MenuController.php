<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class MenuController extends Controller
{
    public function index(Request $request): View
    {
        $sort = in_array($request->get('sort'), ['id', 'name', 'created_at', 'status'], true)
            ? $request->get('sort')
            : 'id';
        $dir = $request->get('dir') === 'asc' ? 'asc' : 'desc';

        $menus = Menu::query()
            ->when($request->search, fn ($q, $s) => $q->where('name', 'like', "%{$s}%")->orWhere('slug', 'like', "%{$s}%"))
            ->when($request->status, fn ($q, $st) => $q->where('status', $st))
            ->when($request->location, fn ($q, $loc) => $q->where('location', $loc))
            ->orderBy($sort, $dir)
            ->paginate(15)
            ->withQueryString();

        return view('admin.menus.index', compact('menus', 'sort', 'dir'));
    }

    public function create(): View
    {
        return view('admin.menus.form', ['menu' => new Menu(['status' => 'published', 'location' => 'footer'])]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->preparePayload($request);
        $data['slug'] = $this->uniqueSlug($data['name']);

        Menu::create($data);

        return redirect()->route('admin.menus.index')->with('success', 'Menu berhasil dibuat.');
    }

    public function edit(Menu $menu): View
    {
        return view('admin.menus.form', compact('menu'));
    }

    public function update(Request $request, Menu $menu): RedirectResponse
    {
        $data = $this->preparePayload($request);
        if ($menu->name !== $data['name']) {
            $data['slug'] = $this->uniqueSlug($data['name'], $menu->id);
        }

        $menu->update($data);

        return redirect()->route('admin.menus.index')->with('success', 'Menu berhasil diperbarui.');
    }

    public function destroy(Menu $menu): RedirectResponse
    {
        $menu->delete();
        return back()->with('success', 'Menu berhasil dihapus.');
    }

    public function bulkAction(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'action' => ['required', 'in:publish,draft,delete'],
            'ids' => ['required', 'array', 'min:1'],
            'ids.*' => ['integer', 'exists:menus,id'],
        ]);

        $query = Menu::whereIn('id', $validated['ids']);

        match ($validated['action']) {
            'publish' => $query->update(['status' => 'published']),
            'draft' => $query->update(['status' => 'draft']),
            'delete' => $query->delete(),
        };

        return back()->with('success', 'Bulk action berhasil diterapkan pada ' . count($validated['ids']) . ' menu.');
    }

    private function preparePayload(Request $request): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'location' => ['required', 'in:header,footer,footer_bottom'],
            'status' => ['required', 'in:published,draft'],
            'item_labels' => ['nullable', 'array'],
            'item_urls' => ['nullable', 'array'],
            'item_targets' => ['nullable', 'array'],
        ]);

        $items = [];
        foreach ($request->input('item_labels', []) as $i => $label) {
            $url = $request->input("item_urls.{$i}", '#');
            $target = $request->input("item_targets.{$i}", '_self');
            if (filled($label)) {
                $items[] = [
                    'label' => trim($label),
                    'url' => trim((string) $url) ?: '#',
                    'target' => in_array($target, ['_self', '_blank'], true) ? $target : '_self',
                ];
            }
        }

        return [
            'name' => $data['name'],
            'location' => $data['location'],
            'status' => $data['status'],
            'items' => $items,
        ];
    }

    private function uniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $slug = Str::slug($name);
        $base = $slug;
        $i = 1;
        while (Menu::where('slug', $slug)->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))->exists()) {
            $slug = "{$base}-{$i}";
            $i++;
        }

        return $slug;
    }
}
