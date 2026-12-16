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
            $table->string('category', 60)->default('Other')->index();
            $table->unsignedInteger('price');
            $table->unsignedInteger('compare_price')->default(0);
            $table->unsignedInteger('stock')->default(0);
            $table->text('description')->nullable();
            $table->string('materials')->nullable();
            $table->string('dimensions', 120)->nullable();
            $table->json('colors')->nullable();
            $table->json('features')->nullable();
            $table->string('art', 20)->default('satchel');
            $table->string('tone', 9)->default('#8a4a26');
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_premium')->default(false);
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
