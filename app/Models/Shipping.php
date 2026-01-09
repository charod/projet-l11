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
        'shipping_country',
        'validation_code'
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

public function handoverAppointments()
{
    return $this->hasMany(\App\Models\HandoverAppointment::class, 'shipping_id');
}
    public function currentAppointment()
{
    return $this->hasOne(HandoverAppointment::class)
                ->whereIn('status', ['proposed', 'accepted'])
                ->latest(); // Récupère le dernier proposé/accepté
}
  

}
