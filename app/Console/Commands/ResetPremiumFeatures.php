<?php

namespace App\Console\Commands;

use App\Models\UserPremium;
use App\Models\Article; // Importez le modèle Article
use Carbon\Carbon;
use Illuminate\Console\Command;

class ResetPremiumFeatures extends Command
{
    protected $signature = 'premium:reset';
    protected $description = 'Reset premium features for all users and their articles when the subscription expires.';

    public function handle()
    {
        $this->info('Starting deactivation of expired premium features...');

        // Étape 1 : Réinitialiser les fonctionnalités premium dans la table `user_premiums`
        $expiredFeaturedUsers = UserPremium::where('is_featured', true)
            ->where('featured_until', '<', Carbon::now())
            ->get();

        $expiredUrgentUsers = UserPremium::where('is_urgent', true)
            ->where('urgent_until', '<', Carbon::now())
            ->get();

        // Récupérer les IDs des utilisateurs dont l'abonnement "featured" est expiré
        $expiredFeaturedUserIds = $expiredFeaturedUsers->pluck('user_id');

        // Récupérer les IDs des utilisateurs dont l'abonnement "urgent" est expiré
        $expiredUrgentUserIds = $expiredUrgentUsers->pluck('user_id');

        // Mettre à jour la table `user_premiums`
        if ($expiredFeaturedUserIds->isNotEmpty()) {
            UserPremium::whereIn('user_id', $expiredFeaturedUserIds)
                ->update(['is_featured' => false, 'featured_until' => null]);
            $this->info('Successfully reset `is_featured` for ' . count($expiredFeaturedUserIds) . ' users.');
        }

        if ($expiredUrgentUserIds->isNotEmpty()) {
            UserPremium::whereIn('user_id', $expiredUrgentUserIds)
                ->update(['is_urgent' => false, 'urgent_until' => null]);
            $this->info('Successfully reset `is_urgent` for ' . count($expiredUrgentUserIds) . ' users.');
        }
        
        // Étape 2 : Réinitialiser les fonctionnalités sur les articles de ces utilisateurs
        if ($expiredFeaturedUserIds->isNotEmpty()) {
            Article::whereIn('user_id', $expiredFeaturedUserIds)
                ->update(['is_featured' => false, 'featured_until' => null]);
            $this->info('Successfully reset `is_featured` for articles of ' . count($expiredFeaturedUserIds) . ' users.');
        }

        if ($expiredUrgentUserIds->isNotEmpty()) {
            Article::whereIn('user_id', $expiredUrgentUserIds)
                ->update(['is_urgent' => false, 'urgent_until' => null]);
            $this->info('Successfully reset `is_urgent` for articles of ' . count($expiredUrgentUserIds) . ' users.');
        }

        $this->info('Premium features have been successfully reset.');
    }
}