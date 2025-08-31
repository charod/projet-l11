<?php

namespace App\Http\Controllers;

use App\Notifications\ShippingLabelGenerated;
use App\Notifications\ShippingLabelGenerated2;
use App\Services\ScamDetector;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;
use App\Models\City;
use App\Models\Category;
use App\Models\Article;
use App\Models\CategoryVisit;
use App\Models\Conversation;
use App\Models\Order;
use App\Models\Photo;
use App\Models\Shipping;
use App\Models\Transaction;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log; 
use Illuminate\Support\Facades\Auth;
use Illuminate\Routing\Controller;
use App\Models\User;
use App\Models\UserPremium;
use App\Notifications\NewArticleNotification;
use App\Services\PerspectiveService;
use Illuminate\Pipeline\Pipeline;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Pipes\DetectScamInDescription;
use Carbon\Carbon;

class ArticleController extends Controller
{
     use AuthorizesRequests, SoftDeletes;

    public function __construct()
    {
        $this->middleware('auth')->except(['index', 'show', 'search', 'nearby']);
    }
    public function create()
    {
        $cities = City::all();
        $categories = Category::all();
        return view('articles.create', compact('cities', 'categories'));
    }
   public function store(Request $request, PerspectiveService $perspective, ScamDetector $scamDetector)
{
    // Validation des données
    $validatedData = $request->validate([
        'name' => 'required|string|max:255',
        'description' => 'required|string',
        'price' => 'required|numeric',
        'city_id' => 'required|exists:cities,id',
        'telephone' => 'nullable|string|max:15|regex:/^[0-9\+\-\s]+$/',
        'category_id' => 'required|exists:categories,id',
        'photos' => 'nullable|array|max:3',
        'photos.*' => 'image|mimes:jpeg,png,jpg,gif|max:5120',
    ]);
    
    // Détection de contenu indésirable et d'arnaques
    try {
        app(Pipeline::class)
            ->send($validatedData)
            ->through([
                new DetectScamInDescription($scamDetector),
            ])
            ->thenReturn();
    } catch (\Exception $e) {
        return back()->with('error', $e->getMessage())->withInput();
    }

    $scores = $perspective->analyzeText($validatedData['description']);
    $attributesToCheck = ['TOXICITY', 'INSULT', 'SEXUALLY_EXPLICIT', 'THREAT'];
    $dangerous = false;
    $messages = [];

    foreach ($attributesToCheck as $attr) {
        $score = $scores[$attr]['summaryScore']['value'] ?? 0;
        if ($score > 0.7) {
            $dangerous = true;
            $messages[] = ucfirst(strtolower(str_replace('_', ' ', $attr))) . " détecté(e)";
        }
    }

    if ($dangerous) {
        return redirect()
            ->back()
            ->withInput()
            ->with('error', 'Contenu inapproprié détecté : ' . implode(', ', $messages));
    }
    
    // Simplification de l'attribution des options premium
    $user = Auth::user();
    $premium = $user->premium; // Utiliser la relation
    
    $validatedData['is_featured'] = ($premium && $premium->is_featured && $premium->featured_until > now());
    $validatedData['featured_until'] = $validatedData['is_featured'] ? $premium->featured_until : null;
    $validatedData['is_urgent'] = ($premium && $premium->is_urgent && $premium->urgent_until > now());
    $validatedData['urgent_until'] = $validatedData['is_urgent'] ? $premium->urgent_until : null;
// Ajout de la journalisation pour vérifier les options premium
Log::info('Tentative de création d\'un article', [
    'user_id' => Auth::id(),
    'is_premium' => (bool) $premium,
    'is_featured_applied' => $validatedData['is_featured'],
    'featured_until' => $validatedData['featured_until'],
    'is_urgent_applied' => $validatedData['is_urgent'],
    'urgent_until' => $validatedData['urgent_until'],
    'current_time' => now()->toDateTimeString(),
]);
    $validatedData['user_id'] = $user->id;
    $validatedData['email'] = $user->email;

    // Créer l'article
    $article = Article::create($validatedData);

    // Enregistrer les photos
    if ($request->hasFile('photos')) {
        foreach ($request->file('photos') as $photo) {
            if ($photo->isValid()) {
                $path = $photo->store('photos', 'public');
                Photo::create([
                    'url' => $path,
                    'article_id' => $article->id,
                ]);
            }
        }
    }

    // --- Logique de notification ajoutée ici ---
    $categoryId = $article->category_id;
    $threeDaysAgo = Carbon::now()->subDays(3);

    // Trouver les utilisateurs qui ont visité la catégorie il y a moins de 72h
    $visitedUsers = CategoryVisit::where('category_id', $categoryId)
        ->where('visited_at', '>=', $threeDaysAgo)
        ->pluck('user_id');

    // Trouver les utilisateurs qui ont des articles favoris dans cette catégorie
    $favoriteUsers = User::whereHas('favorites', function ($query) use ($categoryId) {
        $query->whereHas('article', function ($subQuery) use ($categoryId) {
            $subQuery->where('category_id', $categoryId);
        });
    })->pluck('id');

    // Combiner les deux listes d'utilisateurs et supprimer les doublons
    $usersToNotify = $visitedUsers->merge($favoriteUsers)->unique();
    
    // Envoyer la notification
    $users = User::whereIn('id', $usersToNotify)->get();
    foreach ($users as $user) {
        $user->notify(new NewArticleNotification($article));
    }

    return redirect()->route('articles.index')->with('success', 'Article créé avec succès !');
}
    
