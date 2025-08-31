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


class PaymentController extends Controller
{
    
   private function calculateServiceFeeByTier(int $articlePrice): int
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
  public function showDirectPaymentForm($articleId)
    {
        $article = Article::findOrFail($articleId);


        // Vérifie que l'article n'est pas déjà vendu
        if ($article->status === 'sold') {
            abort(404, 'Cet article a déjà été vendu.');
        }

        // Vérifie que l'utilisateur n'essaie pas d'acheter son propre article
        if (Auth::id() === $article->user_id) {
            abort(403, 'Vous ne pouvez pas acheter votre propre article.');
        }

        return view('payment.form', [
            'amount' => $article->price,
            'offer' => null, // Pas d'offre pour un achat direct
            'article' => $article,
        ]);
    }

    public function showPaymentForm($offerId = null)
    {
        $amount = 0;
        $offer = null;

        if ($offerId) {
            $offer = Offer::findOrFail($offerId);
            // Vérifie non seulement qu'elle est acceptée, mais aussi qu'elle n'est pas déjà payée ou en attente
            if (!$offer->is_accepted || $offer->status === 'pending' || $offer->status === 'paid') {
                abort(404, 'Cette offre n\'est pas disponible pour le paiement.');
            }
            $amount = $offer->amount;
        } else {
            $article = Article::findOrFail(request('article_id'));
            // Vérifie que l'article n'est pas déjà vendu si tu gères ça
            // if ($article->is_sold) { abort(404, 'Cet article est déjà vendu.'); }
            $amount = $article->price;
        }

        return view('payment.form', compact('amount', 'offer'));
    }
public function processPayment(Request $request)
{
     Log::info('Données reçues:', [
        'shipping_country' => $request->input('shipping_country'),
        'all_data' => $request->all()
    ]);
    try {
        Stripe::setApiKey(config('services.stripe.secret'));

        // Validation des données essentielles
       $validated = $request->validate([
            'amount' => 'required|integer|min:1',
            'article_id' => 'required|exists:articles,id',
            'payment_method_id' => 'required|string',
            'shipping_address' => 'required|string|max:255',
            'shipping_postal_code' => 'required|string|max:20',
            'shipping_city' => 'required|string|max:100',
            'shipping_country' => [
                'required',
                'string',
                'size:2',
                'regex:/^[A-Z]{2}$/i' // Validation stricte du code ISO
            ],
            'shipping_method' => 'required|in:standard,express',
            'offer_id' => 'nullable|exists:offers,id',
        ]);
 $validated['shipping_country'] = strtoupper($validated['shipping_country']);
        $articlePrice = $validated['amount'] ;
$serviceFee = $this->calculateServiceFeeByTier($articlePrice)*100;
// Calcul de la commission nette
        $commissionNet = $this->calculateNetCommission($serviceFee, $articlePrice)*100;
       

       
$amount = $validated['amount'] ; // total à facturer

        $article = Article::findOrFail($validated['article_id']);
      $offer = isset($validated['offer_id']) ? Offer::find($validated['offer_id']) : null;
 // Si l'achat est direct (pas d'offre acceptée préexistante)
    if (!$offer) {
        $offer = Offer::create([
            'article_id' => $article->id,
            'user_id' => Auth::id(),
            'amount' => $article->price, // Utilisez le prix de l'article
            'message' => "Achat direct de l'article.",
            'is_accepted' => true, // On considère cette "offre" comme acceptée par défaut
            'status' => 'pending',
        ]);
    }
    else {
    // Mettre à jour le statut de l'offre existante si c'est une offre standard
    $offer->status = 'pending';
    $offer->save();
}

        // Détermination du prix de livraison
        $shippingPrice = match ($validated['shipping_method']) {
            'express' => 1000,
            default => 500,
        };

        $totalAmount = $amount;

    $paymentIntent = PaymentIntent::create([
    'amount' => $totalAmount,
    'currency' => 'eur',
    'payment_method' => $validated['payment_method_id'],
    'confirmation_method' => 'automatic', 
    'confirm' => false, 
    'metadata' => [
        'article_id' => $article->id,
        'buyer_id' => Auth::id(),
    ],
]);
  // Création de la transaction
   $transaction = new Transaction([
    'buyer_id' => Auth::id(),
    'article_id' => $article->id,
    'seller_id' => $article->user_id, 
    'amount' => $amount,
    'payment_intent_id' => $paymentIntent->id,
    'status' => 'pending',
    'article_price' => $amount, 
    'service_fee' => $serviceFee, // Ajout de la commission de service
    'net_commission'=> $commissionNet, // Ajout de la commission nette
    'shipping_method' => $validated['shipping_method'],
    'shipping_price' => $shippingPrice,
    'shipping_address' => $validated['shipping_address'],
    'shipping_postal_code' => $validated['shipping_postal_code'],
    'shipping_city' => $validated['shipping_city'],
    'shipping_country' => $validated['shipping_country'],
    'validation_code' => strtoupper(Str::random(10)),
]);

        if ($offer) {
            $offer->status = 'pending';
            $offer->save();
            $transaction->offer_id = $offer->id;
        } else {
            $directOffer = Offer::create([
                'article_id' => $article->id,
                'user_id' => Auth::id(),
                'amount' => $amount / 100,
                'message' => "Achat direct de l'article.",
                'is_accepted' => true,
                'status' => 'pending',
            ]);
            $transaction->offer_id = $directOffer->id;
        }

      if (empty($transaction->shipping_country)) {
    throw new Exception('Le pays de livraison est requis');
}

$transaction->save(); 
// Enregistrement de commission
Commission::create([
'transaction_id' => $transaction->id,
    'amount' => $commissionNet,
    'type' => 'credit', // c'est une commission perçue
    'note' => 'Commission perçue sur la transaction #' . $transaction->id,
]);
        // Enregistrement en session
        $request->session()->put('payment_success', [
            'validation_code' => $transaction->validation_code,
            'article_id' => $article->id,
            'amount' => $totalAmount / 100,
            'offer_id' => $transaction->offer_id,
        ]);

        return response()->json([
            'success' => true,
            'client_secret' => $paymentIntent->client_secret,
            'redirect_url' => route('payment.confirm'),
        ]);
    } catch (\Stripe\Exception\CardException $e) {
        return response()->json([
            'success' => false,
            'error' => $e->getMessage(),
        ], 422);
    } catch (Exception $e) {
        return response()->json([
            'success' => false,
            'error' => 'Le paiement a échoué : ' . $e->getMessage(),
        ], 500);
    }
}

