<?php

namespace App\Listeners;

use App\Models\Badge;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class ArticleSoldListener
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(object $event): void
    {
        $salesCount = $event->article->seller->articles()
            ->where('status', \App\Enums\ArticleStatus::SOLD)
            ->count();
            $badge = Badge::firstOrCreate([
            'slug' => 'vendeur-chevronne',
            'name' => 'Vendeur chevronné',
            'description' => 'A vendu 10 articles ou plus.',
        ]);
        if($salesCount >= 10 && !$event->article->seller->badges->contains($badge->id)) {
            $event->article->seller->badges()->attach($badge->id);
        }
    }
}
