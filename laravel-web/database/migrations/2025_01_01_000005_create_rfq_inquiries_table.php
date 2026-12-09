<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rfq_inquiries', function (Blueprint $table) {
            $table->id();
            $table->string('reference_code', 30)->unique();
            $table->string('inquiry_type', 20)->default('general')->index();

            $table->foreignId('product_id')
                ->nullable()
                ->constrained('products')
                ->nullOnDelete();

            $table->foreignId('service_id')
                ->nullable()
                ->constrained('services')
                ->nullOnDelete();

            $table->foreignId('assigned_to')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->string('customer_name', 120);
            $table->string('company_name', 150)->nullable();
            $table->string('email', 150)->index();
            $table->string('phone_whatsapp', 30);

            $table->unsignedInteger('quantity')->default(1);
            $table->string('budget_range', 80)->nullable();
            $table->text('message');

            $table->string('status', 25)->default('pending')->index();
            $table->text('admin_notes')->nullable();
            $table->string('source', 30)->default('web');
            $table->string('ip_address', 45)->nullable();

            $table->timestamps();
            $table->index(['status', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rfq_inquiries');
    }
};
