<?php

use App\Http\Controllers\Admin\AdminDisputeController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\HelpRequestController;
use App\Http\Controllers\AvisController;
use App\Http\Controllers\DonationController;
use App\Http\Controllers\DonationReservationRequestController;
use App\Http\Controllers\EchangeController;
use App\Http\Controllers\HandoverController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\PremiumController;
use App\Http\Controllers\ShippingController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\TypingController; // Corrected import
use App\Http\Controllers\WalletController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\OfferController;
use App\Http\Controllers\PhotoController; // Not used, consider removing
use App\Http\Controllers\UserController;
use App\Models\City;
use App\Models\Conversation; // <-- Assurez-vous d'avoir cet import crucial
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\ComplycubeWebhookController; // Not used, consider removing
use App\Http\Controllers\DisputeController;
use App\Http\Controllers\DonationReservationsRequestController;
use App\Http\Controllers\EchangeFinalisationController;
use App\Http\Controllers\HelpController;
use App\Http\Controllers\KycController;
use App\Http\Controllers\OffreEchangeController;
use App\Http\Controllers\ReservationRequestController;
use App\Http\Controllers\SearchAlertController;
use App\Http\Controllers\TiigWebhookController;
use App\Models\Shipping;
use Illuminate\Support\Facades\Broadcast;
use Illuminate\Support\Facades\Http; // Used in /test-perspective
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Laravel\Fortify\Http\Controllers\NewPasswordController;
use Laravel\Fortify\Http\Controllers\TwoFactorAuthenticationController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// --- Routes Générales / Statiques ---
Route::get('/', function () {
    return view('welcome');
});

Route::get('/create', function () {
    return view('users.create'); // Vérifiez si cette vue est toujours pertinente
});

Route::get('/articles/create-selection', function () {
    return view('articles.create_selection');
})->name('articles.create-selection');

// Routes légales et d'aide
Route::get('/conditions-generales', function () {
    return view('cgv');
})->name('cgv');
Route::get('cgtd', function () {
    return view('cgtd');
})->name('cgtd');
Route::view('/mentions-legales', 'legal.mentions-legales')->name('mentions-legales');
Route::get('/charte-de-bonne-conduite', function () {
    return view('cdc');
})->name('cdc');
Route::get('/foire-aux-bonnequestions', function () {
    return view('faq');
})->name('faq');
Route::get('/politique-de-vie-privee', function () {
    return view('pvp');
})->name('pvp');
Route::get('/centre-aide', [HelpController::class, 'showHelpCenter'])->name('help.center');
Route::post('/centre-aide', [HelpController::class, 'submitForm'])->name('help.submit');

// Route API pour les villes
Route::get('/api/cities', function (Request $request) {
    $postal_code = $request->query('postal_code');
    if (!$postal_code) {
        return response()->json([]);
    }
    $cities = City::where('postal_code', 'LIKE', $postal_code . '%')->get();
    return response()->json($cities);
});

// Route pour les fichiers privés (par exemple, des labels d'expédition)
Route::get('/private/{filename}', function ($filename) {
    $path = storage_path("app/private/{$filename}");
    if (!file_exists($path)) {
        abort(404);
    }
    return Response::file($path);
})->where('filename', '.*');

// --- Routes d'Authentification ---
Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register']);
Route::get('/login', [RegisterController::class, 'showLoginForm'])->name('login');
Route::post('/login', [RegisterController::class, 'login']);
Route::post('/logout', [RegisterController::class, 'logout'])->name('logout');

// Route pour les événements de frappe (typing)
Route::post('/typing-event', [TypingController::class, 'handleTypingEvent'])
    ->middleware('auth')
    ->name('conversation.typing');

// Pour créer un signalement
Route::post('/reports', [\App\Http\Controllers\ReportController::class, 'store'])
    ->name('reports.store')
    ->middleware('auth');

