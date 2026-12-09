<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Portfolio;
use App\Models\Service;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PortfolioController extends Controller
{
    public function index(): View
    {
        $portfolios = Portfolio::with('service:id,name')->latest('completed_at')->paginate(12);
        return view('admin.portfolios.index', compact('portfolios'));
    }

    public function create(): View
    {
        $services = Service::where('is_active', true)->orderBy('sort_order')->get(['id', 'name']);
        return view('admin.portfolios.form', ['portfolio' => new Portfolio(), 'services' => $services]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatedData($request);
        $data['slug'] = Str::slug($data['title']) . '-' . Str::lower(Str::random(4));

        if ($request->hasFile('thumbnail')) {
            $data['thumbnail'] = $request->file('thumbnail')->store('portfolios', 'public');
        }

        Portfolio::create($data);
        return redirect()->route('admin.portfolios.index')->with('success', 'Portfolio berhasil ditambahkan.');
    }

    public function edit(Portfolio $portfolio): View
    {
        $services = Service::where('is_active', true)->orderBy('sort_order')->get(['id', 'name']);
        return view('admin.portfolios.form', compact('portfolio', 'services'));
    }

    public function update(Request $request, Portfolio $portfolio): RedirectResponse
    {
        $data = $this->validatedData($request);

        if ($request->hasFile('thumbnail')) {
            if ($portfolio->thumbnail) {
                Storage::disk('public')->delete($portfolio->thumbnail);
            }
            $data['thumbnail'] = $request->file('thumbnail')->store('portfolios', 'public');
        }

        $portfolio->update($data);
        return redirect()->route('admin.portfolios.index')->with('success', 'Portfolio berhasil diperbarui.');
    }

    public function destroy(Portfolio $portfolio): RedirectResponse
    {
        $portfolio->delete();
        return back()->with('success', 'Portfolio berhasil dihapus.');
    }

    private function validatedData(Request $request): array
    {
        $data = $request->validate([
            'service_id' => ['nullable', 'exists:services,id'],
            'title' => ['required', 'string', 'max:180'],
            'client_name' => ['required', 'string', 'max:150'],
            'industry' => ['nullable', 'string', 'max:100'],
            'summary' => ['required', 'string', 'max:500'],
            'challenge' => ['nullable', 'string'],
            'solution' => ['nullable', 'string'],
            'results_text' => ['nullable', 'string'],
            'tech_stack_text' => ['nullable', 'string'],
            'project_url' => ['nullable', 'url', 'max:255'],
            'completed_at' => ['nullable', 'date'],
            'thumbnail' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $data['results'] = collect(preg_split('/\r\n|\r|\n/', (string) $request->input('results_text')))
            ->map(fn ($l) => trim($l))->filter()->values()->all() ?: null;

        $data['tech_stack'] = collect(explode(',', (string) $request->input('tech_stack_text')))
            ->map(fn ($t) => trim($t))->filter()->values()->all() ?: null;

        $data['is_featured'] = $request->boolean('is_featured');
        $data['is_active'] = $request->boolean('is_active');
        unset($data['results_text'], $data['tech_stack_text']);

        return $data;
    }
}
