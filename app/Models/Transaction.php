<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
   protected $fillable = [
        'payment_intent_id',
        'amount',
        'shipping_price',
        'article_id',
        'offer_id',
        'buyer_id',
        'seller_id',        
        'validation_code',
        'status',
         'shipping_country',
    'shipping_method',
    'shipping_price',
    'shipping_address',
    'shipping_postal_code',
    'shipping_city',
     'article_price',
     'boxtal_offer_id',
     'service_fee',

    ];

    protected $casts = [
    'shipping_price' => 'integer',
    'service_fee' => 'integer',
    'article_price' => 'integer',

];
public function article()
{
    return $this->belongsTo(Article::class, 'article_id');
}

    public function offer()
    {
        return $this->belongsTo(Offer::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function buyer()
    {
          return $this->belongsTo(User::class, 'buyer_id');
    }
    public function seller()
    {
        return $this->belongsTo(User::class, 'seller_id');
    }
   private function calculateServiceFeeByTier(int $articlePrice): int
{
    return match(true) {
        $articlePrice < 500     => 60,
        $articlePrice < 1000    => 90,
        $articlePrice < 2000    => 120,
        $articlePrice < 5000    => 150,
        $articlePrice < 10000   => 200,
        $articlePrice < 20000   => 300,
        $articlePrice < 50000   => 400,
        default                 => 500,
    };
}
 public function Commission()
{
    return $this-> belongsTo(Commission::class, 'transaction_id');
}
public function shipping()
    {
        return $this->hasOne(Shipping::class, 'order_id'); // ou 'transaction_id' si tu as ce champ dans shippings
    }
}
