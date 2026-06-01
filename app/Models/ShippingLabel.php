<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ShippingLabel extends Model
{
    protected $fillable = [
        'order_id',
        'tracking_number',
        'carrier',
        'label_url',
        'cost_in_cents',
        'is_generated',
        'is_used',
        'is_refund_processed',
        'generated_at',
    ];
 protected $casts = [
        'is_generated' => 'boolean',
        'is_used' => 'boolean',
        'is_refund_processed' => 'boolean',
        'generated_at' => 'datetime',
    ];
    public function order()
    {
        return $this->belongsTo(Order::class);
    }
    public function scopeToClaimFromCarrier($query)
{
    return $query->where('is_generated', true)
                 ->where('is_used', false)
                 ->where('is_refund_processed', true) // Marqué lors du cancel()
                 ->whereHas('order', function($q) {
                     $q->where('status', \App\Enums\OrderStatus::CANCELLED);
                 });
}
}
