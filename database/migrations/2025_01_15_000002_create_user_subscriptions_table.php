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
        Schema::create('user_subscriptions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('student_id');
            $table->unsignedBigInteger('subscription_plan_id');
            $table->decimal('paid_amount', 10, 2); // Amount actually paid
            $table->string('payment_method')->default('sslcommerz'); // Payment gateway used
            $table->string('transaction_id')->nullable(); // Payment transaction ID
            $table->string('status')->default('active'); // active, expired, cancelled
            $table->datetime('starts_at'); // Subscription start date
            $table->datetime('expires_at')->nullable(); // Subscription end date (null for lifetime)
            $table->boolean('is_lifetime')->default(false); // True for lifetime subscriptions
            $table->datetime('cancelled_at')->nullable(); // When subscription was cancelled
            $table->text('cancellation_reason')->nullable(); // Reason for cancellation
            $table->timestamps();
            
            $table->foreign('student_id')->references('id')->on('students')->onDelete('cascade');
            $table->foreign('subscription_plan_id')->references('id')->on('subscription_plans')->onDelete('cascade');
            
            $table->index(['student_id', 'status']);
            $table->index(['status', 'expires_at']);
            $table->index('transaction_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_subscriptions');
    }
};
