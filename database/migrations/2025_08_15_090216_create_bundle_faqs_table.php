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
        Schema::create('bundle_faqs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('course_bundle_id');
            $table->string('question');
            $table->text('answer');
            $table->integer('sort_order')->default(0);
            $table->timestamps();

            $table->foreign('course_bundle_id')->references('id')->on('course_bundles')->onDelete('cascade');
            $table->index(['course_bundle_id', 'sort_order']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bundle_faqs');
    }
};
