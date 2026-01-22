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
        Schema::create('retributions', function (Blueprint $table) {
            $table->id();
            $table->string('invoice_code')->unique();
            $table->string('payer_name');
            $table->string('payer_id_number')->nullable();
            $table->text('payer_address');
            $table->decimal('total_amount', 15, 2);
            $table->string('payment_method');
            $table->string('status')->default('pending');
            $table->string('proof_file')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('retributions');
    }
};
