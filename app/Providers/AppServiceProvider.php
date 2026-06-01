<?php

namespace App\Providers;

use App\Models\Article;
use App\Models\Reservation;
use App\Models\User;
use App\Observers\ArticleObserver;
use App\Observers\ReservationObserver;
use App\Policies\ArticlePolicy;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;





class AppServiceProvider extends ServiceProvider
{
    protected $policies = [
    Article::class => ArticlePolicy::class,
];
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot()
    {
         Reservation::observe(ReservationObserver::class);
        Article::observe(ArticleObserver::class);

       View::composer('*', function ($view) {
    if (Auth::check()) {
        $user = Auth::user();

        $notifications = $user->notifications()
            ->whereNull('read_at')
            ->latest()
            ->take(5)
            ->get();

        $notificationCount = $user->notifications()
            ->whereNull('read_at')
            ->count();

        $view->with('navbarNotifications', $notifications);
        $view->with('notificationCount', $notificationCount);
    } else {
        $view->with('navbarNotifications', collect());
        $view->with('notificationCount', 0);
    }
});
         Paginator::defaultView('vendor.pagination.bootstrap-4');
    Paginator::defaultSimpleView('vendor.pagination.simple-bootstrap-4');
    }
    public function update(User $user, Article $article)
{
    return $user->id === $article->user_id;
}

public function delete(User $user, Article $article)
{
    return $user->id === $article->user_id;
}

}