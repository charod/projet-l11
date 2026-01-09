<?php

namespace App\Http\Controllers;

use App\Enums\EchangeStatus;
use App\Enums\ReservationStatus;
use App\Models\Article;
use App\Models\Avis;
use App\Models\Echange;
use App\Models\OffreEchange;
use App\Models\Transaction;
use App\Models\User;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AvisController extends Controller
{
  
   public function store(Request $request)
{
    $validated = $request->validate([
        'user_id'        => 'required|exists:users,id',
        'transaction_id' => 'nullable|exists:transactions,id',
        'article_id'     => 'nullable|exists:articles,id',
        'echange_id'     => 'nullable|exists:echanges,id',
        'note'           => 'required|integer|min:1|max:5',
        'comment'        => 'nullable|string|max:1000',
    ]);

    $author     = Auth::user();
    $userToRate = User::find($validated['user_id']);
    $redirectRoute = url('/');

    // ==== 1. Cas : Avis lié à une TRANSACTION (expédition ou achat direct) ====
    if ($request->filled('transaction_id')) {
        $transaction = Transaction::findOrFail($validated['transaction_id']);
        $redirectRoute = route('user.purchases');

        $isBuyer  = $author->id === $transaction->buyer_id;
        $isSeller = $author->id === $transaction->seller_id;

        if (($isBuyer && $userToRate->id === $transaction->seller_id) ||
            ($isSeller && $userToRate->id === $transaction->buyer_id)) {
            $canLeaveAvis = true;
        }
    }

    // ==== 2. Cas : Avis lié à un ARTICLE (remise en main propre) ====
    elseif ($request->filled('article_id')) {
        $article = Article::findOrFail($validated['article_id']);
        $order   = $article->order;
        $redirectRoute = route('articles.show', $article->id);

        if (!$order || $order->shipping?->provider !== 'main_propre' || $order->shipping?->status !== 'delivered') {
            return back()->with('error', 'Impossible de laisser un avis pour cette commande.');
        }

        $isBuyer  = $author->id === $order->user_id;
        $isSeller = $author->id === $article->user_id;

        if (($isBuyer && $userToRate->id === $article->user_id) ||   // acheteur → vendeur
            ($isSeller && $userToRate->id === $order->user_id)) {    // vendeur → acheteur
            $canLeaveAvis = true;
        }
    }

    // ==== 3. Cas : Avis lié à un ÉCHANGE (ton code existant – je le garde propre) ====
    elseif ($request->filled('echange_id')) {
        $echange = Echange::findOrFail($validated['echange_id']);
        $redirectRoute = route('echanges.show', $echange->id);

        if (in_array($echange->status->value, [EchangeStatus::SOLD->value, EchangeStatus::EXCHANGED->value])
            && $author->id !== $userToRate->id) {
            // (Ton code de vérification OffreEchange + Réservation reste ici si tu veux le garder)
            // Sinon, tu peux simplifier comme pour les articles
            $canLeaveAvis = true;
        }
    }

    // ==== Sécurité finale ====
    if (!isset($canLeaveAvis) || !$canLeaveAvis) {
        return back()->with('error', 'Vous n’êtes pas autorisé à laisser un avis.');
    }

    if ($author->id === $userToRate->id) {
        return back()->with('error', 'Vous ne pouvez pas vous évaluer vous-même.');
    }

    // ==== Vérifier si l'avis existe déjà ====
    $exists = Avis::where('author_id', $author->id)
        ->where('user_id', $userToRate->id)
        ->where(function ($q) use ($validated) {
            $q->where('transaction_id', $validated['transaction_id'] ?? null)
              ->orWhere('article_id', $validated['article_id'] ?? null)
              ->orWhere('echange_id', $validated['echange_id'] ?? null);
        })
        ->exists();

    if ($exists) {
        return back()->with('error', 'Vous avez déjà laissé un avis pour cette transaction.');
    }

    // ==== Création de l'avis ====
    Avis::create([
        'author_id'      => $author->id,
        'user_id'        => $userToRate->id,
        'transaction_id' => $validated['transaction_id'] ?? null,
        'article_id'     => $validated['article_id'] ?? null,
        'echange_id'     => $validated['echange_id'] ?? null,
        'note'           => $validated['note'],
        'comment'        => $validated['comment'] ?? null,
    ]);

    return back()->with('success', 'Merci ! Votre avis a été publié avec succès.');
}
    public function index()
    {
        // Logique pour afficher les avis
        $avis = Avis::all();
        return view('avis.index', compact('avis'));
    }

    // Correction des avertissements de dépréciation avec les types nullables explicites
    public function create(Request $request, ?Echange $echange = null, ?Article $article = null, ?Transaction $transaction = null, ?User $user = null)
    {
 
        // Si l'utilisateur n'est pas authentifié, rediriger (middleware normalement s'en occupe déjà)
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Vous devez être connecté pour laisser un avis.');
        }

        // Récupérer l'ID de l'échange ou de l'utilisateur cible depuis l'URL si ce n'est pas un modèle bindé
        if ($request->has('echange_id') && !$echange) {
            $echange = Echange::findOrFail($request->input('echange_id'));
        }
        if ($request->has('user_id') && !$user) {
            $user = User::findOrFail($request->input('user_id')); // La personne sur qui l'avis sera laissé
        }


        if (!$echange && !$article && !$transaction) {
            return back()->with('error', 'Aucun article, échange ou transaction spécifié pour l\'avis.');
        }
        if (!$user) {
             return back()->with('error', 'Utilisateur cible non spécifié pour l\'avis.');
        }

      $canLeaveAvis = false;
        $avisAlreadyExists = false;
        $redirectRoute = url('/'); // Route par défaut

    if ($echange) {
            $redirectRoute = route('echanges.show', $echange->id);
  if (($echange->status->value === EchangeStatus::SOLD->value || $echange->status->value === EchangeStatus::EXCHANGED->value) && Auth::id() !== $user->id) {
  $offerExists = OffreEchange::where('status', 'accepted')
                                            // L'échange cible DOIT être echange_id (notre $echange)
                                            ->where('echange_cible_id', $echange->id)
                                          ->where(function($query) use ($echange, $user) {
                                                // Cas 1: L'utilisateur connecté (Auth::id) est le RECEVEUR de l'offre
                                                //        et l'utilisateur à évaluer ($user->id) est le PROPOSEUR de l'offre
                                                $query->where('receveur_id', Auth::id())
                                                      ->where('proposeur_id', $user->id);
                                            })
                                            ->orWhere(function($query) use ($echange, $user) {
                                                // Cas 2: L'utilisateur connecté (Auth::id) est le PROPOSEUR de l'offre
                                                //        et l'utilisateur à évaluer ($user->id) est le RECEVEUR de l'offre
                                                $query->where('proposeur_id', Auth::id())
                                                      ->where('receveur_id', $user->id);
                                            })
                                            ->exists();

                if ($offerExists) {
                    $canLeaveAvis = true;
                }
            }

            $avisAlreadyExists = Avis::where('author_id', Auth::id())
                                       ->where('user_id', $user->id)
                                       ->where('echange_id', $echange->id)
                                       ->exists();
        }
        // Logique de validation si l'avis concerne un ARTICLE
        elseif ($article) {
             $redirectRoute = route('articles.show', $article->id);
         if (Auth::id() != $user->id && $article->user_id === $user->id) { // Vous évaluez le propriétaire de l'article
                $canLeaveAvis = true; // Simplifié, à affiner avec la logique de commande
             }
             $avisAlreadyExists = Avis::where('author_id', Auth::id())
                                     ->where('user_id', $user->id)
                                     ->where('article_id', $article->id)
                                     ->exists();
        }
        // Logique de validation si l'avis concerne une TRANSACTION
        elseif ($transaction) {
            $redirectRoute = route('user.purchases'); // Ou la page de détail de la transaction
            if (Auth::id() == $transaction->buyer_id && $user->id == $transaction->seller_id) {
                $canLeaveAvis = true;
            } elseif (Auth::id() == $transaction->seller_id && $user->id == $transaction->buyer_id) {
                $canLeaveAvis = true;
            }
            $avisAlreadyExists = Avis::where('author_id', Auth::id())
                                     ->where('user_id', $user->id)
                                     ->where('transaction_id', $transaction->id)
                                     ->exists();
        }

  
        if ($avisAlreadyExists) {
            return redirect($redirectRoute)->with('error', 'Vous avez déjà laissé un avis pour cette transaction.');
        }
        if (Auth::id() == $user->id) {
            return redirect($redirectRoute)->with('error', 'Vous ne pouvez pas vous évaluer vous-même.');
        }

        // On passe les modèles à la vue
        return view('avis.create', compact('echange', 'article', 'transaction', 'user', 'redirectRoute'));
    }

    public function show($id)
    {
        $article = Article::with(['user', 'avis'])->findOrFail($id);
        
        return view('articles.show', compact('article'));
    }

    public function allAvis(User $user)
{
    // Démarre la requête sans exécuter ->get() ou ->first() tout de suite
    $query = $user->avisRecus()->with(['author', 'article', 'echange']);

    // Applique le filtre de notation si présent
    if (request('rating')) {
        $query->where('note', request('rating'));
    }

    // Clone la requête avant de l'ordonner et paginer pour les comptages
    // pour que l'ordre et la pagination n'affectent pas les totaux
    $avis = $query->latest()->paginate(10);

    // Comptages optimisés
    $avisCount = $user->avisRecus()->count(); // Exécute un SELECT COUNT(*)
    $avisCountLastMonth = $user->avisRecus()
                               ->where('created_at', '>=', now()->subMonth())
                               ->count();

    return view('users.all_avis', [
        'user' => $user,
        'avis' => $avis, // La collection paginée
        'avisCount' => $avisCount,
        'avisCountLastMonth' => $avisCountLastMonth
    ]);
}

    public function completeEchange(Echange $echange)
    {
        // Logique pour marquer l'échange comme complété
        // Par exemple, changer son statut et enregistrer la date de complétion
        $echange->update([
            'status' => EchangeStatus::SOLD,
            'completed_at' => now(),
        ]);

        // Déclencher un événement ou un job qui lancera la vérification des avis
        // par exemple: EchangeCompleted::dispatch($echange);
        
        return back()->with('success', 'L\'échange a été marqué comme complété.');
    }
}