// --- Routes Administratives (Admin) ---
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Gestion des requêtes d'aide
    Route::get('help-requests', [HelpRequestController::class, 'index'])->name('help_requests.index');
    Route::get('help-requests/{helpRequest}', [HelpRequestController::class, 'show'])->name('help_requests.show');
    Route::post('help-requests/{helpRequest}/respond', [HelpRequestController::class, 'respond'])->name('help_requests.respond');

    // Gestion des signalements
  Route::resource('reports', ReportController::class)
    ->only(['index', 'destroy']);
    Route::patch('reports/{report}/status', [ReportController::class, 'updateStatus'])->name('reports.updateStatus');
    Route::delete('articles/{article}/delete-from-report', [ReportController::class, 'deleteArticle'])->name('reports.deleteArticle');
    Route::delete('echanges/{echange}/delete-from-report', [ReportController::class, 'deleteEchange'])->name('reports.deleteEchange');

    // Gestion des utilisateurs (admin dashboard)
    Route::put('/users/{user}/restrict', [DashboardController::class, 'restrict'])->name('users.restrict');
    Route::put('/users/{user}/unrestrict', [DashboardController::class, 'unrestrict'])->name('users.unrestrict');
    Route::delete('/users/{user}/delete', [DashboardController::class, 'destroy'])->name('users.delete');

    // Gestion des litiges (disputes)
    Route::get('/disputes-reports', [AdminDisputeController::class, 'index'])->name('disputes.index');
    Route::post('/disputes/{dispute}/resolve', [AdminDisputeController::class, 'resolve'])->name('disputes.resolve');

    // Gestion du KYC (Know Your Customer)
    Route::get('/kyc', [App\Http\Controllers\Admin\KycAdminController::class, 'index'])->name('kyc.index');
    Route::post('/kyc/{id}/approve', [App\Http\Controllers\Admin\KycAdminController::class, 'approve'])->name('kyc.approve');
    Route::post('/kyc/{id}/reject', [App\Http\Controllers\Admin\KycAdminController::class, 'reject'])->name('kyc.reject');
});

