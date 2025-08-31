<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DisputeReport extends Model
{
    protected $fillable = [
        'dispute_id', 'user_id', 'reason', 'description'
    ];
    public function dispute()
    {
        return $this->belongsTo(Dispute::class);
    }
    public function order()
    {
        return $this->belongsTo(Order::class);
    }
    public function user()
    {
        return $this->belongsTo(User::class);
    }
     public function reporter()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
