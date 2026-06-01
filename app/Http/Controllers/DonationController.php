<?php

namespace App\Http\Controllers;

use App\Enums\ArticleStatus;
use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\City;
use App\Models\Donation;
use App\Models\DonationReservationsRequest;
use App\Models\Photo;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class DonationController extends Controller
{
    public function create()
    {if (!Auth::check()) {
        return redirect()->route('login');
    }
        $cities = City::all();
        $categories = Category::all(); 
        return view('donations.create', compact('cities', 'categories'));
    }
public function index(Request $request)
{
    $categories = Category::all();
    $cities = City::all();
$isSearch = $request->anyFilled(['query', 'lat', 'category_id']);
    // 1. Préparer la base de la requête avec les filtres communs
    // On utilise une closure pour pouvoir la réutiliser par catégorie
    $applyFilters = function($query) use ($request) {
        $query->where('status', 'available');

        if ($request->filled('query')) {
            $search = $request->query('query');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                  ->orWhere('description', 'LIKE', "%{$search}%");
            });
        }

        if ($request->filled('lat') && $request->filled('lng') && $request->filled('radius')) {
            $lat = $request->lat;
            $lng = $request->lng;
            $radius = $request->radius;

            $query->select('donations.*') // Évite les conflits de colonnes ID avec le join
                ->selectRaw(
                    "(6371 * acos(cos(radians(?)) * cos(radians(cities.latitude)) * cos(radians(cities.longitude) - radians(?)) + sin(radians(?)) * sin(radians(cities.latitude)))) AS distance",
                    [$lat, $lng, $lat]
                )
                ->join('cities', 'donations.city_id', '=', 'cities.id')
                ->having('distance', '<=', $radius);
        }
    };
// RÉCUPÉRATION DE L'HISTORIQUE (Donations)
    $recentlyViewed = collect();
    if (!$isSearch && session()->has('viewed_donations')) {
        $viewedIds = array_reverse(array_unique(session()->get('viewed_donations')));
        $limitedIds = array_slice($viewedIds, 0, 12);

        $recentlyViewed = Donation::with(['city', 'category', 'photos'])
            ->whereIn('id', $limitedIds)
            ->where('status', 'available')
            ->get()
            ->sortBy(function($donation) use ($limitedIds) {
                return array_search($donation->id, $limitedIds);
            });
    }
    // 2. Si une catégorie spécifique est demandée, on reste sur l'affichage classique (pagination)
    if ($request->filled('category_id')) {
        $query = Donation::with(['city', 'category', 'user', 'photos']);
        $applyFilters($query);
        $query->where('category_id', $request->category_id);
        
        $donations = $query->latest()->paginate(12)->withQueryString();
        $isFilteredByCategory = true;
    } else {
        // 3. Sinon, on récupère les catégories qui ont des dons correspondants aux filtres
        $donations = Category::with(['donations' => function($q) use ($applyFilters) {
            $q->with(['city', 'photos', 'user']);
            $applyFilters($q);
            $q->latest()->take(15); // On prend les 15 derniers pour le carrousel
        }])
        ->whereHas('donations', function($q) use ($applyFilters) {
            $applyFilters($q);
        })
        ->get();
        
        $isFilteredByCategory = false;
    }

    return view('donations.index', compact('donations', 'categories', 'cities', 'isFilteredByCategory', 'recentlyViewed'));
}
    // store method to save donation
   public function store(Request $request)
{
    // VALIDATION ULTRA SÛRE
    $request->validate([
        'name' => 'required|string|max:255',
        'description' => 'required|string',
        'city_id' => 'required|exists:cities,id',
        'category_id' => 'required|exists:categories,id',
        'telephone' => 'nullable|string|max:20|regex:/^[0-9\+\-\s\(\)]+$/',
        'email' => 'nullable|email',

        // PHOTOS : on accepte TOUT, on filtrera après
        'photos.*' => 'nullable|file|mimes:jpeg,png,jpg,gif,webp,heic|max:5120',
        'photos' => 'nullable|array|max:5',
    ]);

    $donation = Donation::create([
        'name' => $request->name,
        'description' => $request->description,
        'city_id' => $request->city_id,
        'category_id' => $request->category_id,
        'user_id' => Auth::id(),
        'telephone' => $request->telephone,
        'email' => Auth::user()->email,
    ]);

    // GESTION DES PHOTOS – SÛRE À 100%
    if ($request->hasFile('photos')) {
        foreach ($request->file('photos') as $file) {
            // On ne garde que les fichiers valides
            if ($file->isValid()) {
                $path = $file->store('photos/dons', 'public');

                Photo::create([
                    'donation_id' => $donation->id,
                    'url' => $path,
                ]);
            }
        }
    }

    return redirect()
        ->route('donations.index')
        ->with('success', 'Votre don a été publié avec succès !');
}
    public function show(Donation $donation)
    { 
       // Enregistrement de l'historique
    $viewed = session()->get('viewed_donations', []);
    if (!in_array($donation->id, $viewed)) {
        if (count($viewed) >= 20) array_shift($viewed);
        $viewed[] = $donation->id;
        session()->put('viewed_donations', $viewed);
        session()->save();
    }
        $donation->load('city', 'category', 'user', 'photos');
        return view('donations.show', compact('donation'));
    }
