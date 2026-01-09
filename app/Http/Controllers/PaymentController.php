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
    $article = null;
    $offer = null;
    $amount = 0.0;

    Log::debug('Paramètres de la requête de paiement reçue:', $request->all());

 // 1. PRIORITÉ À L'OFFRE ACCEPTÉE
if ($request->has('offer_id')) {
    $offer = Offer::with('order', 'article')->findOrFail($request->input('offer_id'));
    $article = $offer->article;

    // L'offre appartient-elle à l'utilisateur et est-elle acceptée ?
    $isOwner = $offer->user_id === Auth::id();
    $isAccepted = (bool) $offer->is_accepted;
    $isNotExpired = $offer->expires_at->isFuture(); // Assurez-vous du cast datetime
    $isNotSold = $article->status !== ArticleStatus::SOLD;
    $hasNoOrder = !$offer->order;

    // Un utilisateur peut payer si :
    // - L'offre est à lui, acceptée, non expirée, non vendue
    // - ET (il est encore dans sa zone de priorité OU l'article est revenu en vente libre)
    $isValid = $isOwner && $isAccepted && $isNotExpired && $isNotSold && $hasNoOrder;

    if (!$isValid) {
        Log::warning('Paiement refusé pour l\'offre ' . $offer->id, [
            'owner' => $isOwner,
            'accepted' => $isAccepted,
            'not_expired' => $isNotExpired,
            'not_sold' => $isNotSold,
            'no_order' => $hasNoOrder
        ]);
        abort(403, 'Cette offre n\'est plus disponible ou l\'article a été vendu.');
    }
    
    $amount = (float) $offer->amount;
} 
elseif ($request->has('article_id')) {
        $article = Article::findOrFail($request->input('article_id'));

        if ($article->status === ArticleStatus::SOLD->value) abort(404);
        if (Auth::id() === $article->user_id) abort(403);

        $amount = (float) $article->price;
        Log::info('Mode Achat Direct détecté. Prix de base: ' . $amount . ' €');

    } else {
        return redirect()->back()->with('error', 'Paramètres manquants.');
    }

    // 3. Calcul des frais
    $serviceFee = $this->calculateServiceFeeByTier($amount);
    $initialPaymentButtonAmount = $amount + $serviceFee;

    Log::info('Montant final pour paiement:', [
        'base_amount' => $amount,
        'service_fee' => $serviceFee,
        'total' => $initialPaymentButtonAmount,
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
        'article_id' => 'required|exists:articles,id',
        'offer_id' => 'nullable|exists:offers,id',
    
        'base_amount_override' => 'nullable|numeric|min:0', 
        'service_fee_override' => 'nullable|numeric|min:0', 
        
        'shipping_address' => 'required|string|max:255',
        'shipping_postal_code' => 'required|string|max:20',
        'shipping_city' => 'required|string|max:100',
        'shipping_country' => 'required|string|size:2|in:FR',
        'shipping_method' => 'required|in:mondial_relay,main_propre',
        'delivery_mode' => 'required|in:24R,HOM,24X,main_propre',
        'relay_point_id' => 'nullable|string',
    ]);

    if (in_array($validated['delivery_mode'], ['24R', '24X']) && empty($validated['relay_point_id'])) {
        return response()->json(['success' => false, 'error' => 'Point relais requis.'], 400);
    }
    if (!in_array($validated['delivery_mode'], ['24R', '24X'])) {
        $validated['relay_point_id'] = null;
    }

    try {
        $article = Article::findOrFail($validated['article_id']);
        
        // 1. DÉTERMINATION DU BASE PRICE ET SERVICE FEE
        // Si l'Override est fourni, on l'utilise directement (prix de l'offre validée)
        if (!empty($validated['base_amount_override'])) {
            $basePrice = (float) $validated['base_amount_override'];
            // Récupérer le service fee si fourni, sinon le recalculer sur cette base (sécurité)
            $serviceFee = (float) ($validated['service_fee_override'] ?? $this->calculateServiceFeeByTier($basePrice));
            Log::info('BasePrice et ServiceFee déterminés par l\'Override du Formulaire de Paiement.', ['base_price' => $basePrice, 'service_fee' => $serviceFee]);
        } else {
            // Sinon, retour au mode par défaut (Achat Direct)
            $basePrice = (float) $article->price;
            $serviceFee = $this->calculateServiceFeeByTier($basePrice);
        }

        // Le log doit maintenant afficher 15 pour une offre acceptée.
        Log::debug('Final BasePrice used for fees:', ['base_price' => $basePrice]);

        // 2. CALCUL DES FRAIS DE PORT
        $shippingPrice = 0.0;
        $mrQuotes = null;

        if ($validated['delivery_mode'] !== 'main_propre') {
            $expeditor = $article->user;
            $expeditorData = [
                'country' => $expeditor->country_code ?? 'FR',
                'postal_code' => $expeditor->postal_code ?? '75001',
                'city' => $expeditor->city_name ?? 'Paris',
                'address1' => $expeditor->address1 ?? '1 Rue du Vendeur',
                'name' => $expeditor->last_name ?? 'Vendeur',
                'first_name' => $expeditor->first_name ?? 'Prénom',
                'email' => $expeditor->email ?? 'seller@example.com',
                'phone' => $expeditor->phone_number ?? '0123456789',
            ];

            $buyer = Auth::user();
            $recipientData = [
                'country' => $validated['shipping_country'],
                'postal_code' => $validated['shipping_postal_code'],
                'city' => $validated['shipping_city'],
                'address1' => $validated['shipping_address'],
                'name' => $buyer->last_name ?? 'Client',
                'first_name' => $buyer->first_name ?? 'Prénom',
                'email' => $buyer->email ?? 'client@example.com',
                'phone' => $buyer->phone_number ?? '0987654321',
            ];

            $dimensions = [
                'length' => $article->length_cm ?? 30,
                'width' => $article->width_cm ?? 20,
                'height' => $article->height_cm ?? 10,
            ];
          $weight = $article->weight_kg ?? 1;

            // --- CORRECTION CLÉ: Conversion en entiers et ajustement des unités ---
            // Supposons que Mondial Relay attend le poids en grammes (g) et les dimensions en millimètres (mm).

            $adjustedDimensionsAndWeight = [
                'length' => (int) round(($article->length_cm ?? 30) * 10), // cm -> mm
                'width' => (int) round(($article->width_cm ?? 20) * 10),   // cm -> mm
                'height' => (int) round(($article->height_cm ?? 10) * 10), // cm -> mm
            ];
            $adjustedWeight = (int) round(($article->weight_kg ?? 1) * 1000); // kg -> g

            Log::debug('Mondial Relay input data adjusted:', [
                'weight' => $adjustedWeight, 
                'dimensions' => $adjustedDimensionsAndWeight
            ]);

            $mrQuotes = $this->mondialRelayService->getQuote(
                $expeditorData,
                $recipientData,
                ['weight' => $weight, 'dimensions' => $dimensions],
                $validated['relay_point_id'],
                $validated['delivery_mode']
            );

            if ($mrQuotes && !empty($mrQuotes)) {
                $shippingPrice = (float) $mrQuotes[0]['price_tax_inclusive'];
            } else {
                return response()->json(['success' => false, 'error' => 'Devis indisponible.'], 400);
            }
        }

        // 3. CALCUL DU MONTANT TOTAL
        $totalAmount = $basePrice + $serviceFee + $shippingPrice;

        session([
            'selected_shipping_offer' => $mrQuotes[0] ?? null,
            'calculated_shipping_price' => $shippingPrice,
            'calculated_service_fee' => $serviceFee,
            'calculated_total_amount' => $totalAmount,
            'calculated_delivery_mode' => $validated['delivery_mode'],
            'used_offer_id' => $validated['offer_id'] ?? null,
        ]);

        return response()->json([
            'success' => true,
            'shipping_price' => $shippingPrice,
            'service_fee' => $serviceFee,
            'total_amount' => $totalAmount,
            'base_price_used' => $basePrice,
        ]);

    } catch (Exception $e) {
        Log::error('Erreur calculateShippingCost: ' . $e->getMessage());
        return response()->json(['success' => false, 'error' => 'Erreur serveur.'], 500);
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
   Log::info('Données reçues pour processPayment (DEBUG):', [
        'all_data' => $request->all()
    ]);

    $offer = null; // Initialisation de $offer pour le bloc catch

    try {
        // 0. Initialisation Stripe
        Stripe::setApiKey(config('services.stripe.secret'));

        // 1. Validation des données entrantes du frontend
        $validated = $request->validate([
            'amount' => 'required|integer|min:1', // Montant total en centimes depuis le frontend
            'article_id' => 'required|exists:articles,id',
            'payment_method_id' => 'required|string',
            'shipping_address' => 'required|string|max:255',
            'shipping_postal_code' => 'required|string|max:20',
            'shipping_city' => 'required|string|max:100',
            'shipping_country' => [
                'required',
                'string',
                'size:2',
                'regex:/^[A-Z]{2}$/i'
            ],
          'shipping_method' => 'nullable|string|in:mondial_relay,main_propre',
            'offer_id' => 'nullable|exists:offers,id', 
            'relay_point_id' => 'nullable|string', 
            'delivery_mode' => 'required|string|in:24R,HOM,24X,main_propre', 
        ]);

        $validated['shipping_country'] = strtoupper($validated['shipping_country']);

        // Validation conditionnelle pour relay_point_id
        if (in_array($validated['delivery_mode'], ['24R', '24X']) && empty($validated['relay_point_id'])) {
            return response()->json([
                'success' => false,
                'error' => 'Veuillez sélectionner un point relais pour ce mode de livraison Mondial Relay.'
            ], 400);
        }
        if (!in_array($validated['delivery_mode'], ['24R', '24X'])) {
            $validated['relay_point_id'] = null;
        }

        // Récupérer offer_id de manière sûre
        $offerId = $validated['offer_id'] ?? null; 
if ($validated['delivery_mode'] === 'main_propre') {
            $validated['shipping_method'] = 'main_propre';
        } else {
            // Mondial Relay est utilisé pour tous les autres modes de livraison (24R, HOM, 24X)
            $validated['shipping_method'] = 'mondial_relay';
        }
        // 2. Récupération des entités principales et de l'offre
        $article = Article::findOrFail($validated['article_id']);
        $buyer = Auth::user();
        $seller = $article->user;

    if ($offerId) { 
    $offer = Offer::find($offerId);
    
    if (!$offer || 
        !$offer->is_accepted || 
        $offer->is_paid || 
        $offer->user_id !== $buyer->id ||
        ($offer->expires_at && $offer->expires_at->isPast())) 
    {
        throw new Exception('Offre invalide, expirée ou déjà payée.');
    }
}
        
        // 3. Re-calcul sécurisé des montants côté serveur
        // Utiliser le prix de l'offre si elle existe, sinon le prix de l'article
        $basePriceEuros = $offer ? $offer->amount : $article->price;
        $serviceFeeEuros = $this->calculateServiceFeeByTier($basePriceEuros);
        
        $shippingPriceEuros = 0.0; // Initialisation
        
        // Tenter de récupérer les données de livraison de la session
        $selectedShippingOffer = session('selected_shipping_offer');
        $sessionShippingPriceEuros = session('calculated_shipping_price');
        $sessionServiceFeeEuros = session('calculated_service_fee');
        $sessionTotalAmountEuros = session('calculated_total_amount');
        $sessionDeliveryMode = session('calculated_delivery_mode');

        Log::debug('Données de session pour frais de port/service:', [
            'selectedShippingOffer' => $selectedShippingOffer,
            'sessionShippingPriceEuros' => $sessionShippingPriceEuros,
            'sessionServiceFeeEuros' => $sessionServiceFeeEuros,
            'sessionTotalAmountEuros' => $sessionTotalAmountEuros,
            'sessionDeliveryMode' => $sessionDeliveryMode,
            'calculated_basePriceEuros' => $basePriceEuros,
            'calculated_serviceFeeEuros' => $serviceFeeEuros,
            'expected_total_if_session_valid' => $basePriceEuros + $serviceFeeEuros + ($sessionShippingPriceEuros ?? 0),
        ]);


        // Vérifier l'intégrité de la session ou recalculer si nécessaire
        $sessionInvalid = false;
        
        // 1. Invalidation de base (prix/frais manquant ou incohérent avec le prix de base)
        if (is_null($sessionShippingPriceEuros) || is_null($sessionServiceFeeEuros) || is_null($sessionTotalAmountEuros)) {
            $sessionInvalid = true;
        } elseif (bccomp($sessionServiceFeeEuros, $serviceFeeEuros, 2) !== 0) {
            $sessionInvalid = true; // Les frais de service ont changé (prix de base a changé)
        } elseif ($sessionDeliveryMode !== $validated['delivery_mode']) {
            $sessionInvalid = true; // Le mode de livraison demandé ne correspond pas à la session
        } elseif (bccomp($sessionTotalAmountEuros, ($basePriceEuros + $serviceFeeEuros + $sessionShippingPriceEuros), 2) !== 0) {
             $sessionInvalid = true; // Le total ne correspond pas au calcul (sécurité)
        }
        
        // 2. Invalidation spécifique pour "main_propre"
        if ($validated['delivery_mode'] === 'main_propre') {
            $shippingPriceEuros = 0.0;
            // Invalider si la session contient des frais de port pour 'main_propre'
            if (bccomp($sessionShippingPriceEuros, 0.0, 2) !== 0) {
                $sessionInvalid = true;
            }
        } elseif (!$selectedShippingOffer && $validated['delivery_mode'] !== 'main_propre') {
            // S'il n'y a pas d'offre MAIS que ce n'est pas "main propre" (frais de port requis)
            $sessionInvalid = true;
        }

        if ($sessionInvalid) {
            Log::warning('Session de frais de port ou de service manquante/invalide, recalcul en cours.', [
                'session_offer' => $selectedShippingOffer,
                'session_shipping_price' => $sessionShippingPriceEuros,
                'recalculated_service_fee' => $serviceFeeEuros,
                'session_delivery_mode' => $sessionDeliveryMode,
                'requested_delivery_mode' => $validated['delivery_mode'],
                'invalidation_reason' => $sessionInvalid ? 'Validation échouée' : 'Offre manquante'
            ]);

            // Préparer une requête pour recalculer les frais de port
            $quoteParams = new Request(array_merge($validated, [
                'offer_id' => $offerId, // AJOUTER L'OFFER ID pour que calculateShippingCost utilise le bon prix de base
                'article_id' => $validated['article_id'],
            ]));

            $recalculatedResponse = $this->calculateShippingCost($quoteParams);
            $recalculatedData = json_decode($recalculatedResponse->getContent(), true);

            if (!($recalculatedData['success'] ?? false)) { 
                throw new Exception('Impossible de recalculer les frais de port pour la validation du paiement: ' . ($recalculatedData['error'] ?? 'Inconnu'));
            }

            // Mettre à jour les variables avec les données recalculées
            $selectedShippingOffer = session('selected_shipping_offer'); // Récupéré de la session mise à jour
            $shippingPriceEuros = (float) ($recalculatedData['shipping_price'] ?? 0.0);
            $serviceFeeEuros = (float) ($recalculatedData['service_fee'] ?? 0.0);
        } else {
            // Si la session est valide, utiliser les valeurs de session
            $shippingPriceEuros = (float) $sessionShippingPriceEuros;
            // On utilise $serviceFeeEuros calculé précédemment (le plus sûr)
        }
        
        // S'assurer de la valeur finale pour main_propre
        if ($validated['delivery_mode'] === 'main_propre') {
            $shippingPriceEuros = 0.0;
            $selectedShippingOffer = null; // Pas d'offre Mondial Relay
        }

        // Calcul du montant total final pour Stripe et la base de données
        $calculatedTotalAmountEuros = $basePriceEuros + $serviceFeeEuros + $shippingPriceEuros;
        $calculatedTotalAmountCentimes = (int) round($calculatedTotalAmountEuros * 100);

        // 4. Comparaison avec le montant envoyé par le frontend (sécurité)
        $frontendAmountCentimes = (int)$validated['amount']; 
        
        Log::debug('Comparaison finale des montants:', [
            'frontend_amount_centimes' => $frontendAmountCentimes,
            'backend_amount_centimes' => $calculatedTotalAmountCentimes,
        ]);

        if ($frontendAmountCentimes !== $calculatedTotalAmountCentimes) {
            Log::warning('Montant total du frontend ne correspond pas au calcul backend.', [
                'frontend_amount' => $frontendAmountCentimes,
                'backend_amount' => $calculatedTotalAmountCentimes,
            ]);
            throw new Exception('Erreur de validation des montants. Montant attendu: ' . number_format($calculatedTotalAmountEuros, 2) . ' €.');
        }

        // 5. Tous les montants en centimes pour Stripe et DB
        $articlePriceCentimes = (int) round($basePriceEuros * 100);
        $serviceFeeCentimes = (int) round($serviceFeeEuros * 100);
        $shippingPriceCentimes = (int) round($shippingPriceEuros * 100);
        $finalAmountForStripe = $calculatedTotalAmountCentimes;

        // Calcul de la commission nette de la plateforme
        $commissionNetEuros = $this->calculateNetCommission($serviceFeeEuros, $basePriceEuros); 
        $commissionNetCentimes = (int) round($commissionNetEuros * 100);

        // 6. Gestion de l'offre (direct ou acceptée)
        if ($offer) { 
            // C'est une offre acceptée qui a passé la validation, on la marque 'processing'
            $offer->status = 'processing'; 
            $offer->save();
        } else {
            // Création d'une "fausse offre" pour l'achat direct, pour avoir une entité `offer`
            $offer = Offer::create([
                'article_id' => $article->id,
                'user_id' => Auth::id(), 
                'amount' => $basePriceEuros,
                'message' => "Achat direct de l'article '{$article->name}'.",
                'is_accepted' => true,
                'status' => 'processing', 
            ]);

            // ... (Logique de création de conversation et message identique) ...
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
        }

        // 7. Création du PaymentIntent Stripe
        $paymentIntent = PaymentIntent::create([
            'amount' => $finalAmountForStripe,
            'currency' => 'eur',
            'payment_method' => $validated['payment_method_id'],
            'confirmation_method' => 'manual',
            'confirm' => false, 
            'metadata' => [
                'article_id' => $article->id,
                'buyer_id' => Auth::id(),
                'offer_id' => $offer->id, 
            ],
        ]);

        // 8. Création de la transaction en BDD (status 'pending')
        $transaction = new Transaction([
            'buyer_id' => Auth::id(),
            'article_id' => $article->id,
            'seller_id' => $article->user_id,
            'offer_id' => $offer->id,
            'amount' => $finalAmountForStripe, 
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

        // 9. Création de l'entrée de commission pour la plateforme
        Commission::create([
            'transaction_id' => $transaction->id,
            'amount' => $commissionNetCentimes,
            'type' => 'credit',
            'note' => 'Commission perçue sur la transaction #' . $transaction->id,
        ]);

        // 10. Enregistrement en session pour la page de confirmation
        session([
            'payment_success' => [
                'validation_code' => $transaction->validation_code,
                'article_id' => $article->id,
                'amount' => $finalAmountForStripe / 100,
                'offer_id' => $offer->id,
                'payment_intent_id' => $paymentIntent->id,
                'transaction_id' => $transaction->id,
            ]
        ]);

        // 11. Nettoyer les sessions de calcul après utilisation
        session()->forget([
            'selected_shipping_offer',
            'calculated_shipping_price',
            'calculated_service_fee',
            'calculated_total_amount',
            'calculated_delivery_mode', // <-- CONSERVÉ pour le nettoyage
            'used_offer_id', // <-- AJOUTÉ pour nettoyer
        ]);

        // 12. Réponse JSON au frontend
        return response()->json([
            'success' => true,
            'client_secret' => $paymentIntent->client_secret, 
            'redirect_url' => route('payment.confirm'), 
        ]);

    } catch (\Stripe\Exception\CardException $e) {
        Log::error('Stripe CardException in processPayment: ' . $e->getMessage(), ['stripe_error_code' => $e->getStripeCode()]);
        // Annuler l'offre si elle a été marquée comme 'processing'
        if ($offer && $offer->status->value === 'processing') { // Utilisation de ->value
            $offer->status = 'pending_payment'; // Retourner au statut correct
            $offer->save();
        }
        return response()->json(['success' => false, 'error' => $e->getMessage()], 422);
    } catch (Exception $e) {
        Log::error('Erreur inattendue dans processPayment: ' . $e->getMessage(), ['trace' => $e->getTraceAsString()]);
        // Annuler l'offre si elle a été marquée comme 'processing'
        if ($offer && $offer->status->value === 'processing') { // Utilisation de ->value
            $offer->status = 'pending_payment'; // Retourner au statut correct
            $offer->save();
        }
        return response()->json(['success' => false, 'error' => 'Le paiement a échoué : ' . $e->getMessage()], 500);
    }
}

   public function paymentConfirm(Request $request)
    {
        Log::info('Début de paymentConfirm. URL complète: ' . $request->fullUrl());
        $paymentIntentId = $request->query('payment_intent');
        $clientSecret = $request->query('payment_intent_client_secret');
        $redirectStatus = $request->query('redirect_status');

        Log::info('Paramètres Stripe reçus: payment_intent=' . ($paymentIntentId ?? 'N/A') . ', client_secret=' . ($clientSecret ?? 'N/A') . ', redirect_status=' . ($redirectStatus ?? 'N/A'));

        $transaction = null;
        $fromDegradedMode = false;
        $paymentStatus = null; // Va contenir le statut Stripe ou 'succeeded' pour le mode dégradé
        $paymentIntent = null; // Initialisation pour éviter l'erreur si non défini par Stripe

        DB::beginTransaction(); // Déplacer la transaction de base de données plus tôt pour couvrir tout le processus

        try {
            // --- Mode dégradé (session) ---
            if (!$paymentIntentId || !$clientSecret) {
                Log::warning('Paramètres Stripe manquants dans l\'URL. Tentative de récupération depuis la session.');
                if ($request->session()->has('payment_success')) {
                    $data = $request->session()->get('payment_success');
                    $request->session()->forget('payment_success'); // Nettoyer la session après récupération

                    Log::info('Données de paiement récupérées depuis la session (mode dégradé).', $data);

                    // Tente de trouver la transaction par offer_id ou payment_intent_id
                    if (isset($data['payment_intent_id'])) {
                        $transaction = Transaction::where('payment_intent_id', $data['payment_intent_id'])
                                                ->where('buyer_id', Auth::id())
                                                ->where('status', 'pending')
                                                ->first();
                    }
                    if (!$transaction && isset($data['offer_id'])) { // Fallback si payment_intent_id n'est pas trouvé ou manquant
                        $transaction = Transaction::where('offer_id', $data['offer_id'])
                                                ->where('buyer_id', Auth::id())
                                                ->where('status', 'pending')
                                                ->latest()
                                                ->first();
                    }

                    if ($transaction) {
                        $fromDegradedMode = true;
                        $paymentStatus = 'succeeded'; // On simule un succès pour le traitement
                        Log::info('Transaction ' . $transaction->id . ' trouvée pour le mode dégradé. Simulation de statut: ' . $paymentStatus);
                    } else {
                        throw new Exception('Transaction introuvable ou déjà traitée via session.');
                    }
                } else {
                    DB::rollBack();
                    return redirect()->route('articles.index')->with('error', 'Paiement non trouvé ou confirmation invalide.');
                }
            } else {
                // --- Logique principale (Stripe Redirect) ---
                Stripe::setApiKey(config('services.stripe.secret'));
                $paymentIntent = PaymentIntent::retrieve($paymentIntentId);
                Log::info('PaymentIntent récupéré de Stripe. ID: ' . $paymentIntent->id . ', Statut: ' . $paymentIntent->status);

                if ($paymentIntent->client_secret !== $clientSecret) {
                    Log::error('Mismatch client_secret pour PaymentIntent ID: ' . $paymentIntentId);
                    throw new Exception('Erreur de sécurité: Client secret invalide.');
                }

                $transaction = Transaction::where('payment_intent_id', $paymentIntent->id)->first();

                if (!$transaction) {
                    Log::error('Transaction associée introuvable pour PaymentIntent ID: ' . $paymentIntentId);
                    throw new Exception('Transaction associée introuvable. Veuillez contacter le support.');
                }
                $paymentStatus = $paymentIntent->status;
                Log::info('Transaction ' . $transaction->id . ' trouvée dans la DB. Statut actuel: ' . $transaction->status . '. Statut Stripe: ' . $paymentStatus);
            }

            // Nous avons maintenant la transaction et le statut de paiement, qu'ils viennent de Stripe ou de la session.
            if (!$transaction) {
                throw new Exception('La transaction n\'a pas pu être identifiée après l\'initialisation.');
            }

            if ($paymentStatus === 'succeeded') {
                if ($transaction->status !== 'paid') {
                    $transaction->status = 'paid';
                    $transaction->save();
                    Log::info('Transaction mise à jour à "paid". ID: ' . $transaction->id . ($fromDegradedMode ? ' (via mode dégradé)' : ''));

                    // Traitement commun pour un paiement réussi
                    $this->handleSuccessfulPayment($transaction, $fromDegradedMode);
                } else {
                    Log::info('Transaction ' . $transaction->id . ' était déjà "paid".');
                }

                DB::commit();

                // Préparation des données pour la vue de confirmation
                $article = $transaction->article;
                return view('payment.confirm', [
                    'article' => $article,
                    'amount' => $transaction->amount, // Déjà en EUR dans la DB si createTransaction est adapté
                    'validation_code' => $transaction->validation_code,
                    'transaction_status' => $transaction->status,
                    'shipping_method' => $transaction->shipping_method,
                    'shipping_price' => $transaction->shipping_price, // Déjà en EUR dans la DB si createTransaction est adapté
                    'shipping_address' => $transaction->shipping_address,
                    'shipping_city' => $transaction->shipping_city,
                    'shipping_postal_code' => $transaction->shipping_postal_code,
                    'shipping_country' => $transaction->shipping_country,
                    'transaction' => $transaction,
                ])->with('success', 'Votre paiement a été confirmé avec succès' . ($fromDegradedMode ? ' (mode dégradé)' : '') . ' !');

            } elseif (in_array($paymentStatus, ['requires_action', 'requires_payment_method'])) {
                DB::commit(); // On commit si la transaction est dans un état intermédiaire mais valide.
                Log::info('Paiement nécessite action supplémentaire ou nouvelle méthode pour PaymentIntent ID: ' . ($paymentIntentId ?? 'N/A'));
                return redirect()->route('articles.index')->with('info', 'Votre paiement est en attente d\'authentification ou nécessite une action.');

            } elseif (in_array($paymentStatus, ['canceled', 'failed'])) {
                if ($transaction->status !== 'failed') {
                    $transaction->status = 'failed';
                    $transaction->save();
                    Log::info('Transaction mise à jour à "failed". ID: ' . $transaction->id);
                }
                // Si une offre est associée, la rejeter
                if ($transaction->offer && $transaction->offer->status !== OrderStatus::REJECTED->value) {
                    $transaction->offer->status = OrderStatus::REJECTED->value; // <-- Correction ici
                    $transaction->offer->save();
                    Log::info('Offre ' . $transaction->offer->id . ' mise à jour à "rejected".');
                }
                DB::commit(); // Committer les changements de statut
                Log::warning('Paiement échoué ou annulé pour PaymentIntent ID: ' . ($paymentIntentId ?? 'N/A'));
                $errorMessage = 'Le paiement a échoué ou a été annulé. ';
                if (!$fromDegradedMode && isset($paymentIntent) && $paymentIntent->last_payment_error) {
                    $errorMessage .= 'Erreur Stripe: ' . $paymentIntent->last_payment_error->message;
                }
                return redirect()->route('articles.index')->with('error', $errorMessage);
            } else {
                DB::commit(); // Ou rollback si aucun changement n'est désiré pour ce statut inconnu
                Log::warning('Statut PaymentIntent inattendu: ' . ($paymentStatus ?? 'N/A') . ' pour transaction ' . ($transaction->id ?? 'N/A'));
                return redirect()->route('articles.index')->with('error', 'Statut de paiement inconnu. Veuillez réessayer.');
            }
        } catch (Exception $e) {
            DB::rollBack();
            Log::error('Exception dans paymentConfirm : ' . $e->getMessage(), ['trace' => $e->getTraceAsString()]);
            return redirect()->route('articles.index')->with('error', 'Erreur lors de la confirmation du paiement. Veuillez réessayer.');
        }
    }

    /**
     * Gère la logique commune pour un paiement réussi (mise à jour offre, article, création commande, messages, notifications).
     *
     * @param Transaction $transaction La transaction confirmée.
     * @param bool $fromDegradedMode Indique si le traitement vient du mode dégradé.
     * @return void
     */
    private function handleSuccessfulPayment(Transaction $transaction, bool $fromDegradedMode = false): void
    {
        $offer = $transaction->offer;
        $article = $transaction->article;
        $buyer = $transaction->buyer; // L'acheteur est lié à la transaction
        $seller = $transaction->seller; // Le vendeur est lié à la transaction

        if ($offer) {
            $offer->status = OrderStatus::PAID->value;
            $offer->save();
            Log::info('Offre mise à jour à "paid". ID: ' . $offer->id . ($fromDegradedMode ? ' (via mode dégradé)' : ''));
        }

        if ($article && $article->status !== ArticleStatus::SOLD->value) {
            $article->status = ArticleStatus::SOLD;
            $article->is_sold = true;
            $article->save();
            Log::info('Article mis à jour à "sold". ID: ' . $article->id . ($fromDegradedMode ? ' (via mode dégradé)' : ''));
        }

        // Création de commande si ce n'est pas déjà fait
        if ($offer && is_null($offer->order_id)) {
            $order = Order::create([
                'user_id' => $buyer->id,
                'seller_id' => $seller->id,
                'article_id' => $article->id,
                'offer_id' => $offer->id,
                'total_amount' => $transaction->amount, // Déjà en EUR
                'status' => 'paid',
                'transaction_id' => $transaction->id,
            ]);
            $order->items()->create([
                'article_id' => $article->id,
                'quantity' => 1,
                'price' => $article->price, // Prix de l'article en EUR
                'status' => 'paid',
            ]);
            $offer->order_id = $order->id;
            $offer->save();
            Log::info('Commande ' . $order->id . ' créée' . ($fromDegradedMode ? ' (via mode dégradé)' : '') . '.');
        }

        // --- Logique de conversation et notification ---
        if ($buyer && $seller && $article) {
            $conversation = $this->getOrCreateConversation($buyer, $seller, $article, $offer);
            if ($conversation) {
                if ($offer && !$offer->conversation_id) {
                    $offer->conversation_id = $conversation->id;
                    $offer->save();
                }

                // Initialisation de $messageSource ici, avant son utilisation
                $messageSource = $fromDegradedMode ? ' (via mode dégradé)' : ''; // <-- Correction ici
                $messageContent = $offer
                    ? 'Le paiement pour l\'offre **#' . $offer->id . '** (montant: ' . number_format($offer->amount, 2, ',', ' ') . ' €) pour l\'article "' . $article->name . '" a été **effectué avec succès**' . $messageSource . ' ! '
                    : 'L\'achat direct de l\'article **"' . $article->name . '"** (montant: ' . number_format($transaction->amount, 2, ',', ' ') . ' €) a été **effectué avec succès**' . $messageSource . ' ! ';

                Message::create([
                    'conversation_id' => $conversation->id,
                    'sender_id' => $buyer->id,
                    'recipient_id' => $seller->id,
                    'article_id' => $article->id,
                    'content' => $messageContent,
                    'read' => false,
                ]);
                Log::info('Message de succès de paiement envoyé pour l\'article ' . $article->id . ' dans la conversation ' . $conversation->id . $messageSource);
            } else {
                Log::warning('Impossible de trouver ou créer une conversation pour la transaction ' . $transaction->id . ($fromDegradedMode ? ' (via mode dégradé)' : ''));
            }
            try {
                $seller->notify(new PaymentConfirmed($article, $transaction->amount, $buyer));
                Log::info('Notification PaymentConfirmed envoyée au vendeur' . ($fromDegradedMode ? ' (via mode dégradé)' : '') . '.');
            } catch (Exception $e) {
                Log::error('Erreur lors de la notification (handleSuccessfulPayment)' . ($fromDegradedMode ? ' (via mode dégradé)' : '') . ': ' . $e->getMessage());
            }
        } else {
            Log::warning('Infos acheteur/vendeur/article manquantes pour message/notification dans handleSuccessfulPayment pour transaction ' . $transaction->id);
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
    protected function validatePaymentRequest(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric|min:0.01',
            'article_id' => 'required|exists:articles,id',
            'offer_id' => 'nullable|exists:offers,id',
            'payment_method_id' => 'required|string',
        ]);

        $article = Article::findOrFail($request->article_id);
        $offer = null;

        // Validation spécifique pour les offres
        if ($request->offer_id) {
            $offer = Offer::findOrFail($request->offer_id);

            if ($offer->article_id !== $article->id) {
                abort(403, 'Cette offre ne concerne pas cet article.');
            }

            if ($offer->user_id !== Auth::id()) {
                abort(403, 'Cette offre ne vous appartient pas.');
            }

            if (!$offer->is_accepted) {
                abort(403, 'Cette offre n\'a pas été acceptée.');
            }

            if ($offer->status === 'paid') {
                abort(403, 'Cette offre a déjà été payée.');
            }
        } else {
            // Validation pour achat direct
            if (Auth::id() === $article->user_id) {
                abort(403, 'Vous ne pouvez pas acheter votre propre article.');
            }

            if ($article->status === 'sold') {
                abort(403, 'Cet article a déjà été vendu.');
            }
        }

        return [
            'amount' => $request->amount,
            'article' => $article,
            'offer' => $offer,
            'payment_method_id' => $request->payment_method_id,
        ];
    }

    protected function createStripePayment(int $amount, Article $article, ?Offer $offer) // <-- Ajout de type-hints
    {
        Stripe::setApiKey(config('services.stripe.secret'));
        $description = $offer ? "Paiement pour l'offre #{$offer->id} de l'article '{$article->name}'" : "Achat direct de l'article '{$article->name}'";

        $paymentIntent = PaymentIntent::create([
            'amount' => $amount, // Montant en centimes
            'currency' => 'eur',
            'payment_method_types' => ['card'],
            'description' => $description,
            'metadata' => [
                'article_id' => $article->id,
                'user_id' => Auth::id(),
                'offer_id' => $offer ? $offer->id : null,
            ],
        ]);
        return $paymentIntent;
    }

    protected function createTransaction(PaymentIntent $paymentIntent, float $amount, Article $article, ?Offer $offer) // <-- Ajout de type-hints
    {
        $validationCode = strtoupper(bin2hex(random_bytes(4)));

        $transaction = Transaction::create([
            'user_id' => Auth::id(), // L'utilisateur connecté est l'acheteur
            'article_id' => $article->id,
            'offer_id' => $offer ? $offer->id : null,
            'payment_intent_id' => $paymentIntent->id,
            'amount' => $amount, // Montant déjà en EUR
            'currency' => 'EUR',
            'status' => 'pending',
            'validation_code' => $validationCode,
            'buyer_id' => Auth::id(),
            'seller_id' => $article->user_id,
        ]);
        return $transaction;
    }
}
