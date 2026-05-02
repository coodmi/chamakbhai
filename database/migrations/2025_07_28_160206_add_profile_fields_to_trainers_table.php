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
        Schema::table('trainers', function (Blueprint $table) {
            $table->string('name')->nullable()->after('last_name');
            $table->text('bio')->nullable()->after('qualification');
            $table->string('expertise')->nullable()->after('bio');
            $table->integer('experience_years')->nullable()->after('expertise');
            $table->string('linkedin_url')->nullable()->after('experience_years');
            $table->string('twitter_url')->nullable()->after('linkedin_url');
            $table->string('website_url')->nullable()->after('twitter_url');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('trainers', function (Blueprint $table) {
            $table->dropColumn([
                'name',
                'bio',
                'expertise',
                'experience_years',
                'linkedin_url',
                'twitter_url',
                'website_url'
            ]);
        });
    }
};
