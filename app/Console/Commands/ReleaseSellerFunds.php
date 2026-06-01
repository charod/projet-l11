<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Order;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ReleaseSellerFunds extends Command
{
    protected $signature = 'orders:release-funds';
    protected $description = 'Libère les fonds au vendeur après 21 jours si la commande est toujours en statut shipped';

   public function handle()
    {
        // 1. On récupère les commandes éligibles (Eager Loading du wallet pour la performance)
        $orders = Order::with('seller.wallet')
        ->where('has_dispute', false)
            ->where(function ($query) {
                $query->where(function ($q) {
                    // Cas A : Expédié depuis plus de 21 jours
                    $q->where('status', 'shipped')
                      ->where('updated_at', '<=', now()->subDays(12));
                })
                ->orWhere(function ($q) {
                    // Cas B : Livré depuis plus de 3 jours
                    $q->where('status', 'delivered')
                      ->where('updated_at', '<=', now()->subDays(3));
                });
            })
            ->get();

        if ($orders->isEmpty()) {
            $this->info("Aucune commande à traiter.");
            return;
        }

        foreach ($orders as $order) {
            $seller = $order->seller;

            if ($seller && $seller->wallet) {
                try {
DB::transaction(function () use ($order, $seller) {
    // 1. On récupère la transaction pour avoir le prix RÉEL de l'article
    $transaction = \App\Models\Transaction::where('article_id', $order->article_id)
        ->where('status', 'paid')
        ->first();

    if ($transaction) {
        $amountInCents = (int) $transaction->article_price;
        $description = "Libération automatique (Délai expiré) : Commande #{$order->id}";
        
        // Créditer le wallet
        $seller->wallet->deposit($amountInCents, $description);

        // 2. CORRECTION : Mise à jour via la classe pour éviter stdClass error
        Order::where('id', $order->id)->update(['status' => 'completed']);
        
        // Optionnel : Si l'article est lié, on le marque aussi
        if ($order->article_id) {
            \App\Models\Article::where('id', $order->article_id)->update(['status' => 'delivered']);
        }
    }
});

                    Log::info("Fonds libérés : {$order->total_amount}€ -> Vendeur #{$seller->id} (Commande #{$order->id})");
                } catch (\Exception $e) {
                    Log::error("Erreur libération fonds #{$order->id} : " . $e->getMessage());
                }
            }
        }

        $this->info("✅ Opération terminée pour {$orders->count()} commande(s).");
    }
}