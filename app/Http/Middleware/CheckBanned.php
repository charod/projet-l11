<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckBanned
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
  public function handle(Request $request, Closure $next)
{
    if (Auth::check() && Auth::user()->is_banned) {
        $reason = Auth::user()->banned_reason;
        $message = $reason 
            ? "Votre compte a été banni définitivement. Motif : " . $reason 
            : "Votre compte a été banni définitivement par l'administration.";

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('error', $message);
    }

    return $next($request);
}
}