public function favorite(Donation $donation)
{
    // Inverse l'état (Ajoute si absent, Retire si présent)
    $result = Auth::user()->favoriteDonations()->toggle($donation->id);
    $isFavorite = count($result['attached']) > 0;
   Log::info('Action Favoris sur ID: ' . $donation->id . ' | État final: ' . ($isFavorite ? 'Ajouté' : 'Retiré'));

    return response()->json(['is_favorite' => $isFavorite]);
}
 
  public function edit(Donation $donation)
  {
    // Vérifier que l'utilisateur connecté est le propriétaire du don
    if (Auth::id() !== $donation->user_id) {
        return redirect()->route('donations.index')->with('error', 'Vous n\'êtes pas autorisé à modifier ce don.');
    }

    $cities = City::all();
    $categories = Category::all();
    $donation->load('photos');

    return view('donations.edit', compact('donation', 'cities', 'categories'));
}
 public function update(Request $request, Donation $donation)
{
    // Vérifier que l'utilisateur connecté est le propriétaire du don
    if (Auth::id() !== $donation->user_id) {
        return redirect()->route('donations.index')->with('error', 'Vous n\'êtes pas autorisé à modifier ce don.');
    }

    // VALIDATION ULTRA SÛRE
    $request->validate([
        'name' => 'required|string|max:255',
        'description' => 'required|string',
        'city_id' => 'required|exists:cities,id',
        'category_id' => 'required|exists:categories,id',
        'telephone' => 'nullable|string|max:20|regex:/^[0-9\+\-\s\(\)]+$/',
        'email' => 'nullable|email',

        // PHOTOS : on accepte TOUT, on filtrera après
        'photos.*' => 'nullable|file|mimes:jpeg,png,jpg,gif,webp,heic|max:5120',
        'photos' => 'nullable|array|max:5',
    ]);

    $donation->update([
        'name' => $request->name,
        'description' => $request->description,
        'city_id' => $request->city_id,
        'category_id' => $request->category_id,
        'telephone' => $request->telephone,
        'email' => Auth::user()->email,
    ]);
    // GESTION DES PHOTOS – SÛRE À 100%
    if ($request->hasFile('photos')) {
        foreach ($request->file('photos') as $file) {
            // On ne garde que les fichiers valides
            if ($file->isValid()) {
                $path = $file->store('photos/dons', 'public');

                Photo::create([
                    'donation_id' => $donation->id,
                    'url' => $path,
                ]);
            }
        }
    }
    return redirect()
        ->route('donations.show', $donation)
        ->with('success', 'Votre don a été mis à jour avec succès !');

}
  // Effacer une donation
   public function destroy(Donation $donation)
{
    // Vérifier que l'utilisateur connecté est le propriétaire du don
    if (Auth::id() !== $donation->user_id) {
        return redirect()->route('donations.index')->with('error', 'Vous n\'êtes pas autorisé à supprimer ce don.');
    }

    // Supprimer les photos associées
    foreach ($donation->photos as $photo) {
        // Supprimer le fichier physique
        Storage::disk('public')->delete($photo->url);
        // Supprimer l'enregistrement en base de données
        $photo->delete();
    }

    // Supprimer la donation
    $donation->delete();

    return redirect()
        ->route('donations.index')
        ->with('success', 'Votre don a été supprimé avec succès !');
}
public function requestReservation(Donation $donation)
{
    // Vérifications de base (inchangées)
    if ($donation->status === ArticleStatus::GIVEN) {
        return response()->json(['error' => 'Ce don a déjà été donné.'], 400);
    }
    if (Auth::id() === $donation->user_id) {
        return response()->json(['error' => 'Vous ne pouvez pas réserver votre propre don.'], 400);
    }

    // --- NOUVELLE LOGIQUE POUR GÉRER L'UNICITÉ SANS VIOLER LA BDD ---

    $userId = Auth::id();
    $message = '';
    
    // 1. Tenter de trouver une demande existante de cet utilisateur pour ce don
    // L'unicité sur donation_id et user_id est toujours forcée par la BDD.
    $existingRequest = DonationReservationsRequest::where('donation_id', $donation->id)
                                                 ->where('user_id', $userId)
                                                 ->first();

    // 2. Si une demande existe déjà
    if ($existingRequest) {
        
        // Cas A : La demande est active (PENDING ou ACCEPTED). Interdiction de la réitérer.
        if (in_array($existingRequest->status, ['pending', 'accepted'])) {
            return response()->json(['error' => 'Vous avez déjà une demande en cours pour ce don.'], 400);
        } 
        
        // Cas B : La demande est inactive (REJECTED ou EXPIRED/cancelled). Nous la réactivons.
        // Cela permet de réutiliser la ligne existante sans provoquer de Duplicate Entry.
        else {
            $existingRequest->update([
                'status' => 'pending',
                'requested_at' => Carbon::now(), // Réinitialise le décompte des 24h
                'accepted_at' => null,           // Très important : Annule l'état 'accepted' précédent
            ]);
            
            $request = $existingRequest; // Utiliser la demande mise à jour
            $message = 'Votre demande précédente a été réactivée.';
        }

    } 
    // 3. Sinon, nous créons une nouvelle demande (Première demande de cet utilisateur pour ce don)
    else {
        $request = DonationReservationsRequest::create([
            'donation_id' => $donation->id,
            'user_id' => $userId,
            'status' => 'pending',
            'requested_at' => Carbon::now(),
        ]);
        $message = 'Votre demande de réservation a été ajoutée à la file d\'attente !';
    }

    // --- LOGIQUE FINALE (inchangée) ---

    // 4. Mettre le don en PENDING si c'était AVAILABLE
    if ($donation->status === ArticleStatus::AVAILABLE) {
        $donation->update(['status' => ArticleStatus::PENDING]);
    }

    Log::info('Demande de réservation réussie.', [
        'request_id' => $request->id,
        'user_id' => $userId,
        'donation_id' => $donation->id,
        'new_status' => $request->status,
    ]);

    return response()->json([
        'success' => true,
        'message' => $message
    ]);
}

