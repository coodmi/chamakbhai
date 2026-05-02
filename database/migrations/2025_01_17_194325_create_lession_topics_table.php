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
        Schema::create('lession_topics', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('lession_id');
            $table->string('topic_name');
            $table->foreign('lession_id')
              ->references('id')
              ->on('lessons')
              ->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lession_topics');
    }
};
