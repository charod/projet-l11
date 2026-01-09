<?php

namespace App\Console\Commands;

use App\Notifications\OfferExpiredNotification;
use Illuminate\Console\Command;
use App\Models\Offer;
use App\Enums\ArticleStatus;
use App\Models\Article;
use Illuminate\Support\Facades\DB;

class ExpirePendingOffers extends Command
{
    protected $signature = 'offers:expire';
    protected $description = 'Gère l’expiration des paiements (acheteurs) et des réponses (vendeurs)';

    public function handle()
    { 
        $now = now();
        $countExpired = 0;
        $countResponse = 0;

        // --- 1. LOGIQUE : PAIEMENT EXPIRÉ (Acheteur n'a pas payé après acceptation) ---
        $expiredOffers = Offer::where('is_accepted', true)
            ->where('is_paid', false)
            ->whereNotNull('expires_at')
            ->where('expires_at', '<=', $now)
            ->with(['article', 'article.user', 'user'])
            ->get();

        foreach ($expiredOffers as $offer) {
            DB::transaction(function () use ($offer, &$countExpired) {
                // Remettre l'article en vente
                $offer->article->update(['status' => ArticleStatus::AVAILABLE]);

                // Annuler l'offre
                $offer->update([
                    'is_accepted' => false,
                    'is_rejected' => true,
                    'reject_reason' => 'expired_no_payment',
                    'expired_at' => now(), 
                ]);

                // Notifications
                $offer->user->notify(new OfferExpiredNotification($offer));
                $offer->article->user->notify(new OfferExpiredNotification($offer));
                
                $countExpired++;
            });
        }
// --- LOGIQUE : LIBÉRATION DE L'ARTICLE APRÈS 1H ---
$expiredReservations = Article::where('status', ArticleStatus::RESERVED)
    ->whereHas('offers', function($q) use ($now) {
        $q->where('is_accepted', true)
          ->where('is_paid', false)
          ->whereNotNull('reserved_until')
          ->where('reserved_until', '<=', $now);
    })->get();

foreach ($expiredReservations as $article) {
    $article->update(['status' => ArticleStatus::AVAILABLE]);

}
        // --- 2. LOGIQUE : RÉPONSE EXPIRÉE (Vendeur n'a pas répondu à la proposition) ---
        $responseExpired = Offer::where('is_accepted', false)
            ->where('is_rejected', false)
            ->whereNotNull('expired_at') 
            ->where('expired_at', '<=', $now)
            ->with(['article', 'article.user', 'user'])
            ->get();

        foreach ($responseExpired as $offer) {
            DB::transaction(function () use ($offer, &$countResponse) {
                // Annuler l'offre (l'article reste AVAILABLE car il n'était pas réservé)
                $offer->update([
                    'is_rejected' => true,
                    'reject_reason' => 'expired_no_response',
                ]);

                // Notifications
                $offer->user->notify(new OfferExpiredNotification($offer));
                $offer->article->user->notify(new OfferExpiredNotification($offer));
                
                $countResponse++;
            });
        }

        $this->info("Terminé : {$countExpired} paiements expirés et {$countResponse} offres sans réponse.");
        return 0;
    }
}