    public function paymentConfirm(Request $request) 
{
    Log::info('Début de paymentConfirm. URL complète: ' . $request->fullUrl());
    $paymentIntentId = $request->query('payment_intent');
    $clientSecret = $request->query('payment_intent_client_secret');
    $redirectStatus = $request->query('redirect_status'); // 'succeeded', 'failed', 'requires_action'

    Log::info('Paramètres Stripe reçus: payment_intent=' . $paymentIntentId . ', client_secret=' . $clientSecret . ', redirect_status=' . $redirectStatus);

    // --- Mode dégradé (session) ---
    if (!$paymentIntentId || !$clientSecret) {
        Log::warning('Paramètres Stripe manquants dans l\'URL. Tentative de récupération depuis la session.');
        if ($request->session()->has('payment_success')) {
            try {
                $data = $request->session()->get('payment_success');
                $request->session()->forget('payment_success');

                Log::info('Données de paiement récupérées depuis la session (mode dégradé).');

                $transaction = null;
                if (isset($data['offer_id'])) {
                    $transaction = Transaction::where('offer_id', $data['offer_id'])
                                             ->where('buyer_id', Auth::id())
                                             ->latest()
                                             ->first();
                } elseif (isset($data['article_id'])) {
                    $transaction = Transaction::where('article_id', $data['article_id'])
                                             ->where('buyer_id', Auth::id())
                                             ->latest()
                                             ->first();
                }

                if ($transaction) {
                    DB::beginTransaction();

                    if ($transaction->status !== 'paid') {
                        $transaction->status = 'paid';
                        $transaction->save();
                        Log::info('Transaction mise à jour à "paid" via session. ID: ' . $transaction->id);
                    }
                    else {
    Log::warning('Transaction déjà à paid. Pas de mise à jour.');
}

                    // Récupérer l'article via relation pour être sûr d'avoir un modèle unique
                    $article = $transaction->article()->first();

                    if ($article && $article->status !== ArticleStatus::SOLD->value) {
                        $article->status = ArticleStatus::SOLD;
                        $article->is_sold = true;
                        $article->save();
                        Log::info('Article mis à jour à "sold" via session. ID: ' . $article->id);
                    }

                    // --- Logique de conversation ---
                 $buyer = Auth::user();
$seller = $article ? $article->user()->first() : null; // Récupère l'instance User
$articleModel = $transaction->article()->first(); // Récupère l'instance Article
$offerModel = $transaction->offer()->first(); // Récupère l'instance Offer si elle existe
                    if ($buyer && $seller && $articleModel) {
    $conversation = $this->getOrCreateConversation($buyer, $seller, $articleModel, $offerModel);

                        if ($conversation) {
                            if ($transaction->offer && !$transaction->offer->conversation_id) {
                                $transaction->offer->conversation_id = $conversation->id;
                                $transaction->offer->save();
                            }

                            Message::create([
                                'conversation_id' => $conversation->id,
                                'sender_id' => $buyer->id,
                                'recipient_id' => $seller->id,
                                'article_id' => $article->id,
                                'content' => 'Le paiement pour l\'article **"' . $article->name . '"** (montant: ' . number_format($data['amount'], 2, ',', ' ') . ' €) a été **effectué avec succès** (via mode dégradé) !',
                                'read' => false,
                            ]);
                            Log::info('Message de succès envoyé via session dans conversation ' . $conversation->id);
                        } else {
                            Log::warning('Impossible de trouver ou créer une conversation via session.');
                        }
                    } else {
                        Log::warning('Infos acheteur/vendeur/article manquantes pour message via session.');
                    }
                    // --- Fin logique conversation ---

                    DB::commit();
                     if ($buyer && $seller && $article) {
    $amount = $transaction->amount / 100; 
    $article = $transaction->article()->first();
    try {
        $seller->notify(new PaymentConfirmed($article, $amount, $buyer));
    } catch (Exception $e) {
        Log::error('Erreur lors de la notification : ' . $e->getMessage());
    }
}

                    return view('payment.confirm', [
        'article' => $article,
    'amount' => $transaction->amount / 100,
    'transaction' => $transaction,
    'validation_code' => $transaction->validation_code,
    'transaction_status' => $transaction->status,
    'shipping_method' => $transaction->shipping_method,
    'shipping_price' => $transaction->shipping_price / 100,
    'shipping_address' => $transaction->shipping_address,
    'shipping_city' => $transaction->shipping_city,
    
    'shipping_postal_code' => $transaction->shipping_postal_code,
    'shipping_country' => $transaction->shipping_country,
                    ])->with('success', 'Votre paiement a été confirmé avec succès !');
                } else {
                    throw new Exception('Transaction introuvable ou déjà payée via session.');
                }
            } catch (Exception $e) {
                DB::rollBack();
                Log::error('Erreur lors du traitement du paiement via session: ' . $e->getMessage());
                return redirect()->route('articles.index')->with('error', 'Une erreur est survenue lors de la confirmation du paiement via session.');
            }
        } else {
            return redirect()->route('articles.index')->with('error', 'Paiement non trouvé ou confirmation invalide.');
        }
    }
    // --- Fin mode dégradé ---

    // --- Flux Stripe principal ---
    try {
        Stripe::setApiKey(config('services.stripe.secret'));
        $paymentIntent = PaymentIntent::retrieve($paymentIntentId);
        Log::info('PaymentIntent récupéré de Stripe. ID: ' . $paymentIntent->id . ', Statut: ' . $paymentIntent->status);

        if ($paymentIntent->client_secret !== $clientSecret) {
            Log::error('Mismatch client_secret pour PaymentIntent ID: ' . $paymentIntentId);
            return redirect()->route('articles.index')->with('error', 'Erreur de sécurité: Client secret invalide.');
        }

        $transaction = Transaction::where('payment_intent_id', $paymentIntent->id)->first();

        if (!$transaction) {
            Log::error('Transaction associée introuvable pour PaymentIntent ID: ' . $paymentIntentId);
            return redirect()->route('articles.index')->with('error', 'Transaction associée introuvable. Veuillez contacter le support.');
        }

        Log::info('Transaction trouvée dans la DB: ' . $transaction->id . ', Statut actuel: ' . $transaction->status);

        DB::beginTransaction();

        $offer = $transaction->offer;
        $article = $transaction->article;
        $order=null;
        if ($paymentIntent->status === 'succeeded') {
            if ($transaction->status !== 'paid') {
                $transaction->status = 'paid';
                $transaction->save();
                Log::info('Transaction mise à jour à "paid". ID: ' . $transaction->id);

                if ($offer) {
                    $offer->status = OrderStatus::PAID->value; // Assurez-vous que l'énumération OrderStatus est correctement définie
                    $offer->save();
                    Log::info('Offre mise à jour à "paid". ID: ' . $offer->id);
                }
 if (is_null($offer->order_id)) {
            $order = Order::create([
                'user_id' => $offer->user_id,          // L'acheteur
                'seller_id' => $offer->article->user_id, // Le vendeur
                'article_id' => $offer->article_id,
                'offer_id' => $offer->id,
                'total_amount' => $offer->amount,
                'status' => 'paid', 
                'transaction_id' => $transaction->id,
            
            ]);
$order->items()->create([
                'article_id' => $offer->article_id,
                'quantity' => 1, // Ajustez selon votre logique
                'price' => $offer->amount,
                'status' => 'paid',
            ]);

            // Lier l'offre à la commande créée
            $offer->order_id = $order->id;
            $offer->save();
        }
     
                if ($article && $article->status !== ArticleStatus::SOLD) {
                    $article->status = ArticleStatus::SOLD->value; // Assurez-vous que l'énumération ArticleStatus est correctement définie
                    $article->is_sold = true;
                    $article->save();
                    Log::info('Article mis à jour à "sold". ID: ' . $article->id);
                }
$buyer = Auth::user();
$seller = $article ? $article->user()->first() : null;
$articleModel = $transaction->article()->first(); // Récupère l'instance Article
$offerModel = $transaction->offer()->first();
              if ($buyer && $seller && $articleModel) {
    $conversation = $this->getOrCreateConversation($buyer, $seller, $articleModel, $offerModel);


                    if ($conversation) {
                        if ($offer && !$offer->conversation_id) {
                            $offer->conversation_id = $conversation->id;
                            $offer->save();
                            Log::info('Offre ' . $offer->id . ' liée à la conversation ' . $conversation->id);
                        }
$messageContent = $offer
    ? 'Le paiement pour l\'offre **#' . $offer->id . '** (montant: ' . number_format((float) ($offer->offered_price ?? 0), 2, ',', ' ') . ' €) pour l\'article "' . $article->name . '" a été **effectué avec succès** ! '
    : 'L\'achat direct de l\'article **"' . $article->name . '"** (montant: ' . number_format((float) ($transaction->amount ?? 0), 2, ',', ' ') . ' €) a été **effectué avec succès** ! ';


                        Message::create([
                            'conversation_id' => $conversation->id,
                            'sender_id' => $buyer->id,
                            'recipient_id' => $seller->id,
                            'article_id' => $article->id,
                            'content' => $messageContent,
                            'read' => false,
                        ]);
                        Log::info('Message de succès de paiement envoyé pour l\'article ' . $article->id . ' dans la conversation ' . $conversation->id);
                    } else {
                        Log::warning('Impossible de trouver ou créer une conversation pour la transaction ' . $transaction->id);
                    }
                } else {
                    Log::warning('Acheteur, vendeur ou article manquant pour transaction ' . $transaction->id);
                }
            }

            DB::commit();

            return view('payment.confirm', [
                'article' => $article,
                'amount' => $transaction->amount / 100,
                'validation_code' => $transaction->validation_code,
                'transaction_status' => $transaction->status,
                 'shipping_method' => $transaction->shipping_method,
                'shipping_price' => $transaction->shipping_price / 100,
                'shipping_address' => $transaction->shipping_address,
                'shipping_city' => $transaction->shipping_city,
                'shipping_postal_code' => $transaction->shipping_postal_code,
                'shipping_country' => $transaction->shipping_country,
                 'transaction' => $transaction,
                  'conversation' => $conversation,
            ])->with('success', 'Votre paiement a été confirmé avec succès !');

        } elseif (in_array($paymentIntent->status, ['requires_action', 'requires_payment_method'])) {
            DB::commit();
            Log::info('Paiement nécessite action supplémentaire ou nouvelle méthode pour PaymentIntent ID: ' . $paymentIntent->id);
            return redirect()->route('articles.index')->with('info', 'Votre paiement est en attente d\'authentification ou nécessite une action.');

        } elseif (in_array($paymentIntent->status, ['canceled', 'failed'])) {
            if ($transaction->status !== 'failed') {
                $transaction->status = 'failed';
                $transaction->save();
                Log::info('Transaction mise à jour à "failed". ID: ' . $transaction->id);
            }
            if ($offer && $offer->status !== OrderStatus::REJECTED) {
                $offer->status = OrderStatus::REJECTED;
                $offer->save();
                Log::info('Offre mise à jour à "rejected". ID: ' . $offer->id);
            }
            DB::commit();
            Log::warning('Paiement échoué ou annulé pour PaymentIntent ID: ' . $paymentIntentId);
            $errorMessage = 'Le paiement a échoué ou a été annulé. ';
            if ($paymentIntent->last_payment_error) {
                $errorMessage .= 'Erreur Stripe: ' . $paymentIntent->last_payment_error->message;
            }
            return redirect()->route('articles.index')->with('error', $errorMessage);
        } else {
            DB::commit();
            Log::warning('Statut PaymentIntent inattendu: ' . $paymentIntent->status);
            return redirect()->route('articles.index')->with('error', 'Statut de paiement inconnu. Veuillez réessayer.');
        }
    } catch (Exception $e) {
        DB::rollBack();
        Log::error('Exception dans paymentConfirm: ' . $e->getMessage());
        return redirect()->route('articles.index')->with('error', 'Erreur lors de la confirmation du paiement. Veuillez réessayer.');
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
        // 1. Chercher si l'offre a déjà une conversation associée
        if ($offer && $offer->conversation) {
            Log::info('Conversation existante trouvée via l\'offre: ' . $offer->conversation->id);
            return $offer->conversation;
        }

        // 2. Chercher une conversation existante qui contient des messages entre ces deux utilisateurs pour cet article.
        // Cela suppose que les messages sont toujours liés à un article (ce qui est le cas avec votre schéma).
        $conversation = Conversation::whereHas('messages', function ($query) use ($user1, $user2, $article) {
            $query->where(function ($q) use ($user1, $user2) {
                        $q->where('sender_id', $user1->id)
                          ->where('recipient_id', $user2->id); // Utilisez recipient_id
                    })
                  ->orWhere(function ($q) use ($user1, $user2) {
                        $q->where('sender_id', $user2->id)
                          ->where('recipient_id', $user1->id); // Utilisez recipient_id
                    })
                  ->where('article_id', $article->id);
        })->first();

        // 3. Si aucune conversation n'est trouvée, on en crée une nouvelle
        if (!$conversation) {
            DB::beginTransaction();
            try {
                $conversation = Conversation::create();
                Log::info("Nouvelle conversation créée avec ID: " . $conversation->id . " entre " . $user1->id . " et " . $user2->id . " pour article " . $article->id);

                // Optionnel: Créer un premier message "vide" ou de bienvenue pour initialiser la conversation
                // Ce message ne serait pas directement lié au paiement, mais initialiserait le fil de discussion.
                // Cela dépend de votre UX. Pour un message automatique de paiement, il n'est pas nécessaire ici.
                // Message::create([
                //     'conversation_id' => $conversation->id,
                //     'sender_id' => $user1->id,
                //     // ou un ID d'utilisateur système si c'est un message générique d'initialisation
                //     'recipient_id' => $user2->id,
                //     'article_id' => $article->id,
                //     'content' => "Conversation initiée pour l'article '" . $article->name . "'.",
                //     'read' => false,
                // ]);
                DB::commit();
            } catch (Exception $e) {
                DB::rollBack();
                Log::error('Erreur lors de la création d\'une nouvelle conversation: ' . $e->getMessage());
                return null;
            }
        } else {
            Log::info("Conversation existante trouvée via messages avec ID: " . $conversation->id);
        }

        return $conversation;
    }

    // handleWebhook() reste inchangé
    // validatePaymentRequest() reste inchangé
    // createStripePayment() reste inchangé
    // createTransaction() reste inchangé


    // --- Méthodes à définir si ce n'est pas déjà fait ---
    // Ces méthodes sont "placeholders" et doivent être implémentées avec votre logique réelle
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

    protected function createStripePayment($amount, $article, $offer)
    {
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

   protected function createTransaction(PaymentIntent $paymentIntent, $amount, $article, $offer)
{
    $validationCode = strtoupper(bin2hex(random_bytes(4)));

    $transaction = Transaction::create([
        'user_id' => Auth::id(),
        'article_id' => $article->id,
        'offer_id' => $offer ? $offer->id : null,
     
        'payment_intent_id' => $paymentIntent->id,
        'amount' => $amount / 100,
        'currency' => 'EUR',
        'status' => 'pending',
        'validation_code' => $validationCode,
      
        'buyer_id' => Auth::id(), 
        'seller_id' => $article->user_id, 
    ]);
    return $transaction;
}

}