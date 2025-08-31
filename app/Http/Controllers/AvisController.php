<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Avis;
use App\Models\Transaction;
use App\Models\User;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AvisController extends Controller
{
public function store(Request $request)
{
    $validated = $request->validate([
        'user_id' => 'required|exists:users,id',
        'transaction_id' => 'nullable|exists:transactions,id',
        'note' => 'required|integer|min:1|max:5',
        'commentaire' => 'nullable|string|max:1000',
        'article_id' => 'nullable|exists:articles,id',
    ]);

    if ($validated['user_id'] == Auth::id()) {
        return back()->withErrors(['user_id' => 'Vous ne pouvez pas vous évaluer vous-même.']);
    }

    $existingReview = Avis::where('author_id', Auth::id())
        ->where('user_id', $validated['user_id'])
        ->when($request->filled('transaction_id'), fn($q) => $q->where('transaction_id', $validated['transaction_id']))
        ->when($request->filled('article_id'), fn($q) => $q->where('article_id', $validated['article_id']))
        ->exists();

    if ($existingReview) {
        return back()->withErrors(['user_id' => 'Vous avez déjà soumis un avis pour cette cible.']);
    }

    Avis::create([
        'author_id' => Auth::id(),
        'user_id' => $validated['user_id'],
        'transaction_id' => $validated['transaction_id'] ?? null,
        'article_id' => $validated['article_id'] ?? null,
        'note' => $validated['note'],
        'commentaire' => $validated['commentaire'] ?? null,
    ]);

    return redirect()->route('user.purchases')
           ->with('success', 'Votre avis a été enregistré avec succès!');
}
public function index()
{
    // Logique pour afficher les avis
    $avis = Avis::all();
    return view('avis.index', compact('avis')); 

}
public function create(Request $request)
{
    if (!Auth::check()) {
        return redirect()->route('login')->with('error', 'Vous devez être connecté pour laisser un avis.');
    }

    $article = null;
    if ($request->has('article')) {
        $article = Article::findOrFail($request->input('article'));
        
        if (Auth::user()->avisDonnes()->where('article_id', $article->id)->exists()) {
            return back()->with('warning', 'Vous avez déjà évalué cet article');
        }
    }

    // Récupérer uniquement le vendeur de l'article si on évalue un article spécifique
    $users = $article 
        ? User::where('id', $article->user_id)->get()
        : User::where('id', '!=', Auth::id())->get();

    // Récupérer les transactions pertinentes
    $transactions = Transaction::where(function($query) {
            $query->where('buyer_id', Auth::id())
                  ->orWhere('seller_id', Auth::id());
        })
        ->when($request->has('transaction'), function($query) use ($request) {
            $query->where('id', $request->input('transaction'));
        })
        ->get();

    return view('avis.create', compact('users', 'transactions', 'article'));
}
public function show($id)
{
    $article = Article::with(['user', 'avis'])->findOrFail($id);
    
    return view('articles.show', compact('article'));
}
public function allAvis(User $user)
{
    $avis = $user->avisRecus()
        ->with(['author', 'article'])
        ->latest();
    
    if(request('rating')) {
        $avis->where('note', request('rating'));
    }
    
    return view('users.all_avis', [
        'user' => $user,
        'avis' => $avis->paginate(10),
        'avisCount' => $user->avisRecus->count(),
        'avisCountLastMonth' => $user->avisRecus()
            ->where('created_at', '>=', now()->subMonth())
            ->count()
    ]);
}
}