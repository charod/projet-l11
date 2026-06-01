<?php

/*
|--------------------------------------------------------------------------
| Imports
|--------------------------------------------------------------------------
*/

use App\Http\Controllers\AdController;
use App\Http\Controllers\Admin\AdminDisputeController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\HelpRequestController;
use App\Http\Controllers\AdminKeywordController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\AvisController;
use App\Http\Controllers\DisputeController;
use App\Http\Controllers\DonationController;
use App\Http\Controllers\DonationReservationRequestController;
use App\Http\Controllers\EchangeController;
use App\Http\Controllers\EchangeFinalisationController;
use App\Http\Controllers\HandoverController;
use App\Http\Controllers\HelpController;
use App\Http\Controllers\KycController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\OfferController;
use App\Http\Controllers\OffreEchangeController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\PremiumController;
use App\Http\Controllers\ReservationRequestController;
use App\Http\Controllers\SearchAlertController;
use App\Http\Controllers\ShippingController;
use App\Http\Controllers\StatsController;
use App\Http\Controllers\SubscriptionController;
use App\Http\Controllers\SupportController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\TiigWebhookController;
use App\Http\Controllers\TypingController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\WalletController;
use App\Http\Controllers\WelcomeController;
use App\Http\Controllers\Admin\ReportController;
use App\Models\City;
use App\Models\Shipping;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Broadcast;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Laravel\Fortify\Http\Controllers\NewPasswordController;
use Laravel\Fortify\Http\Controllers\TwoFactorAuthenticationController;

/*
|--------------------------------------------------------------------------
| 1. ROUTES PUBLIQUES — Pages statiques & légales
|--------------------------------------------------------------------------
*/

Route::get('/', fn() => view('welcome'));
Route::get('/qsn', fn() => view('qsn'))->name('qsn');
Route::get('/durabilite', fn() => view('durabilite'))->name('durabilite');
Route::get('/securite', fn() => view('securite'))->name('securite');
Route::get('/presse', fn() => view('presse'))->name('presse');
Route::get('/forum', fn() => view('forum'))->name('forum');
Route::get('/cookies', fn() => view('cookies'))->name('cookies');
Route::get('/conditions-generales', fn() => view('cgv'))->name('cgv');
Route::get('/cgtd', fn() => view('cgtd'))->name('cgtd');
Route::view('/mentions-legales', 'legal.mentions-legales')->name('mentions-legales');
Route::get('/charte-de-bonne-conduite', fn() => view('cdc'))->name('cdc');
Route::get('/foire-aux-bonnequestions', fn() => view('faq'))->name('faq');
Route::get('/politique-de-vie-privee', fn() => view('pvp'))->name('pvp');
Route::get('/centre-aide', [HelpController::class, 'showHelpCenter'])->name('help.center');
Route::post('/centre-aide', [HelpController::class, 'submitForm'])->name('help.submit');
Route::get('/soutenir', [SupportController::class, 'coffee'])->name('support.coffee');
Route::get('/soutenir/success', [SupportController::class, 'success'])->name('support.success');
/*
|--------------------------------------------------------------------------
| 2. ROUTES PUBLIQUES — Authentification
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {
    Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register']);

    Route::get('/login', [RegisterController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [RegisterController::class, 'login']);

    // Réinitialisation du mot de passe
    Route::get('/reset-password/{token}', [NewPasswordController::class, 'create'])
        ->name('password.reset');

    Route::post('/reset-password', [NewPasswordController::class, 'store'])
        ->name('password.update');

    // Authentification sociale
    Route::prefix('auth')->group(function () {
        Route::get('/google', [App\Http\Controllers\Auth\SocialiteController::class, 'redirectToGoogle'])->name('auth.google');
        Route::get('/google/callback', [App\Http\Controllers\Auth\SocialiteController::class, 'handleGoogleCallback'])->name('auth.google.callback');

        Route::get('/facebook', [App\Http\Controllers\Auth\SocialiteController::class, 'redirectToFacebook'])->name('auth.facebook');
        Route::get('/facebook/callback', [App\Http\Controllers\Auth\SocialiteController::class, 'handleFacebookCallback'])->name('auth.facebook.callback');

        Route::get('/apple', [App\Http\Controllers\Auth\SocialiteController::class, 'redirectToApple'])->name('auth.apple');
        Route::match(['get', 'post'], '/apple/callback', [App\Http\Controllers\Auth\SocialiteController::class, 'handleAppleCallback'])->name('auth.apple.callback');
    });
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [RegisterController::class, 'logout'])->name('logout');

    Route::get('/email/verify', function () {
        return view('auth.verify-email');
    })->name('verification.notice');
});

/*
|--------------------------------------------------------------------------
| 3. ROUTES PUBLIQUES — Articles & Échanges (lecture seule)
|--------------------------------------------------------------------------
*/

