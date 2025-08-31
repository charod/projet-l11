<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Models\Badge;
use Illuminate\Console\Command;
use Carbon\Carbon;

class AssignExistingUserBadges extends Command
{
    protected $signature = 'badges:assign-existing';
    protected $description = 'Assigns badges to existing users based on their criteria.';

    public function handle()
    {
        $this->info('Attribution des badges aux utilisateurs existants...');

        $users = User::with('articles', 'badges')->get();

        foreach ($users as $user) {
            $this->comment("Traitement de l'utilisateur: {$user->name}");

            $daysSinceRegistration = $user->created_at->diffInDays(Carbon::now());
            $this->info("  -> Jours depuis l'inscription : {$daysSinceRegistration}");

            // Condition ajustée pour l'utilisateur CHABI (97 jours d'ancienneté)
            if ($daysSinceRegistration >= 90) { 
                $badge = Badge::firstOrCreate(['slug' => 'ancien'], [
                    'name' => 'Ancien',
                    'description' => 'Membre depuis plus de 3 mois.',
                ]);
                $user->badges()->syncWithoutDetaching($badge->id);
                $this->info('  -> Badge "Ancien" attribué.');
            }

            $soldArticlesCount = $user->articles()->where('status', 'sold')->count();
            $this->info("  -> Articles vendus : {$soldArticlesCount}");

            // Condition ajustée pour l'utilisateur CHABI (5 articles vendus)
            if ($soldArticlesCount >= 5) {
                $badge = Badge::firstOrCreate(['slug' => 'vendeur-chevronne'], [
                    'name' => 'Vendeur chevronné',
                    'description' => 'A vendu 5 articles ou plus.',
                ]);
                $user->badges()->syncWithoutDetaching($badge->id);
                $this->info('  -> Badge "Vendeur chevronné" attribué.');
            }
            
            // Condition non ajustée pour le badge "Nouveau membre" (toujours <= 30 jours)
            if ($daysSinceRegistration <= 30) {
                $badge = Badge::firstOrCreate(['slug' => 'nouveau-membre'], [
                    'name' => 'Nouveau membre',
                    'description' => 'Membre depuis moins d\'un mois.',
                ]);
                $user->badges()->syncWithoutDetaching($badge->id);
                $this->info('  -> Badge "Nouveau membre" attribué.');
            }
        }
        $this->info('Attribution des badges terminée !');
    }
}