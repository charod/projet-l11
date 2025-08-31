<?php

namespace App\Http\Controllers;


use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;
use App\Models\City;
use App\Models\Category;
use App\Models\Article;
use App\Models\Echange;
use App\Models\Favorite;
use App\Models\Photo;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log; 
use Illuminate\Support\Facades\Auth;
use Illuminate\Routing\Controller;
use App\Models\User;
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

        $echanges = $query->paginate(10);
        return view('echanges.index', compact('echanges', 'categories'));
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
            'photos.*'=>'image|mimes:jpeg,png,jpg,gif|max:5120',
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
        $echange = Echange::with(['city', 'category', 'photos'])->find($id);
        if (!$echange) {
            abort(404, 'Échange non trouvé.');
        }

        return view('echanges.show', compact('echange'));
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
    $favorite = Favorite::where('user_id', Auth::id())
        ->where('echange_id', $echange->id)
        ->first();

    if ($favorite) {
        return response()->json(['success' => false, 'message' => 'Echange déjà dans vos favoris'], 409);
    }

    Favorite::create([
        'user_id' => Auth::id(),
        'echange_id' => $echange->id,
    ]);

    return response()->json(['success' => true, 'message' => 'Echange ajouté aux favoris'], 200);
}

public function unfavorite(Echange $echange)
{
    $favorite = Favorite::where('user_id', Auth::id())
        ->where('echange_id', $echange->id)
        ->first();

    if (!$favorite) {
        return response()->json(['success' => false, 'message' => 'Echange non trouvé dans vos favoris'], 404);
    }

    $favorite->delete();

    return response()->json(['success' => true, 'message' => 'Echange retiré de vos favoris'], 200);
}

    public function showFavorites()
    {
        // Logique pour afficher les échanges favoris de l'utilisateur
        $favorites = Favorite::where('user_id', Auth::id())
            ->with(['echange.city', 'echange.category'])
            ->get();

        return view('echanges.favorites', compact('favorites'));
    }
}