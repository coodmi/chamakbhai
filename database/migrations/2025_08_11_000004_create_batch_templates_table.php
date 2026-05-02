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
        Schema::create('batch_templates', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('description')->nullable();
            $table->unsignedBigInteger('course_id')->nullable()->comment('Course this template is for, null for global templates');
            $table->unsignedBigInteger('source_batch_id')->comment('Batch this template was created from');
            $table->json('content_settings')->nullable()->comment('Settings for what content to include');
            $table->json('customization_options')->nullable()->comment('Available customization options');
            $table->boolean('is_global')->default(false)->comment('Whether this template can be used across courses');
            $table->boolean('is_active')->default(true);
            $table->unsignedBigInteger('created_by');
            $table->integer('usage_count')->default(0)->comment('How many times this template has been used');
            $table->timestamps();

            // Foreign key constraints
            $table->foreign('course_id')->references('id')->on('courses')->onDelete('cascade');
            $table->foreign('source_batch_id')->references('id')->on('batches')->onDelete('cascade');
            $table->foreign('created_by')->references('id')->on('users')->onDelete('cascade');

            // Indexes for better performance
            $table->index(['course_id', 'is_active']);
            $table->index(['is_global', 'is_active']);
            $table->index(['created_by']);
            $table->index(['usage_count']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('batch_templates');
    }
};
