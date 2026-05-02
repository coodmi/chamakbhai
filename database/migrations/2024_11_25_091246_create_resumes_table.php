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
        Schema::create('resumes', function (Blueprint $table) {
                $table->id();
                $table->foreignId('job_seeker_id')->constrained()->onDelete('cascade');
                $table->string('name');
                $table->string('email');
                $table->string('phone');
                $table->string('address');
                $table->string('website')->nullable();
                $table->text('profile');
                $table->string('profile_picture')->nullable();
                $table->json('education')->nullable();
                $table->json('work_experience')->nullable();
                $table->json('project')->nullable();
                $table->json('skills')->nullable();
                $table->json('languages')->nullable();
                $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('resumes');
    }
};
