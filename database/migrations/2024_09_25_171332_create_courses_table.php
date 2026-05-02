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
        Schema::create('courses', function (Blueprint $table) {
            $table->id();
            $table->string('title')->comment('Course title');
            $table->float('price', 8, 2);
            $table->float('discount_price', 8, 2)->comment('Percentage')->nullable();
            $table->text('description');
            $table->date('start_date')->nullable();
            $table->string('duration')->nullable();
            $table->unsignedInteger('batch_no')->nullable();
            $table->string('schedule')->comment('রবি, শুক্র, (রাত ৯:৩০ - ১১:০০)')->nullable();
            $table->string('image');
            $table->string('certificate');
            $table->text('intro_video')->comment('Course intro video i-frame link');
            $table->string('type')->comment('Course type recorded/live');
            $table->text('about')->comment('About course');
            $table->integer('total_module');
            $table->integer('total_class');
            $table->string('slug');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('courses');
    }
};