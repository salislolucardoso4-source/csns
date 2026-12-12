<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Portfolio;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\RfqInquiry;
use App\Models\Service;
use App\Models\Testimonial;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PublicApiController extends Controller
{
    private function assetUrl(?string $path): ?string
    {
        if (! $path) {
            return null;
        }
        if (Str::startsWith($path, ['http://', 'https://', '/'])) {
            return $path;
        }

        return asset('storage/' . ltrim($path, '/'));
    }

    public function products(Request $request): JsonResponse
    {
        $page = max((int) $request->query('page', 1), 1);
        $perPage = (int) $request->query('per_page', 12);
        if ($perPage < 1 || $perPage > 50) {
            $perPage = 12;
        }

        $query = Product::query()
            ->with('category')
            ->where('products.is_active', true);

        if ($q = trim((string) $request->query('q', ''))) {
            $like = '%' . $q . '%';
            $query->where(function ($sub) use ($like) {
                $sub->where('products.name', 'like', $like)
                    ->orWhere('products.sku', 'like', $like)
                    ->orWhere('products.brand', 'like', $like)
                    ->orWhere('products.short_description', 'like', $like);
            });
        }

        $type = (string) $request->query('type', '');
        if (in_array($type, ['hardware', 'software'], true)) {
            $query->where('products.product_type', $type);
        }

        if ($catSlug = trim((string) $request->query('category', ''))) {
            $query->whereHas('category', fn ($c) => $c->where('slug', $catSlug));
        }

        if ($request->filled('min_price') && is_numeric($request->query('min_price'))) {
            $minVal = (float) $request->query('min_price');
            if ($minVal >= 0) {
                $query->whereRaw('COALESCE(products.discount_price, products.price) >= ?', [$minVal]);
            }
        }

        if ($request->filled('max_price') && is_numeric($request->query('max_price'))) {
            $maxVal = (float) $request->query('max_price');
            if ($maxVal > 0) {
                $query->whereRaw('COALESCE(products.discount_price, products.price) <= ?', [$maxVal]);
            }
        }

        if (in_array($request->query('featured'), ['true', '1', 1, true], true)) {
            $query->where('products.is_featured', true);
        }

        $total = (clone $query)->count();

        match ($request->query('sort')) {
            'price_asc' => $query->orderByRaw('COALESCE(products.discount_price, products.price) ASC'),
            'price_desc' => $query->orderByRaw('COALESCE(products.discount_price, products.price) DESC'),
            'popular' => $query->orderByDesc('products.views_count'),
            default => $query->orderByDesc('products.is_featured')->orderByDesc('products.created_at'),
        };

        $items = $query->offset(($page - 1) * $perPage)->limit($perPage)->get()->map(function (Product $p) {
            $arr = $p->toArray();
            $arr['thumbnail_url'] = $this->assetUrl($p->thumbnail);
            return $arr;
        });

        return response()->json([
            'success' => true,
            'data' => $items,
            'meta' => [
                'page' => $page,
                'per_page' => $perPage,
                'total' => $total,
                'total_pages' => (int) ceil($total / max($perPage, 1)),
            ],
        ]);
    }

    public function productShow(string $slug): JsonResponse
    {
        $product = Product::query()
            ->with('category')
            ->where('slug', $slug)
            ->where('is_active', true)
            ->first();

        if (! $product) {
            return response()->json(['success' => false, 'message' => 'Product not found'], 404);
        }

        $product->increment('views_count');
        $arr = $product->toArray();
        $arr['thumbnail_url'] = $this->assetUrl($product->thumbnail);

        return response()->json(['success' => true, 'data' => $arr]);
    }

    public function categories(Request $request): JsonResponse
    {
        $query = ProductCategory::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('name');

        $type = (string) $request->query('type', '');
        if (in_array($type, ['hardware', 'software'], true)) {
            $query->where('type', $type);
        }

        return response()->json(['success' => true, 'data' => $query->get()]);
    }

    public function services(Request $request): JsonResponse
    {
        $query = Service::query()->where('is_active', true)->orderBy('sort_order')->orderBy('id');

        if ($pillar = trim((string) $request->query('pillar', ''))) {
            $query->where('pillar', $pillar);
        }
        if (in_array($request->query('featured'), ['true', '1'], true)) {
            $query->where('is_featured', true);
        }

        $items = $query->get()->map(function (Service $s) {
            $arr = $s->toArray();
            $arr['thumbnail_url'] = $this->assetUrl($s->thumbnail);
            return $arr;
        });

        return response()->json(['success' => true, 'data' => $items]);
    }

    public function serviceShow(string $slug): JsonResponse
    {
        $service = Service::query()->where('slug', $slug)->where('is_active', true)->first();
        if (! $service) {
            return response()->json(['success' => false, 'message' => 'Service not found'], 404);
        }

        $arr = $service->toArray();
        $arr['thumbnail_url'] = $this->assetUrl($service->thumbnail);

        return response()->json(['success' => true, 'data' => $arr]);
    }

    public function portfolios(Request $request): JsonResponse
    {
        $page = max((int) $request->query('page', 1), 1);
        $perPage = (int) $request->query('per_page', 9);
        if ($perPage < 1 || $perPage > 30) {
            $perPage = 9;
        }

        $query = Portfolio::query()->with('service')->where('is_active', true);

        if ($industry = trim((string) $request->query('industry', ''))) {
            $query->where('industry', $industry);
        }
        if ($serviceId = (int) $request->query('service_id', 0)) {
            $query->where('service_id', $serviceId);
        }
        if (in_array($request->query('featured'), ['true', '1'], true)) {
            $query->where('is_featured', true);
        }

        $total = (clone $query)->count();
        $items = $query->orderByDesc('is_featured')
            ->orderByDesc('completed_at')
            ->offset(($page - 1) * $perPage)
            ->limit($perPage)
            ->get()
            ->map(function (Portfolio $p) {
                $arr = $p->toArray();
                $arr['thumbnail_url'] = $this->assetUrl($p->thumbnail);
                return $arr;
            });

        return response()->json([
            'success' => true,
            'data' => $items,
            'meta' => [
                'page' => $page,
                'per_page' => $perPage,
                'total' => $total,
                'total_pages' => (int) ceil($total / max($perPage, 1)),
            ],
        ]);
    }

    public function testimonials(Request $request): JsonResponse
    {
        $query = Testimonial::query()->where('is_active', true)->orderBy('sort_order')->orderByDesc('id');
        if (in_array($request->query('featured'), ['true', '1'], true)) {
            $query->where('is_featured', true);
        }

        $items = $query->get()->map(function (Testimonial $t) {
            $arr = $t->toArray();
            $arr['avatar_url'] = $this->assetUrl($t->avatar);
            return $arr;
        });

        return response()->json(['success' => true, 'data' => $items]);
    }

    public function storeRfq(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'inquiry_type' => 'required|in:product,service,consultation,general',
            'product_id' => 'nullable|integer|exists:products,id',
            'service_id' => 'nullable|integer|exists:services,id',
            'customer_name' => 'required|string|max:150',
            'company_name' => 'nullable|string|max:150',
            'email' => 'required|email|max:150',
            'phone_whatsapp' => 'required|string|max:40',
            'quantity' => 'nullable|integer|min:1',
            'budget_range' => 'nullable|string|max:100',
            'message' => 'required|string|max:5000',
            'source' => 'nullable|string|max:30',
        ]);

        $refCode = sprintf('RFQ-%s-%s', now()->format('Ymd'), strtoupper(bin2hex(random_bytes(2))));

        $inquiry = RfqInquiry::create([
            'reference_code' => $refCode,
            'inquiry_type' => $validated['inquiry_type'],
            'product_id' => $validated['product_id'] ?? null,
            'service_id' => $validated['service_id'] ?? null,
            'customer_name' => trim($validated['customer_name']),
            'company_name' => $validated['company_name'] ?? null,
            'email' => strtolower(trim($validated['email'])),
            'phone_whatsapp' => trim($validated['phone_whatsapp']),
            'quantity' => $validated['quantity'] ?? 1,
            'budget_range' => $validated['budget_range'] ?? null,
            'message' => trim($validated['message']),
            'status' => 'pending',
            'source' => $validated['source'] ?? 'web',
            'ip_address' => $request->ip(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Your quotation request has been submitted. Our sales team will contact you shortly.',
            'data' => [
                'id' => $inquiry->id,
                'reference_code' => $inquiry->reference_code,
                'status' => $inquiry->status,
                'created_at' => $inquiry->created_at,
            ],
        ], 201);
    }
}
