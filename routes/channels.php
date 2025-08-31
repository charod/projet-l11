<?php

use Illuminate\Support\Facades\Broadcast;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;  // Import correct

// Routes pour l'authentification des canaux privés, protégées par middleware auth
Broadcast::routes(['middleware' => ['auth']]);

// Route personnalisée pour le broadcast auth (optionnel, souvent déjà incluse)
use Illuminate\Support\Facades\Route;

Route::post('/broadcasting/auth', function (Request $request) {
    \Log::info('User auth request', [
        'user_id' => Auth::id(),
        'channel' => $request->input('channel_name'),  // Accès via input()
        'socket' => $request->input('socket_id'),
    ]);
    return Broadcast::auth($request);
});
