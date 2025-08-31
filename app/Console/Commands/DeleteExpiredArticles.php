<?php

namespace App\Console\Commands;

use App\Models\Article;
use Carbon\Carbon;
use Illuminate\Console\Command;

class DeleteExpiredArticles extends Command
{
    protected $signature = 'articles:delete-expired';
    protected $description = 'Deletes articles that have expired based on their status or creation date.';

    public function handle()
    {
        $this->info('Starting deletion of expired articles...');

        // Règle 1 : Supprimer les articles terminés ou livrés après 15 jours
        $this->info('Deleting articles with "completed" or "delivered" status older than 15 days...');
        Article::whereIn('status', ['completed', 'delivered'])
            ->where('updated_at', '<', Carbon::now()->subDays(15))
            ->delete();

        // Règle 2 : Supprimer les articles non vendus après 6 mois
        $this->info('Deleting unsold articles older than 6 months...');
        Article::whereNotIn('status', ['completed', 'delivered'])
            ->where('created_at', '<', Carbon::now()->subMonths(6))
            ->delete();

        $this->info('Article deletion process completed successfully.');
    }
}