// IMPORTANT : Les routes spécifiques doivent être déclarées AVANT Route::resource()
Route::get('/articles/search', [ArticleController::class, 'search'])->name('articles.search');
Route::get('/articles/nearby', [ArticleController::class, 'nearby'])->name('articles.nearby');
Route::get('/articles/ajax-search', [ArticleController::class, 'ajaxSearch'])->name('articles.ajaxSearch');
Route::get('/articles/create-selection', fn() => view('articles.create_selection'))->name('articles.create-selection');
Route::resource('articles', ArticleController::class);

Route::get('/echanges/search', [EchangeController::class, 'search'])->name('echanges.search');
Route::get('/echanges/nearby', [EchangeController::class, 'nearby'])->name('echanges.nearby');

/*
|--------------------------------------------------------------------------
| 4. ROUTES PUBLIQUES — Dons (lecture seule)
|--------------------------------------------------------------------------
*/

Route::get('/dons', [DonationController::class, 'index'])->name('donations.index');
Route::get('/dons/{donation}', [DonationController::class, 'show'])->name('donations.show');
Route::get('/dons/proximite', [DonationController::class, 'index'])->name('donations.nearby');
Route::get('/search', [DonationController::class, 'index'])->name('search');

/*
|--------------------------------------------------------------------------
| 5. ROUTES PUBLIQUES — Explorateur par catégorie
|--------------------------------------------------------------------------
*/

Route::get('/explorer/categorie/{categoryName}', [WelcomeController::class, 'exploreByCategory'])->name('explorer.category');
Route::get('/explorer/articles/{categoryName}', [ArticleController::class, 'explorerArticlesByCategory'])->name('explorer.articles.category');
Route::get('/explorer/echanges/{categoryName}', [EchangeController::class, 'explorerByCategory'])->name('explorer.echanges.category');
Route::get('/explorer/donations/{categoryName}', [DonationController::class, 'explorerDonationsByCategory'])->name('explorer.donations.category');

/*
|--------------------------------------------------------------------------
| 6. ROUTES PUBLIQUES — API Villes
|--------------------------------------------------------------------------
*/

Route::get('/api/cities', function (Request $request) {
    $postal_code = $request->query('postal_code');
    if (!$postal_code) return response()->json([]);
    return response()->json(City::where('postal_code', 'LIKE', $postal_code . '%')->get());
});

Route::get('/search-cities', function (Request $request) {
    $query = $request->get('query');
    if (!$query) return response()->json([]);

    return response()->json(
        City::where('name', 'LIKE', '%' . $query . '%')
            ->orWhere('postal_code', 'LIKE', $query . '%')
            ->limit(10)
            ->get(['name', 'postal_code'])
            ->map(fn($city) => [
                'label'       => $city->name . ' (' . $city->postal_code . ')',
                'value'       => $city->name,
                'postal_code' => $city->postal_code,
                'city_name'   => $city->name,
            ])
    );
})->name('search.cities');

Route::get('/get-postal-codes', function (Request $request) {
    $city_name = $request->get('city_name');
    if (!$city_name) return response()->json([]);

    return response()->json(
        City::where('name', $city_name)
            ->distinct('postal_code')
            ->orderBy('postal_code')
            ->get(['postal_code'])
            ->map(fn($city) => ['label' => $city->postal_code, 'value' => $city->postal_code])
    );
})->name('get.postal.codes');

Route::get('/get-cities-by-postal-code', function (Request $request) {
    $postal_code = $request->get('postal_code');
    if (!$postal_code) return response()->json([]);

    return response()->json(
        City::where('postal_code', $postal_code)
            ->distinct('name')
            ->orderBy('name')
            ->limit(10)
            ->get(['name'])
            ->map(fn($city) => ['label' => $city->name, 'value' => $city->name])
    );
})->name('get.cities.by.postal.code');

Route::get('/cities/search', [WelcomeController::class, 'searchCities'])->name('cities.search');

/*
|--------------------------------------------------------------------------
| 7. ROUTES PUBLIQUES — Fichiers privés & Labels
|--------------------------------------------------------------------------
*/

Route::get('/private/{filename}', function ($filename) {
    $path = storage_path("app/private/{$filename}");
    abort_unless(file_exists($path), 404);
    return Response::file($path);
})->where('filename', '.*');

/*
|--------------------------------------------------------------------------
| 8. WEBHOOKS — Sans middleware CSRF
|--------------------------------------------------------------------------
*/

Route::post('/stripe/webhook', [PaymentController::class, 'handleWebhook'])
    ->name('stripe.webhook')
    ->withoutMiddleware([\App\Http\Middleware\VerifyCsrfToken::class]);

