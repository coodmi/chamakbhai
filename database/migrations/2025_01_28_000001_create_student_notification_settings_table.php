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
        Schema::create('student_notification_settings', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('student_id');
            $table->boolean('course_announcements')->default(true)->comment('New course announcements and releases');
            $table->boolean('assignment_deadlines')->default(true)->comment('Assignment deadlines and quiz notifications');
            $table->boolean('payment_reminders')->default(true)->comment('Payment reminders and billing notifications');
            $table->timestamps();

            $table->foreign('student_id')->references('id')->on('students')->onDelete('cascade');
            $table->unique('student_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('student_notification_settings');
    }
};
