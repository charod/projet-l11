<?php

namespace App\Console\Commands;

use App\Models\UserPremium;
use App\Models\Article;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class ResetPremiumFeatures extends Command
{
    protected $signature = 'premium:reset';
    protected $description = 'Désactive les options premium expirées (User et Articles).';

    public function handle()
    {
        $now = Carbon::now();
        $this->info("Vérification des expirations premium : $now");

        // --- ÉTAPE 1 : Gérer les expirations GLOBALES (UserPremium) ---
        
        // On récupère les IDs avant de les mettre à jour pour pouvoir nettoyer les articles après
        $expiredUserIds = UserPremium::where('is_featured', true)
            ->where('featured_until', '<', $now)
            ->pluck('user_id');

        if ($expiredUserIds->isNotEmpty()) {
            // Désactivation sur la table UserPremium
            UserPremium::whereIn('user_id', $expiredUserIds)->update([
                'is_featured' => false,
                'featured_until' => null
                // 'is_urgent' => false, // Garde le si la colonne existe encore
            ]);

            // Désactivation sur TOUS les articles de ces utilisateurs (Pack global expiré)
            Article::whereIn('user_id', $expiredUserIds)->update([
                'is_featured' => false,
                'featured_until' => null
            ]);

            $this->info("Pack Global expiré pour " . $expiredUserIds->count() . " utilisateurs.");
            Log::info("Premium expiré pour les users : " . $expiredUserIds->implode(', '));
        }

        // --- ÉTAPE 2 : Gérer les expirations INDIVIDUELLES (Articles boostés seuls) ---
        
        // Ici, on traite les articles qui ont été boostés à 0.99€ individuellement
        // et qui ne dépendent pas d'un pack global.
        $individualArticlesCount = Article::where('is_featured', true)
            ->where('featured_until', '<', $now)
            ->update([
                'is_featured' => false,
                'featured_until' => null
            ]);

        if ($individualArticlesCount > 0) {
            $this->info("Boost individuel expiré pour $individualArticlesCount articles.");
        }

        $this->info('Réinitialisation terminée avec succès.');
    }
}