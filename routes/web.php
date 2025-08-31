<?php

use App\Http\Controllers\Admin\AdminDisputeController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\KycAdminController;
use App\Http\Controllers\AvisController;
use App\Http\Controllers\EchangeController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\PaymentController;

use App\Http\Controllers\PremiumController;
use App\Http\Controllers\ShippingController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\TypingController;
use App\Http\Controllers\WalletController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\OfferController;
use App\Http\Controllers\PhotoController;
use App\Http\Controllers\UserController;
use App\Models\City;
use App\Models\Conversation; // <-- Assurez-vous d'avoir cet import crucial
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\ComplycubeWebhookController;
use App\Http\Controllers\DisputeController;
use App\Http\Controllers\KycController;
use App\Http\Controllers\TiigWebhookController;
use Illuminate\Support\Facades\Broadcast;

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
    return view('users.create');
});

// Route pour afficher les conditions générales de vente (CGV)
Route::get('/conditions-generales', function () {
    return view('cgv');
})->name('cgv');

Route::get('/api/cities', function (Request $request) {
    $postal_code = $request->query('postal_code');
    if (!$postal_code) {
        return response()->json([]);
    }
    $cities = City::where('postal_code', 'LIKE', $postal_code . '%')->get();
    return response()->json($cities);
});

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
 // Route pour signaler un article
Route::post('/chat/typing', [TypingController::class, 'handle'])->name('chat.typing');
// ... autres routes ...
// Pour créer un signalement
Route::post('/reports', [\App\Http\Controllers\ReportController::class, 'store'])
    ->name('reports.store')
    ->middleware('auth');

// Route Admin
// Pour les signalements
Route::prefix('admin')->middleware(['auth', 'admin'])->group(function() {
    Route::resource('reports', ReportController::class)
        ->only(['index', 'destroy'])
        ->names([
            'index' => 'admin.reports.index',
            'destroy' => 'admin.reports.destroy'
        ]);
        
    Route::delete('articles/{article}/delete', [ReportController::class, 'deleteArticle'])
        ->name('admin.articles.delete');
});