   public function index(Request $request)
{
    
  $categories = Category::orderBy('name')->get();
  $latestArticles = Article::latest()->take(9)->get();
        // -------------------------------------------------------------
        // PARTIE 1 : Récupérer les articles Premium et Urgents séparément
        // -------------------------------------------------------------
         $premiumArticles = Article::with(['city', 'category', 'photos'])
            ->where('is_featured', true)
            ->where('featured_until', '>', Carbon::now())
            ->get();

        $urgentArticles = Article::with(['city', 'category', 'photos'])
            ->where('is_urgent', true)
            ->where('is_featured', false)
            ->where('urgent_until', '>', Carbon::now())
            ->get();

        // Créer un tableau des IDs des articles déjà affichés (Premium et Urgents)
        $excludedIds = $premiumArticles->pluck('id')->merge($urgentArticles->pluck('id'));
// -------------------------------------------------------------
        // PARTIE 2 : Construire la requête pour les articles standards avec vos filtres
        // -------------------------------------------------------------

    $query = Article::query()
        ->with(['city', 'category', 'photos']);

    // Filtre par mot-clé
    if ($request->filled('query') && !empty(trim($request->input('query')))) {
        $searchTerm = trim($request->input('query'));
        $query->where(function ($q) use ($searchTerm) {
            $q->where('name', 'like', '%' . $searchTerm . '%')
              ->orWhere('description', 'like', '%' . $searchTerm . '%')
              ->orWhereHas('category', function ($q) use ($searchTerm) {
                  $q->where('name', 'like', '%' . $searchTerm . '%');
              })
              ->orWhereHas('city', function ($q) use ($searchTerm) {
                  $q->where('name', 'like', '%' . $searchTerm . '%');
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

    // Filtre par localisation (optionnel)
    if ($request->filled('lat') && $request->filled('lng') && $request->filled('radius')) {
        $lat = $request->input('lat');
        $lng = $request->input('lng');
        $radius = $request->input('radius', 10);
        $query->withinRadius($lat, $lng, $radius);
    }

    // Tri
    if ($request->filled('sort_by')) {
        switch ($request->input('sort_by')) {
            case 'price_asc':
                $query->orderBy('price', 'asc');
                break;
            case 'price_desc':
                $query->orderBy('price', 'desc');
                break;
            case 'rating_desc':
                $query->withAvg('avis', 'note')->orderByDesc('avis_avg_note');
                break;
            case 'date_desc':
                $query->orderBy('created_at', 'desc');
                break;
            default:
                $query->orderBy('created_at', 'desc');
                break;
        }
    } else {
        $query->orderBy('created_at', 'desc');
    }

    Log::info('SQL:', [$query->toSql(), $query->getBindings()]);
// -------------------------------------------------------------
        // PARTIE 3 : Exécution de la requête et passage des données à la vue
        // -------------------------------------------------------------

    // Pagination avec conservation des filtres dans l'URL
$articles = $query->paginate(10)->appends($request->query());

// Mettez à jour cette ligne pour inclure toutes les variables
return view('articles.index', compact('premiumArticles', 'urgentArticles', 'articles', 'categories', 'latestArticles'));
}
public function show($id)
{
    $article = Article::with('city', 'category')->find($id);

    if (!$article) {
        return redirect()->route('articles.index')->with('error', 'Article introuvable ou supprimé.');
    }

    $existingConversation = null;
    if (Auth::check() && Auth::id() !== $article->user_id) {
        $existingConversation = Conversation::where('article_id', $article->id)
            ->where(function ($query) use ($article) { // <-- The fix is here
                $query->where('user_one_id', Auth::id())
                      ->where('user_two_id', $article->user_id)
                      ->orWhere('user_one_id', $article->user_id)
                      ->where('user_two_id', Auth::id());
            })
            ->first();
    }
    
    if (Auth::check()) {
        CategoryVisit::updateOrCreate(
            ['user_id' => Auth::id(), 'category_id' => $article->category_id],
            ['visited_at' => Carbon::now()]
        );
    }
    
    // Récupérer les mots-clés significatifs
    $keywords = $this->extractSignificantKeywords($article->name);
    
    // Chercher les articles similaires dans la même catégorie
    $similarArticles = Article::where('id', '!=', $article->id)
        ->where('category_id', $article->category_id)
        ->where(function ($query) use ($keywords) {
            $this->buildSimilarityQuery($query, $keywords);
        })
        ->orderBy('is_featured', 'desc')
        ->orderBy('price', 'asc')
        ->limit(10)
        ->get();

    // Si aucun article similaire n'est trouvé, on ne les affiche pas
    if ($similarArticles->isEmpty()) {
        $similarArticles = collect(); // Collection vide
    }

    return view('articles.show', compact('article', 'similarArticles', 'existingConversation'));
}

/**
 * Extrait les mots-clés significatifs d'un texte
 */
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
        return strlen($word) > 2 && !in_array($word, $stopWords);
    });
}

/**
 * Construit la requête de similarité avec différentes variations
 */
private function buildSimilarityQuery($query, $keywords)
{
    if (empty($keywords)) {
        return $query->whereRaw('1 = 0'); // Force à ne rien retourner
    }

    $query->where(function ($subQuery) use ($keywords) {
        $hasConditions = false;
        
        foreach ($keywords as $keyword) {
            // Générer les variations du mot
            $variations = $this->generateWordVariations($keyword);
            
            foreach ($variations as $variation) {
                if (strlen($variation) > 2) { // Éviter les variations trop courtes
                    $subQuery->orWhere('name', 'like', '%' . $variation . '%')
                            ->orWhere('description', 'like', '%' . $variation . '%');
                    $hasConditions = true;
                }
            }
        }
        
        // Si aucune condition valide n'a été ajoutée, forcer à ne rien retourner
        if (!$hasConditions) {
            $subQuery->whereRaw('1 = 0');
        }
    });
}

/**
 * Génère les variations d'un mot pour la recherche de similarité
 */
private function generateWordVariations($word)
{
    $variations = [$word];
    
    // Pluriel
    if (substr($word, -1) !== 's') {
        $variations[] = $word . 's';
    }
    
    // Radicals (pour les mots plus longs)
    if (strlen($word) > 4) {
        $variations[] = substr($word, 0, -1); // Radical -1
        $variations[] = substr($word, 0, -2); // Radical -2
        
        // Pour les mots se terminant par certaines lettres
        if (substr($word, -1) === 'e') {
            $variations[] = substr($word, 0, -1); // Ex: "poulette" -> "poulett"
        }
    }
    
    // Ajouter des variations spécifiques pour certains suffixes
    $suffixReplacements = [
        'ette' => ['et', 'e'],
        'ade' => ['a'],
        'ille' => ['il', 'i'],
        'ette' => ['et']
    ];
    
    foreach ($suffixReplacements as $suffix => $replacements) {
        if (substr($word, -strlen($suffix)) === $suffix) {
            foreach ($replacements as $replacement) {
                $variations[] = substr($word, 0, -strlen($suffix)) . $replacement;
            }
        }
    }
    
    return array_unique(array_filter($variations));
}
    public function edit(Article $article)
    {
        $this->authorize('update', $article);
        $cities = City::all();
        $categories = Category::all();
        return view('articles.edit', compact('cities', 'categories', 'article'));
    }
    
    public function update(Request $request, Article $article, PerspectiveService $perspective)
    {
      $this->authorize('update', $article);
        // Validation des données
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric',
            'city_id' => 'required|exists:cities,id',
            'telephone' => 'nullable|string|max:15|regex:/^[0-9\+\-\s]+$/', // Validation du téléphone
            'category_id' => 'required|exists:categories,id',
            'photos' => 'nullable|array|max:3', // Photos optionnelles
            'photos.*' => 'image|mimes:jpeg,png,jpg,gif|max:5120',
        ]);
     // Analiser les données de l'article
     $description = $validatedData['description'];
     // Ici, tu peux ajouter une logique pour analyser le texte si nécessaire
     // Par exemple, utiliser un service externe pour l'analyse de texte
     $scores = $perspective->analyzeText($description);
     $toxicity = $scores['TOXICITY']['summaryScore']['value'] ?? 0;
     if ($toxicity > 0.7) {
         return back()->with('error', 'La description contient un contenu inapproprié. Veuillez la modifier.')
         ->withInput();
     }


     
         // Mettre à jour l'article
        $article->update($validatedData);

        // Suppression des anciennes photos si de nouvelles sont ajoutées
        if ($request->hasFile('photos')) {
            foreach ($article->photos as $photo) {
                // Supprimer l'ancienne photo du stockage
                Storage::disk('public')->delete($photo->url);
                // Supprimer l'entrée de la base de données
                $photo->delete();
            }
    
            // Enregistrement des nouvelles photos
            foreach ($request->file('photos') as $photo) {
                // Déplacer la photo vers le répertoire `public/photos` et obtenir le chemin
                $path = $photo->store('photos', 'public'); // Déplace le fichier et retourne le chemin
    
                // Sauvegarder la nouvelle photo dans la base de données
                Photo::create([
                    'url' => $path,
                    'article_id' => $article->id,
                ]);
            }
        }
    
        // Rediriger avec un message de succès
        return redirect()->route('articles.index')->with('success', 'Article mis à jour avec succès !');
        
    }
    public function destroy(Article $article)
{
    if (Auth::id() !== $article->user_id) {
        return response()->json(['error' => 'Unauthorized'], 403);
    }

   try {
    foreach ($article->photos as $photo) {
        Storage::disk('public')->delete($photo->url);
        $photo->delete();
    }

    // Supprimer les transactions associées (ou autre modèle lié)
    $article->transactions()->delete();

    $article->forceDelete();

    return redirect()->route('articles.index')
        ->with('success', 'Article supprimé avec succès');

} catch (\Exception $e) {
    Log::error("Erreur suppression : " . $e->getMessage());
    return back()->with('error', 'Erreur lors de la suppression');
}

}

public function search(Request $request)
{
    $categories = Category::orderBy('name')->get();

    // Récupérer les articles Premium et Urgents séparément (non indexés par MeiliSearch)
    $premiumArticles = Article::with(['city', 'category', 'photos'])
        ->where('is_featured', true)
        ->where('featured_until', '>', Carbon::now())
        ->get();

    $urgentArticles = Article::with(['city', 'category', 'photos'])
        ->where('is_urgent', true)
        ->where('is_featured', false)
        ->where('urgent_until', '>', Carbon::now())
        ->get();

    // -------------------------------------------------------------
    // PARTIE 2 : Utiliser MeiliSearch pour les articles standards
    // -------------------------------------------------------------
    
    // Initialiser la recherche MeiliSearch
    $query = $request->filled('query') ? Article::search(trim($request->input('query'))) : Article::search('');

    // Créer un tableau de filtres pour MeiliSearch
    $filters = [];

    // Ajouter le filtre de catégorie si le champ est rempli
    if ($request->filled('category_id')) {
        $filters[] = 'category_id = ' . $request->input('category_id');
    }

    // Ajouter le filtre de ville si le champ est rempli
    if ($request->filled('city_id')) {
        $filters[] = 'city_id = ' . $request->input('city_id');
    }

    // Appliquer tous les filtres à la recherche MeiliSearch
    if (!empty($filters)) {
        $query->where(implode(' AND ', $filters));
    }

    // On s'assure d'exclure les articles déjà affichés (Premium et Urgents)
    $excludedIds = $premiumArticles->pluck('id')->merge($urgentArticles->pluck('id'))->toArray();
    $query->whereNotIn('id', $excludedIds);
    

    // Exécuter la recherche et paginer les résultats
    $articles = $query->paginate(10);
    $articles->appends($request->query());

    return view('articles.index', compact('premiumArticles', 'urgentArticles', 'articles', 'categories'));
}

public function nearby(Request $request)
{
    $query = Article::query()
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

    $articles = $query->paginate(10)->appends($request->query());

    return view('articles.nearby', [
        'articles' => $articles,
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
        ->join('cities', 'articles.city_id', '=', 'cities.id')
        ->select('articles.*')
        ->selectRaw("$haversine AS distance", [$lat, $lng, $lat])
        ->havingRaw("distance <= ?", [$radius])
        ->orderBy('distance', 'asc');
}


public function favorite(Article $article)
{
    
/** @var \App\Models\User $user */
$user = Auth::user();

    
    if ($user->favoriteArticles()->where('article_id', $article->id)->exists()) {
        return response()->json(['error' => 'Already favorited'], 400);
    }

    $user->favoriteArticles()->attach($article);
    
    return response()->json([
        'success' => true,
        'action' => 'added',
        'message' => 'Article ajouté aux favoris'

    ]);
}

public function unfavorite(Article $article)
{
    Auth::user()->favoriteArticles()->detach($article);
    
    return response()->json([
        'success' => true,
        'action' => 'removed',
        'message' => 'Article retiré des favoris'
    ]);
}
public function showFavorites()
{
    $articles = Auth::user()->favoriteArticles()
    ->with(['category', 'city', 'photos'])
    ->latest()
    ->paginate(10);
    return view('articles.favorites', compact('articles'));
}
public function showConfirmAvailability(Article $article)
{
    // Optionnel : vérifier que l'article est bien payé
    if (!$article->is_paid) {
        return redirect()->route('articles.index')->withErrors('L\'article n\'a pas été payé.');
    }

    // Vérifier que c'est bien le vendeur connecté
    if ($article->user_id !== Auth::id()) {
        abort(403, "Vous n'êtes pas autorisé à accéder à cette page.");
    }
 if ($article->shipping && $article->shipping->label_url) {
        return redirect()->route('shipping.label', $article->shipping)
            ->with('success', 'Le bon de livraison a déjà été généré.');
    }
    return view('articles.confirm_availability', compact('article'));
}
public function confirmAvailability(Article $article, Request $request)
{
    // Vérifications
    $this->authorize('update', $article);
    
    if (!$article->is_paid) {
        return back()->with('error', "L'article n'a pas été payé");
    }

    // Trouver la transaction payée
    $transaction = Transaction::where('article_id', $article->id)
                            ->where('status', 'paid')
                            ->firstOrFail();

    DB::beginTransaction();

    try {
        // Mettre à jour l'article
        $article->update([
            'status' => 'shipped', // Mettre à jour le statut de l'article
            'is_available' => true
        ]);

        // Créer ou trouver la commande
        $order = Order::firstOrCreate(
            ['transaction_id' => $transaction->id],
            [
                'user_id' => $transaction->buyer_id,
                'seller_id' => $article->user_id,
                'article_id' => $article->id,
               'total_amount' => ($transaction->article_price + $transaction->shipping_price) / 100,

                'status' => 'shipped', // Mettre à jour le statut de la commande
            ]
        );

        // Créer l'expédition Boxtal
        $shipping = Shipping::create([
            'order_id' => $order->id,
            'provider' => 'boxtal',
            'carrier_service' => $transaction->shipping_method === 'express' ? 'chronopost' : 'colissimo',
            'status' => 'pending',
            'cost' => $transaction->shipping_price / 100,
            'shipping_address' => $transaction->shipping_address,
            'shipping_postal_code' => $transaction->shipping_postal_code,
            'shipping_city' => $transaction->shipping_city,
            'shipping_country' => $transaction->shipping_country
        ]);

        // Générer le bon de livraison (exemple avec un service fictif)
        $labelUrl = $this->generateShippingLabel($shipping);
 $shipping->update([
            'tracking_number' => 'BOXTAL-' . strtoupper(Str::random(10)),
            'label_url' => $labelUrl,
            'status' => 'generated'
        ]);
        // Notifier l'acheteur
        $buyer = User::find(($transaction->buyer_id));
         $buyer->notify(new ShippingLabelGenerated($shipping));
//Notifier le vendeur
        $seller = User::find($article->user_id);
        $seller->notify(new ShippingLabelGenerated2($shipping));
        DB::commit();

        return redirect()->route('shipping.label', $shipping)
                       ->with('success', 'Bon de livraison généré');

    } catch (\Exception $e) {
        DB::rollBack();
        Log::error("Erreur confirmation disponibilité: " . $e->getMessage());
        return back()->with('error', 'Erreur lors de la génération du bon de livraison');
    }
}
private function generateShippingLabel(Shipping $shipping)
{
    $pdf = Pdf::loadView('shippings.pdf_label', ['shipping' => $shipping]);

    $path = 'labels/bon-de-livraison-' . $shipping->id . '.pdf';

    
    Storage::put($path, $pdf->output());
Log::info('PDF généré et stocké à : ' . storage_path('app/' . $path));
    return $path;
}


public function confirmDelivery(Article $article, Request $request)
{
    // Vérifications
   $request->validate([
        'code' => 'required|string|max:10',
    ]);
    // Trouver la transaction payée
    $transaction = $article->transaction;
    if (!$transaction || $transaction->status !== 'paid') {
        return back()->with('error', "L'article n'a pas été payé ou la transaction est invalide.");
    }
    if($transaction->validation_code !== $request->code){
        return back()->with('error', 'Code de validation incorrect.');
    }
       $seller = $article->user;
       $wallet = $seller->wallet ?? $seller->wallet()->create(['balance' => 0]);
       $wallet->deposit($transaction->amount); 
         // Mettre à jour le statut de l'article
    $article->update([
        'status' => 'delivered']);
    // Mettre à jour le statut de la transaction
    $transaction->update([
        'status' => 'completed']);
        return back()->with('success', 'Livraison confirmée. Le montant a été ajouté à votre portefeuille.');
}     
public function activatePremium(Article $article, Request $request){

    // Vérifier que l'utilisateur est authentifié
    if (!Auth::check()) {
        return redirect()->route('login')->with('error', 'Vous devez être connecté pour activer le mode premium.');
    }

    // Vérifier que l'article appartient à l'utilisateur connecté
    if ($article->user_id !== Auth::id()) {
        abort(403, "Vous n'êtes pas autorisé à activer le mode premium pour cet article.");
    }

    // Activer le mode premium
   
$request->validate([
    'type'=> 'required|in:featured,urgent,both',
    'days'=> 'required|integer|min:1|max:30',
]);
if($request->type === 'featured' || $request->type === 'both'){
    $article->is_featured = true;
    $article->featured_until = now()->addDays($request->days);
}
if($request->type === 'urgent' || $request->type === 'both'){
    $article->is_urgent = true;
    $article->urgent_until = now()->addDays($request->days);
}
    $article->save();



    return back()->with('success', 'Option premium activée avec succès !');
}
}