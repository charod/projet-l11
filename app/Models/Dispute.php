<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Dispute extends Model
{
    protected $fillable = [
        'user_id',
        'order_id',
        'reasons', // Sujet du litige
        'status', // 'open', 'resolved', etc.
        'seller_id',
        'winner_id',
        'resolved_at',
        'refund_payer',
        'initial_shipping_payer',
        'return_shipping_payer',
        'return_label_path',
        'return_tracking_number',
        'return_received_at',
        'return_shipped_at',
        'waiting_for_return_label',
        'waiting_for_return_shipping',
        'return_in_transit',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

public function order()
{
    return $this->belongsTo(Order::class, 'order_id');
}
    public function messages()
    {
        return $this->hasMany(DisputeMessage::class);
    }
    public function seller()
    {
        return $this->belongsTo(User::class, 'seller_id');
    }
     public function winner()
    {
        return $this->belongsTo(User::class, 'winner_id');
    }
    protected static function booted()
{
    // Dès qu'une dispute est créée
    static::created(function ($dispute) {
        $dispute->order->update(['has_dispute' => true]);
    });

}
}
