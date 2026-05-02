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
        Schema::table('assignment_feedbacks', function (Blueprint $table) {
            // Add trainer_id to support trainer messages (nullable for student messages)
            $table->foreignId('trainer_id')->nullable()->constrained()->onDelete('cascade')->after('student_id');
            
            // Add message type to distinguish between feedback and discussion
            $table->enum('message_type', ['discussion', 'feedback', 'grade'])->default('discussion')->after('feedback');
            
            // Add read status tracking
            $table->boolean('is_read')->default(false)->after('message_type');
            
            // Add read timestamp
            $table->timestamp('read_at')->nullable()->after('is_read');
            
            // Add sender type to easily identify who sent the message
            $table->enum('sender_type', ['student', 'trainer'])->after('read_at');
            
            // Add parent message ID for threaded conversations (future enhancement)
            $table->foreignId('parent_id')->nullable()->constrained('assignment_feedbacks')->onDelete('cascade')->after('sender_type');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('assignment_feedbacks', function (Blueprint $table) {
            $table->dropForeign(['trainer_id']);
            $table->dropForeign(['parent_id']);
            $table->dropColumn([
                'trainer_id',
                'message_type',
                'is_read',
                'read_at',
                'sender_type',
                'parent_id'
            ]);
        });
    }
};
