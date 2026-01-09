<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\Models\SearchAlert;
use App\Models\Article;
use App\Enums\ArticleStatus; // <-- N'oubliez pas d'importer votre Enum
use App\Notifications\SearchAlertNotification;
use Illuminate\Support\Facades\Log;

class ProcessSearchAlerts implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     */
    public function __construct()
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        Log::info('Début du traitement des alertes de recherche d\'articles.');

        $alerts = SearchAlert::where('notified', false)->get();

        foreach ($alerts as $alert) {
            // Recherche des articles correspondant à la requête de l'alerte
            $matchingArticles = Article::where(function ($query) use ($alert) {
                                       $query->where('name', 'like', '%' . $alert->search_query . '%')
                                             ->orWhere('description', 'like', '%' . $alert->search_query . '%');
                                   })
                                   ->where('status', ArticleStatus::AVAILABLE->value)
                                   ->where('created_at', '>', $alert->created_at)
                                   ->get();

            if ($matchingArticles->isNotEmpty()) {
                foreach ($matchingArticles as $article) {
                    $alert->user->notify(new SearchAlertNotification($alert, $article));

                    // Marque l'alerte comme notifiée.
                    $alert->notified = true;
                    $alert->notified_at = now();
                    $alert->save();

                    Log::info("Alerte envoyée pour la recherche d'article '{$alert->search_query}' à {$alert->user->email} pour l'article {$article->name}.");
                }
            }
        }
        Log::info('Fin du traitement des alertes de recherche d\'articles.');
    }
}