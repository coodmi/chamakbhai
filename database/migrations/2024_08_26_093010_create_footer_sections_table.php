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
        Schema::create('footer_sections', function (Blueprint $table) {
            $table->id();
            $table->string('footer_about')->nullable();
            $table->text('footer_content')->nullable();
            $table->string('facebook_url')->nullable();
            $table->string('instagram_url')->nullable();
            $table->string('twitter_url')->nullable();
            $table->string('linkedin_url')->nullable();
            $table->string('about_us')->nullable();
            $table->string('contact_us')->nullable();
            $table->string('case_studies')->nullable();
            $table->string('quote')->nullable();
            $table->string('terms_condition')->nullable();
            $table->string('cookie_policy')->nullable();
            $table->string('privacy_policy')->nullable();
            $table->string('return_policy')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('footer_sections');
    }
};
