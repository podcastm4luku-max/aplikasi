<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Retribution extends Model
{
       use HasFactory;
    protected $table = 'retributions';
   protected $fillable = [
    'invoice_code', 'payer_name', 'payer_id_number', 
    'payer_address', 'total_amount', 'payment_method', 'status'
];

    public function retribution(): BelongsTo
    {
        return $this->belongsTo(Retribution::class, 'retribution_id');
    }
}