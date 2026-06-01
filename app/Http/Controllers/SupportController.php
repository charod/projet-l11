<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Services\StripePaymentService;
use Illuminate\Http\Request;

class SupportController extends Controller
{
    public function __construct(private StripePaymentService $stripeService)
    {
    }

    public function coffee()
{
    try {
        $session = $this->stripeService->createCheckoutSession([
            'name' => 'Soutenir L\'OkazDuCoin - Payez un café à l\'équipe !',
            'amount' => 99,
            'success_url' => route('support.success', ['support' => 'coffee']) . '?session_id={CHECKOUT_SESSION_ID}',
            'cancel_url' => route('articles.index'),
        ]);

        return redirect($session->url);

    } catch (\Throwable $e) {
        report($e);

        return redirect()
            ->route('articles.index')
            ->with('error', 'Impossible de lancer le paiement.');
    }
}

public function success(Request $request)
{
    $sessionId = $request->query('session_id');

    if (!$sessionId) {
        return redirect()->route('articles.index')->with('error', 'Session de paiement manquante.');
    }

    try {
        $session = $this->stripeService->retrieveSession($sessionId);

        if (($session->payment_status ?? null) !== 'paid') {
            return redirect()->route('articles.index')->with('error', 'Le paiement n’a pas été validé.');
        }

        if ((int) ($session->amount_total ?? 0) !== 99 || ($session->currency ?? null) !== 'eur') {
            return redirect()->route('articles.index')->with('error', 'Paiement invalide.');
        }

        return redirect()
            ->route('articles.index')
            ->with('success', 'Merci pour le café ☕ Votre soutien nous aide beaucoup ❤️');

    } catch (\Throwable $e) {
        report($e);

        return redirect()
            ->route('articles.index')
            ->with('error', 'Impossible de vérifier le paiement.');
    }
}
}
