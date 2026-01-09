<?php

namespace App\Jobs;

use App\Models\Offer;
use App\Notifications\OfferExpirationReminderNotification;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Carbon\Carbon;

class SendOfferExpirationReminder implements ShouldQueue
{
    use Queueable, InteractsWithQueue, SerializesModels;

    public function handle()
    {
        // Offres acceptées, pas payées, expirant dans 6h ou moins
        $offers = Offer::where('is_accepted', true)
            ->whereDoesntHave('transaction', fn($q) => $q->where('status', 'paid'))
            ->whereNotNull('accepted_at')
            ->where('accepted_at', '<=', now()->subHours(42)) // 48h - 6h
            ->where('accepted_at', '>', now()->subHours(48))
            ->with('user', 'article')
            ->get();

        foreach ($offers as $offer) {
            $offer->user->notify(new OfferExpirationReminderNotification($offer));
        }
    }
}