<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\City;
use App\Models\Donation;
use App\Models\Echange;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;

class WelcomeController extends Controller
{
    public function index()
    { 
        $articles = Article::with(['photos','category','city'])->orderBy('created_at', 'desc')->get();
        $echanges = Echange::with(['photos','category','city'])->orderBy('created_at', 'desc')->get();
        $donations = Donation::with(['photos','category','city'])->orderBy('created_at', 'desc')->get();
       // fusions des trois collections en une seule
       $allAnnonces = $articles->concat($echanges)->concat($donations)->sortByDesc('created_at');
         return view('welcome', compact('articles', 'echanges', 'donations', 'allAnnonces'));
    }
public function exploreByCategory(Request $request, $categoryName)
{
    //0. Recherches de base
    $search = $request->input('search');
    $postalCode = $request->input('postal_code'); // On récupère le CP
    $type = $request->input('type');
    $radius=$request->input('radius'); // Récupération du rayon de recherche
   // Trouvr les villes city_id dans le rayon
    $cityIds = [];
    if($postalCode && $radius>0){
        $origin = City::where('postal_code' , 'like', "{$postalCode}%")->first();
       if($origin){
        $lat = $origin->latitude;
        $lon = $origin->longitude;
          $cityIds = City::selectRaw("
                id,
                ( 6371 * acos(
                    cos(radians(?)) * cos(radians(
                        CAST(SUBSTRING_INDEX(gps_coordinates, ',', 1) AS DECIMAL(10,7))
                    )) *
                    cos(radians(
                        CAST(SUBSTRING_INDEX(gps_coordinates, ',', -1) AS DECIMAL(10,7))
                    ) - radians(?)) +
                    sin(radians(?)) * sin(radians(
                        CAST(SUBSTRING_INDEX(gps_coordinates, ',', 1) AS DECIMAL(10,7))
                    ))
                )) AS distance
            ", [$lat, $lon, $lat])
            ->having('distance', '<=', $radius)
            ->pluck('id');
        }
    } elseif ($postalCode && $radius == 0) {
        // Juste le code postal exact
        $cityIds = City::where('postal_code', 'like', "{$postalCode}%")->pluck('id');
    }

    $baseFilter = function($query) use ($categoryName, $search, $cityIds) {
        $query->available()
            ->whereHas('category', fn($q) => $q->where('name', $categoryName))
            ->when($search, fn($q) => $q->where('name', 'like', "%{$search}%"))
            ->when($cityIds, fn($q) => $q->whereIn('city_id', $cityIds));
    };
    // Query de base pour chaque modèle
 $filter = function($query) use ($categoryName, $search, $postalCode) {
        $query->available()
            ->whereHas('category', fn($q) => $q->where('name', $categoryName))
            ->when($search, fn($q) => $q->where('name', 'like', "%{$search}%"))
            ->when($postalCode, function($q) use ($postalCode) {
                $q->whereHas('city', fn($c) => $c->where('postal_code', 'like', "{$postalCode}%"));
            });
    };
    // 1. Récupération des 3 types
    $articles = $type && $type !== 'article' ? collect() :
        Article::with(['photos','category','city','user'])
            ->available()
            ->whereHas('category', fn($q) => $q->where('name', $categoryName))
            ->when($search, fn($q) => $q->where('name', 'like', "%{$search}%"))
            ->when($postalCode, fn($q) => $q->whereHas('city', fn($city) => $city->where('postal_code', 'like', "{$postalCode}%")))
            ->latest()->get();

    $echanges = $type && $type !== 'echange' ? collect() :
        Echange::with(['photos','category','city','user'])
            ->available()
            ->whereHas('category', fn($q) => $q->where('name', $categoryName))
            ->when($search, fn($q) => $q->where('name', 'like', "%{$search}%"))
            ->when($postalCode, fn($q) => $q->whereHas('city', fn($city) => $city->where('postal_code', 'like', "{$postalCode}%")))
            ->latest()->get();

    $donations = $type && $type !== 'donation' ? collect() :
        Donation::with(['photos','category','city','user'])
            ->available()
            ->whereHas('category', fn($q) => $q->where('name', $categoryName))
            ->when($search, fn($q) => $q->where('name', 'like', "%{$search}%"))
            ->when($postalCode, fn($q) => $q->whereHas('city', fn($city) => $city->where('postal_code', 'like', "{$postalCode}%")))
            ->latest()->get();

   $allAnnonces = $articles->concat($echanges)->concat($donations)
        ->sortByDesc('created_at')->values();

    $currentPage  = LengthAwarePaginator::resolveCurrentPage();
    $perPage      = 12;
    $currentItems = $allAnnonces->slice(($currentPage - 1) * $perPage, $perPage)->all();

    $annonces = new LengthAwarePaginator($currentItems, $allAnnonces->count(), $perPage, $currentPage, [
        'path'  => $request->url(),
        'query' => $request->query(),
    ]);

    if ($request->ajax()) {
        return view('search.partials.explore_list', compact('annonces'))->render();
    }

    return view('search.explore-by-category', compact(
        'categoryName', 'annonces', 'search', 'postalCode', 'radius', 'type'
    ));
}
// Dans ton contrôleur d'annonces
public function searchCities(Request $request)
{
    $q = $request->input('q');
    if (strlen($q) < 2) return response()->json([]);

    return response()->json(
        City::where('name', 'like', "%{$q}%")
            ->orWhere('postal_code', 'like', "{$q}%")
            ->limit(8)
            ->get(['name', 'postal_code'])
    );
}
}
