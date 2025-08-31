<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Commission extends Model
{
   protected $fillable = [
        'transaction_id',
        'amount',
        'type', // 'credit' or 'debit'
        'note', // Optional information about the operation
    ];

    // Relation avec la transaction
    public function transaction()
    {
        return $this->belongsTo(Transaction::class);
    }
}
