<?php

namespace App\Models;

use App\Enums\OrderStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use App\Models\Transaction; 
class Order extends Model
{
 use HasFactory;
 protected $fillable = [
        'user_id',
        'total_amount', // Montant total de la commande
        'transaction_id', // ID de la transaction Stripe
        'status', // 'pending', 'paid', etc.
        'seller_id', // ID du vendeur (utilisateur qui a créé l'article)
        'article_id', // ID de l'article commandé
        'has_dispute', // Indique si une dispute a été ouverte pour cette commande
    ];
    protected $casts = [
     'status' => OrderStatus::class,
        'total_amount' => 'float', // Pour gérer les montants monétaires
        'has_dispute' => 'boolean',
    ]; 
       public function user()
    {
        return $this->belongsTo(User::class);
    }
public function items()
    {
        return $this->hasMany(OrderItem::class)->with(['article.photos', 'article.seller']);
    }
public function seller()
{
    return $this->belongsTo(User::class, 'seller_id')->withDefault([
        'name' => 'Vendeur inconnu',
        'address' => 'Non spécifié'
    ]);
}
public function buyer()
{
    return $this->belongsTo(User::class, 'user_id')->withDefault([
        'name' => 'Acheteur inconnu'
    ]);
}
public function conversation()
{
    return $this->belongsTo(\App\Models\Conversation::class, 'conversation_id');
}
public function article()
{
    return $this->belongsTo(Article::class, 'article_id');
}
public function offer()
{
    return $this->belongsTo(Offer::class);
}

public function shipping()
{
    return $this->hasOne(Shipping::class);
}
public function getShippingCountryNameAttribute(): string
{
    if (empty($this->shipping_country)) {
        return 'Non spécifié';
    }

    $countryCode = strtoupper($this->shipping_country);
    
    $countries = [
        'FR' => 'France',
        'BE' => 'Belgique',
        'LU' => 'Luxembourg',
        'DE' => 'Allemagne',
        'ES' => 'Espagne',
        'IT' => 'Italie',
        'GB' => 'Royaume-Uni',
        'US' => 'États-Unis',
        // Ajoutez d'autres pays au besoin
    ];

    return $countries[$countryCode] ?? $countryCode;
}
// Dans app/Models/Order.php
 public function canBeCancelled(): bool
    {
        return $this->status->value === OrderStatus::PAID->value || 
               $this->status->value === OrderStatus::PENDING->value||
               $this->status->value === OrderStatus::COMPLETED->value;
    }
public function getShippingCostAttribute()
{
    return $this->shipping->cost ?? 0;
} 
public function transaction()
{
   return $this->belongsTo(Transaction::class, 'transaction_id') ;
               
}
public function dispute()
{
    return $this->hasOne(\App\Models\Dispute::class, 'order_id');
}
public function orderItems()
{
    return $this->hasMany(\App\Models\OrderItem::class);
}
public function ShippingLabel()
{
    return $this->hasOne(\App\Models\ShippingLabel::class, 'order_id');
}
}