<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TarifPemanfaatan extends Model
{
   protected $table = 'tarif_pemanfaatan';

    protected $fillable = [
        'kode_transaksi',
        'nama_pembayar',
        'identitas_pembayar',
        'alamat_pembayar',
        'total_bayar',
        'metode_pembayaran',
        'status',
        'tanggal_bayar'
    ];

    // Relasi ke detail item
    public function items(): HasMany
    {
        return $this->hasMany(TarifPemanfaatanItem::class, 'tarif_pemanfaatan_id');
    }
}
