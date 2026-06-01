<?php

namespace App\Http\Controllers;

use App\Models\Advertisement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class AdController extends Controller
{
    public function create()
    {
        return view('ads.create');
    }
public function index()
    {
        $ads = Advertisement::where('user_id', Auth::id())
        ->orderBy('created_at', 'desc')
        ->get();
        return view('ads.index', compact('ads'));
    }
    public function store(Request $request)
    {
        // Authentification requise
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Vous devez être connecté pour créer une publicité.');
        }
        // security: vérifier que l'utilisateur n'a pas déjà une pub active
        if (Advertisement::where('user_id', Auth::id())->where('is_active', true)->exists()) {
            return redirect()->route('articles.index')->with('error', 'Vous avez déjà une publicité active.');
        }

        // 1. Validation stricte
        $request->validate([
            'title'      => 'required|string|max:55',
            'link'       => 'nullable|url',
            'type'       => 'required|string|in:SPONSO,PROMO,OFFRE',
            'bg_color'   => 'required|string|regex:/^#[0-9a-fA-F]{6}$/',
            'image_path' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'plan'       => 'required|in:monthly,yearly', // Obligatoire !
        ]);

        $path = $request->file('image_path')->store('ads', 'public');

        // 2. Création de la pub inactive
        $ad = Advertisement::create([
            'user_id'    => Auth::id(),
            'title'      => $request->title,
            'link'       => $request->link,
            'type'       => $request->type,
            'bg_color'   => $request->bg_color,
            'image_path' => $path,
            'plan'       => $request->plan, // Stocker le type d'abonnement choisi
            'is_active'  => false,
        ]);

        // 3. Mapping des prix Stripe (à remplacer par tes vrais ID Stripe)
     $prices = [
    'monthly' => env('STRIPE_PRICE_MONTHLY'),
    'yearly'  => env('STRIPE_PRICE_YEARLY'),
];

        // 4. Redirection vers Stripe Checkout
        return $request->user()
            ->newSubscription('ads_subscription', $prices[$request->plan])
            ->checkout([
                'success_url' => route('ads.success', ['ad' => $ad->id]),
                'cancel_url'  => route('ads.cancel'),
            ]);
    }
public function edit(Advertisement $ad)
{
    // Vérifie que l'utilisateur connecté est le propriétaire
    if (Auth::id() !== $ad->user_id) {
        abort(403, 'Vous n’êtes pas autorisé à modifier cette annonce.');
    }

    return view('ads.edit', compact('ad'));
}
public function update(Request $request, Advertisement $ad)
{
    if (Auth::id() !== $ad->user_id) {
        abort(403);
    }
    $request->validate([
        'title'      => 'required|string|max:55',
        'link'       => 'nullable|url',
        'type'       => 'required|string|in:SPONSO,PROMO,OFFRE',
        'bg_color'   => 'required|string|regex:/^#[0-9a-fA-F]{6}$/',
        'image_path' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
    ]);
    $ad->title = $request->title;
    $ad->link = $request->link;
    $ad->type = $request->type;
    $ad->bg_color = $request->bg_color;
    if ($request->hasFile('image_path')) {
        Storage::disk('public')->delete($ad->image_path);
        $ad->image_path = $request->file('image_path')->store('ads', 'public');
    }
    $ad->save();
    return redirect()->route('ads.index')->with('success', 'Publicité mise à jour avec succès.');   

}
    public function success(Request $request, Advertisement $ad)
{
    // Sécurité : Vérifier le propriétaire
    if ($ad->user_id !== Auth::id()) abort(403);

    $isSubscribed = $request->user()->subscribed('ads_subscription');

    if (!$isSubscribed && app()->environment('production')) {
        return redirect()->route('ads.create')->with('error', 'Paiement non vérifié.');
    }
 
    $ad->is_active = true;
    

    if ($ad->plan === 'yearly') {
        $ad->expires_at = now()->addYear();
    } else {
        $ad->expires_at = now()->addMonth();
    }
    
    $ad->save();

    return redirect()->route('articles.index')->with('success', 'Félicitations ! Votre publicité est maintenant en ligne.');
}

    public function cancel(Request $request)
    {
        // Optionnel : Supprimer la pub incomplète créée dans store() pour ne pas polluer la BDD
        return redirect()->route('articles.index')->with('error', 'Le paiement a été annulé.');
    }

    public function stopSubscription(Request $request)
    {
        // Bouton pour arrêter le renouvellement automatique
        $request->user()->subscription('ads_subscription')->cancel();
        return back()->with('success', 'Votre abonnement ne sera pas renouvelé.');
    }

}