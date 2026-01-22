<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Retribution extends Model
{
   protected $table = 'retributions';
    
    protected $guarded = ['id'];

    public function items()
    {
        return $this->hasMany(RetributionItem::class, 'retribution_id');
    }
}
