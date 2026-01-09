<?php

namespace App\Models;

use App\Enums\ConversationType; // <-- Ajout de cet import
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;

class Conversation extends Model
{
    use HasFactory;

    protected $fillable = ['user_one_id', 'user_two_id', 'article_id', 'echange_id', 'type', 'donation_id'];

    /**
     * Get the first user associated with the conversation.
     */
    public function userOne()
    {
        return $this->belongsTo(User::class, 'user_one_id');
    }

    /**
     * Get the second user associated with the conversation.
     */
    public function userTwo()
    {
        return $this->belongsTo(User::class, 'user_two_id');
    }

    /**
     * Get the messages for the conversation.
     */
    public function messages()
    {
        return $this->hasMany(Message::class);
    }

    /**
     * Get the article associated with the conversation.
     */
    public function article()
    {
        return $this->belongsTo(Article::class);
    }

    /**
     * Get the single offer associated with the conversation (if applicable).
     * This implies conversations.offer_id exists.
     */
    public function offer()
    {
        return $this->belongsTo(Offer::class);
    }

    /**
     * Get all offers associated with the conversation.
     * This implies offers.conversation_id exists.
     */
    public function offers()
    {
        return $this->hasMany(Offer::class);
    }

    /**
     * Get the users participating in the conversation (if using a pivot table).
     */
    public function users()
    {
        return $this->belongsToMany(User::class, 'conversation_user')
                    ->withTimestamps();
    }

    /**
     * Get the exchange associated with the conversation.
     */
    public function echange()
    {
        return $this->belongsTo(Echange::class, 'echange_id');
    }

    /**
     * Get the exchange offers associated with the conversation.
     */
    public function offresEchange(): HasMany // <-- NOUVEAU (le nom était déjà correct)
    {
        return $this->hasMany(OffreEchange::class, 'conversation_id')
                    ->with(['proposeur', 'receveur', 'echangePropose.photos', 'echangeCible.photos']); // Préchargez les relations nécessaires
    }

    /**
     * Get the reservation requests associated with the conversation.
     */
    public function reservationRequests(): HasMany
    {
        return $this->hasMany(ReservationRequest::class);
    }

    /**
     * Get all related items (messages, reservation requests, exchange offers) sorted by creation date.
     */
    public function messagesAndRequestsAndOffersSorted(): Collection
    {
        $messages = $this->messages()->orderBy('created_at')->get();

        // ✅ CORRECTION ICI : Utilisez le nom de relation correct `offresEchange()`
        $offres = $this->offresEchange()
                       ->with(['echangePropose', 'echangeCible', 'proposeur', 'receveur'])
                       ->orderBy('created_at')
                       ->get();

        $reservationRequests = $this->reservationRequests()
                                     ->with(['echange', 'requester'])
                                     ->orderBy('created_at')
                                     ->get();

        return $messages->merge($offres)->merge($reservationRequests)->sortBy('created_at');
    }

    /**
     * Scope a query to only include conversations between two specific users.
     */
    public function scopeBetween(Builder $query, int $user1Id, int $user2Id): Builder
    {
        return $query->where(function ($q) use ($user1Id, $user2Id) {
            $q->where('user_one_id', $user1Id)
              ->where('user_two_id', $user2Id);
        })->orWhere(function ($q) use ($user1Id, $user2Id) {
            $q->where('user_one_id', $user2Id)
              ->where('user_two_id', $user1Id);
        });
    }

    /**
     * Get the reviews (avis) for the conversation.
     */
    public function avis()
    {
        return $this->hasMany(Avis::class, 'conversation_id');
    }

    /**
     * Find or create a conversation related to an Article.
     */
    public static function findOrCreateArticleConversation(User $user1, User $user2, Article $article): ?self
    {
        $userOneId = min($user1->id, $user2->id);
        $userTwoId = max($user1->id, $user2->id);

        $conversation = self::where('user_one_id', $userOneId)
                            ->where('user_two_id', $userTwoId)
                            ->where('article_id', $article->id)
                            ->whereNull('echange_id')
                            ->first();

        if (!$conversation) {
            try {
                $conversation = self::create([
                    'user_one_id' => $userOneId,
                    'user_two_id' => $userTwoId,
                    'article_id' => $article->id,
                    'echange_id' => null,
                    'type' => ConversationType::ARTICLE, // <-- Ajout du type
                ]);
                Log::info("Nouvelle conversation créée pour article {$article->id}: {$conversation->id} entre {$user1->id} et {$user2->id}");
            } catch (\Exception $e) {
                Log::error('Erreur lors de la création d\'une nouvelle conversation pour article: ' . $e->getMessage());
                return null;
            }
        } else {
            Log::info("Conversation existante trouvée pour article {$article->id}: {$conversation->id} entre {$user1->id} et {$user2->id}");
        }

        return $conversation;
    }

    /**
     * Find or create a conversation related to an Echange.
     *
     * @param \App\Models\User $user1
     * @param \App\Models\User $user2
     * @param \App\Models\Echange $echange
     * @return \App\Models\Conversation|null
     */
    public static function findOrCreateExchangeConversation(User $user1, User $user2, Echange $echange): ?self
    {
        $userOneId = min($user1->id, $user2->id);
        $userTwoId = max($user1->id, $user2->id);

        $conversation = self::where('user_one_id', $userOneId)
                            ->where('user_two_id', $userTwoId)
                            ->where('echange_id', $echange->id)
                            ->whereNull('article_id') // S'assurer que ce n'est pas une conversation d'article
                            ->first();

        if (!$conversation) {
            try {
                $conversation = self::create([
                    'user_one_id' => $userOneId,
                    'user_two_id' => $userTwoId,
                    'article_id' => null, // Assurez-vous que c'est null pour les conversations d'échange
                    'echange_id' => $echange->id,
                    'type' => ConversationType::EXCHANGE, // <-- Ajout du type
                ]);
                Log::info("Nouvelle conversation créée pour échange {$echange->id}: {$conversation->id} entre {$user1->id} et {$user2->id}");
            } catch (\Exception $e) {
                Log::error('Erreur lors de la création d\'une nouvelle conversation pour échange: ' . $e->getMessage());
                return null;
            }
        } else {
            Log::info("Conversation existante trouvée pour échange {$echange->id}: {$conversation->id} entre {$user1->id} et {$user2->id}");
        }

        return $conversation;
    }
    public static function findOrCreateDonationConversation(User $user1, User $user2, Donation $donation): ?self
{
    $userOneId = min($user1->id, $user2->id);
    $userTwoId = max($user1->id, $user2->id);

    $conversation = self::where('user_one_id', $userOneId)
        ->where('user_two_id', $userTwoId)
        ->where('donation_id', $donation->id)
        ->first();

    if (!$conversation) {
        $conversation = self::create([
            'user_one_id' => $userOneId,
            'user_two_id' => $userTwoId,
            'donation_id' => $donation->id,
            'type' => 'donation',
        ]);
    }

    return $conversation;
}
 public function donation()
    {
        return $this->belongsTo(Donation::class, 'donation_id');
    }
}