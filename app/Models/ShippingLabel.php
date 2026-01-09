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
}
