<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TarifPemanfaatan extends Model
{
   protected $table = 'tarif_pemanfaatan';
    protected $fillable = [
        'kode_transaksi', 'nama_pembayar', 'identitas_pembayar', 
        'alamat_pembayar', 'total_bayar', 'metode_pembayaran', 
        'status', 'tanggal_bayar'
    ];

    public function items(): HasMany
    {
        // Pastikan nama class target benar
        return $this->hasMany(TarifPemanfaatanItem::class, 'tarif_pemanfaatan_id');
    }
}
