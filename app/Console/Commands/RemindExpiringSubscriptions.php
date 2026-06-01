<?php

namespace App\Console\Commands;

use App\Models\Advertisement;
use Illuminate\Console\Command;
use App\Models\User;
use App\Models\UserPremium;
use App\Notifications\SubscriptionExpiringSoon;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class RemindExpiringSubscriptions extends Command
{
    protected $signature = 'subscriptions:remind';
    protected $description = 'Envoie un mail 48h avant l\'expiration des services';

    public function handle()
    {
        // Définition de la fenêtre de tir (exactement 48h à l'avance)
        $targetTime = Carbon::now()->addHours(48);
        $windowStart = $targetTime->copy()->subHour();

        $this->info("--- Démarrage du scan des expirations (Cible: {$targetTime->format('d/m/Y H:i')}) ---");
        Log::info("Commande subscriptions:remind lancée.");

        // 1. Pour les Publicités
        $adsCount = 0;
        Advertisement::where('is_active', true)
            ->whereBetween('expires_at', [$windowStart, $targetTime])
            ->with('user')
            ->each(function($ad) use (&$adsCount) {
                if ($ad->user) {
                    $ad->user->notify(new SubscriptionExpiringSoon('votre Publicité Swiper : "' . $ad->title . '"', $ad->expires_at));
                    
                    $msg = "Notification Pub envoyée à : {$ad->user->email} pour '{$ad->title}'";
                    $this->line($msg);
                    Log::info($msg);
                    $adsCount++;
                }
            });

        // 2. Pour le Premium
        $premiumCount = 0;
        UserPremium::whereBetween('featured_until', [$windowStart, $targetTime])
            ->with('user')
            ->each(function($premium) use (&$premiumCount) {
                if ($premium->user) {
                    $premium->user->notify(new SubscriptionExpiringSoon('votre Pack Premium Articles', $premium->featured_until));
                    
                    $msg = "Notification Premium envoyée à : {$premium->user->email}";
                    $this->line($msg);
                    Log::info($msg);
                    $premiumCount++;
                }
            });

        $summary = "Scan terminé. Pubs: $adsCount, Premium: $premiumCount";
        $this->info($summary);
        Log::info($summary);
    }
}