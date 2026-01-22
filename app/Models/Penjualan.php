<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Penjualan extends Model
{
    use HasFactory;

    // WAJIB: Nama tabel utama
    protected $table = 'penjualan';

    protected $guarded = ['id'];

    public function details()
    {
        // Relasi ke tabel detail
        return $this->hasMany(PenjualanDetail::class);
    }
}