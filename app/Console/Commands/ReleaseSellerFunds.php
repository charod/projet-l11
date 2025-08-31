<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Order;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class ReleaseSellerFunds extends Command
{
    protected $signature = 'orders:release-funds';
    protected $description = 'Libère les fonds au vendeur après 21 jours si la commande est toujours en statut shipped';

    public function handle()
    {
        $now = Carbon::now();

        // Récupérer toutes les commandes "shipped" depuis +21 jours
        $orders = Order::where('status', 'shipped')
            ->where('created_at', '<=', $now->subDays(21))
            ->get();

        foreach ($orders as $order) {
            $seller = $order->seller;
            $amountInCents = (int) ($order->total_amount * 100);

            if ($seller && $amountInCents > 0) {
                // Créditer le wallet du vendeur
                $seller->wallet->increment('balance', $amountInCents);

                // Mettre à jour la commande
                $order->update(['status' => 'completed']);

                Log::info("Fonds libérés : {$order->total_amount}€ -> Vendeur #{$seller->id} pour la commande #{$order->id}");
            }
        }

        $this->info("✅ Fonds libérés pour {$orders->count()} commande(s).");
    }
}
