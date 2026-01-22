<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
class Transaction extends Model {
 use HasFactory;

  protected $table = 'transactions';
    protected $guarded = ['id'];

    public function details()
    {
        // Pastikan relasinya ke TransactionDetail::class
        return $this->hasMany(TransactionDetail::class);
    }
}