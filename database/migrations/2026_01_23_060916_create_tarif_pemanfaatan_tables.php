<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Tabel Utama (Header)
        Schema::create('tarif_pemanfaatan', function (Blueprint $table) {
            $table->id();
            $table->string('kode_transaksi')->unique();
            $table->string('nama_pembayar');
            $table->string('identitas_pembayar')->nullable();
            $table->text('alamat_pembayar')->nullable();
            $table->decimal('total_bayar', 15, 2);
            $table->string('metode_pembayaran')->nullable();
            $table->string('status')->default('PAID');
            $table->timestamp('tanggal_bayar')->nullable();
            $table->timestamps();
        });

        // Tabel Detail Item
        Schema::create('tarif_pemanfaatan_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tarif_pemanfaatan_id')->constrained('tarif_pemanfaatan')->onDelete('cascade');
            $table->string('uraian_layanan');
            $table->integer('volume');
            $table->decimal('harga_satuan', 15, 2);
            $table->decimal('subtotal', 15, 2);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tarif_pemanfaatan_items');
        Schema::dropIfExists('tarif_pemanfaatan');
    }
};