// --- Routes Protégées par 'auth' Middleware ---
Route::middleware('auth')->group(function () {

    // --- Routes Utilisateur (Mon Compte) ---
    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::get('/users/{id}/edit', [UserController::class, 'edit'])->name('users.edit');
    Route::get('/users/{id}',[UserController::class,'show'])->name('users.show');
    Route::put('/users/{id}', [UserController::class, 'update'])->name('users.update');
    Route::delete('/users/{id}', [UserController::class, 'destroy'])->name('users.delete');

    Route::get('/mon-compte/mes-achats', [UserController::class, 'myPurchases'])->name('user.purchases');
    Route::get('/mon-compte/mes-ventes-en-cours', [UserController::class, 'mySoldItems'])->name('user.sold.items');
    Route::get('/mon-compte/commande/{order}', [UserController::class, 'showOrder'])->name('user.order.show');
Route::get('/articles/{article}/avis/create', [AvisController::class, 'create'])
     ->name('avis.create')
     ->middleware('auth');

    // --- Routes Articles ---
    Route::post('/articles/{article}/favorite', [ArticleController::class, 'favorite'])->name('articles.favorite');
    Route::delete('/articles/{article}/favorite', [ArticleController::class, 'unfavorite'])->name('articles.unfavorite');
    Route::get('/favorites', [ArticleController::class, 'showFavorites'])->name('favorites.index');
Route::get('/articles/{article}/confirm-availability', [ArticleController::class, 'showConfirmAvailability'])->name('articles.confirm_availability');
Route::post('/articles/{article}/confirm-availability', [ArticleController::class, 'confirmAvailability'])->name('articles.confirm_availability.post');Route::get('/shippings/{shipping}/download', [ShippingController::class, 'download'])->name('shippings.download');
Route::get('/shippings/{shipping}/label', [ShippingController::class, 'showLabel'])
         ->name('shipping.label');
    Route::get('/shippings/{shipping}/pdf', [ShippingController::class, 'generatePdf'])
         ->name('shipping.pdf');

    Route::post('/articles/{article}/validate-code', [MessageController::class, 'validateTransactionCode'])->name('articles.validateCode'); // Si cette méthode est dans MessageController
    Route::get('/ventes-en-cours', [UserController::class, 'salesInProgress'])->name('articles.salesInProgress'); // Semble être lié à l'utilisateur

   // Gère articles.index, .show, .create, .store, .edit, .update, .destroy
// Route pour suivre la livraison d'une commande
    Route::get('/shippings/{shipping}/tracking', [ShippingController::class, 'tracking'])
         ->name('shipping.tracking')
         ->middleware('auth');
         Route::get('/shippings/{shipping}/label', [ShippingController::class, 'showLabel'])
     ->name('shipping.label')
     ->middleware('auth');
//Route Wallet
Route::post('/articles/{article}/confirm-delivery', [ArticleController::class, 'confirmDelivery'])
    ->name('articles.confirm_delivery');
Route::middleware('auth')->group(function () {
    Route::get('/wallet', [WalletController::class, 'index'])->name('wallet.index');
    Route::post('/wallet/withdraw', [WalletController::class, 'requestWithdrawal'])->name('wallet.withdraw');
});

    // --- Routes Échanges ---
    Route::post('/echanges/{echange}/favorite', [EchangeController::class, 'favorite'])->name('echanges.favorite');
    Route::delete('/echanges/{echange}/favorite', [EchangeController::class, 'unfavorite'])->name('echanges.unfavorite');
    Route::get('/favorites/echanges', [EchangeController::class, 'showFavorites'])->name('echanges.favorites');
   
    Route::get('/echanges/search', [EchangeController::class, 'search'])
         ->name('echanges.search');
    Route::get('/echanges/nearby', [EchangeController::class, 'nearby'])->name('echanges.nearby');     
 Route::resource('echanges', EchangeController::class);
    // --- Routes Messagerie ---
    // Page qui liste les conversations de l'utilisateur. C'est l'INDEX des conversations.
    // routes/web.php (ou routes/api.php si vous préférez les routes API)
Route::get('/messages/{article}/latest', [MessageController::class, 'getLatestMessages'])->middleware('auth');

    Route::get('/messages', [MessageController::class, 'conversationList'])->name('messages.conversation');

    // Affiche l'historique d'une conversation donnée (détail). C'est le SHOW d'une conversation.
    Route::get('/messages/{conversation}', [MessageController::class, 'showConversation'])->name('messages.show_conversation');

    // Route pour envoyer un nouveau message (peut être un POST vers une conversation existante ou une nouvelle)
    Route::post('/messages', [MessageController::class, 'store'])->name('messages.store');
    Route::get('/conversation/with/{userId}/for/{articleId}', [MessageController::class, 'getOrCreateConversationAndRedirect'])
         ->name('messages.get_or_create_conversation');




    // --- Routes Offres ---
    Route::post('/offers', [OfferController::class, 'store'])->name('offers.store');
    Route::post('offers/{offer}/action', [OfferController::class, 'action'])->name('offers.action');
    Route::put('/offers/{offer}/confirm-payment', [OfferController::class, 'confirmPayment'])->name('offers.confirmPayment');


    // --- Routes Notifications ---
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::patch('/notifications/{id}/read', function ($id) {
        $notification = Auth::user()->notifications->find($id);
        if (!$notification) { abort(404); }
        $notification->markAsRead();
        return back();
    })->name('notifications.markAsRead');
    Route::patch('/notifications/mark-all-as-read', [NotificationController::class, 'markAllAsRead'])->name('notifications.markAllAsRead');



    // --- Routes Paiements (Stripe) ---
    Route::put('/articles/{article}', [ArticleController::class, 'update'])
    ->middleware('can:update,article');
    Route::get('/articles/{article}/direct-payment', [PaymentController::class, 'showDirectPaymentForm'])->name('payment.direct');
    Route::get('/payment/form/{offer?}', [PaymentController::class, 'showPaymentForm'])->name('payment.form');
    Route::post('/payment/process', [PaymentController::class, 'processPayment'])->name('payment.process');
   

}); // Fin du middleware 'auth'
// Routes pour Avis
Route::middleware('auth')->group(function () {
    Route::get('/avis/create', [AvisController::class, 'create'])->name('avis.create');
    Route::post('/avis', [AvisController::class, 'store'])->name('avis.store');
    Route::get('/avis', [AvisController::class, 'index'])->name('avis.index');
});

 Route::get('/payment/confirm', [PaymentController::class, 'paymentConfirm'])->name('payment.confirm');
// --- Webhook Stripe (public, sans CSRF) ---
Route::post('/stripe/webhook', [PaymentController::class, 'handleWebhook'])
    ->name('stripe.webhook')
    ->withoutMiddleware([\App\Http\Middleware\VerifyCsrfToken::class]);

// --- Routes de recherche (généralement publiques) ---
// --- Routes de recherche ---
Route::get('/articles/search', [ArticleController::class, 'search'])->name('articles.search');
Route::get('/articles/nearby', [ArticleController::class, 'nearby'])->name('articles.nearby');
Route::get('/articles/ajax-search', [ArticleController::class, 'ajaxSearch'])->name('articles.ajaxSearch');


// --- LA RESSOURCE EN DERNIER ! SINON ELLE MANGE "search" COMME SI C'ÉTAIT UN ID
Route::resource('articles', ArticleController::class);

// Route pour afficher la page de confirmation de paiement
Route::get('/stripe/connect', [UserController::class, 'connectStripe'])
     ->name('stripe.connect')
     ->middleware('auth');
     // Route showProfile
Route::get('/profile', [UserController::class, 'showProfile'])
->name('profile')
->middleware('auth');
// Route pour le retrait de fonds
Route::post('/wallet/withdraw', [WalletController::class, 'withdraw'])->name('wallet.withdraw');

