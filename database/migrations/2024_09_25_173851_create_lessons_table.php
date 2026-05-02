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
        Schema::create('lessons', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('course_id');
            $table->string('title')->nullable();
            $table->unsignedBigInteger('module_number');
            $table->unsignedBigInteger('day_number');
            $table->text('short_description');
            $table->text('video')->comment('embaded video link');
            $table->boolean('is_active')->default(true);
            $table->boolean('is_locked')->default(false)->comment('true = premium/locked, false = preview/unlocked');
            $table->integer('duration_minutes')->nullable()->comment('lesson duration in minutes');
            $table->foreign('course_id')
              ->references('id')
              ->on('courses')
              ->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lessons');
    }
};
