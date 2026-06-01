<?php

namespace App\Http\Controllers;

use App\Enums\EchangeStatus;
use App\Enums\ReservationStatus;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;
use App\Models\City;
use App\Models\Category;
use App\Models\Article;
use App\Models\Avis;
use App\Models\Echange;
use App\Models\Favorite;
use App\Models\Photo;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log; 
use Illuminate\Support\Facades\Auth;
use Illuminate\Routing\Controller;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Facades\Artisan;


class EchangeController extends Controller
{
       
    use AuthorizesRequests;

   public function __construct()
    {
        
        $this->middleware('auth')->except(['index', 'show', 'search', 'nearby']);
    }
    public function index(Request $request)
    {
        $isSearch = $request->anyFilled(['query', 'category_id', 'city_id', 'price_min', 'price_max', 'min_rating', 'lat', 'lng', 'radius']);
       
        $categories = Category::orderBy('name')->get();
        $query = Echange::query()->with(['city', 'category']);

        if ($request->filled('query')) {
            $searchTerm = $request->input('query');
            $query->where(function ($q) use ($searchTerm) {
                $q->where('name', 'like', "%{$searchTerm}%")
                  ->orWhere('description', 'like', "%{$searchTerm}%")
                  ->orWhereHas('category', fn ($q) => $q->where('name', 'like', "%{$searchTerm}%"))
                  ->orWhereHas('city', fn ($q) => $q->where('name', 'like', "%{$searchTerm}%"));
            });
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->input('category_id'));
        }

        if ($request->filled('city_id')) {
            $query->where('city_id', $request->input('city_id'));
        }

        if ($request->filled('price_min')) {
            $query->where('price', '>=', $request->input('price_min'));
        }

        if ($request->filled('price_max')) {
            $query->where('price', '<=', $request->input('price_max'));
        }

        if ($request->filled('min_rating')) {
            $minRating = (int) $request->input('min_rating');
            $query->whereHas('avis', fn ($q) => $q->where('note', '>=', $minRating));
        }

        if ($request->filled('lat') && $request->filled('lng') && $request->filled('radius')) {
            $query->withinRadius($request->input('lat'), $request->input('lng'), $request->input('radius', 10));
        }

