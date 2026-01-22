<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TarifPemanfaatanItem extends Model
{
   protected $table = 'tarif_pemanfaatan_items';

    protected $fillable = [
        'tarif_pemanfaatan_id',
        'uraian_layanan',
        'volume',
        'harga_satuan',
        'subtotal'
    ];
}