Route::get('/profile/{user}/avis', [AvisController::class, 'allAvis'])
    ->name('profile.avis.all');
    use Illuminate\Support\Facades\Http;
use Laravel\Fortify\Http\Controllers\TwoFactorAuthenticationController;

Route::get('/test-perspective', function () {
    $apiKey = config('services.perspective.key'); // Assure-toi que la clé est bien définie dans config/services.php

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
        'languages' => ['en'], // ou ['fr'] si tu veux tester en français
    ];

    $response = Http::post("https://commentanalyzer.googleapis.com/v1alpha1/comments:analyze?key={$apiKey}", $payload);

    return [
        'status' => $response->status(),
        'json' => $response->json(),
    ];
});
Broadcast::routes();

Broadcast::channel('chat.{articleId}.{userOne}.{userTwo}', function (User $user, $articleId, $userOne, $userTwo) {
    return (int) $user->id === (int) $userOne || (int) $user->id === (int) $userTwo;
});
Route::prefix('admin')->middleware(['auth', 'admin'])->group(function(){
    Route::get('dashboard',[DashboardController::class, 'index'])->name('admin.dashboard');
    Route::put('/users/{user}/restrict', [DashboardController::class, 'restrict'])->name('users.restrict');
Route::put('/users/{user}/unrestrict', [DashboardController::class, 'unrestrict'])->name('users.unrestrict');

});


Route::delete('/admin/users/{user}/delete', [DashboardController::class, 'destroy'])->name('users.delete');
Route::post('/articles/{article}/premium',[ArticleController::class,])->name('articles.premium');

Route::prefix('premium')->name('premium.')->middleware(['auth'])->group(function () {
    Route::post('checkout', [PremiumController::class, 'checkout'])->name('checkout');
    Route::get('success', [PremiumController::class, 'success'])->name('success');
    Route::get('cancel', [PremiumController::class, 'cancel'])->name('cancel');
});
// Route d'annulation de commande
Route::get('/user/orders/{order}', [UserController::class, 'showOrder'])->name('user.orders.show');
Route::patch('/orders/{order}/cancel', [OfferController::class, 'cancel'])->name('orders.cancel');
Route::post('/tickets', [TicketController::class, 'store'])->name('tickets.store');
Route::post('/disputes', [DisputeController::class, 'store'])->name('disputes.store');
Route::post('/disputes/{dispute}/reply', [DisputeController::class, 'reply'])->name('disputes.reply');
Route::get('/seller/disputes', [DisputeController::class, 'sellerIndex'])->name('disputes.seller_index');
Route::get('/dashboard/disputes', [UserController::class, 'myDisputes'])->name('user.disputes');
Route::post('/disputes/{dispute}/report', [DisputeController::class, 'disputesReport'])->name('disputes.report');
Route::resources([
    'disputes' => DisputeController::class,
]);
Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/admin/disputes-reports', [AdminDisputeController::class, 'index'])->name('admin.disputes.index');
    Route::post('/admin/disputes/{dispute}/resolve', [AdminDisputeController::class, 'resolve'])->name('admin.disputes.resolve');
});Route::middleware(['auth'])->group(function () {
    Route::get('/profile/security', function () {
        return view('profile.security');
    })->name('profile.security');

    // Activation / désactivation 2FA (Fortify s’en occupe déjà)
    Route::post('/user/two-factor-authentication', [TwoFactorAuthenticationController::class, 'store'])
        ->name('two-factor.enable');
    Route::delete('/user/two-factor-authentication', [TwoFactorAuthenticationController::class, 'destroy'])
        ->name('two-factor.disable');
});
Route::middleware(['auth'])->group(function () {
    Route::get('/profile/kyc', [KycController::class, 'show'])->name('kyc.show');
    Route::post('/profile/kyc', [KycController::class, 'store'])->name('kyc.store');
});
Route::post('/tiig/webhook', [TiigWebhookController::class, 'handle']);
Route::get('/kyc/start/{type}', [KycController::class, 'startVerification'])
    ->name('kyc.start');

Route::post('/webhook/didit', [TiigWebhookController::class, 'handle']);
Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/admin/kyc', [App\Http\Controllers\Admin\KycAdminController::class, 'index'])->name('admin.kyc.index');
    Route::post('/admin/kyc/{id}/approve', [App\Http\Controllers\Admin\KycAdminController::class, 'approve'])->name('admin.kyc.approve');
    Route::post('/admin/kyc/{id}/reject', [App\Http\Controllers\Admin\KycAdminController::class, 'reject'])->name('admin.kyc.reject');
});
// Ajouter cette route// Modifiez la route pour exiger un ID de conversation
Route::get('/api/messages/conversation/{conversation}', [App\Http\Controllers\MessageController::class, 'getLatestMessages'])->middleware('auth')->name('messages.latest');