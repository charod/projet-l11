<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Console\Scheduling\Schedule;
use App\Http\Middleware\UpdateUserLastSeen;
use App\Http\Middleware\AdminMiddleware;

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
            'checkrestriction'=> \App\Http\Middleware\CheckRestriction::class,
        ]);

        $middleware->web(append: [
            UpdateUserLastSeen::class,
            \App\Http\Middleware\CheckRestriction::class,
        ]);
    })
    ->withSchedule(function (Schedule $schedule) {
        // Ici on planifie les commandes
        $schedule->command('premium:reset')->daily();
        $schedule->command('articles:delete-expired')->dailyAt('01:00');
        $schedule->command('orders:release-funds')->dailyAt('03:00');
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
