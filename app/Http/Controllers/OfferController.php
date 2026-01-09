<?php

namespace App\Http\Controllers;

use App\Enums\ArticleStatus;
use App\Enums\OrderStatus;
use App\Mail\PaymentConfirmedMail;
use App\Models\Message;
use App\Models\Offer;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Ticket;
use App\Notifications\OfferRelanceNotification;
use App\Notifications\PaymentConfirmed;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests; 
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use App\MODEL\Wallet;
use App\Models\Article;
use App\Models\Conversation;
use App\Models\User;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;

class OfferController extends Controller
{
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;

 public function store(Request $request)
    {
        $user = Auth::user();

        if (!$user) {
            // Vous pourriez aussi utiliser 'return back()->withError(...)' ou lancer une exception.
            // Si la route n'est accessible qu'aux authentifiés (via middleware), l'abort(403) est correct.
            abort(403, 'Non authentifié');
        }

        // Étape 1: Validation de base pour obtenir l'article_id
        $request->validate([
            'article_id' => 'required|exists:articles,id',
        ]);
        
        // Récupérer l'article immédiatement
        $article = Article::find($request->input('article_id'));
        
        if (!$article) {
            return back()->with('error', 'Article introuvable.');
        }

        // Définition des règles de plage:
        // - Offre maximale : le prix de l'article ($article->price)
        // - Offre minimale : 30% du prix de l'article ($article->price * 0.30)
        $minAmount = round($article->price * 0.30, 2);
        $maxAmount = round($article->price, 2);

        // Étape 2: Validation complète et dynamique
        $data = $request->validate([
            'amount'   => "required|numeric|min:{$minAmount}|max:{$maxAmount}", // <-- NOUVELLES RÈGLES DE PLAGE
            'message'  => 'nullable|string|max:1000',
        ], [
            // Messages d'erreur personnalisés (optionnel, mais recommandé)
            'amount.min' => "L'offre doit être d'au moins {$minAmount} € (30% du prix).",
            'amount.max' => "L'offre ne peut pas dépasser le prix de l'article ({$maxAmount} €).",
        ]);

        // Vérifier si l'acheteur est aussi le vendeur (sécurité)
        $seller = $article->user;
        if ($user->id === $seller->id) {
            return back()->with('error', 'Vous ne pouvez pas faire une offre sur votre propre article.');
        }


     DB::beginTransaction();

try {
    // 1. Conversation entre acheteur et vendeur
    $conversation = Conversation::firstOrCreate([
        'user_one_id' => min($user->id, $seller->id),
        'user_two_id' => max($user->id, $seller->id),
        'article_id'  => $article->id,
        'type'        => 'article',
    ]);

    // 2. Création de l'offre
    $offer = $conversation->offers()->create([
        'user_id'     => $user->id,
        'article_id'  => $article->id,
        'amount'      => $data['amount'],
        'message'     => $data['message'] ?? null,
        'receiver_id' => $seller->id,
        'status'      => 'pending',
        'expired_at' => now()->addHours(48), // Offre 2 jours
        
    ]);

    // 3. Message automatique SUPER PROPRE
    $buyerMessage = $data['message'] ?? null;

    $offerMessageContent = "Bonjour !\n\n"
        . "Je suis intéressé(e) par votre article **{$article->name}** et je vous propose **"
        . number_format($offer->amount, 2, ',', ' ') . " €**.\n\n"
        . ($buyerMessage
            ? "Message de l’acheteur :\n> " . str_replace("\n", "\n> ", trim($buyerMessage))
            : "N’hésitez pas à me répondre si vous souhaitez négocier ou si vous avez des questions !")
        . "\n\nMerci et bonne journée !";

    // 4. Envoi du message dans la conversation
    Message::create([
        'conversation_id' => $conversation->id,
        'sender_id'       => $user->id,
        'recipient_id'    => $seller->id,
        'article_id'      => $article->id,
        'content'         => $offerMessageContent,
    ]);

    DB::commit();

    return redirect()
        ->route('messages.show_conversation', $conversation)
        ->with('success', 'Votre offre a bien été envoyée !');

} catch (Exception $e) {
    DB::rollBack();
    Log::error('Erreur envoi offre : ' . $e->getMessage());

    return back()
        ->withInput()
        ->with('error', 'Une erreur est survenue. Veuillez réessayer.');
}
    }
   public function accept(Offer $offer)
{
   Gate::define('manage', function ($user, $article) {
    return $user->id === $article->user_id;
});

    // On marque l'offre comme acceptée + expiration 48h
    $offer->update([
        'is_accepted' => true,
        'status'      => 'accepted', // ou un enum dédié
        'accepted_at' => now(),
        'expires_at'  => now()->addHours(48),
        'reserved_until' => now()->addHour(),

    ]);

   

    // Met l'article en "réservé temporairement"
    $offer->article->update([
        'status' => ArticleStatus::RESERVED // nouvel enum : reserved
    ]);


    return back()->with('success', "Offre acceptée ! L’acheteur a 48h pour payer.");
}
public function reject(Offer $offer)
{
    Gate::authorize('manage', $offer);

    $offer->update([
        'is_rejected' => true,
        'status' => OrderStatus::REJECTED,
    ]);

    return back()->with('success', "Offre refusée.");
}
    public function confirmPayment(Request $request, Offer $offer)
    {
        $offer->load('article');

        if (Auth::check() && Auth::id() !== $offer->article->user_id) {
            Log::warning('Tentative non autorisée de confirmer paiement par non-vendeur. Offre ID: ' . $offer->id . ', User ID: ' . Auth::id());
            return back()->with('error', 'Vous n\'êtes pas autorisé à confirmer le paiement de cette offre.');
        }

        if ($offer->status !== OrderStatus::PAID) {
            Log::info('Tentative de confirmer paiement pour offre non éligible par vendeur. Offre ID: ' . $offer->id . ', Statut actuel: ' . ($offer->status->value ?? 'N/A'));
            return back()->with('error', 'Le paiement pour cette offre n\'a pas encore été effectué par l\'acheteur, ou a déjà été confirmée.');
        }

        $order = $offer->order; // Assurez-vous que votre modèle Offer a une relation 'order'
        if (!$order) {
            Log::error('Aucune commande associée à l\'offre lors de la confirmation du vendeur. Offre ID: ' . $offer->id);
            return back()->with('error', 'Aucune commande correspondante trouvée pour cette offre.');
        }

        DB::beginTransaction();

        try {
            if ($order->status === OrderStatus::COMPLETED) {
                DB::rollBack();
                Log::warning('Commande déjà complétée par le vendeur. Offre ID: ' . $offer->id . ', Commande ID: ' . $order->id);
                return back()->with('warning', 'Le paiement pour cette commande a déjà été confirmé et la commande est complète.');
            }

            // Mise à jour des statuts
            $offer->update(['status' => OrderStatus::COMPLETED]); // L'offre est maintenant complétée par le vendeur
            $order->update(['status' => OrderStatus::COMPLETED]); // La commande est également complétée
            $order->items()->update(['status' => OrderStatus::PAID]); // Mettre à jour les articles de la commande

            $article = $offer->article;
            if ($article && $article->status !== ArticleStatus::SOLD) {
                 $article->update([
                     'is_sold' => true,
                     'status' => ArticleStatus::SOLD,
                 ]);
                 Log::info('Article mis à jour à "sold" par OfferController@confirmPayment. ID: ' . $article->id);
            }

            // Vous pouvez envoyer un message à l'acheteur pour confirmer que le vendeur a bien finalisé la commande
            if ($offer->conversation_id) {
                Message::create([
                    'conversation_id' => $offer->conversation_id,
                    'sender_id' => Auth::id(), // Le vendeur
                    'receiver_id' => $offer->user_id, // L'acheteur de l'offre
                    'article_id' => $article->id,
                    'message' => 'Votre commande pour l\'article "' . $article->name . '" a été **finalisée par le vendeur** ! L\'article est prêt pour la livraison/récupération.',
                    'is_read' => false,
                ]);
                Log::info('Message de finalisation de commande envoyé à l\'acheteur.');
            }

            DB::commit();
           $offer->load('article.user');
  $article = $offer->article()->first();
$seller = $article->user()->first();
$buyer = $offer->user()->first();

      if ($buyer && $seller && $article) {
    try {
        $seller->notify(new PaymentConfirmed($article, $offer->amount, $buyer));
    } catch (Exception $e) {
        Log::error('Erreur notification : ' . $e->getMessage());
    }
}
            Log::info('Commande finalisée avec succès par le vendeur pour offre ID: ' . $offer->id);
            return back()->with('success', 'La commande a été marquée comme complétée avec succès !');

        } catch (Exception $e) {
            DB::rollBack();
            Log::error('Erreur lors de la finalisation de la commande par le vendeur pour l\'offre ' . $offer->id . ': ' . $e->getMessage() . '. Trace: ' . $e->getTraceAsString());
            return back()->with('error', 'Une erreur est survenue lors de la finalisation de la commande.');
        }
    }
    public function canceled(Offer $offer)
    {
         // Seul l'acheteur peut annuler son offre
        if (Auth::id() !== $offer->user_id) {
 abort(403, 'Action non autorisée.');
    }
    // On ne peut annuler que les offres en attente
    if ($offer->status !== 'pending') {
 return back()->with('error', 'Vous ne pouvez annuler que les offres en attente.'); 
    }
    // Annulation de l'offre
    $offer->update([
        'is_rejected' => true,
        'status' => 'canceled',
    ]);
      return back()->with('success', "Votre offre a été annulée avec succès.");
    }
public function cancel(Order $order)
{
    return DB::transaction(function () use ($order) {
        $user = Auth::user();

        if ($order->user_id !== $user->id) {
            return back()->with('error', 'Vous n\'êtes pas autorisé à annuler cette commande.');
        }

        if ($order->status->value === OrderStatus::PAID->value ||
            $order->status->value === OrderStatus::PROCESSING->value) {

            $refundAmountInCents = $order->total_amount; 
            $labelRefundMessage = '';
            
            // --- GESTION DE L'ÉTIQUETTE D'EXPÉDITION (Mondial Relay, etc.) ---
            $shippingLabel = $order->shippingLabel; // Utilisation de la nouvelle relation
          
            if ($shippingLabel && $shippingLabel->is_generated && !$shippingLabel->is_used) {
                
                $labelCostInCents = $shippingLabel->cost_in_cents;
                $refundAmountInCents += $labelCostInCents;
                $labelRefundMessage = " Le coût de l'étiquette (" . number_format($labelCostInCents / 100, 2, ',', ' ') . " €) a également été inclus dans le remboursement.";

                // Marquer l'étiquette comme remboursée à l'utilisateur (pour éviter les doubles remboursements)
                $shippingLabel->update([
                    'is_refund_processed' => true,
                ]);
            }
            // --- FIN GESTION ÉTIQUETTE ---

            $wallet = $user->wallet;
            if (!$wallet) {
                $wallet = $user->wallet()->create(['balance' => 0]); 
            }
            
            // Remboursement total (commande + éventuel coût d'étiquette)
            $wallet->deposit($refundAmountInCents, "Remboursement de la commande annulée #{$order->id}" . $labelRefundMessage); 

            // Mettre à jour le statut de la commande
            $order->status = OrderStatus::CANCELLED;
            $order->save();

            // Mettre à jour le statut de l'article et le remettre en vente
            $article = $order->article;
            if ($article) {
                $article->status = ArticleStatus::AVAILABLE;
                $article->is_sold = false;
                $article->save();
            }

            // Mettre à jour l'offre associée si elle existe
            $offer = Offer::where('article_id', $article->id)
                ->where('user_id', $order->user_id)
                ->where('is_accepted', true)
                ->first();
            if ($offer) {
                $offer->update([
                    'is_accepted' => false,
                    'status' => OrderStatus::CANCELLED,
                ]);
            }
            
            // Message de succès final
            return back()->with('success', 
                'Votre commande a été annulée et le montant total de ' . 
                number_format($refundAmountInCents / 100, 2, ',', ' ') . ' €' . 
                $labelRefundMessage . 
                ' a été remboursé dans votre portefeuille.');
        }

        return back()->with('error', 'Cette commande ne peut pas être annulée ou remboursée.');
    });
}
public function relance(Offer $offer)
    {
        $this->authorize('view', $offer->article); 

        if (!$offer->is_accepted || $offer->isPaid()) {
            return response()->json(['success' => false, 'message' => 'Offre non relançable']);
        }

        $offer->user->notify(new OfferRelanceNotification($offer));

        return response()->json([
            'success' => true,
            'message' => 'Relance envoyée !'
        ]);
    }
}