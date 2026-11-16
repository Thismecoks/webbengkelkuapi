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
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->decimal('price', 12, 2);
            $table->decimal('original_price', 12, 2)->nullable();
            $table->string('category')->index();
            $table->string('image_url')->nullable();
            $table->json('images')->nullable();
            $table->decimal('rating', 3, 1)->default(0.0);
            $table->integer('review_count')->default(0);
            $table->integer('stock')->default(0);
            $table->string('brand')->nullable();
            $table->string('sku')->nullable()->unique();
            $table->boolean('is_popular')->default(false);
            $table->boolean('is_new')->default(false);
            $table->json('specifications')->nullable();
            $table->json('compatible_vehicles')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
