<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')
                ->constrained('product_categories')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            $table->string('name', 180);
            $table->string('slug', 200)->unique();
            $table->string('sku', 60)->nullable()->unique();
            $table->string('brand', 80)->nullable()->index();

            $table->string('product_type', 20)->index();
            $table->string('pricing_model', 25)->default('one_time')->index();
            $table->string('billing_cycle', 30)->nullable();

            $table->decimal('price', 15, 2)->default(0)->index();
            $table->decimal('discount_price', 15, 2)->nullable();
            $table->boolean('show_price')->default(true);

            $table->string('stock_status', 25)->default('in_stock')->index();
            $table->unsignedInteger('stock_qty')->nullable();

            $table->string('short_description', 500);
            $table->longText('description')->nullable();
            $table->json('specifications')->nullable();
            $table->json('features')->nullable();

            $table->string('thumbnail')->nullable();
            $table->json('gallery')->nullable();
            $table->string('demo_url')->nullable();
            $table->string('brochure_url')->nullable();

            $table->string('meta_title', 180)->nullable();
            $table->string('meta_description', 320)->nullable();

            $table->boolean('is_featured')->default(false)->index();
            $table->boolean('is_active')->default(true)->index();
            $table->unsignedBigInteger('views_count')->default(0);

            $table->timestamps();
            $table->softDeletes();

            $table->index(['is_active', 'product_type', 'category_id']);
            $table->index(['is_active', 'price']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