// 2. Le propriétaire accepte la demande
public function acceptReservation(DonationReservationsRequest $request)
{
    $donation = $request->donation;

    if (Auth::id() !== $donation->user_id) {
        return response()->json(['error' => 'Action non autorisée.'], 403);
    }
    if ($request->status !== 'pending') {
        return response()->json(['error' => 'Cette demande n\'est plus en attente.'], 400);
    }
    
    // Vérification de l'expiration avant d'accepter (sécurité)
    if ($request->isExpired()) {
        $request->expireRequest(); 
        return response()->json(['error' => 'Le délai pour accepter cette demande a expiré. Elle a été annulée.'], 400);
    }

    // 1. Accepter la demande
    $request->update(['status' => 'accepted']);

    // 2. Mettre le don en RESERVED
    $donation->update([
        'status' => ArticleStatus::RESERVED,
        'reserved_by' => $request->user_id,
        'reserved_at' => Carbon::now(),
        'accepted_at' => Carbon::now(),
    
    ]);

    // 3. Rejeter toutes les autres demandes en attente
    $donation->donationReservationsRequests()
             ->where('status', 'pending')
             ->where('id', '!=', $request->id)
             ->update(['status' => 'rejected']);

    return response()->json([
        'success' => true,
        'message' => 'Réservation confirmée. Les autres demandes ont été annulées.'
    ]);
}
public function rejectReservation(DonationReservationsRequest $request)
{
    // CHARGEMENT EXPLICITE DE LA RELATION (CRITIQUE !)
    $request->load('donation');

    $donation = $request->donation()->first();

    // Sécurité supplémentaire (au cas où)
    if (!$donation) {
        return response()->json(['error' => 'Le don associé n\'existe plus.'], 404);
    }

    if (Auth::id() !== $donation->user_id) {
        return response()->json(['error' => 'Action non autorisée.'], 403);
    }

    if ($request->status !== 'pending') {
        return response()->json(['error' => 'Cette demande n\'est plus en attente.'], 400);
    }

    $request->update([
        'status' => 'rejected',
        'reserved_at' => null,
        'reserved_by' => null,
    ]);

    if (!$donation->donationReservationsRequests()->where('status', 'pending')->exists()) {
        $donation->update(['status' => ArticleStatus::AVAILABLE]);
    }

    return response()->json([
        'success' => true,
        'message' => 'Demande rejetée avec succès.'
    ]);
}

