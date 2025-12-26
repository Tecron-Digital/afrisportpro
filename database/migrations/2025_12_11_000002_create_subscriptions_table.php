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
        Schema::create('subscriptions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('subscription_plan_id')->constrained('subscription_plans')->onDelete('cascade');
            $table->string('paystack_subscription_code')->nullable(); // Paystack subscription code
            $table->string('paystack_customer_code')->nullable(); // Paystack customer code
            $table->string('paystack_authorization_code')->nullable(); // Paystack authorization code for recurring billing
            $table->string('paystack_reference')->nullable(); // Paystack transaction reference
            $table->enum('status', ['active', 'expired', 'canceled', 'pending'])->default('pending');
            $table->dateTime('started_at')->nullable();
            $table->dateTime('ends_at')->nullable();
            $table->dateTime('next_billing_date')->nullable();
            $table->dateTime('canceled_at')->nullable();
            $table->text('cancellation_reason')->nullable();
            $table->integer('failed_payment_attempts')->default(0);
            $table->dateTime('last_retry_at')->nullable(); // Track last retry attempt
            $table->timestamps();
            
            // Only one active subscription per user
            $table->unique(['user_id', 'status'])->where('status', 'active');
            $table->index('status');
            $table->index('ends_at');
            $table->index('next_billing_date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('subscriptions');
    }
};
