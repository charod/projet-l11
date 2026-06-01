<?php

namespace App\Http\Controllers;

use App\Enums\ArticleStatus;
use App\Enums\OrderStatus;
use App\Mail\PaymentConfirmedMail;
use App\Models\Conversation;
use App\Models\Offer; // N'oublie pas d'importer Offer
use App\Models\Article; // N'oublie pas d'importer Article
use App\Models\Commission;
use App\Models\Message;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Transaction; // N'oublie pas d'importer Transaction
use App\Models\User;
use App\Notifications\PaymentConfirmed;
use App\Services\BoxtalService;
use App\Services\ChronopostService;
use App\Services\MondialRelayService;
use Exception;
use Faker\Provider\ar_EG\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use PhpParser\Node\Stmt\Catch_;
use Stripe\Stripe;
use Stripe\PaymentIntent;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use App\Services\ShippingService;
use Bmwsly\MondialRelayApi\MondialRelayApi;


class PaymentController extends Controller
{
       
protected $mondialRelayService;
    protected $chronopostService;
    // Injecter le ShippingService via le constructeur
public function __construct(MondialRelayService $mondialRelayService)
{
    $this->mondialRelayService = $mondialRelayService;
}
   private function calculateServiceFeeByTier(int $articlePrice):float
{
    return match(true) {
       $articlePrice < 5.00    => 0.60, // 0.60 €
            $articlePrice < 10.00   => 0.90, // 0.90 €
            $articlePrice < 20.00   => 1.20, // 1.20 €
            $articlePrice < 50.00   => 1.50, // 1.50 €
            $articlePrice < 100.00  => 2.00, // 2.00 €
            $articlePrice < 200.00  => 3.00, // 3.00 €
            $articlePrice < 500.00  => 4.00, // 4.00 €
            default                 => 5.00, // 5.00 €                => 500,
    };
}
/**
 * Calcule la commission nette (service_fee - frais Stripe)
 * @param float $serviceFee  commission + frais Stripe (en euros)
 * @param float $amount      montant total de la transaction (en euros)
 * @return float             commission nette (en euros)
 */
private function calculateNetCommission(float $serviceFee, float $amount): float
{
    $stripeFees = ($amount * 0.015) + 0.25; // 1.5% + 0.25 €
    $netCommission = $serviceFee - $stripeFees;
    return max(0, round($netCommission, 2));
}


public function showPaymentForm(Request $request)
{
    $validated = $request->validate([
        'offer_id' => 'nullable|integer|exists:offers,id',
        'article_id' => 'nullable|integer|exists:articles,id',
    ]);

    // Un seul des deux doit être fourni
    if (empty($validated['offer_id']) && empty($validated['article_id'])) {
        return redirect()->back()->with('error', 'Paramètres manquants.');
    }

    if (!empty($validated['offer_id']) && !empty($validated['article_id'])) {
        return redirect()->back()->with('error', 'Requête invalide.');
    }

    $article = null;
    $offer = null;
    $amount = 0.0;
    $userId = Auth::id();

    Log::debug('Paramètres de la requête de paiement reçue.', [
        'offer_id' => $validated['offer_id'] ?? null,
        'article_id' => $validated['article_id'] ?? null,
        'user_id' => $userId,
    ]);

    // 1. Paiement depuis une offre acceptée
    if (!empty($validated['offer_id'])) {
        $offer = Offer::with(['order', 'article'])->findOrFail($validated['offer_id']);
        $article = $offer->article;

        if (!$article) {
            abort(404, 'Article introuvable.');
        }

        $isOwner = (int) $offer->user_id === (int) $userId;
        $isAccepted = (bool) $offer->is_accepted === true;
        $isNotExpired = $offer->expires_at && $offer->expires_at->isFuture();
        $isNotSold = $article->status !== ArticleStatus::SOLD && $article->status !== ArticleStatus::SOLD->value;
        $hasNoOrder = !$offer->order;
        $articleMatchesOffer = (int) $offer->article_id === (int) $article->id;

        $isValid = $isOwner
            && $isAccepted
            && $isNotExpired
            && $isNotSold
            && $hasNoOrder
            && $articleMatchesOffer;

        if (!$isValid) {
            Log::warning("Paiement refusé pour l'offre {$offer->id}", [
                'owner' => $isOwner,
                'accepted' => $isAccepted,
                'not_expired' => $isNotExpired,
                'not_sold' => $isNotSold,
                'no_order' => $hasNoOrder,
                'article_matches_offer' => $articleMatchesOffer,
                'user_id' => $userId,
            ]);

            abort(403, 'Cette offre n’est plus disponible ou l’article a été vendu.');
        }

        $amount = (float) $offer->amount;
    }

    // 2. Achat direct
    elseif (!empty($validated['article_id'])) {
        $article = Article::findOrFail($validated['article_id']);

        $isSold = $article->status === ArticleStatus::SOLD || $article->status === ArticleStatus::SOLD->value;
        $isOwner = (int) $article->user_id === (int) $userId;

        if ($isSold) {
            abort(404, 'Cet article n’est plus disponible.');
        }

        if ($isOwner) {
            abort(403, 'Vous ne pouvez pas acheter votre propre article.');
        }

        $amount = (float) $article->price;

        Log::info('Mode Achat Direct détecté.', [
            'article_id' => $article->id,
            'base_amount' => $amount,
            'user_id' => $userId,
        ]);
    }

    // 3. Calcul des frais côté serveur
    $serviceFee = $this->calculateServiceFeeByTier($amount);
    $initialPaymentButtonAmount = $amount + $serviceFee;

    Log::info('Montant final pour paiement.', [
        'article_id' => $article?->id,
        'offer_id' => $offer?->id,
        'base_amount' => $amount,
        'service_fee' => $serviceFee,
        'total' => $initialPaymentButtonAmount,
        'user_id' => $userId,
    ]);

    return view('payment.form', compact(
        'article',
        'offer',
        'amount',
        'serviceFee',
        'initialPaymentButtonAmount'
    ));
}
  /**
     * Calcule les frais de port et les frais de service pour un article donné et une adresse de livraison.
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
public function calculateShippingCost(Request $request)
{
    $validated = $request->validate([
        'article_id' => 'required|integer|exists:articles,id',
        'offer_id' => 'nullable|integer|exists:offers,id',
        'shipping_address' => 'required|string|max:255',
        'shipping_postal_code' => 'required|string|max:20',
        'shipping_city' => 'required|string|max:100',
        'shipping_country' => 'required|string|size:2|in:FR',
        'shipping_method' => 'required|in:mondial_relay,main_propre',
        'delivery_mode' => 'required|in:24R,HOM,24X,main_propre',
        'relay_point_id' => 'nullable|string',
    ]);

    if (in_array($validated['delivery_mode'], ['24R', '24X'], true) && empty($validated['relay_point_id'])) {
        return response()->json([
            'success' => false,
            'error' => 'Point relais requis.'
        ], 400);
    }

    if (!in_array($validated['delivery_mode'], ['24R', '24X'], true)) {
        $validated['relay_point_id'] = null;
    }

    try {
        $buyer = Auth::user();
        $article = Article::with('user')->findOrFail($validated['article_id']);

        // Protection achat direct
        $isSold = $article->status === ArticleStatus::SOLD || $article->status === ArticleStatus::SOLD->value;
        if ($isSold) {
            return response()->json([
                'success' => false,
                'error' => 'Cet article n’est plus disponible.'
            ], 403);
        }

        if ((int) $article->user_id === (int) $buyer->id) {
            return response()->json([
                'success' => false,
                'error' => 'Vous ne pouvez pas acheter votre propre article.'
            ], 403);
        }

        $offer = null;
        $basePrice = 0.0;

        // Si une offre est utilisée, on la revalide complètement
        if (!empty($validated['offer_id'])) {
            $offer = Offer::with(['article', 'order'])->findOrFail($validated['offer_id']);

            $articleMatches = (int) $offer->article_id === (int) $article->id;
            $isOwner = (int) $offer->user_id === (int) $buyer->id;
            $isAccepted = (bool) $offer->is_accepted === true;
            $isNotExpired = $offer->expires_at && $offer->expires_at->isFuture();
            $hasNoOrder = !$offer->order;

            if (!($articleMatches && $isOwner && $isAccepted && $isNotExpired && $hasNoOrder)) {
                Log::warning('Offre invalide pour calcul des frais.', [
                    'offer_id' => $offer->id,
                    'article_matches' => $articleMatches,
                    'is_owner' => $isOwner,
                    'is_accepted' => $isAccepted,
                    'is_not_expired' => $isNotExpired,
                    'has_no_order' => $hasNoOrder,
                    'user_id' => $buyer->id,
                ]);

                return response()->json([
                    'success' => false,
                    'error' => 'Cette offre n’est plus payable.'
                ], 403);
            }

            $basePrice = (float) $offer->amount;
        } else {
            $basePrice = (float) $article->price;
        }

        $serviceFee = $this->calculateServiceFeeByTier($basePrice);

        Log::debug('Base price calculé côté serveur.', [
            'article_id' => $article->id,
            'offer_id' => $offer?->id,
            'base_price' => $basePrice,
            'service_fee' => $serviceFee,
        ]);

        $shippingPrice = 0.0;
        $mrQuotes = null;

        if ($validated['delivery_mode'] !== 'main_propre') {
            $expeditor = $article->user;

            // On refuse si les infos vendeur sont insuffisantes
            if (
                empty($expeditor?->country_code) ||
                empty($expeditor?->postal_code) ||
                empty($expeditor?->city_name) ||
                empty($expeditor?->address1)
            ) {
                return response()->json([
                    'success' => false,
                    'error' => 'Les informations de livraison du vendeur sont incomplètes.'
                ], 422);
            }

            $expeditorData = [
                'country' => strtoupper($expeditor->country_code),
                'postal_code' => $expeditor->postal_code,
                'city' => $expeditor->city_name,
                'address1' => $expeditor->address1,
                'name' => $expeditor->last_name ?? 'Vendeur',
                'first_name' => $expeditor->first_name ?? 'Prénom',
                'email' => $expeditor->email ?? '',
                'phone' => $expeditor->phone_number ?? '',
            ];

            $recipientData = [
                'country' => strtoupper($validated['shipping_country']),
                'postal_code' => $validated['shipping_postal_code'],
                'city' => $validated['shipping_city'],
                'address1' => $validated['shipping_address'],
                'name' => $buyer->last_name ?? 'Client',
                'first_name' => $buyer->first_name ?? 'Prénom',
                'email' => $buyer->email ?? '',
                'phone' => $buyer->phone_number ?? '',
            ];

            // Utiliser les valeurs ajustées réellement
            $dimensions = [
                'length' => (int) round(($article->length_cm ?? 30) * 10),
                'width' => (int) round(($article->width_cm ?? 20) * 10),
                'height' => (int) round(($article->height_cm ?? 10) * 10),
            ];

            $weight = (int) round(($article->weight_kg ?? 1) * 1000);

            Log::debug('Mondial Relay input data adjusted.', [
                'weight' => $weight,
                'dimensions' => $dimensions,
                'delivery_mode' => $validated['delivery_mode'],
                'relay_point_id' => $validated['relay_point_id'],
            ]);

            $mrQuotes = $this->mondialRelayService->getQuote(
                $expeditorData,
                $recipientData,
                [
                    'weight' => $weight,
                    'dimensions' => $dimensions,
                ],
                $validated['relay_point_id'],
                $validated['delivery_mode']
            );

            if (!$mrQuotes || empty($mrQuotes)) {
                return response()->json([
                    'success' => false,
                    'error' => 'Devis indisponible.'
                ], 400);
            }

            $shippingPrice = (float) $mrQuotes[0]['price_tax_inclusive'];
        }

        $totalAmount = $basePrice + $serviceFee + $shippingPrice;

        session([
            'selected_shipping_offer' => $mrQuotes[0] ?? null,
            'calculated_shipping_price' => $shippingPrice,
            'calculated_service_fee' => $serviceFee,
            'calculated_total_amount' => $totalAmount,
            'calculated_delivery_mode' => $validated['delivery_mode'],
            'used_offer_id' => $offer?->id,
            'used_article_id' => $article->id,
            'used_buyer_id' => $buyer->id,
            'used_shipping_address' => $validated['shipping_address'],
            'used_shipping_postal_code' => $validated['shipping_postal_code'],
            'used_shipping_city' => $validated['shipping_city'],
            'used_shipping_country' => $validated['shipping_country'],
            'used_relay_point_id' => $validated['relay_point_id'],
        ]);

        return response()->json([
            'success' => true,
            'shipping_price' => $shippingPrice,
            'service_fee' => $serviceFee,
            'total_amount' => $totalAmount,
            'base_price_used' => $basePrice,
        ]);

    } catch (Exception $e) {
        Log::error('Erreur calculateShippingCost: ' . $e->getMessage(), [
            'trace' => $e->getTraceAsString()
        ]);

        return response()->json([
            'success' => false,
            'error' => 'Erreur serveur.'
        ], 500);
    }
}
    /**
     * Méthode utilitaire pour trouver l'offre de transport la moins chère. (Non utilisée ici car filtré par méthode)
     * @param array $quotes Tableau des offres.
     * @return array|null L'offre la moins chère.
     */


