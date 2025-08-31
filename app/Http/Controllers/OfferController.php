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

class OfferController extends Controller
{
    

    public function store(Request $request)
{
     $user = Auth::user();

if (!$user) {
    abort(403, 'Non authentifié');
}
    $data = $request->validate([
        'article_id' => 'required|exists:articles,id',
        'amount'     => 'required|numeric|min:0',
        'message'    => 'nullable|string|max:1000',
    ]);

   $data['user_id'] = Auth::id();
    Offer::create($data);

    return back()->with('success', 'Votre offre a été envoyée !'); 
}
 public function action(Request $request, $id)
    {
        $offer = Offer::with('article')->findOrFail($id);
        Gate::authorize('manage', $offer);

        if ($request->action === 'accept') {
            // Mettre à jour l'offre comme acceptée et son statut
            $offer->update([
                'is_accepted' => true,
                'status' => OrderStatus::PENDING_PAYMENT, // Utilisez l'énumération !
            ]);

            $article = $offer->article;
            if ($article) {
                // Mettre à jour le statut de l'article avec ArticleStatus
                $article->update(['status' => ArticleStatus::PENDING_PAYMENT]); // Utilisez l'énumération !
            }

            // Créer la commande
            $order = Order::create([
                'user_id' => $offer->user_id, // Ou $offer->receiver_id si l'acheteur est le receiver_id
                'article_id' => $offer->article_id,
                'total_amount' => $offer->amount,
               'status' => OrderStatus::PENDING_PAYMENT->value,
            ]);

            OrderItem::create([
                'order_id' => $order->id,
                'article_id' => $offer->article_id,
                'quantity' => 1,
                'price' => $offer->amount,
            ]);

            return back()->with('success', "L'offre a été acceptée et la commande est en attente de paiement !");

        } elseif ($request->action === 'reject') {
            $offer->update([
                'is_rejected' => true,
                'status' => OrderStatus::REJECTED, // Utilisez l'énumération !
            ]);
            return back()->with('success', "L'offre a été refusée.");
        }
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
   public function cancel(Order $order)
{
    // On utilise une transaction pour s'assurer que les opérations sont atomiques.
    return DB::transaction(function () use ($order) {
        $user = Auth::user();

        // Cas 1 : La commande est en statut 'PAID' ou 'PROCESSING'
        if ($order->status->value === OrderStatus::PAID->value ||
            $order->status->value === OrderStatus::PROCESSING->value) {

            // Montant total à rembourser (article + frais de port)
            $refundAmount = $order->total_amount;
            $amountInCents = (int)($refundAmount * 100);

            // Rembourser l'utilisateur dans son portefeuille (wallet)
            $wallet = $user->wallet;
            $wallet->balance += $amountInCents;
            $wallet->save();

            // Créer une entrée dans l'historique des transactions
            $user->walletTransactions()->create([
                'amount' => $amountInCents,
                'type' => 'credit',
                'description' => "Remboursement de la commande annulée #{$order->id}"
            ]);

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

            return back()->with('success', 'Votre commande a été annulée et le montant de ' . number_format($refundAmount, 2, ',', ' ') . ' € a été remboursé dans votre portefeuille.');
        }

        // Cas 2 : La commande ne peut pas être annulée
        return back()->with('error', 'Cette commande ne peut pas être annulée ou remboursée.');
    });
}
}