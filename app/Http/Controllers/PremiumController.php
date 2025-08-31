<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\UserPremium;
use App\Services\StripePaymentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Stripe\PaymentIntent;
use Stripe\Stripe;

class PremiumController extends Controller
{
    protected $stripeService;

    public function __construct(StripePaymentService $stripeService)
    {
        $this->stripeService = $stripeService;
    }

    public function checkout(Request $request)
    {
        $request->validate([
            'type' => 'required|in:article,user',
            'option' => 'required|in:featured,urgent',
            'article_id' => 'nullable|exists:articles,id',
        ]);

        $prices = [
            'article_urgent' => 1.99, // Prix pour un article
            'user_featured' => 4.99,  // Prix pour l'option "mis en avant" pour tous les articles de l'utilisateur
            'user_urgent' => 4,    // Prix pour l'option "urgent" pour tous les articles de l'utilisateur
        ];

        if ($request->type === 'article') {
            $amount = $prices['article_urgent'] * 100;
            $name = 'Mise en avant urgente pour un article (30 jours)';
        } else { // type === 'user'
            if ($request->option === 'featured') {
                $amount = $prices['user_featured'] * 100;
                $name = 'Abonnement Premium "Mis en avant" pour tous vos articles (30 jours)';
            } else { // option === 'urgent'
                $amount = $prices['user_urgent'] * 100;
                $name = 'Abonnement Premium "Urgent" pour tous vos articles (30 jours)';
            }
        }

        $session = $this->stripeService->createCheckoutSession([
            'name' => $name,
            'amount' => $amount,
            'success_url' => route('premium.success', array_merge($request->only(['type', 'option', 'article_id']), ['days' => 30])),
            'cancel_url' => route('premium.cancel')
        ]);

        return redirect($session->url);
    }

    public function success(Request $request)
    {
        $sessionId = $request->get('session_id');
    $userId = Auth::id();

    if (!$sessionId) {
        // Correction : Le paramètre attendu par la route est 'id'
        return redirect()->route('users.show', ['id' => $userId])->with('error', 'Session Stripe manquante.');
    }

    $session = $this->stripeService->retrieveSession($sessionId);

    if ($session->payment_status !== 'paid') {
        // Correction : Le paramètre attendu par la route est 'id'
        return redirect()->route('users.show', ['id' => $userId])->with('error', 'Paiement non validé.');
    }

        $type = $request->get('type');
        $option = $request->get('option');
        $days = 30; // 'days' est une valeur fixe
        $articleId = $request->get('article_id');

        if ($type === 'article' && $articleId) {
            $article = Article::findOrFail($articleId);
            $article->is_urgent = true;
            $article->urgent_until = now()->addDays($days);
            $article->save();
        }  else { // type === 'user'
        $premium = UserPremium::firstOrNew(['user_id' => $userId]);

        // Assurez-vous que les valeurs sont initialisées pour éviter l'erreur de nullité
        if (!$premium->exists) {
            $premium->is_featured = true;
            $premium->is_urgent = true;
            $premium->featured_until = now()->addDays($days);
            $premium->urgent_until = now()->addDays($days);
        }

        // Mise à jour conditionnelle des valeurs
        if ($option === 'featured') {
            $premium->is_featured = true;
            $premium->featured_until = now()->addDays($days);
        }

        if ($option === 'urgent') {
            $premium->is_urgent = true;
            $premium->urgent_until = now()->addDays($days);
        }

        // Enregistrer l'objet premium mis à jour
        $premium->save();

        // Mettre à jour tous les articles de l'utilisateur avec les valeurs du premium
        Article::where('user_id', $userId)->update([
            'is_featured' => $premium->is_featured,
            'featured_until' => $premium->featured_until,
            'is_urgent' => $premium->is_urgent,
            'urgent_until' => $premium->urgent_until,
        ]);
    }

    // Correction : Le paramètre attendu par la route est 'id'
    return redirect()->route('users.show', ['id' => $userId])->with('success', 'Option premium activée avec succès !');
}

    public function cancel()
    {
        return redirect()->route('users.show', ['user' => Auth::id()])->with('error', 'Le paiement a été annulé.');
    }
    
    public function form()
    {
        return view('premium_form');
    }

    public function createPaymentIntent(Request $request)
    {
        $request->validate([
            'type' => 'required|in:article,user',
            'option' => 'required|in:featured,urgent',
            'article_id' => 'nullable|exists:articles,id',
        ]);

        $prices = [
            'article_urgent' => 1.99,
            'user_featured' => 4.99,
            'user_urgent' => 4,
        ];

        if ($request->type === 'article') {
            $amount = $prices['article_urgent'] * 100;
        } else { // type === 'user'
            if ($request->option === 'featured') {
                $amount = $prices['user_featured'] * 100;
            } else { // option === 'urgent'
                $amount = $prices['user_urgent'] * 100;
            }
        }

        Stripe::setApiKey(env('STRIPE_SECRET'));

        $paymentIntent = PaymentIntent::create([
            'amount' => $amount,
            'currency' => 'eur',
            'metadata' => [
                'type' => $request->type,
                'option' => $request->option,
                'days' => 30, // Valeur fixe
                'article_id' => $request->article_id ?? '',
                'user_id' => Auth::id(),
            ],
        ]);

        return response()->json([
            'clientSecret' => $paymentIntent->client_secret
        ]);
    }
}