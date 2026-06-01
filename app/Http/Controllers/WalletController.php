<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Wallet;
use App\Models\Withdrawal;
use Stripe\Stripe;
use Stripe\Transfer;

class WalletController extends Controller
{
   public function index()
    {
        $user = Auth::user();
       $wallet = $user->wallet ?? $user->wallet()->create(['balance' => 0]);


        $withdrawals = $user->withdrawals()->latest()->get();
        $transactions = $user->walletTransactions()->latest()->get();

        return view('wallet.index', compact('wallet', 'withdrawals', 'transactions'));
    }
 public function withdraw(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric|min:1',
        ]);

        $user = Auth::user();

        $amountInCents = (int) ($request->amount * 100);

        // Vérifie le solde suffisant
        if ($user->wallet->balance < $amountInCents) {
            return back()->with('error', 'Solde insuffisant pour effectuer ce retrait.');
        }

        // Vérifie si le compte Stripe est connecté
        if (!$user->stripe_account_id) {
            return back()->withErrors(['stripe' => 'Aucun compte Stripe Express connecté.']);
        }

        Stripe::setApiKey(config('services.stripe.secret'));

        try {
            // Effectuer le transfert Stripe vers le compte Express
            $transfer = Transfer::create([
                'amount' => $amountInCents,
                'currency' => 'eur',
                'destination' => $user->stripe_account_id,
                'transfer_group' => 'WITHDRAWAL_' . $user->id,
            ]);

            // Déduire le solde du portefeuille
            $user->wallet->decrement('balance', $amountInCents);

            // Enregistrer la transaction

            Withdrawal::create([
                'user_id' => $user->id,
                'amount' => $amountInCents,
                'status' => 'approved',
            ]);
         

            return back()->with('success', 'Retrait effectué avec succès !');
        } catch (\Exception $e) {
            return back()->withErrors(['stripe' => 'Erreur lors du transfert : ' . $e->getMessage()]);
        }
    }
    public function transactions()
    {
        $user = Auth::user();
        if(Auth::id() !== $user->id) {
            abort(403);
        }
        $withdrawals = $user->withdrawals()->latest()->get();
  $transactions = $user->walletTransactions()->latest()->get();

        return view('wallet.transactions', compact('withdrawals', 'transactions'));
    }
}

