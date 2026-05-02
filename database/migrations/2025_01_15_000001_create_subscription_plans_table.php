<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('subscription_plans', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // e.g., "3 Month Plan", "6 Month Plan", etc.
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->decimal('price', 10, 2); // Plan price
            $table->decimal('discount_price', 10, 2)->nullable(); // Discounted price
            $table->integer('duration_months')->nullable(); // Duration in months (null for lifetime)
            $table->boolean('is_lifetime')->default(false); // True for lifetime plans
            $table->json('features')->nullable(); // JSON array of plan features
            $table->boolean('is_active')->default(true); // Enable/disable plans
            $table->boolean('is_featured')->default(false); // Featured/popular plan
            $table->integer('sort_order')->default(0); // For ordering plans
            $table->timestamps();
            
            $table->index(['is_active', 'sort_order']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('subscription_plans');
    }
};
