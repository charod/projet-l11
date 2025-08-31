<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Laravel\Cashier\Billable;
use Laravel\Fortify\TwoFactorAuthenticatable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
  use  HasFactory, Notifiable, TwoFactorAuthenticatable, Billable;
    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'is_kyc_verified',
        'password',
        'username',
        'phone',
        'stripe_account_id',
        'profile_type', // Added profile_type attribute
        'last_seen', // Added last_seen attribute
        'restricted_until', // Added restricted_until attribute
        'is_admin', // Added is_admin attribute
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'last_seen' => 'datetime', // Cast last_seen to datetime
        ];
    }
    public function articles()
    {
        return $this->hasMany(Article::class);
    }
    public function favorites()
    {
        return $this->hasMany(Favorite::class);
    }
    public function favoriteArticles()
    {
        return $this->belongsToMany(Article::class, 'favorites','user_id','article_id');
           
      }
    public function favoriteEchanges()
    {
        return $this->belongsToMany(Echange::class, 'favorites','user_id','echange_id');
           
      }
    public function echanges()
    {
        return $this->hasMany(Echange::class);
    }
    public function sentMessages()
    {
        return $this->hasMany(Message::class, 'sender_id');
    }
    public function receivedMessages()
    {
        return $this->hasMany(Message::class, 'recipient_id');
    }
    public function offers()
    {
        return $this->hasMany(Offer::class);
    }
    public function orders()
    {
        return $this->hasMany(Order::class);
    }
    public function sellingArticles()
    {
        return $this->hasMany(Article::class, 'user_id');
    }
    public function conversations()
    {
        return $this->belongsToMany(Conversation::class, 'conversation_user');
    }
   public function wallet()
{
    return $this->hasOne(\App\Models\Wallet::class);
}
public function withdrawals()
{
    return $this->hasMany(Withdrawal::class);
}
public function isProfessional(): bool
{
    return $this->profile_type === 'professionnel'; 

}
public function isAdmin(): bool
{
   return $this->is_admin; 
}
public function avisDonnes()
{
    return $this->hasMany(Avis::class, 'author_id');    
}
public function avisRecus()
{
    return $this->hasMany(Avis::class, 'user_id');    
}
public function moyenneAvis()
{
    return $this->avisRecus()
        ->whereNotNull('note')
        ->avg('note');
    }
    // Dans app/Models/User.php
public function hasReviewedArticle($articleId)
{
    return $this->avisDonnes()->where('article_id', $articleId)->exists();
}
 /**
     * Determine if the user is currently online based on their last_seen timestamp.
     *
     * @return bool
     */
       public function getIsOnlineAttribute(): bool
{
    if (is_null($this->last_seen)) {
        return false; // User has never been seen online
    }
  return $this->last_seen->diffInMinutes(Carbon::now()) < 5;
}
public function userPremium()
{
    return $this->hasOne(UserPremium::class);
}

public function isPremiumFeatured()
{
    
    if ($this->userPremium && $this->userPremium->is_featured && $this->userPremium->featured_until > now()) {
        return true;
    }

    return false;
}
// Dans app/Models/User.php
public function photos()
{
    return $this->hasManyThrough(
        Photo::class,
        Article::class,
        'user_id',
        'article_id'
    );
}
public function disputeAsSeller()
{
    return $this->hasManyThrough(
        Dispute::class,
        Order::class,
        'seller_id', // Foreign key on the orders table
       'order_id', // Foreign key on the disputes table
      
        'id',
        'id'
    );
}
public function depositToWallet(float $amount)
    {
        $wallet = $this->wallet ?? $this->wallet()->create(['balance' => 0]);
        $wallet->increment('balance', $amount*100);
    }
   public function withdrawFromWallet(float $amount)
{
    $this->wallet->decrement('balance', $amount * 100);
}
public function walletTransactions()
{
    return $this->hasMany(WalletTransaction::class);
}
public function transactions()
{
    return $this->hasMany(WalletTransaction::class);
}
public function kycVerification(): HasOne
{
    return $this->hasOne(KycVerification::class);   
}
public function badges(): BelongsToMany
{
    // Specify the correct pivot table name 'user_badges'
    return $this->belongsToMany(Badge::class, 'user_badges');
}
public function premium()
{
    return $this->hasOne(UserPremium::class);
}
}