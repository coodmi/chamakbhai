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
        Schema::table('landing_pages', function (Blueprint $table) {
            $table->string('mobile_bar_custom_text')->nullable()->after('final_cta_button_text');
            $table->string('mobile_bar_button_text')->nullable()->after('mobile_bar_custom_text');
            $table->boolean('mobile_bar_show_price')->default(true)->after('mobile_bar_button_text');
            $table->string('mobile_bar_price_format')->nullable()->after('mobile_bar_show_price');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('landing_pages', function (Blueprint $table) {
            $table->dropColumn([
                'mobile_bar_custom_text',
                'mobile_bar_button_text',
                'mobile_bar_show_price',
                'mobile_bar_price_format'
            ]);
        });
    }
};
