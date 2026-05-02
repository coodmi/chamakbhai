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
        Schema::table('landing_leads', function (Blueprint $table) {
            $table->unsignedBigInteger('popup_id')->nullable()->after('landing_page_id');
            $table->string('source')->default('landing_page')->after('whatsapp_number'); // 'landing_page', 'popup'
            $table->text('message')->nullable()->after('source');
            $table->string('ip_address')->nullable()->after('message');
            $table->text('user_agent')->nullable()->after('ip_address');
            
            $table->foreign('popup_id')->references('id')->on('popups')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('landing_leads', function (Blueprint $table) {
            $table->dropForeign(['popup_id']);
            $table->dropColumn(['popup_id', 'source', 'message', 'ip_address', 'user_agent']);
        });
    }
};
