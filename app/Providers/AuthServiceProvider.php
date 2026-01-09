<?php

namespace App\Providers;

use App\Models\Article;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AuthServiceProvider extends ServiceProvider
{
    public function boot()
    {
        // === POLITIQUE : Gérer un article (accepter offre, modifier, supprimer, etc.) ===
        Gate::define('manage', function ($user, $article) {
            // Sécurité absolue
            if (!$article instanceof Article) {
                return false;
            }

            if (!$article->relationLoaded('user') && $article->user_id) {
                $article->load('user');
            }

            return $user->id === (int) $article->user_id;
        });
    }
}