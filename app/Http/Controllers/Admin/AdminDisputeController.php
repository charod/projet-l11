<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Dispute;
use App\Models\DisputeReport;
use App\Models\User;
use App\Notifications\DisputeResolvedNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class AdminDisputeController extends Controller
{
    public function index()
    {
        //
        $disputeReports = DisputeReport::with(['dispute.user', 'dispute.seller','reporter'])->paginate(10);
        return view('admin.dispute_reports.index', compact('disputeReports'));
    }
public function resolve(Dispute $dispute, Request $request)
{
    // 1. Validation des données du formulaire.
    // Ajout de 'buyer' dans les options de validation pour 'refund_payer'.
    $validatedData = $request->validate([
        'winner' => 'required|string',
        'refund_payer' => 'required|in:seller,buyer,none', // <-- Modification ici
        'initial_shipping_payer' => 'required|in:seller,buyer',
        'return_shipping_payer' => 'required|in:seller,buyer,none',
    ]);

    Log::info('Début de la résolution du litige', ['dispute_id' => $dispute->id, 'decision' => $validatedData]);

    // 2. Récupération des informations.
    $order = $dispute->order;
    if (!$order) {
        Log::error('Commande introuvable pour le litige.', ['dispute_id' => $dispute->id]);
        return back()->with('error', 'La commande associée à ce litige est introuvable.');
    }

    $buyer = $dispute->user;
    $seller = $dispute->seller;

    // Fonction utilitaire pour gérer le transfert et les transactions
    $processTransaction = function (User $payer, User $receiver, float $amount, string $description) use ($dispute, $order) {
        if ($amount <= 0) {
            Log::warning("Montant de la transaction nul ou égal à zéro.", ['dispute_id' => $dispute->id, 'amount' => $amount, 'description' => $description]);
            return;
        }

        $amountInCents = (int) ($amount * 100);

        // Décrémenter le solde du payeur
        $payer->wallet->decrement('balance', $amountInCents);

        // Incrémenter le solde du receveur
        $receiver->wallet->increment('balance', $amountInCents);

        // Créer une transaction de type 'débit' pour le payeur
        $payer->walletTransactions()->create([
            'amount' => $amountInCents,
            'type' => 'debit',
            'description' => "Débit: {$description} pour litige #{$dispute->id}, commande #{$order->id}",
        ]);

        // Créer une transaction de type 'crédit' pour le receveur
        $receiver->walletTransactions()->create([
            'amount' => $amountInCents,
            'type' => 'credit',
            'description' => "Crédit: {$description} reçu pour litige #{$dispute->id}, commande #{$order->id}",
        ]);

        Log::info("Transaction effectuée : {$amount}€ pour '{$description}'", ['from' => $payer->id, 'to' => $receiver->id]);
    };

    // 3. Logique de traitement financier avec gestion des erreurs.
    try {
        // Remboursement du produit
        if ($validatedData['refund_payer'] !== 'none') {
            $refundAmount = $order->article->price ?? 0;
            $payer = ($validatedData['refund_payer'] === 'seller') ? $seller : $buyer;
            $receiver = ($validatedData['refund_payer'] === 'seller') ? $buyer : $seller;
            $processTransaction($payer, $receiver, $refundAmount, "Remboursement de produit");
        }

        // Frais de livraison initiaux
        $shippingCost = $order->shipping_cost ?? 0;
        $payer = ($validatedData['initial_shipping_payer'] === 'seller') ? $seller : $buyer;
        $receiver = ($validatedData['initial_shipping_payer'] === 'seller') ? $buyer : $seller;
        $processTransaction($payer, $receiver, $shippingCost, "Frais de livraison initiaux");

        // Frais de retour
        if ($validatedData['return_shipping_payer'] !== 'none') {
            $returnShippingCost = $dispute->return_shipping_cost ?? 0;
            $payer = ($validatedData['return_shipping_payer'] === 'seller') ? $seller : $buyer;
            $receiver = ($validatedData['return_shipping_payer'] === 'seller') ? $buyer : $seller;
            $processTransaction($payer, $receiver, $returnShippingCost, "Frais de retour");
        }

    } catch (\Exception $e) {
        Log::error('Erreur lors de la mise à jour des portefeuilles', [
            'dispute_id' => $dispute->id,
            'message' => $e->getMessage(),
            'trace' => $e->getTraceAsString(),
        ]);
        return back()->with('error', 'Une erreur est survenue lors de la mise à jour des portefeuilles. Veuillez vérifier les logs.');
    }

    // 4. Mise à jour de l'état du litige dans la base de données.
    $dispute->update([
        'status' => 'resolved',
        'winner_id' => ($validatedData['winner'] !== 'none') ? $validatedData['winner'] : null,
        'refund_payer' => $validatedData['refund_payer'],
        'initial_shipping_payer' => $validatedData['initial_shipping_payer'],
        'return_shipping_payer' => $validatedData['return_shipping_payer'],
        'resolved_at' => now(),
    ]);

    Log::info('Fin de la résolution du litige. Statut mis à jour.', ['dispute_id' => $dispute->id]);
// Notifier les parties concernées (optionnel)
 try {
        $buyer = $dispute->user;
        $seller = $dispute->seller;

        if ($buyer) {
            $buyer->notify(new DisputeResolvedNotification($dispute));
        }

        if ($seller) {
            $seller->notify(new DisputeResolvedNotification($dispute));
        }

        Log::info('Notifications de résolution de litige envoyées avec succès.', ['dispute_id' => $dispute->id]);

    } catch (\Exception $e) {
        Log::error('Erreur lors de l\'envoi de la notification de résolution.', [
            'dispute_id' => $dispute->id,
            'message' => $e->getMessage(),
        ]);
    }
    // 5. Redirection avec un message de succès.
    return back()->with('success', 'Le litige a été tranché avec succès. Les portefeuilles et la base de données ont été mis à jour.');
}

}
