<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cms_records', function (Blueprint $table) {
            $table->id();
            $table->string('module', 40)->index(); // pages, blog, payments, careers, teams, announcements, faqs, newsletters, locations
            $table->string('title', 200);
            $table->string('slug', 220)->nullable()->index();
            $table->string('subtitle', 255)->nullable();
            $table->longText('content')->nullable();
            $table->json('meta')->nullable();
            $table->string('thumbnail')->nullable();
            $table->string('status', 30)->default('published')->index();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();

            $table->index(['module', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cms_records');
    }
};