// --- Routes Protégées par 'auth' Middleware ---
Route::middleware('auth')->group(function () {

    // --- Routes Utilisateur (Mon Compte, Profil) ---
    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::get('/users/{id}/edit', [UserController::class, 'edit'])->name('users.edit');
    Route::get('/users/{id}', [UserController::class, 'show'])->name('users.show');
    Route::get('/users/{id}/select', [UserController::class, 'select'])->name('users.select');
    Route::get('/users/{id}/articles', [UserController::class, 'articles'])->name('users.articles');
    Route::put('/users/{id}', [UserController::class, 'update'])->name('users.update');
    Route::delete('/users/{id}', [UserController::class, 'destroy'])->name('users.delete'); // Attention, doublon possible avec admin.users.delete si user peut s'autodétruire

    Route::get('/mon-compte/mes-achats', [UserController::class, 'myPurchases'])->name('user.purchases');
    Route::get('/mon-compte/mes-ventes-en-cours', [UserController::class, 'mySoldItems'])->name('user.sold.items');
    Route::get('/mon-compte/commande/{order}', [UserController::class, 'showOrder'])->name('user.order.show');
    Route::get('/mon-compte/labels/{filename}', function ($filename) {
        $path = storage_path('app/labels/' . $filename);
        if (!file_exists($path)) {
            abort(404);
        }
        return response()->file($path);
    })->name('label.download');
// Route pour afficher le formulaire de planification (Vendeur)
Route::get('/shipping/{shipping}/schedule', [ShippingController::class, 'showScheduleForm'])
     ->name('shipping.schedule.form');

// Route pour soumettre les créneaux proposés (Vendeur)
Route::post('/shipping/{shipping}/schedule', [ShippingController::class, 'storeSchedule'])
     ->name('shipping.schedule.store');
Route::post('/handover/{appointment}/accept', [HandoverController::class, 'accept'])
    ->name('handover.accept')
    ->middleware('auth');
// routes/web.php
Route::post('/handover/{shipping}/confirm-delivery', [HandoverController::class, 'confirmDelivery'])
    ->name('handover.confirm-delivery')
    ->middleware('auth');
    // 3. Refus et Contre-proposition (POST)
    Route::post('/{appointment}/decline-and-propose', [HandoverController::class, 'declineAndPropose'])
         ->name('handover.decline.propose');
           Route::get('/{appointment}/respond', [HandoverController::class, 'showResponseForm'])
         ->name('handover.respond.form');

Route::get('/shipping/label/{shipping}/download', function (Shipping $shipping) {
    // Vérifier si le chemin de l'étiquette est un chemin de stockage local
    if (Str::startsWith($shipping->label_url, 'labels/')) {
        $path = $shipping->label_url;
        if (Storage::exists($path)) {
            // Télécharger le fichier PDF
            return Storage::download($path, 'mondialrelay-label-' . $shipping->tracking_number . '.pdf');
        }
    } 
    // Si ce n'est pas un chemin local (par exemple, c'est l'URL directe de l'API MR)
    // ou si le fichier local n'existe pas, tenter de rediriger vers l'URL externe
    else if (filter_var($shipping->label_url, FILTER_VALIDATE_URL)) {
        return redirect()->away($shipping->label_url);
    }

    // Gérer le cas où l'étiquette n'est pas trouvée
    abort(404, 'L\'étiquette de livraison n\'a pas pu être trouvée ou téléchargée.');

})->name('shipping.label.download')->middleware(['auth']);
    Route::get('/profile', [UserController::class, 'showProfile'])->name('profile');
    Route::get('/profile/{user}/avis', [AvisController::class, 'allAvis'])->name('profile.avis.all');
    Route::get('/profile/security', function () {
        return view('profile.security');
    })->name('profile.security');

    // 2FA (Fortify)
    Route::post('/user/two-factor-authentication', [TwoFactorAuthenticationController::class, 'store'])->name('two-factor.enable');
    Route::delete('/user/two-factor-authentication', [TwoFactorAuthenticationController::class, 'destroy'])->name('two-factor.disable');

    // KYC (Know Your Customer)
    Route::get('/profile/kyc', [KycController::class, 'show'])->name('kyc.show');
    Route::post('/profile/kyc', [KycController::class, 'store'])->name('kyc.store');
    Route::get('/kyc/start/{type}', [KycController::class, 'startVerification'])->name('kyc.start');


    // --- Routes Articles ---
    Route::get('/articles/create', [ArticleController::class, 'create'])->name('articles.create');
    Route::post('/articles/{article}/favorite', [ArticleController::class, 'favorite'])->name('articles.favorite');
    Route::delete('/articles/{article}/favorite', [ArticleController::class, 'unfavorite'])->name('articles.unfavorite');
    Route::get('/favorites', [ArticleController::class, 'showFavorites'])->name('favorites.index');
    Route::get('/articles/{article}/confirm-availability', [ArticleController::class, 'showConfirmAvailability'])->name('articles.confirm_availability');
    Route::post('/articles/{article}/confirm-availability', [ArticleController::class, 'confirmAvailability'])->name('articles.confirm_availability.post');
    Route::post('/articles/{article}/validate-code', [MessageController::class, 'validateTransactionCode'])->name('articles.validateCode');
    Route::post('/articles/{article}/confirm-delivery', [ArticleController::class, 'confirmDelivery'])->name('articles.confirm_delivery');
    Route::post('/articles/{article}/premium', [ArticleController::class, 'markAsPremium'])->name('articles.premium'); // Correction de la méthode

    // --- Routes Expédition (Shipping) ---
  Route::get('/shipping/label/{shipping}', [ShippingController::class, 'showLabel'])
    ->name('shipping.label')
    ->middleware(['auth']); // Protection par l'authentification

// Route pour télécharger l'étiquette (spécifiquement pour le vendeur)
Route::get('/shipping/label/{shipping}/download', [ShippingController::class, 'downloadLabel'])
    ->name('shipping.label.download')
    ->middleware(['auth']); // Vous pouvez ajouter une politique plus stricte ici si nécessaire

// Route pour générer un récapitulatif PDF (interne)
Route::get('/shipping/{shipping}/order-summary-pdf', [ShippingController::class, 'generateOrderSummaryPdf'])
    ->name('shipping.order_summary_pdf')
    ->middleware(['auth']);

// Route pour le suivi de colis
Route::get('/shipping/{shipping}/tracking', [ShippingController::class, 'tracking'])
    ->name('shipping.tracking')
    ->middleware(['auth']);
Route::post('/shipping/calculate-cost', [PaymentController::class, 'calculateShippingCost'])->name('shipping.calculate-cost');
    // --- Routes Wallet ---
    Route::get('/wallet', [WalletController::class, 'index'])->name('wallet.index');
    Route::post('/wallet/withdraw', [WalletController::class, 'requestWithdrawal'])->name('wallet.withdraw'); // Utiliser requestWithdrawal du contrôleur

    // --- Routes Échanges ---
    Route::post('/echanges/{echange}/favorite', [EchangeController::class, 'favorite'])->name('echanges.favorite');
    Route::delete('/echanges/{echange}/favorite', [EchangeController::class, 'unfavorite'])->name('echanges.unfavorite');
    Route::get('/favorites/echanges', [EchangeController::class, 'showFavorites'])->name('echanges.favorites');
    Route::get('/echanges/search', [EchangeController::class, 'search'])->name('echanges.search');
    Route::get('/echanges/nearby', [EchangeController::class, 'nearby'])->name('echanges.nearby');
    Route::resource('echanges', EchangeController::class); // Gère echanges.index, .show, .create, .store, .edit, .update, .destroy

    // --- Routes Offres d'échange ---
    Route::post('/offre-echanges', [OffreEchangeController::class, 'store'])->name('offre_echanges.store');
    Route::post('/offres-echange/{offreEchange}/accept', [OffreEchangeController::class, 'accept'])->name('offres-echange.accept');
    Route::post('/offres-echange/{offreEchange}/reject', [OffreEchangeController::class, 'reject'])->name('offres-echange.reject');
    Route::get('/offres-echange/{offreEchange}', [OffreEchangeController::class, 'show'])->name('offres-echange.show');
    Route::get('/offres-echange', [OffreEchangeController::class, 'index'])->name('offres-echange.index');

    // --- Routes Finalisation Echange / Réservation ---
    Route::post('/echanges/{offreEchange}/confirm', [EchangeFinalisationController::class, 'confirm'])->name('echanges.confirm');
    Route::post('/echanges/{offreEchange}/cancel_reservation', [EchangeFinalisationController::class, 'cancelReservation'])->name('echanges.cancel_reservation');
    Route::post('/reservations/request/{echange}', [ReservationRequestController::class, 'store'])->name('reservation.request');
    Route::post('/reservations/{reservationRequest}/accept', [ReservationRequestController::class, 'accept'])->name('reservation.accept');
    Route::post('/reservations/{reservationRequest}/reject', [ReservationRequestController::class, 'reject'])->name('reservation.reject');
    Route::post('/reservations/{reservation}/confirm-transaction', [ReservationRequestController::class, 'confirmReservationTransaction'])->name('reservation.confirm_transaction')->scopeBindings();
    Route::post('/reservations/{reservation}/cancel-transaction', [ReservationRequestController::class, 'cancelReservationTransaction'])->name('reservation.cancel_transaction')->scopeBindings();

    // --- Routes Messagerie ---
    Route::get('/messages', [MessageController::class, 'conversationIndex'])->name('messages.index');
    Route::get('/messages/articles/{conversation}', [MessageController::class, 'showConversation'])->name('messages.show_conversation');
    Route::get('/messages/echanges/{conversation}', [MessageController::class, 'showExchangeConversation'])->name('messages.show_exchange_conversation');
    Route::post('/messages', [MessageController::class, 'store'])->name('messages.store'); // Pour articles
    Route::post('/messages/echanges', [MessageController::class, 'exchangeStore'])->name('messages.exchange_store'); // Pour échanges
    Route::get('/conversation/with/{user}/{article}', [MessageController::class, 'getOrCreateConversationAndRedirect'])->name('conversation.get_or_create');
    Route::get('/exchange-conversation/with/{user}/{echange}', [MessageController::class, 'getOrCreateExchangeConversationAndRedirect'])->name('exchange.get_or_create');
    Route::get('/messages/article/{article}/latest', [MessageController::class, 'getLatestMessagesForArticle'])->name('messages.latest.article');
    Route::get('/messages/echange/{echange}/latest', [MessageController::class, 'getLatestMessagesForExchange'])->name('messages.latest.exchange');
    Route::get('/api/messages/conversation/{conversation}', [MessageController::class, 'getLatestMessages'])->name('messages.latest'); // Assurez-vous que cette méthode est différente de celles ci-dessus ou gère les deux types.
    Route::get('/messages/{conversation}/donation', [MessageController::class, 'showDonationConversation'])->name('messages.show_donation');
    // --- Routes Offres (d'achat) ---
    Route::post('/offers', [OfferController::class, 'store'])->name('offers.store');
    Route::patch('/offers/{offer}/accept', [OfferController::class, 'accept'])->name('offers.accept');
Route::patch('/offers/{offer}/reject', [OfferController::class, 'reject'])->name('offers.reject');
Route::delete('/offers/{offer}/canceled', [OfferController::class, 'canceled'])->name('offers.canceled');   
// Option bonus : tu peux garder la route générique si tu veux
Route::post('offers/{offer}/action', [OfferController::class, 'action'])
    ->name('offers.action');
    Route::post('offers/{offer}/action', [OfferController::class, 'action'])->name('offers.action');
    Route::put('/offers/{offer}/confirm-payment', [OfferController::class, 'confirmPayment'])->name('offers.confirmPayment'); // C'est ici que l'offre est marquée 'paid'

    // --- Routes Paiements (Stripe) ---
    // Utilisez une seule route pour le formulaire de paiement, qui peut prendre article_id ou offer_id
    Route::get('/payment/form', [PaymentController::class, 'showPaymentForm'])->name('payment.form');
    // Redirection pour l'achat direct, pour utiliser la méthode showPaymentForm unifiée
    Route::get('articles/{article}/direct-payment', function (App\Models\Article $article) {
        return redirect()->route('payment.form', ['article_id' => $article->id]);
    })->name('payment.direct');
    // Redirection pour le paiement d'une offre, pour utiliser la méthode showPaymentForm unifiée
    Route::get('offers/{offer}/payment', function (App\Models\Offer $offer) {
        return redirect()->route('payment.form', ['offer_id' => $offer->id]);
    })->name('payment.offer');

   Route::post('/offers/{offer}/relance', [OfferController::class, 'relance'])
    ->name('offers.relance')
    ->middleware('auth');
    Route::post('/payment/process', [PaymentController::class, 'processPayment'])->name('payment.process');
    Route::get('/payment/confirm', [PaymentController::class, 'paymentConfirm'])->name('payment.confirm');

    // --- Routes Avis ---
    Route::get('/avis/create', [AvisController::class, 'create'])->name('avis.create'); // La route `articles/{article}/avis/create` n'est plus nécessaire ici
    Route::post('/avis', [AvisController::class, 'store'])->name('avis.store');
    Route::get('/avis', [AvisController::class, 'index'])->name('avis.index');

   Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');

    // C'EST LA CORRECTION :
    // Remplacez la route anonyme par celle qui pointe vers votre contrôleur
    // J'ai renommé la route 'notifications.read' pour correspondre à votre vue
    Route::patch('/notifications/{id}/read', [NotificationController::class, 'markAsRead'])->name('notifications.read');

    Route::patch('/notifications/mark-all-as-read', [NotificationController::class, 'markAllAsRead'])->name('notifications.markAllAsRead');// routes/web.php
Route::patch('/notifications/{notification}/read', [NotificationController::class, 'markAsRead'])->name('notifications.read');
    // --- Routes Stripe Connect (pour les vendeurs) ---
    Route::get('/stripe/connect', [UserController::class, 'connectStripe'])->name('stripe.connect');

    // --- Routes Premium (Abonnements) ---
    Route::prefix('premium')->name('premium.')->group(function () {
        Route::post('checkout', [PremiumController::class, 'checkout'])->name('checkout');
        Route::get('success', [PremiumController::class, 'success'])->name('success');
        Route::get('cancel', [PremiumController::class, 'cancel'])->name('cancel');
    });

    // --- Routes Commandes (Annulation) ---
    Route::get('/user/orders/{order}', [UserController::class, 'showOrder'])->name('user.orders.show'); // Duplique user.order.show
    Route::patch('/orders/{order}/cancel', [OfferController::class, 'cancel'])->name('orders.cancel'); // Assurez-vous que cette méthode est bien pour annuler une commande (pas une offre)

    // --- Routes Tickets et Litiges ---
    Route::post('/tickets', [TicketController::class, 'store'])->name('tickets.store');
    Route::post('/disputes', [DisputeController::class, 'store'])->name('disputes.store');
    Route::post('/disputes/{dispute}/reply', [DisputeController::class, 'reply'])->name('disputes.reply');
    Route::get('/seller/disputes', [DisputeController::class, 'sellerIndex'])->name('disputes.seller_index');
    Route::get('/dashboard/disputes', [UserController::class, 'myDisputes'])->name('user.disputes');
    Route::post('/disputes/{dispute}/report', [DisputeController::class, 'disputesReport'])->name('disputes.report');
    Route::resources([
        'disputes' => DisputeController::class,
    ]);

    // --- Routes Alertes de recherche ---
    Route::post('/search/subscribe', [SearchAlertController::class, 'subscribe'])->name('search.subscribe');
    Route::delete('/search/alerts/{alert}', [SearchAlertController::class, 'unsubscribe'])->name('search.alerts.unsubscribe');
    Route::get('/my-search-alerts', [SearchAlertController::class, 'index'])->name('search.alerts.index');

}); // Fin du middleware 'auth'