    /**
     * Calcule les frais de service.
     * @param float $articlePriceEuros
     * @return float
     */
    /**
     * Méthode utilitaire pour trouver l'offre de transport la moins chère.
     * Vous pourriez affiner cette logique pour d'autres critères (plus rapide, service spécifique, etc.).
     *
     * @param array $quotes Tableau des offres de Boxtal.
     * @return array|null L'offre la moins chère, ou null si aucune offre valide n'est trouvée.
     */
 

    /**
     * Méthode fictive pour calculer les frais de service.
     * Remplacez par votre logique réelle de calcul.
     *
     * @param float $articlePriceEuros
     * @return float
     */
 public function getRelayPoints(Request $request): \Illuminate\Http\JsonResponse
    {
        $validated = $request->validate([
            'shipping_postal_code' => 'required|string|max:20',
            'shipping_country' => [
                'required',
                'string',
                'size:2',
                'regex:/^[A-Z]{2}$/i'
            ],
            'article_id' => 'required|exists:articles,id', // Pour le poids de l'article
            'delivery_mode' => 'required|string|in:24R,24X',
        ]);

        try {
            $article = Article::findOrFail($validated['article_id']);
            $weight = $article->weight_kg ?? 1; // en kg

            $relayPoints = $this->mondialRelayService->searchRelayPoints(
                $validated['shipping_postal_code'],
                $validated['shipping_country'],
                $weight // Passez le poids pour un calcul plus précis si l'API l'utilise
            );

            return response()->json([
                'success' => true,
                'relay_points' => $relayPoints,
            ]);

        } catch (\Bmwsly\MondialRelayApi\Exceptions\MondialRelayException $e) {
            Log::warning('MondialRelayService: Échec de la recherche de points relais dans getRelayPoints.', [
                'error_message' => $e->getMessage(),
                'context' => $e->getContext(),
                'request_data' => $validated,
            ]);
            return response()->json([
                'success' => false,
                'error' => 'Impossible de trouver des points relais. ' . $e->getMessage()
            ], 400);
        } catch (Exception $e) {
            Log::error('Erreur inattendue lors de la récupération des points relais: ' . $e->getMessage(), ['trace' => $e->getTraceAsString()]);
            return response()->json([
                'success' => false,
                'error' => 'Erreur inattendue lors de la récupération des points relais. Veuillez réessayer.'
            ], 500);
        }
    }


public function processPayment(Request $request): \Illuminate\Http\JsonResponse
{
    Log::info('Données reçues pour processPayment', [
        'all_data' => $request->all(),
        'user_id' => Auth::id(),
    ]);

    $offer = null;

    try {
        Stripe::setApiKey(config('services.stripe.secret'));

        $validated = $request->validate([
            'amount' => 'required|integer|min:1',
            'article_id' => 'required|integer|exists:articles,id',
            'payment_method_id' => 'required|string',
            'shipping_address' => 'required|string|max:255',
            'shipping_postal_code' => 'required|string|max:20',
            'shipping_city' => 'required|string|max:100',
            'shipping_country' => [
                'required',
                'string',
                'size:2',
                'regex:/^[A-Z]{2}$/i',
            ],
            'shipping_method' => 'nullable|string|in:mondial_relay,main_propre',
            'offer_id' => 'nullable|integer|exists:offers,id',
            'relay_point_id' => 'nullable|string',
            'delivery_mode' => 'required|string|in:24R,HOM,24X,main_propre',
        ]);

        $buyer = Auth::user();
        $validated['shipping_country'] = strtoupper($validated['shipping_country']);

        if (in_array($validated['delivery_mode'], ['24R', '24X'], true) && empty($validated['relay_point_id'])) {
            return response()->json([
                'success' => false,
                'error' => 'Veuillez sélectionner un point relais pour ce mode de livraison.',
            ], 400);
        }

        if (!in_array($validated['delivery_mode'], ['24R', '24X'], true)) {
            $validated['relay_point_id'] = null;
        }

        $validated['shipping_method'] = $validated['delivery_mode'] === 'main_propre'
            ? 'main_propre'
            : 'mondial_relay';

        DB::beginTransaction();

        // 1) Verrouiller l'article
        $article = Article::with('user')
            ->lockForUpdate()
            ->findOrFail($validated['article_id']);

        $seller = $article->user;

        $isSold = $article->status === ArticleStatus::SOLD || $article->status === ArticleStatus::SOLD->value;
        if ($isSold) {
            throw new Exception('Cet article n’est plus disponible.');
        }

        if ((int) $article->user_id === (int) $buyer->id) {
            throw new Exception('Vous ne pouvez pas acheter votre propre article.');
        }

        // 2) Verrouiller l'offre si présente
        $offerId = $validated['offer_id'] ?? null;

        if ($offerId) {
            $offer = Offer::with(['order', 'article'])
                ->lockForUpdate()
                ->findOrFail($offerId);

            $articleMatches = (int) $offer->article_id === (int) $article->id;
            $isOwner = (int) $offer->user_id === (int) $buyer->id;
            $isAccepted = (bool) $offer->is_accepted === true;
            $isNotExpired = $offer->expires_at && $offer->expires_at->isFuture();
            $hasNoOrder = !$offer->order;
            $notPaid = !$offer->is_paid;

            if (!($articleMatches && $isOwner && $isAccepted && $isNotExpired && $hasNoOrder && $notPaid)) {
                throw new Exception('Offre invalide, expirée ou déjà payée.');
            }
        }

        // 3) Recalcul 100% serveur
        $basePriceEuros = $offer ? (float) $offer->amount : (float) $article->price;
        $serviceFeeEuros = $this->calculateServiceFeeByTier($basePriceEuros);

        // 4) Validation stricte de la session de livraison
        $sessionShippingPriceEuros = session('calculated_shipping_price');
        $sessionServiceFeeEuros = session('calculated_service_fee');
        $sessionTotalAmountEuros = session('calculated_total_amount');
        $sessionDeliveryMode = session('calculated_delivery_mode');
        $sessionOfferId = session('used_offer_id');
        $sessionArticleId = session('used_article_id');
        $sessionBuyerId = session('used_buyer_id');
        $sessionAddress = session('used_shipping_address');
        $sessionPostalCode = session('used_shipping_postal_code');
        $sessionCity = session('used_shipping_city');
        $sessionCountry = session('used_shipping_country');
        $sessionRelayPointId = session('used_relay_point_id');

        $sessionInvalid =
            is_null($sessionShippingPriceEuros) ||
            is_null($sessionServiceFeeEuros) ||
            is_null($sessionTotalAmountEuros) ||
            is_null($sessionDeliveryMode) ||
            (int) $sessionArticleId !== (int) $article->id ||
            (int) $sessionBuyerId !== (int) $buyer->id ||
            (string) ($sessionOfferId ?? '') !== (string) ($offer?->id ?? '') ||
            (string) $sessionAddress !== (string) $validated['shipping_address'] ||
            (string) $sessionPostalCode !== (string) $validated['shipping_postal_code'] ||
            (string) $sessionCity !== (string) $validated['shipping_city'] ||
            (string) $sessionCountry !== (string) $validated['shipping_country'] ||
            (string) $sessionDeliveryMode !== (string) $validated['delivery_mode'] ||
            (string) ($sessionRelayPointId ?? '') !== (string) ($validated['relay_point_id'] ?? '') ||
            bccomp((string) $sessionServiceFeeEuros, (string) $serviceFeeEuros, 2) !== 0;

        if ($validated['delivery_mode'] === 'main_propre') {
            if (bccomp((string) ($sessionShippingPriceEuros ?? 0), '0', 2) !== 0) {
                $sessionInvalid = true;
            }
        }

        if ($sessionInvalid) {
            Log::warning('Session de livraison invalide dans processPayment', [
                'article_id' => $article->id,
                'offer_id' => $offer?->id,
                'buyer_id' => $buyer->id,
            ]);

            DB::rollBack();

            return response()->json([
                'success' => false,
                'error' => 'Les frais de livraison ont expiré ou ne correspondent plus. Veuillez recalculer avant de payer.'
            ], 409);
        }

        $shippingPriceEuros = $validated['delivery_mode'] === 'main_propre'
            ? 0.0
            : (float) $sessionShippingPriceEuros;

        $calculatedTotalAmountEuros = $basePriceEuros + $serviceFeeEuros + $shippingPriceEuros;
        $calculatedTotalAmountCentimes = (int) round($calculatedTotalAmountEuros * 100);

        // 5) Le montant frontend n'est qu'un contrôle de cohérence
        if ((int) $validated['amount'] !== $calculatedTotalAmountCentimes) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'error' => 'Le montant affiché ne correspond plus. Veuillez recharger le calcul.'
            ], 409);
        }

        // 6) Empêcher doublons de transaction
        $existingPending = Transaction::where('buyer_id', $buyer->id)
            ->where('article_id', $article->id)
            ->when($offer, fn ($q) => $q->where('offer_id', $offer->id))
            ->whereIn('status', ['pending', 'paid'])
            ->lockForUpdate()
            ->first();

        if ($existingPending) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'error' => 'Une transaction existe déjà pour cet achat.'
            ], 409);
        }

        $articlePriceCentimes = (int) round($basePriceEuros * 100);
        $serviceFeeCentimes = (int) round($serviceFeeEuros * 100);
        $shippingPriceCentimes = (int) round($shippingPriceEuros * 100);
        $commissionNetEuros = $this->calculateNetCommission($serviceFeeEuros, $basePriceEuros);
        $commissionNetCentimes = (int) round($commissionNetEuros * 100);

        // 7) Achat direct : création d'une offre système temporaire
        if (!$offer) {
            $offer = Offer::create([
                'article_id' => $article->id,
                'user_id' => $buyer->id,
                'amount' => $basePriceEuros,
                'message' => "Achat direct de l'article '{$article->name}'.",
                'is_accepted' => true,
                'status' => 'processing',
            ]);

            $conversation = Conversation::firstOrCreate(
                [
                    'user_one_id' => min($buyer->id, $seller->id),
                    'user_two_id' => max($buyer->id, $seller->id),
                    'article_id'  => $article->id,
                ],
                [
                    'type' => 'article',
                ]
            );

            Message::create([
                'conversation_id' => $conversation->id,
                'sender_id' => $buyer->id,
                'recipient_id' => $seller->id,
                'article_id' => $article->id,
                'content' => "Bonjour, j'ai effectué un achat direct de l'article '{$article->name}'. Le prix est de " . number_format($basePriceEuros, 2) . " €. J'attends votre confirmation pour la livraison.",
            ]);

            if (is_null($offer->conversation_id)) {
                $offer->conversation_id = $conversation->id;
                $offer->save();
            }
        } else {
            $offer->status = 'processing';
            $offer->save();
        }

        // 8) Idempotency key Stripe
        $idempotencyKey = 'payment_' . $buyer->id . '_' . $article->id . '_' . $offer->id;

     $paymentIntent = PaymentIntent::create([
    'amount' => $calculatedTotalAmountCentimes,
    'currency' => 'eur',
    'payment_method_types' => ['card'],
    'metadata' => [
        'article_id' => (string) $article->id,
        'buyer_id' => (string) $buyer->id,
        'offer_id' => (string) $offer->id,
    ],
], [
    'idempotency_key' => $idempotencyKey,
]);
        $transaction = new Transaction([
            'buyer_id' => $buyer->id,
            'article_id' => $article->id,
            'seller_id' => $article->user_id,
            'offer_id' => $offer->id,
            'amount' => $calculatedTotalAmountCentimes,
            'payment_intent_id' => $paymentIntent->id,
            'status' => 'pending',
            'article_price' => $articlePriceCentimes,
            'service_fee' => $serviceFeeCentimes,
            'net_commission' => $commissionNetCentimes,
            'shipping_method' => $validated['shipping_method'],
            'delivery_mode' => $validated['delivery_mode'],
            'shipping_price' => $shippingPriceCentimes,
            'shipping_address' => $validated['shipping_address'],
            'shipping_postal_code' => $validated['shipping_postal_code'],
            'shipping_city' => $validated['shipping_city'],
            'shipping_country' => $validated['shipping_country'],
            'relay_point_id' => $validated['relay_point_id'],
            'validation_code' => strtoupper(Str::random(10)),
        ]);
        $transaction->save();

        Commission::create([
            'transaction_id' => $transaction->id,
            'amount' => $commissionNetCentimes,
            'type' => 'credit',
            'note' => 'Commission perçue sur la transaction #' . $transaction->id,
        ]);

        // On garde encore cette session uniquement si paymentConfirm dépend toujours d’elle.
        // Elle devra être supprimée quand on corrigera paymentConfirm.
        session([
            'payment_success' => [
                'validation_code' => $transaction->validation_code,
                'article_id' => $article->id,
                'amount' => $calculatedTotalAmountCentimes / 100,
                'offer_id' => $offer->id,
                'payment_intent_id' => $paymentIntent->id,
                'transaction_id' => $transaction->id,
            ]
        ]);

        session()->forget([
            'selected_shipping_offer',
            'calculated_shipping_price',
            'calculated_service_fee',
            'calculated_total_amount',
            'calculated_delivery_mode',
            'used_offer_id',
            'used_article_id',
            'used_buyer_id',
            'used_shipping_address',
            'used_shipping_postal_code',
            'used_shipping_city',
            'used_shipping_country',
            'used_relay_point_id',
        ]);

        DB::commit();

        return response()->json([
            'success' => true,
            'client_secret' => $paymentIntent->client_secret,
            'redirect_url' => route('payment.confirm'),
        ]);

    } catch (\Stripe\Exception\ApiErrorException $e) {
        DB::rollBack();

        if ($offer && (string) $offer->status === 'processing') {
            $offer->status = 'pending_payment';
            $offer->save();
        }

        Log::error('Stripe ApiErrorException in processPayment: ' . $e->getMessage());

        return response()->json([
            'success' => false,
            'error' => 'Erreur Stripe : ' . $e->getMessage(),
        ], 422);

    } catch (Exception $e) {
        DB::rollBack();

        if ($offer && (string) $offer->status === 'processing') {
            $offer->status = 'pending_payment';
            $offer->save();
        }

        Log::error('Erreur inattendue dans processPayment: ' . $e->getMessage(), [
            'trace' => $e->getTraceAsString()
        ]);

        return response()->json([
            'success' => false,
            'error' => 'Le paiement a échoué : ' . $e->getMessage(),
        ], 500);
    }
}

   public function paymentConfirm(Request $request)
{
    Log::info('Début de paymentConfirm.', [
        'full_url' => $request->fullUrl(),
        'user_id' => Auth::id(),
    ]);

    $paymentIntentId = $request->query('payment_intent');
    $clientSecret = $request->query('payment_intent_client_secret');
    $redirectStatus = $request->query('redirect_status');

    Log::info('Paramètres Stripe reçus.', [
        'payment_intent' => $paymentIntentId,
        'client_secret_present' => !empty($clientSecret),
        'redirect_status' => $redirectStatus,
    ]);

    $transaction = null;
    $paymentIntent = null;
$tracking = null;
    DB::beginTransaction();

    try {
        Stripe::setApiKey(config('services.stripe.secret'));

        // 1. Déterminer le payment_intent_id
        if (empty($paymentIntentId)) {
            Log::warning('payment_intent absent de l’URL, tentative via session.');

            $sessionPayment = $request->session()->get('payment_success');

            if (!$sessionPayment || empty($sessionPayment['payment_intent_id'])) {
                DB::rollBack();
                return redirect()->route('articles.index')
                    ->with('error', 'Paiement non trouvé ou confirmation invalide.');
            }

            $paymentIntentId = $sessionPayment['payment_intent_id'];
        }

        // 2. Récupérer le PaymentIntent depuis Stripe
        $paymentIntent = PaymentIntent::retrieve($paymentIntentId);

        if (!$paymentIntent) {
            throw new Exception('PaymentIntent introuvable chez Stripe.');
        }

        Log::info('PaymentIntent récupéré de Stripe.', [
            'payment_intent_id' => $paymentIntent->id,
            'status' => $paymentIntent->status,
        ]);

        // 3. Vérification optionnelle du client_secret si présent
        if (!empty($clientSecret) && $paymentIntent->client_secret !== $clientSecret) {
            Log::error('Mismatch client_secret pour PaymentIntent.', [
                'payment_intent_id' => $paymentIntent->id,
            ]);
            throw new Exception('Erreur de sécurité : client secret invalide.');
        }

        // 4. Récupérer la transaction et la verrouiller
        $transaction = Transaction::with(['offer', 'article', 'buyer', 'seller'])
            ->where('payment_intent_id', $paymentIntent->id)
            ->lockForUpdate()
            ->first();

        if (!$transaction) {
            throw new Exception('Transaction associée introuvable.');
        }

        // 5. Vérifier que la transaction appartient bien à l’utilisateur connecté
        if ((int) $transaction->buyer_id !== (int) Auth::id()) {
            throw new Exception('Accès non autorisé à cette transaction.');
        }

        // 6. Vérifier les metadata Stripe
        $metadataArticleId = $paymentIntent->metadata['article_id'] ?? null;
        $metadataBuyerId = $paymentIntent->metadata['buyer_id'] ?? null;
        $metadataOfferId = $paymentIntent->metadata['offer_id'] ?? null;

        if (
            (string) $metadataArticleId !== (string) $transaction->article_id ||
            (string) $metadataBuyerId !== (string) $transaction->buyer_id ||
            (string) $metadataOfferId !== (string) ($transaction->offer_id ?? '')
        ) {
            Log::error('Metadata Stripe incohérentes avec la transaction.', [
                'payment_intent_id' => $paymentIntent->id,
                'transaction_id' => $transaction->id,
                'metadata_article_id' => $metadataArticleId,
                'metadata_buyer_id' => $metadataBuyerId,
                'metadata_offer_id' => $metadataOfferId,
            ]);

            throw new Exception('Incohérence entre le paiement Stripe et la transaction.');
        }

        // 7. Vérifier le montant Stripe
        if ((int) $paymentIntent->amount !== (int) $transaction->amount) {
            Log::error('Montant Stripe incohérent avec la transaction.', [
                'payment_intent_id' => $paymentIntent->id,
                'stripe_amount' => $paymentIntent->amount,
                'transaction_amount' => $transaction->amount,
            ]);

            throw new Exception('Montant Stripe invalide.');
        }

        $paymentStatus = $paymentIntent->status;

        Log::info('Transaction trouvée et PaymentIntent validé.', [
            'transaction_id' => $transaction->id,
            'transaction_status' => $transaction->status,
            'payment_status' => $paymentStatus,
        ]);

        // 8. Traitement selon le vrai statut Stripe
        if ($paymentStatus === 'succeeded') {
            if ($transaction->status !== 'paid') {
                $transaction->status = 'paid';
                $transaction->save();

                Log::info('Transaction mise à jour à paid.', [
                    'transaction_id' => $transaction->id,
                ]);

                $this->handleSuccessfulPayment($transaction, false);
            }

            DB::commit();

            // session de secours nettoyée maintenant
            $request->session()->forget('payment_success');

            $article = $transaction->article;

            return view('payment.confirm', [
                'article' => $article,
                'amount' => $transaction->amount,
                'validation_code' => $transaction->validation_code,
                'transaction_status' => $transaction->status,
                'shipping_method' => $transaction->shipping_method,
                'shipping_price' => $transaction->shipping_price,
                'shipping_address' => $transaction->shipping_address,
                'shipping_city' => $transaction->shipping_city,
                'shipping_postal_code' => $transaction->shipping_postal_code,
                'shipping_country' => $transaction->shipping_country,
                'transaction' => $transaction,
            ])->with('success', 'Votre paiement a été confirmé avec succès !');
        }

        if (in_array($paymentStatus, ['requires_action', 'requires_payment_method'], true)) {
            DB::commit();

            return redirect()->route('articles.index')
                ->with('info', 'Votre paiement nécessite une action supplémentaire ou une nouvelle méthode de paiement.');
        }

        if (in_array($paymentStatus, ['canceled', 'failed'], true)) {
            if ($transaction->status !== 'failed') {
                $transaction->status = 'failed';
                $transaction->save();
            }

            if ($transaction->offer && (string) $transaction->offer->status !== OrderStatus::REJECTED->value) {
                $transaction->offer->status = OrderStatus::REJECTED->value;
                $transaction->offer->save();
            }

            DB::commit();

            $errorMessage = 'Le paiement a échoué ou a été annulé.';
            if ($paymentIntent->last_payment_error?->message) {
                $errorMessage .= ' Erreur Stripe : ' . $paymentIntent->last_payment_error->message;
            }

            return redirect()->route('articles.index')->with('error', $errorMessage);
        }

        DB::commit();

        Log::warning('Statut PaymentIntent inattendu.', [
            'payment_intent_id' => $paymentIntent->id,
            'status' => $paymentStatus,
            'transaction_id' => $transaction->id,
        ]);

        return redirect()->route('articles.index')
            ->with('error', 'Statut de paiement inconnu. Veuillez réessayer.');

    } catch (Exception $e) {
        DB::rollBack();

        Log::error('Exception dans paymentConfirm : ' . $e->getMessage(), [
            'trace' => $e->getTraceAsString(),
            'payment_intent_id' => $paymentIntentId,
        ]);

        return redirect()->route('articles.index')
            ->with('error', 'Erreur lors de la confirmation du paiement. Veuillez réessayer.');
    }
}

    /**
     * Gère la logique commune pour un paiement réussi (mise à jour offre, article, création commande, messages, notifications).
     *
     * @param Transaction $transaction La transaction confirmée.
     * @param bool $fromDegradedMode Indique si le traitement vient du mode dégradé.
     * @return void
     */
    private function handleSuccessfulPayment(Transaction $transaction): void
{
    $offer = $transaction->offer;
    $article = $transaction->article;
    $buyer = $transaction->buyer;
    $seller = $transaction->seller;

    if (!$buyer || !$seller || !$article) {
        Log::warning('Infos acheteur/vendeur/article manquantes dans handleSuccessfulPayment.', [
            'transaction_id' => $transaction->id,
        ]);
        return;
    }

    // 1. Marquer l'offre comme payée si elle existe
  if ($offer) {
    if ($offer->status !== OrderStatus::PAID) {
        $offer->status = OrderStatus::PAID;
        $offer->save();

        Log::info('Offre mise à jour à paid.', [
            'offer_id' => $offer->id,
            'transaction_id' => $transaction->id,
        ]);
    }
}

    // 2. Marquer l'article comme vendu
    $isSold = $article->status === ArticleStatus::SOLD || $article->status === ArticleStatus::SOLD->value;

    if (!$isSold) {
        $article->status = ArticleStatus::SOLD;
        $article->is_sold = true;
        $article->save();

        Log::info('Article mis à jour à sold.', [
            'article_id' => $article->id,
            'transaction_id' => $transaction->id,
        ]);
    }

    // 3. Créer la commande seulement si elle n'existe pas déjà
    if ($offer && is_null($offer->order_id)) {
        $order = Order::create([
            'user_id' => $buyer->id,
            'seller_id' => $seller->id,
            'article_id' => $article->id,
            'offer_id' => $offer->id,
            'total_amount' => $transaction->amount, // en centimes si ta DB stocke en centimes
            'status' => 'paid',
            'transaction_id' => $transaction->id,
        ]);

        $order->items()->create([
            'article_id' => $article->id,
            'quantity' => 1,
            'price' => $transaction->article_price, // centimes si ta DB stocke en centimes
            'status' => 'paid',
        ]);

        $offer->order_id = $order->id;
        $offer->save();

        Log::info('Commande créée.', [
            'order_id' => $order->id,
            'transaction_id' => $transaction->id,
        ]);
    }

    // 4. Conversation
    $conversation = $this->getOrCreateConversation($buyer, $seller, $article, $offer);

    if ($conversation) {
        if ($offer && !$offer->conversation_id) {
            $offer->conversation_id = $conversation->id;
            $offer->save();
        }

        // Éviter message doublon
        $existingPaymentMessage = Message::where('conversation_id', $conversation->id)
            ->where('sender_id', $buyer->id)
            ->where('recipient_id', $seller->id)
            ->where('article_id', $article->id)
            ->where('content', 'like', '%effectué avec succès%')
            ->latest()
            ->first();

        if (!$existingPaymentMessage) {
            $amountEuros = number_format($transaction->amount / 100, 2, ',', ' ');

            $messageContent = $offer
                ? 'Le paiement pour l\'offre #' . $offer->id . ' (montant : ' . $amountEuros . ' €) pour l\'article "' . $article->name . '" a été effectué avec succès.'
                : 'L\'achat direct de l\'article "' . $article->name . '" (montant : ' . $amountEuros . ' €) a été effectué avec succès.';

            Message::create([
                'conversation_id' => $conversation->id,
                'sender_id' => $buyer->id,
                'recipient_id' => $seller->id,
                'article_id' => $article->id,
                'content' => $messageContent,
                'read' => false,
            ]);

            Log::info('Message de succès paiement envoyé.', [
                'conversation_id' => $conversation->id,
                'transaction_id' => $transaction->id,
            ]);
        }
    } else {
        Log::warning('Impossible de trouver ou créer une conversation.', [
            'transaction_id' => $transaction->id,
        ]);
    }

    // 5. Notification vendeur
    try {
        $seller->notify(new PaymentConfirmed($article, $transaction->amount, $buyer));
        Log::info('Notification PaymentConfirmed envoyée.', [
            'transaction_id' => $transaction->id,
            'seller_id' => $seller->id,
        ]);
    } catch (Exception $e) {
        Log::error('Erreur notification PaymentConfirmed: ' . $e->getMessage(), [
            'transaction_id' => $transaction->id,
        ]);
    }
}

    /**
     * Récupère ou crée une conversation entre deux utilisateurs pour un article/offre spécifique.
     * @param User $user1 L'initiateur (généralement l'acheteur)
     * @param User $user2 Le destinataire (généralement le vendeur)
     * @param Article $article L'article concerné
     * @param Offer|null $offer L'offre concernée (peut être null pour un achat direct)
     * @return Conversation|null
     */
 protected function getOrCreateConversation(User $user1, User $user2, Article $article, ?Offer $offer = null): ?Conversation
{
    // 1. Chercher si l'offre a déjà une conversation associée (PRIORITÉ MAX)
    if ($offer && $offer->conversation) {
        Log::info('Conversation existante trouvée via l\'offre: ' . $offer->conversation->id);
        return $offer->conversation;
    }

    // Définir les IDs de manière ordonnée pour garantir l'unicité
    $userOneId = min($user1->id, $user2->id);
    $userTwoId = max($user1->id, $user2->id);

    // 2. Chercher la conversation UNIQUE par Article et par Paire d'Utilisateurs.
    // Cette recherche est la plus fiable et ne dépend pas de l'existence de messages.
    $conversation = Conversation::where([
        'user_one_id' => $userOneId,
        'user_two_id' => $userTwoId,
        'article_id'  => $article->id,
    ])->first();
    
    // 3. Si non trouvée, la créer
    if (!$conversation) {
        try {
            $conversation = Conversation::create([
                'user_one_id' => $userOneId,
                'user_two_id' => $userTwoId,
                'article_id' => $article->id,
                'type' => 'article',
            ]);
            Log::info("Nouvelle conversation créée avec ID: " . $conversation->id);
        } catch (Exception $e) {
            Log::error('Erreur lors de la création d\'une nouvelle conversation: ' . $e->getMessage());
            return null;
        }
    } else {
        Log::info("Conversation existante trouvée via ID d'article et utilisateurs: " . $conversation->id);
    }
    
    // Si l'offre n'avait pas de conversation liée mais qu'on en a trouvé/créé une, la lier.
    if ($offer && is_null($offer->conversation_id)) {
        $offer->conversation_id = $conversation->id;
        $offer->save();
    }

    return $conversation;
}

    // --- Vos autres fonctions protégées restent inchangées ---
   protected function validatePaymentRequest(Request $request): array
{
    $validated = $request->validate([
        'article_id' => 'required|integer|exists:articles,id',
        'offer_id' => 'nullable|integer|exists:offers,id',
        'payment_method_id' => 'required|string',
    ]);

    $userId = Auth::id();

    $article = Article::with('user')->findOrFail($validated['article_id']);
    $offer = null;

    $isSold = $article->status === ArticleStatus::SOLD || $article->status === ArticleStatus::SOLD->value;

    if (!empty($validated['offer_id'])) {
        $offer = Offer::with(['order', 'article'])->findOrFail($validated['offer_id']);

        if ((int) $offer->article_id !== (int) $article->id) {
            abort(403, 'Cette offre ne concerne pas cet article.');
        }

        if ((int) $offer->user_id !== (int) $userId) {
            abort(403, 'Cette offre ne vous appartient pas.');
        }

        if (!(bool) $offer->is_accepted) {
            abort(403, 'Cette offre n’a pas été acceptée.');
        }

        if ($offer->expires_at && $offer->expires_at->isPast()) {
            abort(403, 'Cette offre a expiré.');
        }

        if ($offer->order) {
            abort(403, 'Cette offre possède déjà une commande.');
        }

        if ((string) $offer->status === 'paid') {
            abort(403, 'Cette offre a déjà été payée.');
        }

        if ($isSold) {
            abort(403, 'Cet article a déjà été vendu.');
        }

        $amount = (float) $offer->amount;
    } else {
        if ((int) $userId === (int) $article->user_id) {
            abort(403, 'Vous ne pouvez pas acheter votre propre article.');
        }

        if ($isSold) {
            abort(403, 'Cet article a déjà été vendu.');
        }

        $amount = (float) $article->price;
    }

    return [
        'article' => $article,
        'offer' => $offer,
        'payment_method_id' => $validated['payment_method_id'],
        'amount' => $amount, // montant recalculé côté serveur
    ];
}

  protected function createStripePayment(
    int $amount,
    Article $article,
    ?Offer $offer,
    int $buyerId,
    string $paymentMethodId
): PaymentIntent {
    if ($amount <= 0) {
        throw new \InvalidArgumentException('Le montant Stripe doit être supérieur à 0.');
    }

    Stripe::setApiKey(config('services.stripe.secret'));

    $description = $offer
        ? "Paiement pour l'offre #{$offer->id} de l'article '{$article->name}'"
        : "Achat direct de l'article '{$article->name}'";

    $idempotencyKey = 'payment_' . $buyerId . '_' . $article->id . '_' . ($offer?->id ?? 'direct') . '_' . $amount;

    return PaymentIntent::create([
    'amount' => $amount,
    'currency' => 'eur',
    'payment_method_types' => ['card'],
    'description' => $description,
    'metadata' => [
        'article_id' => (string) $article->id,
        'buyer_id' => (string) $buyerId,
        'offer_id' => (string) ($offer?->id ?? ''),
    ],
], [
    'idempotency_key' => $idempotencyKey,
]);
}

 protected function createTransaction(
    PaymentIntent $paymentIntent,
    int $amountCentimes,
    Article $article,
    ?Offer $offer,
    int $buyerId
): Transaction {
    if ($amountCentimes <= 0) {
        throw new \InvalidArgumentException('Le montant de la transaction doit être supérieur à 0.');
    }

    $validationCode = strtoupper(Str::random(10));

    return Transaction::create([
        'user_id' => $buyerId,
        'buyer_id' => $buyerId,
        'seller_id' => $article->user_id,
        'article_id' => $article->id,
        'offer_id' => $offer?->id,
        'payment_intent_id' => $paymentIntent->id,
        'amount' => $amountCentimes,
        'currency' => 'EUR',
        'status' => 'pending',
        'validation_code' => $validationCode,
    ]);
}
}
