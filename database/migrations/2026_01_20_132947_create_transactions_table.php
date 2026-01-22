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
       Schema::create('transactions', function (Blueprint $table) {
        $table->id();
        $table->string('invoice_code')->unique();
        $table->string('customer_name');
        $table->string('customer_phone');
        $table->text('customer_address');
        $table->string('payment_method');
        $table->decimal('total_amount', 15, 2);
        $table->string('security_hash')->nullable();
        $table->enum('status', ['pending', 'paid', 'failed'])->default('paid');
        $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