// --- Webhooks (généralement publics et sans middleware CSRF) ---
Route::post('/stripe/webhook', [PaymentController::class, 'handleWebhook'])
    ->name('stripe.webhook')
    ->withoutMiddleware([\App\Http\Middleware\VerifyCsrfToken::class]);

Route::post('/webhook/didit', [TiigWebhookController::class, 'handle'])
    ->name('tiig.webhook')
    ->withoutMiddleware([\App\Http\Middleware\VerifyCsrfToken::class]); // Si ce webhook est sans CSRF

// Route pour obtenir les points relais (peut être sous `auth` si nécessaire)
Route::post('/shipping/relay-points', [PaymentController::class, 'getRelayPoints'])->name('shipping.relay-points');

// --- Routes de recherche (publiques) ---
// Ces routes DOIVENT être placées AVANT la route ressource 'articles'
Route::get('/articles/search', [ArticleController::class, 'search'])->name('articles.search');
Route::get('/articles/nearby', [ArticleController::class, 'nearby'])->name('articles.nearby');
Route::get('/articles/ajax-search', [ArticleController::class, 'ajaxSearch'])->name('articles.ajaxSearch');

// --- LA RESSOURCE ARTICLES EN DERNIER ! ---
// Ceci est CRUCIAL. Si d'autres routes commençant par `/articles/` existent après,
// elles seront interprétées comme `/articles/{article}`.
Route::resource('articles', ArticleController::class);

