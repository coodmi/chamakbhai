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
        Schema::create('job_assesments', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('job_id')->comment('job_id => Register job primary key (id)');
            $table->string('question')->nullable()->comment('assesment question.');
            $table->string('answer')->nullable()->comment('assesment question answer.');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('assesments');
    }
};
