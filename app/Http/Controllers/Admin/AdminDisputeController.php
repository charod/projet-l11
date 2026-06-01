<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Dispute;
use App\Models\DisputeReport;
use App\Models\ShippingLabel;
use App\Models\Transaction;
use App\Models\User;
use App\Notifications\DisputeResolvedNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class AdminDisputeController extends Controller
{
    public function index()
{
    // On définit les statuts qui sont considérés comme "en cours"
    $activeStatuses = [
        'open', 
        'waiting_for_return_label', 
        'waiting_for_return_shipping', 
        'shipped', 
        'in_transit'
    ];

    $disputeReports = DisputeReport::with(['dispute.user', 'dispute.seller', 'reporter'])
        ->whereHas('dispute', function ($query) use ($activeStatuses) {
            // On ne prend que les rapports dont le litige a un statut actif
            $query->whereIn('status', $activeStatuses);
        })
        ->latest() // Les plus récents en premier
        ->paginate(10);

    return view('admin.dispute_reports.index', compact('disputeReports'));
}
public function resolve(Dispute $dispute, Request $request)
{
    $validatedData = $request->validate([
        'decision' => 'required|in:winner_seller,winner_buyer,return_required,split_50',
        'return_shipping_payer' => 'required_if:decision,return_required|in:seller,buyer',
    ]);

    $dispute->load(['user.wallet', 'seller.wallet', 'order']);
    $buyer = $dispute->user;
    $seller = $dispute->seller;
    $order = $dispute->order;

    if (!$order) return back()->with('error', 'Commande introuvable.');

    $transaction = Transaction::where('article_id', $order->article_id)
        ->where('status', 'paid')
        ->first();

    if (!$transaction) return back()->with('error', 'Transaction introuvable.');

    DB::beginTransaction();
    try {
        $decision = $validatedData['decision'];
        $message = "";
        
        // --- DÉFINITION DES MONTANTS ---
        $price = (int)$transaction->article_price;    // Prix net de l'objet
        $serviceFee = (int)$transaction->service_fee; // Ta marge
        $shipping = (int)$transaction->shipping_price; // Frais de port initiaux
        
        // Le montant maximum remboursable sans que TOI tu ne perdes d'argent :
        // On rend à l'acheteur ce qu'il a payé (Total) MOINS (Tes frais + Le port)
        // Ce qui revient mathématiquement au prix de l'article ($price).
        $refundableAmount = (int)$transaction->amount - ($serviceFee + $shipping);

        $safeDeposit = function($user, $amount, $reason) {
            if (!$user->wallet) {
                $user->wallet()->create(['balance' => 0]);
                $user->refresh();
            }
            $user->wallet->deposit((int)$amount, $reason);
        };

        switch ($decision) {
            case 'split_50':
                // On partage seulement le prix de l'article
                $halfPrice = floor($price / 2); 

                $safeDeposit($seller, $halfPrice, "Arbitrage 50/50 (Vendeur) - Litige #{$dispute->id}");
                $safeDeposit($buyer, $halfPrice, "Remboursement 50% (Acheteur) - Litige #{$dispute->id}");

                // Résultat : Tu gardes 100% du service_fee et le transporteur garde le port.
                $dispute->update(['status' => 'resolved', 'winner_id' => null]);
                $order->update(['status' => 'completed']);
                $message = "50/50 appliqué sur le prix net. Marge plateforme protégée.";
                break;

            case 'winner_seller':
                // Le vendeur reçoit le prix de l'objet
                $safeDeposit($seller, $price, "Litige #{$dispute->id} gagné");
                
                $dispute->update(['status' => 'resolved', 'winner_id' => $seller->id]);
                $order->update(['status' => 'completed']);
                $message = "Fonds versés au vendeur. Marge plateforme protégée.";
                break;

            case 'winner_buyer':
                // L'acheteur gagne : il est remboursé du prix de l'article seulement
                // On ne lui rend NI les frais de port NI le service_fee
                $safeDeposit($buyer, $refundableAmount, "Remboursement litige #{$dispute->id} (Hors frais)");
                
                $dispute->update(['status' => 'resolved', 'winner_id' => $buyer->id]);
                $order->update(['status' => 'cancelled']);
                $message = "Acheteur remboursé de l'article. Frais de port et service conservés.";
                break;

            case 'return_required':
                $dispute->update([
                    'status' => 'waiting_for_return_label',
                    'return_shipping_payer' => $request->return_shipping_payer,
                ]);
                $message = "Retour de l'article requis.";
                break;
        }

        DB::commit();
        
        try {
            $buyer->notify(new DisputeResolvedNotification($dispute));
            $seller->notify(new DisputeResolvedNotification($dispute));
        } catch (\Exception $e) {}

        return redirect()->route('admin.disputes.index')->with('success', $message);

    } catch (\Exception $e) {
        DB::rollBack();
        Log::error("Erreur résolution litige #{$dispute->id}: " . $e->getMessage());
        return back()->with('error', 'Erreur technique lors de la transaction.');
    }
}
public function pendingLabelRefunds()
{
    // Récupère les étiquettes à réclamer avec les infos de la commande
    $labelsToClaim = ShippingLabel::toClaimFromCarrier()
                        ->with(['order.transaction', 'order.user'])
                        ->latest()
                        ->get();

    $totalToRecover = $labelsToClaim->sum('cost_in_cents');

    return view('admin.shipping.refunds', compact('labelsToClaim', 'totalToRecover'));
}
}