// --- Routes de test et de broadcast ---
Route::get('/test-perspective', function () {
    $apiKey = config('services.perspective.key');
    $text = "Tu es un idiot inutile. Personne ne veut de toi.";
    $payload = [
        'comment' => ['text' => $text],
        'requestedAttributes' => [
            'TOXICITY' => new \stdClass(),
            'INSULT' => new \stdClass(),
            'THREAT' => new \stdClass(),
            'SEXUALLY_EXPLICIT' => new \stdClass(),
            'PROFANITY' => new \stdClass(),
        ],
        'languages' => ['fr'], // Change to ['fr'] for French, or ['en']
    ];
    $response = Http::post("https://commentanalyzer.googleapis.com/v1alpha1/comments:analyze?key={$apiKey}", $payload);
    return [
        'status' => $response->status(),
        'json' => $response->json(),
    ];
});

Broadcast::routes(); // Nécessite d'être après toutes les routes 'auth' qui pourraient définir Auth::user()

Broadcast::channel('chat.{articleId}.{userOne}.{userTwo}', function (User $user, $articleId, $userOne, $userTwo) {
    return (int) $user->id === (int) $userOne || (int) $user->id === (int) $userTwo;
});
Route::get('/search-cities', function (Request $request) {
    $query = $request->get('query');
    $results = [];

    if ($query) {
        $results = City::where('name', 'LIKE', '%' . $query . '%')
                       ->orWhere('postal_code', 'LIKE', $query . '%')
                       ->limit(10) // Limite les résultats pour de meilleures performances
                       ->get(['name', 'postal_code']) // Ne récupère que les colonnes nécessaires
                       ->map(function ($city) {
                           return [
                               'label' => $city->name . ' (' . $city->postal_code . ')',
                               'value' => $city->name, // La valeur à insérer dans le champ de la ville
                               'postal_code' => $city->postal_code, // Le code postal associé
                               'city_name' => $city->name // Le nom de la ville
                           ];
                       });
    }

    return response()->json($results);
})->name('search.cities');

