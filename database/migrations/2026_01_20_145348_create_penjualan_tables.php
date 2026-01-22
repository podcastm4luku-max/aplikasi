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
        // Tabel Utama: Penjualan
        Schema::create('penjualan', function (Blueprint $table) {
          $table->id();
           $table->string('kode_invoice')->unique();
            $table->string('nama_pembayar');
            $table->string('no_hp')->nullable();
            $table->text('alamat');
            $table->string('metode_pembayaran'); // Bank Maluku, QRIS, dll
            $table->decimal('total_bayar', 15, 2);
            $table->string('status')->default('paid'); // paid, pending, failed
            $table->timestamps();
        });
      
    }

    public function down(): void
    {
      
        Schema::dropIfExists('penjualan');
    }
};
