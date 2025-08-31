<?php

namespace App\Listeners;

use App\Events\UserRegisteredEvent;
use App\Models\Badge;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class UserRegisteredListener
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
    public function handle(UserRegisteredEvent $event)
{
    $user = $event->user;
    $badge = Badge::firstOrCreate(['slug' => 'nouveau-membre'], [
        'name' => 'Nouveau membre',
        'description' => 'Membre depuis moins d\'un mois.',
    ]);
    $user->badges()->attach($badge->id);
}
}