Route::post('/webhook/didit', [TiigWebhookController::class, 'handle'])
    ->name('tiig.webhook')
    ->withoutMiddleware([\App\Http\Middleware\VerifyCsrfToken::class]);

Route::post('/shipping/relay-points', [PaymentController::class, 'getRelayPoints'])
    ->name('shipping.relay-points');

/*
|--------------------------------------------------------------------------
| 9. ROUTES AUTHENTIFIÉES — Vérification email
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {
    Route::get('/email/verify', fn() => view('auth.verify-email'))->name('verification.notice');

    Route::get('/email/verify/{id}/{hash}', function (EmailVerificationRequest $request) {
        $request->fulfill();
        return redirect('/home');
    })->middleware('signed')->name('verification.verify');

    Route::post('/email/resend', function (Request $request) {
        $request->user()->sendEmailVerificationNotification();
        return back()->with('message', 'Un nouveau lien de vérification a été envoyé à votre adresse e-mail.');
    })->name('verification.resend');
});

/*
|--------------------------------------------------------------------------
| 10. ROUTES AUTHENTIFIÉES — Profil & Mon Compte
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    // --- ACCÈS RESTREINT (Auth uniquement) ---
    // Permet à l'utilisateur de corriger ses infos s'il n'a pas reçu le mail de vérification
    Route::get('/profile', [UserController::class, 'showProfile'])->name('profile');
    Route::get('/profile/security', fn() => view('profile.security'))->name('profile.security');
    Route::put('/users/{id}', [UserController::class, 'update'])->name('users.update');

    // --- ACCÈS SÉCURISÉ (Auth + Verified) ---
    Route::middleware('verified')->group(function () {
        
        // Avis et Profil public
        Route::get('/profile/{user}/avis', [AvisController::class, 'allAvis'])->name('profile.avis.all');

        // KYC (Vérification d'identité)
        Route::prefix('profile/kyc')->name('kyc.')->group(function () {
            Route::get('/', [KycController::class, 'show'])->name('show');
            Route::post('/', [KycController::class, 'store'])->name('store');
            Route::get('/start/{type}', [KycController::class, 'startVerification'])->name('start');
        });

        // 2FA (Fortify)
        Route::post('/user/two-factor-authentication', [TwoFactorAuthenticationController::class, 'store'])->name('two-factor.enable');
        Route::delete('/user/two-factor-authentication', [TwoFactorAuthenticationController::class, 'destroy'])->name('two-factor.disable');

        // Gestion des utilisateurs et favoris
     
        Route::get('/users/{id}', [UserController::class, 'show'])->name('users.show');
        Route::get('/users/{id}/edit', [UserController::class, 'edit'])->name('users.edit');
        Route::get('/users/{id}/select', [UserController::class, 'select'])->name('users.select');
        Route::get('/users/{id}/articles', [UserController::class, 'articles'])->name('users.articles');
        Route::delete('/users/{id}', [UserController::class, 'destroy'])->name('users.delete');
        Route::get('user/{user}/favorites', [UserController::class, 'favorites'])->name('user.favorites');
        Route::post('/users/{id}/send-password-reset', [UserController::class, 'sendPasswordReset'])->name('users.sendPasswordReset');

        // Mon compte — achats, ventes, commandes, historique
        Route::prefix('mon-compte')->group(function () {
            Route::get('/mes-achats', [UserController::class, 'myPurchases'])->name('user.purchases');
            Route::get('/mes-ventes-en-cours', [UserController::class, 'mySoldItems'])->name('user.sold.items');
            Route::get('/commande/{order}', [UserController::class, 'showOrder'])->name('user.order.show');
            Route::get('/history', [UserController::class, 'history'])->name('history.index');
            Route::get('/labels/{filename}', function ($filename) {
                $path = storage_path('app/labels/' . $filename);
                abort_unless(file_exists($path), 404);
                return response()->file($path);
            })->name('label.download');
        });

        // Commandes et Téléchargements
        Route::get('/user/orders/{order}', [UserController::class, 'showOrder'])->name('user.orders.show');
        Route::get('/orders/{order}/download', [UserController::class, 'download'])->name('orders.download');

        // Stripe Connect (Finances)
        Route::get('/stripe/connect', [UserController::class, 'connectStripe'])->name('stripe.connect');
    });
});
/*
|--------------------------------------------------------------------------
| 11. ROUTES AUTHENTIFIÉES — Articles (actions)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'verified'])->group(function () {

    // --- Gestion des Articles ---
    Route::prefix('articles')->name('articles.')->group(function () {
        
        // Création
        Route::get('/create', [ArticleController::class, 'create'])->name('create');
        
        // Actions sur un article spécifique
        Route::middleware('can:view,article')->group(function () { // Optionnel : ajout d'une policy si nécessaire
            Route::post('/{article}/favorite', [ArticleController::class, 'favorite'])->name('favorite');
            Route::delete('/{article}/favorite', [ArticleController::class, 'unfavorite'])->name('unfavorite');
            
            // Processus de vente / disponibilité
            Route::get('/{article}/confirm-availability', [ArticleController::class, 'showConfirmAvailability'])->name('confirm_availability');
            Route::post('/{article}/confirm-availability', [ArticleController::class, 'confirmAvailability'])->name('confirm_availability.post');
            
            // Livraison et Validation
            Route::post('/{article}/validate-code', [MessageController::class, 'validateTransactionCode'])->name('validateCode');
            Route::post('/{article}/confirm-delivery', [ArticleController::class, 'confirmDelivery'])->name('confirm_delivery');
            
            // Options payantes
            Route::post('/{article}/premium', [ArticleController::class, 'markAsPremium'])->name('premium');
        });
    });

    // --- Favoris (Général) ---
    Route::get('/favorites', [ArticleController::class, 'showFavorites'])->name('favorites.index');

});
/*
|--------------------------------------------------------------------------
| 12. ROUTES AUTHENTIFIÉES — Échanges & Offres d'échange
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'verified'])->group(function () {

    // --- Système d'Échanges ---
    Route::prefix('echanges')->name('echanges.')->group(function () {
        // Favoris sur les échanges
        Route::post('/{echange}/favorite', [EchangeController::class, 'favorite'])->name('favorite');
        Route::delete('/{echange}/favorite', [EchangeController::class, 'unfavorite'])->name('unfavorite');
        
        // Finalisation et Annulation (Logique de clôture)
        Route::post('/{offreEchange}/confirm', [EchangeFinalisationController::class, 'confirm'])->name('confirm');
        Route::post('/{offreEchange}/cancel_reservation', [EchangeFinalisationController::class, 'cancel_reservation'])->name('cancel_reservation');
    });

    // Liste globale des favoris d'échanges
    Route::get('/favorites/echanges', [EchangeController::class, 'showFavorites'])->name('echanges.favorites');

    // Ressource complète (index, show, create, store, edit, update, destroy)
    Route::resource('echanges', EchangeController::class);
    // --- Routes Offres d'échange ---
    Route::post('/offre-echanges', [OffreEchangeController::class, 'store'])->name('offre_echanges.store');
    Route::post('/offres-echange/{offreEchange}/accept', [OffreEchangeController::class, 'accept'])->name('offres-echange.accept');
    Route::post('/offres-echange/{offreEchange}/reject', [OffreEchangeController::class, 'reject'])->name('offres-echange.reject');
    Route::get('/offres-echange/{offreEchange}', [OffreEchangeController::class, 'show'])->name('offres-echange.show');
    Route::get('/offres-echange', [OffreEchangeController::class, 'index'])->name('offres-echange.index');
    // --- Offres d'Échange ---
    Route::prefix('offres-echange')->name('offres-echange.')->group(function () {
        Route::get('/', [OffreEchangeController::class, 'index'])->name('index');
        Route::post('/', [OffreEchangeController::class, 'store'])->name('store'); // Note: j'ai harmonisé le nom avec le préfixe
        Route::get('/{offreEchange}', [OffreEchangeController::class, 'show'])->name('show');
        Route::post('/{offreEchange}/accept', [OffreEchangeController::class, 'accept'])->name('accept');
        Route::post('/{offreEchange}/reject', [OffreEchangeController::class, 'reject'])->name('reject');
    });

    // --- Réservations & Transactions ---
    Route::prefix('reservations')->name('reservation.')->group(function () {
        // Demandes
        Route::post('/request/{echange}', [ReservationRequestController::class, 'store'])->name('request');
        Route::post('/{reservationRequest}/accept', [ReservationRequestController::class, 'accept'])->name('accept');
        Route::post('/{reservationRequest}/reject', [ReservationRequestController::class, 'reject'])->name('reject');
        
        // Confirmation finale de la transaction physique
        Route::post('/{reservation}/confirm-transaction', [ReservationRequestController::class, 'confirmReservationTransaction'])
            ->name('confirm_transaction')
            ->scopeBindings();
            
        Route::post('/{reservation}/cancel-transaction', [ReservationRequestController::class, 'cancelReservationTransaction'])
            ->name('cancel_transaction')
            ->scopeBindings();
    });
});
/*
|--------------------------------------------------------------------------
| 13. ROUTES AUTHENTIFIÉES — Dons (actions)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'verified'])->group(function () {

    // --- Gestion des Dons (CRUD et Actions) ---
    Route::prefix('dons')->name('donations.')->group(function () {
        
        // Création et Gestion de l'annonce
        Route::get('/create', [DonationController::class, 'create'])->name('create');
        Route::post('/', [DonationController::class, 'store'])->name('store');
        Route::get('/{donation}/edit', [DonationController::class, 'edit'])->name('edit');
        Route::put('/{donation}', [DonationController::class, 'update'])->name('update');
        Route::delete('/{donation}', [DonationController::class, 'destroy'])->name('destroy');

        // Intéraction sociale et Réservation
        Route::post('/{donation}/favorite', [DonationController::class, 'favorite'])->name('favorite');
        Route::post('/{donation}/request', [DonationReservationRequestController::class, 'store'])->name('request_reservation');
        Route::post('/{donation}/reserve', [DonationController::class, 'reserve'])->name('reserve');
        Route::post('/{donation}/given', [DonationController::class, 'markAsGiven'])->name('mark_given');
    });

    // --- Demandes de réservation de dons ---
    Route::prefix('reservation-requests')->name('reservation-requests.')->group(function () {
        Route::post('/{donation_reservations_request}/accept', [DonationReservationRequestController::class, 'accept'])->name('accept');
        Route::post('/{donation_reservations_request}/reject', [DonationReservationRequestController::class, 'reject'])->name('reject');
    });

});

// --- Binding de Modèle (Hors middleware) ---
Route::bind('donation_reservations_request', function ($value) {
    return \App\Models\DonationReservationsRequest::where('id', $value)
        ->with('donation')
        ->firstOrFail();
});

/*
|--------------------------------------------------------------------------
| 14. ROUTES AUTHENTIFIÉES — Messagerie
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'verified'])->group(function () {

    // --- Messagerie Globale ---
    Route::prefix('messages')->name('messages.')->group(function () {
        
        // Index et API
        Route::get('/', [MessageController::class, 'conversationIndex'])->name('index');
        Route::get('/api/conversation/{conversation}', [MessageController::class, 'getLatestMessages'])->name('latest');
        
        // Articles
        Route::get('/articles/{conversation}', [MessageController::class, 'showConversation'])->name('show_conversation');
        Route::post('/', [MessageController::class, 'store'])->name('store');
        Route::get('/article/{article}/latest', [MessageController::class, 'getLatestMessagesForArticle'])->name('latest.article');
        
        // Échanges
        Route::get('/echanges/{conversation}', [MessageController::class, 'showExchangeConversation'])->name('show_exchange_conversation');
        Route::post('/echanges', [MessageController::class, 'exchangeStore'])->name('exchange_store');
        Route::get('/echange/{echange}/latest', [MessageController::class, 'getLatestMessagesForExchange'])->name('latest.exchange');
        
        // Dons
        Route::get('/{conversation}/donation', [MessageController::class, 'showDonationConversation'])->name('show_donation');
        Route::post('/donation/{donation}', [MessageController::class, 'donationStore'])->name('donation_store');
        Route::get('/donation/{donation}/latest', [MessageController::class, 'latestDonationMessages'])->name('donation_latest');
    });

    // --- Création / Redirection de Conversations ---
    Route::get('/conversation/with/{user}/{article}', [MessageController::class, 'getOrCreateConversationAndRedirect'])->name('conversation.get_or_create');
    Route::get('/exchange-conversation/with/{user}/{echange}', [MessageController::class, 'getOrCreateExchangeConversationAndRedirect'])->name('exchange.get_or_create');

    // --- Événements Temps Réel (Typing) ---
    Route::post('/typing-event', [TypingController::class, 'handleTypingEvent'])->name('conversation.typing');
});
/*
|--------------------------------------------------------------------------
| 15. ROUTES AUTHENTIFIÉES — Offres d'achat & Paiements
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'verified'])->group(function () {

    Route::prefix('offers')->name('offers.')->group(function () {
        Route::post('/', [OfferController::class, 'store'])->name('store');

        Route::patch('/{offer}/accept', [OfferController::class, 'accept'])
            ->middleware('can:accept,offer')
            ->name('accept');

        Route::patch('/{offer}/reject', [OfferController::class, 'reject'])
            ->middleware('can:reject,offer')
            ->name('reject');

        Route::delete('/{offer}/canceled', [OfferController::class, 'canceled'])
            ->middleware('can:canceled,offer')
            ->name('canceled');

        Route::post('/{offer}/action', [OfferController::class, 'action'])
            ->middleware('can:update,offer')
            ->name('action');

        Route::put('/{offer}/confirm-payment', [OfferController::class, 'confirmPayment'])
            ->middleware('can:confirmPayment,offer')
            ->name('confirmPayment');

        Route::post('/{offer}/relance', [OfferController::class, 'relance'])
            ->middleware('can:relance,offer')
            ->name('relance');

        Route::get('/{offer}/payment', fn(App\Models\Offer $offer) =>
            redirect()->route('payment.form', ['offer_id' => $offer->id])
        )->name('payment');
    });

    Route::patch('/orders/{order}/cancel', [OfferController::class, 'cancel'])->name('orders.cancel');

    Route::prefix('payment')->name('payment.')->group(function () {
        Route::get('/form', [PaymentController::class, 'showPaymentForm'])->name('form');
        Route::post('/process', [PaymentController::class, 'processPayment'])->name('process');
        Route::get('/confirm', [PaymentController::class, 'paymentConfirm'])->name('confirm');
    });

    Route::post('/shipping/calculate-cost', [PaymentController::class, 'calculateShippingCost'])->name('shipping.calculate-cost');

    Route::get('/articles/{article}/direct-payment', fn(App\Models\Article $article) =>
        redirect()->route('payment.form', ['article_id' => $article->id])
    )->name('payment.direct');
});
/*
|--------------------------------------------------------------------------
| 16. ROUTES AUTHENTIFIÉES — Expédition & Remise en main propre
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'verified'])->group(function () {

    // --- Expédition (Mondial Relay, etc.) ---
    Route::prefix('shipping')->name('shipping.')->group(function () {
        
        // Étiquettes
        Route::get('/label/{shipping}', [ShippingController::class, 'showLabel'])->name('label');
        
        // Téléchargement (Logique consolidée dans le contrôleur de préférence)
        Route::get('/label/{shipping}/download', [ShippingController::class, 'downloadLabel'])->name('label.download');

        // Documents et Suivi
        Route::get('/{shipping}/order-summary-pdf', [ShippingController::class, 'generateOrderSummaryPdf'])->name('order_summary_pdf');
        Route::get('/{shipping}/tracking', [ShippingController::class, 'tracking'])->name('tracking');

        // Planification (Ramassage / Dépôt)
        Route::get('/{shipping}/schedule', [ShippingController::class, 'showScheduleForm'])->name('schedule.form');
        Route::post('/{shipping}/schedule', [ShippingController::class, 'storeSchedule'])->name('schedule.store');
    });

    // --- Remise en main propre (Handover) ---
    Route::prefix('handover')->name('handover.')->group(function () {
        
        // Validation via QR Code ou Code
        Route::get('/validate/{shipping}/{code}', [HandoverController::class, 'validateByQr'])->name('validate-by-qr');
        
        // Gestion des rendez-vous (Appointments)
        Route::get('/{appointment}/respond', [HandoverController::class, 'showResponseForm'])->name('respond.form');
        Route::post('/{appointment}/accept', [HandoverController::class, 'accept'])->name('accept');
        Route::post('/{appointment}/decline-and-propose', [HandoverController::class, 'declineAndPropose'])->name('decline.propose');

        // Confirmation finale
        Route::post('/{shipping}/confirm-delivery', [HandoverController::class, 'confirmDelivery'])->name('confirm-delivery');
    });
    Route::get('/orders/{orders}/tracking', [HandoverController::class, 'tracking'])->name('orders.tracking');

});

/*
|--------------------------------------------------------------------------
| 17. ROUTES AUTHENTIFIÉES — Wallet & Abonnements
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'verified'])->group(function () {

    // --- Gestion du Portefeuille (Wallet) ---
    Route::prefix('wallet')->name('wallet.')->group(function () {
        Route::get('/', [WalletController::class, 'index'])->name('index');
        Route::get('/transactions', [WalletController::class, 'transactions'])->name('transactions');
        
        // Retrait d'argent : sécurité maximale
        Route::post('/withdraw', [WalletController::class, 'requestWithdrawal'])->name('withdraw');
    });

    // --- Abonnements & Services Premium ---
    Route::get('/subscriptions', [SubscriptionController::class, 'index'])->name('subscriptions.index');

    Route::prefix('premium')->name('premium.')->group(function () {
        Route::post('checkout', [PremiumController::class, 'checkout'])->name('checkout');
        Route::get('success', [PremiumController::class, 'success'])->name('success');
        Route::get('cancel', [PremiumController::class, 'cancel'])->name('cancel');
    });

});

/*
|--------------------------------------------------------------------------
| 18. ROUTES AUTHENTIFIÉES — Publicités (Ads)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'verified'])->prefix('ads')->name('ads.')->group(function () {
    
    // Affichage et Liste
    Route::get('/', [AdController::class, 'index'])->name('index');
    
    // Création d'une publicité
    Route::get('/create', [AdController::class, 'create'])->name('create');
    Route::post('/store', [AdController::class, 'store'])->name('store');
    
    // Modification (Edition)
    Route::get('/{ad}/edit', [AdController::class, 'edit'])->name('edit');
    Route::put('/{ad}/update', [AdController::class, 'update'])->name('update');
    
    // Tunnel de paiement / Confirmation (Stripe/Abonnement)
    Route::get('/success/{ad}', [AdController::class, 'success'])->name('success');
    Route::get('/cancel', [AdController::class, 'cancel'])->name('cancel');
    
    // Gestion de l'abonnement publicitaire
    Route::post('/stop', [AdController::class, 'stopSubscription'])->name('stop');
});

/*
|--------------------------------------------------------------------------
| 19. ROUTES AUTHENTIFIÉES — Avis, Notifications, Alertes de recherche
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'verified'])->group(function () {

    // --- Système d'Avis (Réputation) ---
    Route::prefix('avis')->name('avis.')->group(function () {
        Route::get('/', [AvisController::class, 'index'])->name('index');
        Route::get('/create', [AvisController::class, 'create'])->name('create');
        Route::post('/', [AvisController::class, 'store'])->name('store');
    });

    // --- Notifications ---
    Route::prefix('notifications')->name('notifications.')->group(function () {
        Route::get('/', [NotificationController::class, 'index'])->name('index');
      Route::get('/{id}/read', [NotificationController::class, 'markAsRead'])->name('read');
       Route::patch('/mark-all-as-read', [NotificationController::class, 'markAllAsRead'])->name('markAllAsRead');
    });

    // --- Alertes de Recherche ---
    Route::prefix('search')->name('search.')->group(function () {
        Route::post('/subscribe', [SearchAlertController::class, 'subscribe'])->name('subscribe');
        Route::delete('/alerts/{alert}', [SearchAlertController::class, 'unsubscribe'])->name('alerts.unsubscribe');
        Route::get('/alerts', [SearchAlertController::class, 'index'])->name('alerts.index'); // Simplifié de 'my-search-alerts'
    });

});

/*
|--------------------------------------------------------------------------
| 20. ROUTES AUTHENTIFIÉES — Tickets, Litiges & Signalements
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'verified'])->group(function () {

    // --- Support & Signalements ---
    Route::post('/tickets', [TicketController::class, 'store'])->name('tickets.store');
    Route::post('/reports', [\App\Http\Controllers\ReportController::class, 'store'])->name('reports.store');

    // --- Système de Litiges (Disputes) ---
    Route::prefix('disputes')->name('disputes.')->group(function () {
        
        // Vues générales et Index
        Route::get('/seller/disputes', [DisputeController::class, 'sellerIndex'])->name('seller_index');
        Route::get('/dashboard/disputes', [UserController::class, 'myDisputes'])->name('user_disputes'); // Note : Renommé pour cohérence
        
        // CRUD de base (Resource)
        // Attention : Route::resources génère déjà store et show, 
        // j'ai nettoyé les doublons pour plus de clarté.
        Route::get('/', [DisputeController::class, 'index'])->name('index');
        Route::get('/{dispute}', [DisputeController::class, 'show'])->name('show');
        Route::post('/', [DisputeController::class, 'store'])->name('store');

        // Actions communes
        Route::post('/{dispute}/reply', [DisputeController::class, 'reply'])->name('reply');
        Route::post('/{dispute}/report', [DisputeController::class, 'disputesReport'])->name('report');

        // Actions spécifiques au VENDEUR
        Route::prefix('{dispute}/seller')->group(function () {
            Route::post('/upload-label', [DisputeController::class, 'uploadReturnLabel'])->name('label.upload');
            Route::post('/confirm-received', [DisputeController::class, 'confirmReturnReceived'])->name('return.received');
        });

        // Actions spécifiques à l'ACHETEUR
        Route::prefix('{dispute}/buyer')->group(function () {
            Route::post('/confirm-shipping', [DisputeController::class, 'confirmReturnShipping'])->name('return.confirm_shipping');
        });
    });

});

/*
|--------------------------------------------------------------------------
| 21. ROUTES ADMIN
|--------------------------------------------------------------------------
*/

