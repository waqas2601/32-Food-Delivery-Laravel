<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('restaurants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('cuisine', 60)->index();
            $table->text('description')->nullable();
            $table->string('address');
            $table->string('phone', 30)->nullable();
            $table->string('image')->nullable();
            $table->decimal('delivery_fee', 8, 2)->default(0);
            $table->decimal('min_order', 8, 2)->default(0);
            $table->unsignedSmallInteger('delivery_time')->default(30); // minutes
            $table->time('opens_at')->default('09:00:00');
            $table->time('closes_at')->default('22:00:00');
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['is_active', 'cuisine']);
        });

        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('restaurant_id')->constrained()->cascadeOnDelete();
            $table->string('name', 80);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();

            $table->unique(['restaurant_id', 'name']);
        });

        Schema::create('menu_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('restaurant_id')->constrained()->cascadeOnDelete();
            $table->foreignId('category_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->text('description')->nullable();
            $table->decimal('price', 8, 2);
            $table->string('image')->nullable();
            $table->boolean('is_available')->default(true);
            $table->timestamps();

            $table->index(['restaurant_id', 'is_available']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('menu_items');
        Schema::dropIfExists('categories');
        Schema::dropIfExists('restaurants');
    }
};
