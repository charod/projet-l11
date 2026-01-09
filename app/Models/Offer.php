<?php

namespace App\Models;

use App\Enums\ArticleStatus;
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
        'accepted_at',
        'expires_at',
        'expired_at',
        'reserved_until',
    ];

 protected $casts = [
    'is_accepted' => 'boolean',
    'is_rejected' => 'boolean',
    'amount' => 'float',
    'status' =>OrderStatus::class,
    'status' ,
    'accepted_at' => 'datetime',
    'expires_at' => 'datetime',
    'expired_at' => 'datetime',
    'reserved_until' => 'datetime',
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
    // Si status est un enum → on compare directement (le plus rapide et propre)
    if ($this->status instanceof OrderStatus) {
        return $this->status === OrderStatus::PAID;
    }

    // Sinon (anciennes données en string) → fallback sécurisé
    return strtolower($this->status ?? '') === 'paid';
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
public function accept(Offer $offer)
{
    $this->authorize('manage', $offer->article);

    $offer->update([
        'is_accepted' => true,
        'accepted_at' => now(),
        'expires_at'  => now()->addHours(48),
    ]);

    $offer->article->offers()
        ->where('id', '!=', $offer->id)
        ->update(['is_rejected' => true]);

    $offer->article->update([
        'status' => ArticleStatus::RESERVED
    ]);

    return back()->with('success', "Offre acceptée ! L’acheteur a 48h pour payer.");
}
}
