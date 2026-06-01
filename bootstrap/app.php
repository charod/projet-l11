<?php

use App\Jobs\ProcessAutomaticAvis;
use App\Jobs\ProcessSearchAlerts;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Console\Scheduling\Schedule;
use App\Http\Middleware\UpdateUserLastSeen;
use App\Http\Middleware\AdminMiddleware;
use App\Jobs\CheckDonationRequestsExpiration;
use App\Jobs\SendDonationReservationReminder;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
        channels: __DIR__.'/../routes/channels.php',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->alias([
            'admin' => AdminMiddleware::class,
            'verified' => \Illuminate\Auth\Middleware\EnsureEmailIsVerified::class,
            'checkrestriction'=> \App\Http\Middleware\CheckRestriction::class,
        ]);

        $middleware->web(append: [
            UpdateUserLastSeen::class,
            \App\Http\Middleware\CheckRestriction::class,
            \App\Http\Middleware\CheckBanned::class,
        ]);
    })
    ->withSchedule(function (Schedule $schedule) {
        // Ici on planifie les commandes
        $schedule->command('premium:reset')->daily();
        $schedule->command('subscriptions:remind')->hourly();
        $schedule->command('articles:delete-expired')->dailyAt('01:00');
        $schedule->command('orders:release-funds')->dailyAt('03:00');
        $schedule->command('CheckExpiratedReservations')->hourly();
         $schedule->job(new ProcessSearchAlerts)->everyTenMinutes();
         $schedule->job(new ProcessAutomaticAvis())->dailyAt('03:00');
         $schedule->job(new \App\Jobs\SendOfferExpirationReminder)->everyFifteenMinutes();
       // Toutes les 15 minutes → parfait (équilibre perf / réactivité)
    $schedule->command('offers:expire')->everyFifteenMinutes()->withoutOverlapping();
    $schedule->job(new CheckDonationRequestsExpiration())->everyFifteenMinutes();
    //log dans un fichier dédié
    $schedule->command('offers:expire')
             ->everyFifteenMinutes()
             ->withoutOverlapping()
             ->appendOutputTo(storage_path('logs/offers-expire.log'));
    $schedule->job(new SendDonationReservationReminder())->everyFifteenMinutes();
         
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
