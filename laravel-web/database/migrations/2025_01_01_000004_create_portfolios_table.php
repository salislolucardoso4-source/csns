<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('portfolios', function (Blueprint $table) {
            $table->id();
            $table->foreignId('service_id')
                ->nullable()
                ->constrained('services')
                ->nullOnDelete();

            $table->string('title', 180);
            $table->string('slug', 200)->unique();
            $table->string('client_name', 150);
            $table->string('industry', 100)->nullable()->index();

            $table->string('summary', 500);
            $table->text('challenge')->nullable();
            $table->text('solution')->nullable();
            $table->json('results')->nullable();
            $table->json('tech_stack')->nullable();

            $table->string('thumbnail')->nullable();
            $table->json('gallery')->nullable();
            $table->string('project_url')->nullable();
            $table->date('completed_at')->nullable();

            $table->boolean('is_featured')->default(false)->index();
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('portfolios');
    }
};
