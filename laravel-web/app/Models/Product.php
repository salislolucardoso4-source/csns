<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'category_id', 'name', 'slug', 'sku', 'brand', 'product_type',
        'pricing_model', 'billing_cycle', 'price', 'discount_price', 'show_price',
        'stock_status', 'stock_qty', 'short_description', 'description',
        'specifications', 'features', 'thumbnail', 'gallery',
        'demo_url', 'brochure_url', 'meta_title', 'meta_description',
        'is_featured', 'is_active',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'discount_price' => 'decimal:2',
            'show_price' => 'boolean',
            'specifications' => 'array',
            'features' => 'array',
            'gallery' => 'array',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(ProductCategory::class, 'category_id');
    }
}
