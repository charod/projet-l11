<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;

use App\Notifications\CustomResetPasswordNotification;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Laravel\Cashier\Billable;
use Laravel\Fortify\TwoFactorAuthenticatable;
use App\Models\Wallet;
use App\Models\WalletTransaction; // Ou quel que soit le nom de votre modèle de transaction
use App\Models\Withdrawal;
use Illuminate\Auth\MustVerifyEmail;
use Illuminate\Contracts\Auth\MustVerifyEmail as AuthMustVerifyEmail;

class User extends Authenticatable implements AuthMustVerifyEmail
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
       
        'password',
        'username',
        'phone',
        'stripe_account_id',
        'profile_type', // Added profile_type attribute
        'last_seen', // Added last_seen attribute
 // Added restricted_until attribute
       
        'adress_line1',
        'adress_line2',
        'city_name',
        'postal_code',
        'country_code', 
        'provider',
        'provider_id',
        // Added is_banned attribute
        'banned_reason', // Added ban_reason attribute
       
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
        'two_factor_recovery_codes',
        'two_factor_secret',
       
        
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
 public function advertisements()
{
    return $this->hasMany(Advertisement::class);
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
    return $this->hasOne(Wallet::class);
}

public function withdrawals()
{
    return $this->hasMany(Withdrawal::class);
}
public function isProfessional(): bool
{
    return $this->profile_type === 'professionnel'; 

}
public function isAssociation(): bool
{
    return $this->profile_type === 'Association'; 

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
// Calcule de temps de reponse moyen en minutes
public function getAverageResponseTimeAttribute()
{
    $conversations = Conversation::where(function($query) {
            $query->where('user_one_id', $this->id)
                  ->orWhere('user_two_id', $this->id);
        })
        ->with(['messages' => function($query) {
            $query->orderBy('created_at', 'asc');
        }])
        ->latest('updated_at')
        ->take(10)
        ->get();

    $allDiffs = [];

    foreach ($conversations as $conv) {
        $messages = $conv->messages;
        $lastReceivedMessage = null;

        foreach ($messages as $msg) {
            if ($msg->sender_id != $this->id) {
                // On stocke le message reçu pour attendre la réponse
                $lastReceivedMessage = $msg;
            } else {
                // Si c'est mon message et que j'en avais reçu un juste avant
                if ($lastReceivedMessage) {
                    $allDiffs[] = $lastReceivedMessage->created_at->diffInMinutes($msg->created_at);
                    // On réinitialise pour ne pas compter les messages suivants comme des réponses au même message
                    $lastReceivedMessage = null;
                }
            }
        }
    }

    if (empty($allDiffs)) return null;

    $averageMinutes = array_sum($allDiffs) / count($allDiffs);
    
    if ($averageMinutes <= 60) return "Répond en quelques minutes";
    if ($averageMinutes <= 180) return "Répond en moins de 3h";
    if ($averageMinutes <= 1440) return "Répond dans la journée";
    
    return "Peu réactif";
}public function userPremium()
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
public function searchAlerts()
{
    return $this->hasMany(SearchAlert::class);
}
  public function getOrCreateConversationWith(User $otherUser, Echange $echange): Conversation
    {
        // Recherche une conversation existante entre ces deux utilisateurs,
        // spécifiquement liée à cet Echange et non à un Article.
        $conversation = Conversation::where('echange_id', $echange->id)
            ->whereNull('article_id') // S'assurer que ce n'est pas une conversation d'article
            ->where(function ($query) use ($otherUser) {
                // Vérifie les deux sens des paires d'utilisateurs
                $query->where(function ($q) use ($otherUser) {
                    $q->where('user_one_id', $this->id)
                      ->where('user_two_id', $otherUser->id);
                })->orWhere(function ($q) use ($otherUser) {
                    $q->where('user_one_id', $otherUser->id)
                      ->where('user_two_id', $this->id);
                });
            })->first();

        // Si aucune conversation correspondante n'existe, en créer une nouvelle
        if (!$conversation) {
            $conversation = Conversation::create([
                'user_one_id' => $this->id,
                'user_two_id' => $otherUser->id,
                'article_id'  => null,       // Explicitement null pour une conversation d'échange
                'echange_id'  => $echange->id, // Lier à l'ID de l'échange fourni
            ]);
            // Optionnel : Ajoutez un log ici si la conversation est une nouvelle création
            // Log::info("Nouvelle conversation Echange créée via User::getOrCreateConversationWith: {$conversation->id} pour Echange {$echange->id}");
        }

        return $conversation;
    }
    public function favoriteDonations()
{
    return $this->belongsToMany(Donation::class, 'favorite_donations');
}
public function donations()
{
    return $this->hasMany(Donation::class);
}
public function preferredLocale()
    {
        return 'fr';
    }
    public function getEmailForPasswordResetSubject(): string
    {
        return 'Réinitialisez votre mot de passe OkazDuCoin';
    }
    public function sendPasswordResetNotification($token)
    {
        $this->notify(new CustomResetPasswordNotification($token));
    }
    public function actionsPerformed() {
    return $this->hasMany(ActivityLog::class, 'admin_id');
}

public function sanctionsReceived() {
    return $this->hasMany(ActivityLog::class, 'target_id');
}
}