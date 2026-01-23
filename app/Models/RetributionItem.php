<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RetributionItem extends Model
{
    protected $table = 'retribution_items';
   protected $fillable = [
    'retribution_id', 'service_name', 'volume', 'price', 'subtotal'
];

    public function retribution(): BelongsTo
    {
        return $this->belongsTo(Retribution::class, 'retribution_id');
    }
}