<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class TrackVisits
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if(!$request->user()|| !$request->user()->is_admin){
DB::table('visits')->insert([
    'ip_adress' => $request->ip(),
    'page_url' => $request->fullUrl(),
    'created_at' => now(),
    'updated_at' => now(),
]);

        }
        return $next($request);
    }
}
