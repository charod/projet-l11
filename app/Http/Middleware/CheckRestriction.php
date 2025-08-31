<?php

namespace App\Http\Middleware;

use Auth;
use Carbon\Carbon;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRestriction
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::user();
        // Pages autorisées pour les utilisateurs restreints
        $allowedRoutes = [
            '/',
            '/articles',
           
            'login',
            'register',
            'password.reset',
            'logout',
        ];

       if ($user && $user->restricted_until && Carbon::now()->lessThan(Carbon::parse($user->restricted_until))) {
    if (!in_array($request->getPathInfo(), $allowedRoutes)) {
        return redirect('/')->with(
            'error', 
            'Votre compte est restreint jusqu’au ' . Carbon::parse($user->restricted_until)->format('d/m/Y H:i')
        );
    }
}

        return $next($request);
    }
}