// --- ZONE ADMINISTRATION (Auth + Admin + Verified) ---
Route::middleware(['auth', 'admin', 'verified'])->prefix('admin')->name('admin.')->group(function () {

    // Tableau de bord global
    Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // --- Statistiques ---
    Route::prefix('stats')->name('stats.')->group(function () {
        Route::get('/', [StatsController::class, 'index'])->name('index');
        Route::get('/users/new', [StatsController::class, 'newUsers'])->name('users.new');
    });

    // --- Modération des Utilisateurs ---
    Route::prefix('users')->name('users.')->group(function () {
        Route::put('{user}/restrict', [DashboardController::class, 'restrict'])->name('restrict');
        Route::put('{user}/unrestrict', [DashboardController::class, 'unrestrict'])->name('unrestrict');
        Route::put('{user}/ban', [DashboardController::class, 'ban'])->name('ban');
        Route::put('{user}/unban', [DashboardController::class, 'unban'])->name('unban');
        Route::delete('{user}/delete', [DashboardController::class, 'destroy'])->name('delete');
    });

    // --- Gestion des Signalements (Reports) ---
    Route::prefix('reports')->name('reports.')->group(function () {
        Route::get('/', [ReportController::class, 'index'])->name('index');
        Route::delete('/{report}', [ReportController::class, 'destroy'])->name('destroy');
        Route::patch('/{report}/status', [ReportController::class, 'updateStatus'])->name('updateStatus');
        
        // Suppression de contenus signalés
        Route::delete('/articles/{article}', [ReportController::class, 'deleteArticle'])->name('deleteArticle');
        Route::delete('/echanges/{echange}', [ReportController::class, 'deleteEchange'])->name('deleteEchange');
    });

    // --- Support & Aide ---
    Route::prefix('help-requests')->name('help_requests.')->group(function () {
        Route::get('/', [HelpRequestController::class, 'index'])->name('index');
        Route::get('/{helpRequest}', [HelpRequestController::class, 'show'])->name('show');
        Route::post('/{helpRequest}/respond', [HelpRequestController::class, 'respond'])->name('respond');
    });

    // --- Arbitrage des Litiges ---
    Route::prefix('disputes')->name('disputes.')->group(function () {
        Route::get('/', [AdminDisputeController::class, 'index'])->name('index');
        Route::post('/{dispute}/resolve', [AdminDisputeController::class, 'resolve'])->name('resolve');
    });

    // --- Vérification KYC (Identité) ---
    Route::prefix('kyc')->name('kyc.')->group(function () {
        Route::get('/', [\App\Http\Controllers\Admin\KycAdminController::class, 'index'])->name('index');
        Route::post('/{id}/approve', [\App\Http\Controllers\Admin\KycAdminController::class, 'approve'])->name('approve');
        Route::post('/{id}/reject', [\App\Http\Controllers\Admin\KycAdminController::class, 'reject'])->name('reject');
    });

    // --- Sécurité : Mots-clés bannis ---
    Route::prefix('keywords')->name('keywords.')->group(function () {
        Route::get('/logs', [AdminKeywordController::class, 'logs'])->name('logs');
        Route::get('/', [AdminKeywordController::class, 'index'])->name('index');
        Route::post('/', [AdminKeywordController::class, 'store'])->name('store');
        Route::delete('/{keyword}', [AdminKeywordController::class, 'destroy'])->name('destroy');
    });

   // --- Logistique & Étiquettes ---
    Route::patch('/labels/{label}/mark-recovered', [DashboardController::class, 'markLabelRecovered'])->name('labels.mark-recovered');
});
/*
|--------------------------------------------------------------------------
| 22. BROADCAST & CHANNELS
|--------------------------------------------------------------------------
*/

