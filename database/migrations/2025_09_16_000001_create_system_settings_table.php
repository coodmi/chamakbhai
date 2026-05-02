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
        Schema::create('system_settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique(); // Setting key identifier
            $table->text('value')->nullable(); // Setting value (can be string, number, json)
            $table->string('type')->default('string'); // string, number, boolean, json
            $table->string('group')->default('general'); // Group settings by category
            $table->string('title'); // Human readable title
            $table->text('description')->nullable(); // Description for the setting
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            
            $table->index(['group', 'is_active']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('system_settings');
    }
};