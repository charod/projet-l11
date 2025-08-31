<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Shipping extends Model
{
    protected $fillable = [
        'order_id',
        'provider',
        'carrier_service',
        'cost',
        'status',
        'tracking_number',
        'label_url',
        'shipping_address',
        'shipping_postal_code',
        'shipping_city',
        'shipping_country'
    ];
    protected $casts = [
        'shipping_date' => 'datetime',
        'delivery_date' => 'datetime',
    ];
    protected $with = ['order'];
    public function article()
    {
        return $this->belongsTo(Article::class);
    }
    
    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}