Route::get('/get-postal-codes', function (Request $request) {
    $city_name = $request->get('city_name');
    $postal_codes = [];

    if ($city_name) {
        $postal_codes = City::where('name', $city_name)
                             ->distinct('postal_code')
                             ->orderBy('postal_code')
                             ->get(['postal_code'])
                             ->map(function ($city) {
                                 return [
                                     'label' => $city->postal_code,
                                     'value' => $city->postal_code
                                 ];
                             });
    }

    return response()->json($postal_codes);
})->name('get.postal.codes');


Route::get('/get-cities-by-postal-code', function (Request $request) {
    $postal_code = $request->get('postal_code');
    $cities = [];

    if ($postal_code) {
        $cities = City::where('postal_code', $postal_code)
                       ->distinct('name')
                       ->orderBy('name')
                       ->limit(10)
                       ->get(['name'])
                       ->map(function ($city) {
                           return [
                               'label' => $city->name,
                               'value' => $city->name
                           ];
                       });
    }

    return response()->json($cities);
})->name('get.cities.by.postal.code');
Route::prefix('auth')->group(function () {
    // Google
    Route::get('google', [App\Http\Controllers\Auth\SocialiteController::class, 'redirectToGoogle'])->name('auth.google');
    Route::get('google/callback', [App\Http\Controllers\Auth\SocialiteController::class, 'handleGoogleCallback']);

    // Facebook
    Route::get('facebook', [App\Http\Controllers\Auth\SocialiteController::class, 'redirectToFacebook'])->name('auth.facebook');
    Route::get('facebook/callback', [App\Http\Controllers\Auth\SocialiteController::class, 'handleFacebookCallback']);

    // Apple
    Route::get('apple', [App\Http\Controllers\Auth\SocialiteController::class, 'redirectToApple'])->name('auth.apple');
    Route::post('apple/callback', [App\Http\Controllers\Auth\SocialiteController::class, 'handleAppleCallback']); // Apple utilise POST pour le callback
});
Route::get('/handover/validate/{shipping}/{code}', [HandoverController::class, 'validateByQr'])
    ->name('handover.validate-by-qr')
    ->middleware('auth');
    // --- Routes Dons ---
    Route::get('/dons', [DonationController::class, 'index'])->name('donations.index');
