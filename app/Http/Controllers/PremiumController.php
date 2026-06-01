<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\UserPremium;
use App\Services\StripePaymentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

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
            'type' => 'required|in:article,user', // article = 1 seul, user = tous
            'article_id' => 'nullable|exists:articles,id',
        ]);

        // Nouveaux prix
        $prices = [
            'single_article' => 0.99,
            'all_articles'   => 2.99,
        ];

        if ($request->type === 'article') {
            $amount = $prices['single_article'] * 100;
            $name = 'Mise en avant d\'un article (30 jours)';
        } else {
            $amount = $prices['all_articles'] * 100;
            $name = 'Pack Premium : Mise en avant de TOUS vos articles (30 jours)';
        }

        $session = $this->stripeService->createCheckoutSession([
            'name' => $name,
            'amount' => $amount,
            'success_url' => route('premium.success', [
                'type' => $request->type, 
                'article_id' => $request->article_id,
                'session_id' => '{CHECKOUT_SESSION_ID}'
            ]),
            'cancel_url' => route('premium.cancel')
        ]);

        return redirect($session->url);
    }

    public function success(Request $request)
    {
        $sessionId = $request->get('session_id');
        $userId = Auth::id();

        if (!$sessionId) return redirect()->route('users.show', $userId)->with('error', 'Session manquante.');

        $session = $this->stripeService->retrieveSession($sessionId);
        if ($session->payment_status !== 'paid') return redirect()->route('users.show', $userId)->with('error', 'Paiement échoué.');

        $type = $request->get('type');
        $articleId = $request->get('article_id');
        $days = 30;

        if ($type === 'article' && $articleId) {
            // Option 1 : Un seul article
            $article = Article::where('id', $articleId)->where('user_id', $userId)->firstOrFail();
            $article->update([
                'is_featured' => true,
                'featured_until' => now()->addDays($days),
            ]);
        } else {
            // Option 2 : Tous les articles (UserPremium)
            $premium = UserPremium::updateOrCreate(
                ['user_id' => $userId],
                [
                    'is_featured' => true,
                    'featured_until' => now()->addDays($days),
                ]
            );

            // Appliquer immédiatement à tous les articles existants
            Article::where('user_id', $userId)->update([
                'is_featured' => true,
                'featured_until' => $premium->featured_until,
            ]);
        }

        return redirect()->route('users.show', $userId)->with('success', 'Mise en avant activée !');
    }
}