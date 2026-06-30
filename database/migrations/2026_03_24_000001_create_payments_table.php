<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->string('merchant_order_id')->unique()->index();
            $table->string('phonepe_order_id')->nullable()->index();
            $table->string('customer_name');
            $table->string('customer_email');
            $table->string('customer_mobile', 15);
            $table->decimal('amount', 10, 2);          // ₹ (rupees)
            $table->unsignedInteger('amount_paise');    // paise
            $table->string('status')->default('PENDING'); // PENDING|COMPLETED|FAILED|REFUND_INITIATED
            $table->longText('phonepe_response')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