Route::get('/dons/create', [DonationController::class, 'create'])->name('donations.create');
Route::post('/dons', [DonationController::class, 'store'])->name('donations.store');
Route::get('/dons/{donation}', [DonationController::class, 'show'])->name('donations.show');
Route::get('/search', [DonationController::class, 'index'])->name('search');
Route::post('/{donation}/favorite', [DonationController::class, 'favorite'])
        ->name('donations.favorite');
        Route::get('/dons/proximite', [DonationController::class, 'index'])
    ->name('donations.nearby');
    // Editer une annonce de don
Route::get('/dons/{donation}/edit', [DonationController::class, 'edit'])->name('donations.edit');
Route::put('/dons/{donation}', [DonationController::class, 'update'])->name('donations.update');
// Supprimer une annonce de don
Route::delete('/dons/{donation}', [DonationController::class, 'destroy'])->name('donations.destroy');   
// web.php
Route::post('/messages/donation/{donation}', [MessageController::class, 'donationStore'])
    ->name('messages.donation_store') // ← CORRIGÉ (pas .donationStore)
    ->middleware('auth');
    Route::get('/messages/donation/{donation}/latest', [MessageController::class, 'latestDonationMessages'])
    ->name('messages.donation_latest');
Route::post('/donations/{donation}/request', [DonationController::class, 'requestReservation'])
    ->name('donations.request_reservation');
Route::post('reservation-requests/{donation_reservations_request}/accept', [DonationReservationRequestController::class, 'accept'])
    ->name('reservation-requests.accept');

Route::post('reservation-requests/{donation_reservations_request}/reject', [DonationReservationRequestController::class, 'reject'])
    ->name('reservation-requests.reject');
        Route::post('/donations/{donation}/reserve', [DonationController::class, 'reserve'])
    ->name('donations.reserve')
    ->middleware('auth');
Route::post('/donations/{donation}/given', [DonationController::class, 'markAsGiven'])
    ->name('donations.mark_given');
Route::bind('donation_reservations_request', function ($value) {
    return \App\Models\DonationReservationsRequest::where('id', $value)
        ->with('donation')
        ->firstOrFail();
});

Route::post('/users/{id}/send-password-reset', [UserController::class, 'sendPasswordReset'])
    ->name('users.sendPasswordReset');
    Route::get('/reset-password/{token}', [NewPasswordController::class, 'create'])
    ->middleware(['guest'])
    ->name('password.reset');

// Route pour traiter le nouveau mot de passe
Route::post('/reset-password', [NewPasswordController::class, 'store'])
    ->middleware(['guest'])
    ->name('password.update');
    // Route historique des dons et réservations dans UserController
    Route::get('/mon-compte/history', [UserController::class, 'history'])->name('history.index')->middleware('auth');