Broadcast::routes();

Broadcast::channel('chat.{articleId}.{userOne}.{userTwo}', function ($user, $articleId, $userOne, $userTwo) {
    return (int) $user->id === (int) $userOne || (int) $user->id === (int) $userTwo;
});

/*
|--------------------------------------------------------------------------
| 23. ROUTE DE TEST (à supprimer en production)
|--------------------------------------------------------------------------
*/

Route::get('/test-perspective', function () {
    $apiKey = config('services.perspective.key');
    $text = "Tu es un idiot inutile. Personne ne veut de toi.";
    $payload = [
        'comment'             => ['text' => $text],
        'requestedAttributes' => [
            'TOXICITY'           => new \stdClass(),
            'INSULT'             => new \stdClass(),
            'THREAT'             => new \stdClass(),
            'SEXUALLY_EXPLICIT'  => new \stdClass(),
            'PROFANITY'          => new \stdClass(),
        ],
        'languages' => ['fr'],
    ];
    $response = Http::post("https://commentanalyzer.googleapis.com/v1alpha1/comments:analyze?key={$apiKey}", $payload);
    return ['status' => $response->status(), 'json' => $response->json()];
});
/*
|--------------------------------------------------------------------------
| 24. ROUTE USERS 
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'admin', 'verified'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/users', [UserController::class, 'index'])->name('users.index');
});
Route::post('/typing-event', function (Request $request) {
    // Vous pouvez implémenter la logique de typing ici
    // Par exemple, broadcast à l'autre utilisateur
    return response()->json(['success' => true]);
})->middleware('auth');
