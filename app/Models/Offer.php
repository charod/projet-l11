<?php

namespace App\Models;

use App\Enums\OrderStatus;
use Illuminate\Database\Eloquent\Model;

class Offer extends Model
{
    //
      protected $fillable = [
        'user_id',
        'article_id',
        'echange_id',
        'amount',
        'message',
        'is_accepted',
        'is_rejected',
        'receiver_id',
        'status',
        'order_id', 
        'conversation_id',
    ];

 protected $casts = [
    'is_accepted' => 'boolean',
    'is_rejected' => 'boolean',
    'amount' => 'float',
    'status' =>OrderStatus::class,
    'status' // Assurez-vous que l'espace de nom est correct
];
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function article()
    {
        return $this->belongsTo(Article::class);
    }
    public function echange()
    {
        return $this->belongsTo(Echange::class);
    }
  public function receiver()
    {
        return $this->belongsTo(User::class, 'receiver_id');
    }
    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }
    public function order()
    {
        return $this->hasOne(Order::class, 'offer_id');
    }
    public function Conversations()
    {
        return $this->belongsTo(Conversation::class);
    }
    public function isPaid(): bool
{
    return strtolower($this->status) === strtolower(OrderStatus::PAID->value);
}
public function transaction()
{
    return $this->hasOne(\App\Models\Transaction::class);
}
public function walletTransactions()
{
    return $this->hasMany(\App\Models\WalletTransaction::class);
}
public function wallet()
{
    return $this->hasOne(\App\Models\Wallet::class);
}

}
