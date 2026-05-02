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
        Schema::create('course_bundle_courses', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('course_bundle_id');
            $table->unsignedBigInteger('course_id');
            $table->integer('sort_order')->default(0);
            $table->timestamps();

            $table->foreign('course_bundle_id')->references('id')->on('course_bundles')->onDelete('cascade');
            $table->foreign('course_id')->references('id')->on('courses')->onDelete('cascade');
            $table->unique(['course_bundle_id', 'course_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('course_bundle_courses');
    }
};