        Log::info('SQL:', [$query->toSql(), $query->getBindings()]);
if ($isSearch) {
        // Mode recherche : On garde ta pagination classique
        $echanges = $query->orderByRaw("CASE WHEN status = ? THEN 0 ELSE 1 END", [EchangeStatus::AVAILABLE->value])
                          ->latest()
                          ->paginate(12);
        $categoriesWithEchanges = collect(); 
    } else {
        // Mode Accueil : On récupère les catégories qui ont des échanges disponibles
        $echanges = collect();
        $categoriesWithEchanges = Category::with(['echanges' => function($q) {
            $q->with(['city', 'photos'])
              ->where('status', EchangeStatus::AVAILABLE->value)
              ->latest()
              ->take(8); // On limite à 8 par catégorie pour l'accueil
        }])
        ->whereHas('echanges', function($q) {
            $q->where('status', EchangeStatus::AVAILABLE->value);
        })
        ->get()
        ->sortBy('name');
    }
    // Historique des consultations (pour les utilisateurs connectés)
     $recentlyViewed = collect();
    if (Auth::check()) {
        $viewedIds = session()->get('viewed_echanges', []);
        $recentlyViewed = Echange::whereIn('id', $viewedIds)->with(['city', 'category', 'photos'])->get()->sortBy(function($echange) use ($viewedIds) {
            return array_search($echange->id, $viewedIds);
        });
    }
       $echanges = $query->orderByRaw("CASE WHEN status = ? THEN 0 ELSE 1 END", [EchangeStatus::AVAILABLE->value])
                          ->latest() // Ensuite, trier par date de création la plus récente
                          ->paginate(12); 
        return view('echanges.index', compact('echanges', 'recentlyViewed', 'categories', 'categoriesWithEchanges', 'isSearch'));
    }

    public function create()
    {
        $cities = City::all();
        $categories = Category::all();
        return view('echanges.create', compact('cities', 'categories'));
    }

    public function store(Request $request)
    {
        // Logique pour enregistrer un nouvel échange
        $validatedData = $request->validate([
            'name' => 'required|string|max:50',
            'description'=>'required|string',
            'telephone' => 'nullable|string|max:15|regex:/^[0-9\+\-\s]+$/',
            'city_id'=>'required|exists:cities,id',
            'category_id'=>'required|exists:categories,id',
            'photos'=>'required|array|max:3',
            'photos.*'=>'image|extensions:jpeg,png,jpg,gif|max:5120',
        ]);
        $validatedData['user_id'] = Auth::id();
        $validatedData['email'] = Auth::user()->email;
        // Enregistrer l'échange
        $echange = Echange::create($validatedData);
        // Enregistrer les photos dans la table `photos`
        if ($request->hasFile('photos')){
            foreach ($request->file('photos') as $photo){
                if (!$photo->isValid()){
                    return back()->with('error', 'Une des photos est invalide.');
                }
                // Stocker la photo dans `storage/app/public/photos`
                $path = $photo->store('photos', 'public');
                // Enregistrer le chemin de la photo dans la table `photos`
                Photo::create([
                    'echange_id' => $echange->id,                   
                    'url' => $path,
                ]);
                }
            }
            
        return redirect()->route('echanges.index')->with('success', 'Article créé avec succès.');
       

    }

   public function show($id)
{
    $echange = Echange::with(['city', 'category', 'photos', 'user', 'reservations'])->find($id); // Ajoutez 'user' et 'reservations'
    if (!$echange) {
        abort(404, 'Échange non trouvé.');
    }
 // Ajout de gestion de l'historique de consultation
    $viewed = session()->get('viewed_echanges', []);
    if (!in_array($echange->id, $viewed)) {
        if (count($viewed) >= 20) {
            array_shift($viewed); // Supprimer le plus ancien si on dépasse 20
        }
        $viewed[] = $echange->id;
        session()->put('viewed_echanges', $viewed);
        session()->save();
    }
    // Récupérer les mots-clés significatifs sous forme de tableau
    $keywords = $this->extractSignificantKeywords($echange->name . ' ' . $echange->description);

    // Ajouter les balises meta pour le SEO
    view()->share('meta_title', $echange->name);
    view()->share('meta_description', substr($echange->description, 0, 150) . '...');
    view()->share('meta_keywords', implode(', ', $keywords));
    view()->share('meta_image', $echange->photos->first() ? asset('storage/' . $echange->photos->first()->url) : asset('images/default-image.jpg'));

    // Recuperer les echanges similaires dans la meme categorie
    $similarEchanges = Echange::where('category_id', $echange->category_id)
        ->where(function (Builder $query) use ($keywords) {
            $this->buildSimilarityQuery($query, $keywords);
        })
        ->orderBy('created_at', 'desc')
        ->where('id', '!=', $echange->id)
        ->take(5)
        ->get();

    if ($similarEchanges->isEmpty()) {
        $similarEchanges = collect();
    }

    // --- LOGIQUE POUR LES AVIS MANUELS (À AJOUTER) ---
    $hasLeftAvis = false;
    $otherParty = null; // L'utilisateur sur lequel on laisserait l'avis
    $isEchangeReservedOrExchanged = $echange->status === EchangeStatus::RESERVED || $echange->status === EchangeStatus::EXCHANGED || $echange->status === EchangeStatus::SOLD;

    // Seulement si l'échange est SOLD ou EXCHANGED et a une réservation COMPLETED
    if (($echange->status === EchangeStatus::SOLD->value || $echange->status === EchangeStatus::EXCHANGED->value)) {
        $completedReservation = $echange->reservations()->where('status', ReservationStatus::COMPLETED)->first();

        if ($completedReservation) {
            if (Auth::check()) { // S'assurer que l'utilisateur est connecté pour ces vérifications
                if (Auth::id() === $echange->user_id) { // Si l'utilisateur est le propriétaire de l'échange
                    $otherParty = User::find($completedReservation->user_id);
                } elseif (Auth::id() === $completedReservation->user_id) { // Si l'utilisateur est le demandeur (via la réservation)
                    $otherParty = User::find($echange->user_id);
                }

                if ($otherParty) {
                    $hasLeftAvis = Avis::where('author_id', Auth::id())
                                       ->where('user_id', $otherParty->id)
                                       ->where('echange_id', $echange->id)
                                       ->exists();
                }
            }
        }
    }
    // --- FIN LOGIQUE AVIS MANUELS ---
    
    // Ajoutez $hasLeftAvis et $otherParty au compact
    return view('echanges.show', compact('echange', 'similarEchanges', 'hasLeftAvis', 'otherParty', 'isEchangeReservedOrExchanged'));
}

    private function buildSimilarityQuery(Builder $query, $keywords) // <--- Correction principale ici
    {
        if (empty($keywords)) {
            return $query->whereRaw('1 = 0'); // Force à ne rien retourner
        }

        $query->where(function ($subQuery) use ($keywords) {
            $hasConditions = false;

            foreach ($keywords as $keyword) {
                $variations = $this->generateWordVariations($keyword);

                foreach ($variations as $variation) {
                    if (strlen($variation) > 2) {
                        $subQuery->orWhere('name', 'like', '%' . $variation . '%')
                                 ->orWhere('description', 'like', '%' . $variation . '%');
                        $hasConditions = true;
                    }
                }
            }

            if (!$hasConditions) {
                $subQuery->whereRaw('1 = 0');
            }
        });
    }

    private function extractSignificantKeywords($text)
    {
        // Supprimer la ponctuation et mettre en minuscule
        $text = preg_replace('/[^\p{L}\p{N}\s]/u', ' ', $text);
        $text = mb_strtolower($text, 'UTF-8');

        // Séparer les mots
        $words = preg_split('/\s+/', $text, -1, PREG_SPLIT_NO_EMPTY);

        // Filtrer les mots courts et les stop words
        $stopWords = ['le', 'la', 'les', 'un', 'une', 'des', 'du', 'de', 'à', 'pour', 'avec', 'sur', 'dans'];

        return array_filter($words, function($word) use ($stopWords) {
            return mb_strlen($word, 'UTF-8') > 2 && !in_array($word, $stopWords); // Utilisez mb_strlen pour l'UTF-8
        });
    }

    private function generateWordVariations($word)
    {
        $variations = [$word];

        // Pluriel simple
        if (mb_substr($word, -1, null, 'UTF-8') !== 's') {
            $variations[] = $word . 's';
        }

        // Radicaux pour les mots plus longs
        if (mb_strlen($word, 'UTF-8') > 4) {
            $variations[] = mb_substr($word, 0, -1, 'UTF-8'); // Radical -1
            $variations[] = mb_substr($word, 0, -2, 'UTF-8'); // Radical -2

            // Pour les mots se terminant par certaines lettres
            if (mb_substr($word, -1, null, 'UTF-8') === 'e') {
                $variations[] = mb_substr($word, 0, -1, 'UTF-8'); // Ex: "poulette" -> "poulett"
            }
        }

        // Ajouter des variations spécifiques pour certains suffixes (à affiner selon vos besoins linguistiques)
        $suffixReplacements = [
            'ette' => ['et', 'e'],
            'ade' => ['a'],
            'ille' => ['il', 'i'],
            // 'ette' => ['et'] - doublon, à revoir si voulu
        ];

        foreach ($suffixReplacements as $suffix => $replacements) {
            if (mb_substr($word, -mb_strlen($suffix, 'UTF-8'), null, 'UTF-8') === $suffix) {
                foreach ($replacements as $replacement) {
                    $variations[] = mb_substr($word, 0, -mb_strlen($suffix, 'UTF-8'), 'UTF-8') . $replacement;
                }
            }
        }

        return array_unique(array_filter($variations));
    }


    public function edit(Echange $echange)
    {
        // Logique pour afficher le formulaire d'édition d'un échange
       $this->authorize('update', $echange);
        $cities = City::all();
        $categories = Category::all();
        return view('echanges.edit', compact('cities', 'categories', 'echange'));
    }

    public function update(Request $request, Echange $echange)
    {
        // Logique pour mettre à jour un échange existant
        $this->authorize('update', $echange);
        $validatedData = $request->validate([
            'name'=>'required|string|max:50',
            'description'=>'required|string',
            'telephone' => 'nullable|string|max:15|regex:/^[0-9\+\-\s]+$/',
            'email'=>'nullable|email|max:255',
            'city_id'=>'required|exists:cities,id',
            'category_id'=>'required|exists:categories,id',
            'photos'=>'nullable|array|max:3',
            'photos.*'=>'image|mimes:jpeg,png,jpg,gif|max:5120',
        ]);
        $echange->update($validatedData);
        //supprimes les anciennes photos dans la table `photos`
        if ($request->hasFile('photos')){
           foreach ($echange->photos as $photo) {
    Storage::disk('public')->delete($photo->path); // ou ->url si vous utilisez ce nom
    $photo->delete();
             
            }
            // Enregistrer les nouvelles photos dans la table `photos` 
            foreach ($request->file('photos') as $photo){
                $path = $photo->store('photos', 'public');
                Photo::create([
                    'echange_id' => $echange->id,
                    'url' => $path,
                ]);
            }
        }
        return redirect()->route('echanges.index')->with('success', 'Article mis à jour avec succès.');

        
    }

    public function destroy($id)
    {
        // Logique pour supprimer un échange
        $echange = Echange::findOrFail($id);
        $this->authorize('delete', $echange);
        // Supprimer les photos associées
        foreach ($echange->photos as $photo) {
            Storage::disk('public')->delete($photo->url);
            $photo->delete();
        }   
        // Supprimer l'échange
        $echange->delete();
        return redirect()->route('echanges.index')->with('success', 'Article supprimé avec succès.');
    }
   public function search(Request $request)
{
    $categories = Category::orderBy('name')->get();
    $query = Echange::query()->with(['city', 'category']);

    // Recherche par mot-clé (un seul bloc)
    if ($request->filled('query')) {
        $searchTerm = $request->input('query');
        $query->where(function($q) use ($searchTerm) {
            $q->where('name', 'like', '%'.$searchTerm.'%')
              ->orWhere('description', 'like', '%'.$searchTerm.'%')
              ->orWhereHas('category', function($q) use ($searchTerm) {
                  $q->where('name', 'like', '%'.$searchTerm.'%');
              })
              ->orWhereHas('city', function($q) use ($searchTerm) {
                  $q->where('name', 'like', '%'.$searchTerm.'%');
              });
        });
    }

    // Filtre par catégorie
    if ($request->filled('category_id')) {
        $query->where('category_id', $request->input('category_id'));
    }

    // Filtre par ville
    if ($request->filled('city_id')) {
        $query->where('city_id', $request->input('city_id'));
    }
    // Filtre par prix
    if ($request->filled('price_min')) {
        $query->where('price', '>=', $request->input('price_min'));
    }
    if ($request->filled('price_max')) {
        $query->where('price', '<=', $request->input('price_max'));
    }
     // Filtre par note (via la table avis)
    if ($request->filled('min_rating')) {
        $minRating = (int) $request->input('min_rating');
        $query->whereHas('avis', function ($q) use ($minRating) {
            $q->where('note', '>=', $minRating);
        });
    }
    // Filtre par location (via la table cities)
     if ($request->filled('lat') && $request->filled('lng') && $request->filled('radius')) {
        $lat = $request->input('lat');
        $lng = $request->input('lng');
        $radius = $request->input('radius', 10);
        $query->withinRadius($lat, $lng, $radius);
    }
 // Tri 
    if ($request->filled('sort_by')) {
        $sortBy = $request->input('sort_by');
        switch ($sortBy) {
            case 'name_asc':
                $query->orderBy('name', 'asc');
                break;
            case 'name_desc':
                $query->orderBy('name', 'desc');
                break;
            case 'price_asc':
                $query->orderBy('price', 'asc');
                break;
            case 'price_desc':
                $query->orderBy('price', 'desc');
                break;
            case 'created_at':
                $query->orderBy('created_at', 'desc');
                break;
            default:
                $query->orderBy('created_at', 'desc');
        }
    } else {
        $query->orderBy('created_at', 'desc'); // Tri par défaut
    }
     Log::info('SQL:', [$query->toSql(), $query->getBindings()]);

    $echanges = $query->paginate(10);
    return view('echanges.index', compact('echanges', 'categories'));
}
public function nearby(Request $request)
{
    $query = Echange::query()
        ->with(['city', 'category', 'photos'])
        ->withinRadius(
            $request->input('lat'),
            $request->input('lng'),
            $request->input('radius', 10)
        );

    if ($request->filled('category_id')) {
        $query->where('category_id', $request->input('category_id'));
    }

    if ($request->filled('query')) {
        $searchTerm = $request->input('query');
        $query->where(function($q) use ($searchTerm) {
            $q->where('name', 'like', '%'.$searchTerm.'%')
              ->orWhere('description', 'like', '%'.$searchTerm.'%');
        });
    }

    $echanges = $query->paginate(10)->appends($request->query());

    return view('echanges.nearby', [
        'echanges' => $echanges,
        'radius' => $request->input('radius', 10),
        'categories' => Category::all(),
        'lat' => $request->lat,
        'lng' => $request->lng
    ]);
}
public function scopeNearby($query, $lat, $lng, $radius)
{
    if (!$lat || !$lng) return $query;

    // Expressions SQL pour extraire lat/lng de gps_coordinates
    $latExpr = "CAST(SUBSTRING_INDEX(cities.gps_coordinates, ',', 1) AS DECIMAL(10,7))";
    $lngExpr = "CAST(SUBSTRING_INDEX(cities.gps_coordinates, ',', -1) AS DECIMAL(10,7))";

    $haversine = "(6371 * acos(
        cos(radians(?))
      * cos(radians($latExpr))
      * cos(radians($lngExpr) - radians(?))
      + sin(radians(?))
      * sin(radians($latExpr))
    )";

    return $query
        ->join('cities', 'echanges.city_id', '=', 'cities.id')
        ->select('echanges.*')
        ->selectRaw("$haversine AS distance", [$lat, $lng, $lat])
        ->havingRaw("distance <= ?", [$radius])
        ->orderBy('distance', 'asc');
}
public function favorite(Echange $echange)
{
    // Utilise la relation définie dans ton User.php pour les échanges
    $result = Auth::user()->favoriteEchanges()->toggle($echange->id);
    $isFavorite = count($result['attached']) > 0;

    return response()->json([
        'is_favorite' => $isFavorite
    ]);
}

    public function showFavorites()
    {
        // Logique pour afficher les échanges favoris de l'utilisateur
        $favorites = Favorite::where('user_id', Auth::id())
            ->with(['echange.city', 'echange.category'])
            ->get();

        return view('echanges.favorites', compact('favorites'));
    }
    public function ExplorerByCategory($categoryName, Request $request)
    {
        $category = Category::where('name', $categoryName)->firstOrFail();
        $echanges= Echange::with(['city','photos','user'])
        ->where('category_id', $category->id)
        ->latest()
        ->paginate(12);
        if($request->ajax()){
            return view('echanges.partials.load_more', compact('echanges'))->render();
        }
        return view('echanges.category_only', compact('echanges', 'category'));
    }
}