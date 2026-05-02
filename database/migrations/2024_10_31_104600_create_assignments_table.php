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
        Schema::create('assignments', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('course_id');
            $table->text('content')->comment('Question or any text');
            $table->string('file')->nullable()->comment('Uplaod file if needed');
            $table->string('file_1')->nullable()->comment('Uplaod 2nd file if needed');
            $table->string('file_2')->nullable()->comment('Uplaod 3rd file if needed');
            $table->date('deadline')->comment('Last date of submit');
            $table->float('mark')->default(10)->comment('Assignment mark');
            $table->foreign('course_id')->references('id')->on('courses')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('assignments');
    }
};