// 3. Le propriétaire marque comme donné
public function markAsGiven(Donation $donation)
{
    // 1. Vérification de l'autorisation
    if (Auth::id() !== $donation->user_id) {
        return response()->json(['error' => 'Action non autorisée'], 403);
    }

    // 2. Vérification du statut : $donation->status doit être ArticleStatus::RESERVED
    if ($donation->status !== ArticleStatus::RESERVED) {
        return response()->json(['error' => 'Le don n\'est pas réservé'], 400);
    }

    // 3. Mise à jour du statut : vers ArticleStatus::GIVEN
    $donation->update([
        'status' => ArticleStatus::GIVEN, // Utilisation de l'objet Enum
        'completed_at' => now(),
    ]);

    return response()->json([
        'success' => true,
        'message' => 'Don marqué comme donné !'
    ]);
}
public function expireRequest(DonationReservationsRequest $request)
{
    $donation = $request->donation;

    // Sécurité : Seul le propriétaire du don (ou l'utilisateur concerné) peut demander l'expiration
    if (Auth::id() !== $donation->user_id && Auth::id() !== $request->user_id) {
        return response()->json(['error' => 'Action non autorisée.'], 403);
    }
    
    // Appliquer la logique d'expiration du modèle
    if ($request->isExpired()) {
        $request->expireRequest(); 
        
        return response()->json([
            'success' => true,
            'message' => 'Demande expirée et annulée.',
            'new_status' => $donation->status->value // Utile pour savoir si le don est revenu à AVAILABLE
        ]);
    }

    return response()->json([
        'success' => false,
        'error' => 'La demande n\'est pas encore expirée.',
    ]);
}
public function ExplorerDonationsByCategory($categoryName, Request $request)
{
    $category = Category::where('name', $categoryName)->firstOrFail();

    $donations = Donation::with(['city', 'photos', 'user'])
        ->where('category_id', $category->id)
        ->where('status', 'available')
        ->latest()
        ->paginate(12);
        if ($request->ajax()) {
            return view('donations.partials.load_more', compact('donations'))->render();
        }

  return view('donations.category_only', compact('donations', 'category'));
}
}