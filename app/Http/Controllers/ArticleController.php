<?php

namespace App\Http\Controllers;

use App\Enums\ArticleStatus;
use App\Enums\EuroStandard;
use App\Models\Advertisement;
use App\Models\Make;
use App\Models\VehicleDetail;
use App\Notifications\ShippingLabelGenerated;
use App\Notifications\ShippingLabelGenerated2;
use App\Notifications\ShippingLabelGeneratedToSeller;
use App\Services\ScamDetector;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;
use App\Models\City;
use App\Models\Category;
use App\Models\Article;
use App\Models\BlockedAttempt;
use App\Models\CategoryVisit;
use App\Models\Conversation;
use App\Models\ForbiddenKeyword;
use App\Models\Offer;
use App\Models\Order;
use App\Models\Photo;
use App\Models\Shipping;
use App\Models\ShippingLabel;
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
use App\Services\MondialRelayService;
use Bmwsly\MondialRelayApi\Exceptions\MondialRelayException;
use Carbon\Carbon;
use Bmwsly\MondialRelayApi\Services\MondialRelayService as BmwslyMondialRelayService; // Alias pour éviter les conflits de nom
use Exception;
use GuzzleHttp\Client;
use Illuminate\Validation\Rules\Enum;

class ArticleController extends Controller
{
     use AuthorizesRequests, SoftDeletes;
protected MondialRelayService $mondialRelayService;
    protected Client $httpClient; // <<< Ajoutez une propriété pour le client HTTP Guzzle

    public function __construct(MondialRelayService $mondialRelayService)
    {
        $this->mondialRelayService = $mondialRelayService;
        $this->httpClient = new Client(); 
     
        $this->middleware('auth')->except(['index', 'show', 'search', 'nearby']);
    }
    public function create()
    {
        $cities = City::all();
        $categories = Category::all();
        $remiseOptions = [
            'livraison' => 'Livraison',
            'main_propre' => 'Remise en main propre',
        ];
        $stateOptions= [
            'neuf' => 'Neuf',
            'reconditionné' => 'Reconditionné',
            'comme_neuf' => 'Comme Neuf',
            'bon_etat' => 'Bon état',
            'satisfaisant' => 'Satisfaisant',
            'occasion' => 'Occasion',
            'pour_pieces_ou_hs' => 'Pour pièces ou HS',

        ];
        $makes = Make::with('models')->orderBy('name')->get();
        return view('articles.create', compact('cities', 'categories', 'remiseOptions', 'stateOptions', 'makes'));
    }
public function store(Request $request, PerspectiveService $perspective, ScamDetector $scamDetector)
{
    $autoCategoryId = 11; // Exemple : Remplacez 11 par l'ID réel.
    $isVehicle = $request->input('category_id') == $autoCategoryId;

    $rules = [
        'name' => 'required|string|max:255',
        'description' => 'required|string',
        'price' => 'required|numeric|min:0',
        'city_id' => 'required|exists:cities,id',
        'telephone' => 'nullable|string|max:15|regex:/^[0-9\+\-\s]+$/',
        'category_id' => 'required|exists:categories,id',

        'photos' => 'nullable|array|max:5',
        'photos.*' => 'image|mimes:jpeg,png,jpg,gif,webp|max:5120',
   
      'state' => 'required|string|in:neuf,reconditionné,comme_neuf,bon_etat,satisfaisant,occasion,pour_pieces_ou_hs',
    ];
if (!$isVehicle) {
    // Règles OBLIGATOIRES UNIQUEMENT si ce n'est PAS un véhicule
    $rules['package_size_profile'] = 'required|string|in:small,medium,large'; 
    $rules['type_remise'] = 'required|string|in:livraison,main_propre';
}
 // Règles conditionnelles pour l'automobile
if ($isVehicle) {
    $rules = array_merge($rules, [
        'make_id' => 'required|exists:makes,id',
        'model_id' => 'required|exists:models,id',
        'year' => 'required|integer|min:1900|max:' . (date('Y') + 1),
        'km' => 'required|integer|min:0',
        'fuel_type' => 'required|string|in:essence,diesel,electrique,hybride',
        'transmission' => 'required|string|in:manuelle,automatique',
        'color' => 'nullable|string|max:50',
        'license_plate' => 'nullable|string|max:15',
        'vin' => 'nullable|string|max:17|min:17|unique:vehicle_details,vin',
        'number_of_doors' => 'nullable|integer|min:2|max:5',
        'number_of_seats' => 'nullable|integer|min:2|max:9',
        'finishing' => 'nullable|string|max:100',
        'din_power' => 'nullable|integer|min:10|max:1500',
        'fiscal_power' => 'nullable|integer|min:4|max:50',
      'euro_standard' => ['nullable', new Enum(EuroStandard::class)],
    ]);
}

$validatedData = $request->validate($rules);
$validatedData['price'] = round((float)$validatedData['price'], 2);
// --- Détection des phrases interdites (Animaux, etc.) ---
$rawText = $validatedData['name'] . ' ' . $validatedData['description'];
$fullText = $this->cleanText($rawText); // On nettoie tout ici !

$forbiddenKeywords = ForbiddenKeyword::all();

  foreach ($forbiddenKeywords as $keywordModel) {
    // On nettoie aussi la phrase de référence pour être sûr de comparer des pommes avec des pommes
    $phrase = $this->cleanText($keywordModel->phrase);
    
    $escaped = preg_quote($phrase, '/');
    $flexiblePattern = preg_replace('/([a-z0-9])/i', '$1[\\s\\-_\\.\\*\\d]*', $escaped);
    
    // Leet speak (déjà inclus dans ta version précédente)
    $flexiblePattern = str_ireplace(
        ['a', 'e', 'i', 'o', 'l'], 
        ['[a4@]', '[e3]', '[i1y]', '[o0]', '[l1i]'], 
        $flexiblePattern
    );

    $pattern = '/' . $flexiblePattern . '/i';

    if (preg_match($pattern, $fullText)) {
        
        // A. Incrémenter le compteur statistique
        $keywordModel->increment('hit_count');

        // B. Enregistrer le log détaillé en BDD
       BlockedAttempt::create([
            'user_id' => Auth::id(),
            'detected_phrase' => $phrase,
            'attempted_title' => $validatedData['name'],
            'attempted_description' => $validatedData['description'],
        ]);

        // C. Log système technique
        Log::warning("Annonce bloquée pour phrase interdite (Variante détectée)", [
            'user' => Auth::id(),
            'phrase_originale' => $phrase,
            'texte_detecte' => $fullText
        ]);

        return redirect()
            ->back()
            ->withInput()
            ->with('error', "L'expression '" . $phrase . "' est interdite. La vente d'animaux n'est pas autorisée.");
    }
    }

    // --- 2. Détection de contenu indésirable et d'arnaques (inchangé) ---

    try {
        app(Pipeline::class)
            ->send($validatedData)
            ->through([
                new DetectScamInDescription($scamDetector),
            ])
            ->thenReturn();
    } catch (Exception $e) {
        return back()->with('error', $e->getMessage())->withInput();
    }

   $scores = $perspective->analyzeText($fullText);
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
    
    // --- 3. Création de l'Article de Base  ---
    if ($isVehicle) {
    $validatedData['package_size_profile'] = 'large';
    $validatedData['type_remise'] = 'main_propre'; // Ou une autre valeur logique pour une grosse transaction
}
    $user = Auth::user();
    $premium = $user->premium; 
    
    $validatedData['is_featured'] = ($premium && $premium->is_featured && $premium->featured_until > now());
    $validatedData['featured_until'] = $validatedData['is_featured'] ? $premium->featured_until : null;
    $validatedData['is_urgent'] = ($premium && $premium->is_urgent && $premium->urgent_until > now());
    $validatedData['urgent_until'] = $validatedData['is_urgent'] ? $premium->urgent_until : null;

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

    // --- 4. Enregistrement des Détails du Véhicule ---
    if ($isVehicle) {
        // Préparer les données pour la table 'vehicle_details'
        $vehicleDetailsData = [
            'article_id' => $article->id,
            'make_id' => $validatedData['make_id'],
            'model_id' => $validatedData['model_id'],
            'year' => $validatedData['year'],
            'km' => $validatedData['km'],
            'fuel_type' => $validatedData['fuel_type'],
            'transmission' => $validatedData['transmission'],
            'color' => $validatedData['color'] ?? null,
            'vin' => $validatedData['vin'] ?? null,
            'license_plate' => $validatedData['license_plate'] ?? null,
            'number_of_doors' => $validatedData['number_of_doors'] ?? null,
            'number_of_seats' => $validatedData['number_of_seats'] ?? null,
            'finishing' => $validatedData['finishing'] ?? null,
            'din_power' => $validatedData['din_power'] ?? null,
            'fiscal_power' => $validatedData['fiscal_power'] ?? null,
           'euro_standard' => $validatedData['euro_standard'] ?? null,
        ];

        // Créer l'entrée dans la table vehicle_details
        VehicleDetail::create($vehicleDetailsData);
    }
    
    // --- 5. Enregistrer les photos (inchangé) ---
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

    // --- 6. Logique de notification (inchangé) ---
    $categoryId = $article->category_id;
    $threeDaysAgo = Carbon::now()->subDays(3);

    $visitedUsers = CategoryVisit::where('category_id', $categoryId)
        ->where('visited_at', '>=', $threeDaysAgo)
        ->pluck('user_id');

    $favoriteUsers = User::whereHas('favorites', function ($query) use ($categoryId) {
        $query->whereHas('article', function ($subQuery) use ($categoryId) {
            $subQuery->where('category_id', $categoryId);
        });
    })->pluck('id');

    $usersToNotify = $visitedUsers->merge($favoriteUsers)->unique();
    
    $users = User::whereIn('id', $usersToNotify)->get();
    foreach ($users as $user) {
        $user->notify(new NewArticleNotification($article));
    }

    return redirect()->route('articles.index')->with('success', 'Article créé avec succès !');
}
    private function cleanText($text) {
    // 1. Convertit en minuscules
    $text = mb_strtolower($text, 'UTF-8');

    // 2. Remplace les caractères accentués par leur version simple
    $search  = ['à','á','â','ã','ä','å','ç','è','é','ê','ë','ì','í','î','ï','ð','ò','ó','ô','õ','ö','ù','ú','û','ü','ý','ÿ'];
    $replace = ['a','a','a','a','a','a','c','e','e','e','e','i','i','i','i','o','o','o','o','o','o','u','u','u','u','y','y'];
    $text = str_replace($search, $replace, $text);

    return $text;
}
public function index(Request $request)
{
    // 1. Détecter si on est en mode recherche
    $isSearch = $request->anyFilled(['query', 'category_id', 'city_id', 'price_min', 'price_max', 'lat']);

    // --- CORRECTION ICI : On récupère les catégories AVEC le compte des articles ---
    $categories = Category::withCount(['articles' => function($q) {
        $q->where('status', 'available'); // Optionnel : ne compter que ce qui est à vendre
    }])->get()->sortBy('name');

    // 2. Préparer les articles Premium et Urgents
    $premiumArticles = Article::with(['city', 'category', 'photos'])
        ->where('is_featured', true)
        ->where('featured_until', '>', now())
        ->where('status', 'available')
        ->get();

    $urgentArticles = Article::with(['city', 'category', 'photos'])
        ->where('is_urgent', true)
        ->where('featured_until', '<=', now())
        ->where('urgent_until', '>', now())
        ->where('status', 'available')
        ->get();

    // 3. Articles récemment visités
    $recentlyViewed = collect();
    if (!$isSearch && session()->has('viewed_articles')) {
        $viewedIds = array_reverse(array_unique(session()->get('viewed_articles')));   
        $limitedIds = array_slice($viewedIds, 0, 12);
        $recentlyViewed = Article::with(['city', 'category', 'photos'])
            ->whereIn('id', $limitedIds)
            ->where('status', 'available')
            ->get()
                ->sortBy(fn($article) => array_search($article->id, $limitedIds));
    }

    // 4. Publicité
    $adsQuery = Advertisement::active();
    if (app()->environment('production')) {
        $adsQuery->whereHas('user.subscriptions', function($sub) {
            $sub->whereIn('stripe_status', ['active', 'trailing']);
        });
    }
    $ads = $adsQuery->get();

    // 5. Requête principale
    $query = Article::query()->with(['city', 'category', 'photos']);
    
    // Filtres
    if ($request->filled('query')) {
        $searchTerm = trim($request->input('query'));
        $query->where(function ($q) use ($searchTerm) {
            $q->where('name', 'like', "%$searchTerm%")
              ->orWhere('description', 'like', "%$searchTerm%")
              ->orWhereHas('category', fn($sq) => $sq->where('name', 'like', "%$searchTerm%"));
        });
    }

    if ($request->filled('category_id')) $query->where('category_id', $request->input('category_id'));
    if ($request->filled('city_id')) $query->where('city_id', $request->input('city_id'));
    if ($request->filled('price_min')) $query->where('price', '>=', $request->input('price_min'));
    if ($request->filled('price_max')) $query->where('price', '<=', $request->input('price_max'));

    $statusOrder = "'available', 'reserved', 'pending', 'pending_payment', 'shipped', 'sold', 'delivered', 'given', 'canceled'";

    if ($isSearch) {
        $articles = $query
            ->orderByRaw("FIELD(status, $statusOrder) ASC")
            ->latest()
            ->paginate(20)
            ->withQueryString();
        $categoriesWithArticles = collect(); 
    } else {
        $articles = collect();
    
        $categoriesWithArticles = Category::withCount(['articles' => function($q) {
                $q->where('status', 'available');
            }])
            ->with(['articles' => function($q) use ($statusOrder) {
                $q->with(['city', 'photos'])
                  ->orderByRaw("FIELD(status, $statusOrder) ASC")
                  ->latest()
                  ->take(12);
            }])
            ->whereHas('articles', fn($q) => $q->where('status', 'available'))
            ->get()
            ->sortBy('name');
    }


    return view('articles.index', compact(
        'premiumArticles', 'urgentArticles', 'articles', 
        'categories', 'categoriesWithArticles', 'isSearch', 'recentlyViewed', 'ads'
    ));
}
public function explorerArticlesByCategory(Request $request, $categoryName)
{
    $category = Category::where('name', $categoryName)->firstOrFail();
    
    $articles = Article::with(['city', 'photos', 'user'])
        ->where('category_id', $category->id)
        ->where('status', 'available')
        ->latest()
        ->paginate(12); // On charge par paquets de 12

    // Si c'est une requête AJAX (Scroll), on renvoie juste les cartes
    if ($request->ajax()) {
        return view('articles.partials.load_more', compact('articles'))->render();
    }

    return view('articles.category_only', compact('articles', 'category'));
}
public function show($id)
{
  $article = Article::with(['city', 'category', 'vehicleDetail'])->find($id);


    if (!$article) {
        return redirect()->route('articles.index')->with('error', 'Article introuvable ou supprimé.');
    }
// Ajout de gestion de l'historique de consultation
$viewed = session()->get('viewed_articles', []);
if (!in_array($article->id, $viewed)) {
    if (count($viewed) >= 20) {
        array_shift($viewed); // Supprimer le plus ancien si on dépasse 20
    }
    $viewed[] = $article->id;
    session()->put('viewed_articles', $viewed);
    session()->save();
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
   $similarArticles = Article::with('photos')
         ->where('id', '!=', $article->id)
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
 // Recuperer les autres articles du vendeur
$sellerArticles = Article::with('photos')
    ->where('user_id', $article->user_id)
    ->where('id', '!=', $article->id)
    ->where('is_sold', false)
    ->limit(5)
    ->get();

    return view('articles.show', compact('article', 'similarArticles', 'existingConversation', 'sellerArticles'));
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
        'ion' => ['i'],
        'eur' => ['euse', 'rice'],
        'eux' => ['euse'],
        'if' => ['ive'],
        'eau' => ['eaux'],
        'al' => ['aux'],
        
       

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
        $remiseOptions = [
            'livraison' => 'Livraison',
            'main_propre' => 'Remise en main propre',
        ];
        $stateOptions= [
            'neuf' => 'Neuf',
            'reconditionné' => 'Reconditionné',
            'comme_neuf' => 'Comme Neuf',
            'bon_etat' => 'Bon état',
            'satisfaisant' => 'Satisfaisant',
            'occasion' => 'Occasion',
            'pour_pieces_ou_hs' => 'Pour pièces ou HS',
        ];
        return view('articles.edit', compact('cities', 'categories', 'article', 'remiseOptions', 'stateOptions'));
    }
    
   public function update(Request $request, Article $article, PerspectiveService $perspective, ScamDetector $scamDetector)
    {
        // 1. Autorisation (Policy)
        $this->authorize('update', $article);

        // 2. Validation des données
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0', // Ajout d'une règle min:0 pour le prix
            'city_id' => 'required|exists:cities,id',
            'telephone' => 'nullable|string|max:15|regex:/^[0-9\+\-\s]+$/',
            'category_id' => 'required|exists:categories,id',
            'package_size_profile' => 'required|string|in:small,medium,large',
            'photos' => 'nullable|array|max:3',
            'photos.*' => 'image|mimes:jpeg,png,jpg,gif|max:5120',
            'type_remise' => 'required|string|in:main_propre,livraison', // Ajusté pour 'main_propre'
            'state' => 'required|string|in:neuf,reconditionné,comme_neuf,bon_etat,satisfaisant,occasion,pour_pieces_ou_hs',
        ]);

        // 3. Détection de contenu indésirable et d'arnaques (similaire à la méthode store)
        try {
            app(Pipeline::class)
                ->send($validatedData)
                ->through([
                    new DetectScamInDescription($scamDetector),
                ])
                ->thenReturn();
        } catch (Exception $e) {
            Log::error("Détection d'arnaque échouée lors de la mise à jour : " . $e->getMessage(), ['user_id' => Auth::id(), 'article_id' => $article->id, 'article_data' => $validatedData]);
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
            Log::warning("Contenu inapproprié détecté par Perspective API lors de la mise à jour", ['user_id' => Auth::id(), 'article_id' => $article->id, 'scores' => $scores, 'article_data' => $validatedData]);
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Contenu inapproprié détecté : ' . implode(', ', $messages));
        }

        // 4. Gestion des options premium (MISE À JOUR)
        $user = Auth::user();
        $premium = $user->premium; // Récupère la relation premium de l'utilisateur

   $article->is_featured = ($premium && $premium->is_featured && $premium->featured_until > now());
        $article->featured_until = $article->is_featured ? $premium->featured_until : null;
        $article->is_urgent = ($premium && $premium->is_urgent && $premium->urgent_until > now());
        $article->urgent_until = $article->is_urgent ? $premium->urgent_until : null;

        Log::info('Tentative de mise à jour d\'un article', [
            'user_id' => Auth::id(),
            'article_id' => $article->id,
            'is_premium_active' => (bool) $premium,
            'is_featured_applied' => $article->is_featured,
            'featured_until' => $article->featured_until,
            'is_urgent_applied' => $article->is_urgent,
            'urgent_until' => $article->urgent_until,
            'current_time' => now()->toDateTimeString(),
        ]);
        
        // 5. Mettre à jour l'article avec les données validées et les options premium
        // Les options premium ont déjà été définies directement sur l'objet $article.
        // Assurez-vous que 'email' n'est pas mis à jour si ce n'est pas le but (souvent l'email est lié à l'utilisateur)
        // ou si l'email de l'utilisateur peut changer.
        $article->update($validatedData);

        // 6. Gestion des photos
        if ($request->hasFile('photos')) {
            // Suppression des anciennes photos
            foreach ($article->photos as $photo) {
                Storage::disk('public')->delete($photo->url);
                $photo->delete();
            }

            // Enregistrement des nouvelles photos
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

        // 7. Rediriger avec un message de succès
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

} catch (Exception $e) {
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
    if (!$request->filled('lat') || !$request->filled('lng')) {
        return redirect()->route('articles.index')->with('warning', 'Veuillez activer la géolocalisation.');
    }

    $query = Article::query()
        ->with(['city', 'category', 'photos'])
        ->nearby(
            $request->input('lat'),
            $request->input('lng'),
            $request->input('radius', 10)
        );

    if ($request->filled('category_id')) {
        // Déjà corrigé : spécifie la table
        $query->where('articles.category_id', $request->input('category_id'));
    }

    if ($request->filled('query')) {
        $searchTerm = $request->input('query');
        $query->where(function($q) use ($searchTerm) {
            // CORRECTION : Ajout de "articles." devant les colonnes
            $q->where('articles.name', 'like', '%'.$searchTerm.'%')
              ->orWhere('articles.description', 'like', '%'.$searchTerm.'%');
        });
    }

    // On utilise appends pour garder les paramètres dans la pagination
$articles = $query->paginate(10)->appends($request->query());

    return view('articles.nearby', [
        'articles' => $articles,
        'categories' => Category::all(),
        'currentCategory' => Category::find($request->category_id),
        'radius' => $request->input('radius', 10),
        'lat' => $request->lat,
        'lng' => $request->lng,
        'query_term' => $request->query('query') // On passe le terme de recherche
    ]);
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
        'message' => 'Article ajouté aux favoris',
        'vendor_id' => $article->user_id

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
    $this->authorize('update', $article);

    if (!$article->is_paid) {
        return back()->with('error', "L'article n'a pas été payé.");
    }

    $transaction = Transaction::where('article_id', $article->id)
        ->where('status', 'paid')
        ->firstOrFail();
// Recupreration du mode de livraison choisi par l'acheteur
$deliveryMode = $transaction->shipping_method; // 'mondial_relay' ou ' main propre'

    DB::beginTransaction();

    try {
        $article->update([
            'status' => 'shipped',
            'is_available' => false,
        ]);
        
        if ($transaction->offer_id) {
            $offer = Offer::findOrFail($transaction->offer_id);
            $offer->update(['status' => 'shipped']);
        }

        $order = Order::firstOrCreate(
            ['transaction_id' => $transaction->id],
            [
                'user_id' => $transaction->buyer_id,
                'seller_id' => $article->user_id,
                'article_id' => $article->id,
                // Assurez-vous que total_amount est en centimes si transaction->article_price et shipping_price le sont
                'total_amount' => $transaction->article_price + $transaction->shipping_price, 
                'status' => 'shipped',
                'offer_id' => $transaction->offer_id,
            ]
        );
        $order->update(['status' => 'shipped']);

        if ($order->items()->count() > 0) {
            $order->items()->update(['status' => 'shipped']);
        } else {
            $order->items()->create([
                'article_id' => $article->id,
                'price' => $article->price,
                'quantity' => 1,
                'status' => 'shipped',
            ]);
        }
//Gestion de l'expédition en fonction du mode choisi
// pour main propre, on n'a pas besoin de générer un bon de livraison
if ($deliveryMode === 'main_propre') {
    $shipping = Shipping::create([
        'order_id' => $order->id,
        'provider' => 'main_propre',
        'carrier_service' => 'main_propre',
        'status' => 'pending_scheduling', // CHANGEMENT: Utiliser 'pending_scheduling' ou 'pending_handover'
        'cost' => 0,
        'shipping_address' => $transaction->shipping_address,
        'shipping_postal_code' => $transaction->shipping_postal_code,
        'shipping_city' => $transaction->shipping_city,
        'shipping_country' => $transaction->shipping_country,
        'relay_point_id' => null,
        'validation_code'=> Str::upper(Str::random(8)), // Code de validation pour la remise en main propre
    ]);
    
    // Mettre à jour le statut de la commande pour la planification
    $order->update(['status' => 'pending_scheduling']);
    
    DB::commit();
return redirect()->route('shipping.schedule.form', $shipping->id)
    ->with('success', 'Vente confirmée, veuillez planifier le rendez-vous.');
}

            

// Gestion de l'expédition Mondial Relay
        $provider = 'mondialrelay';
        $carrierService = 'mondialrelay'; // Vous pouvez stocker le mode de livraison MR ici (ex: '24R', 'HOM')

        $shipping = Shipping::create([
            'order_id' => $order->id,
            'provider' => $provider,
            'carrier_service' => $carrierService, // Stocke le service Mondial Relay exact
            'status' => 'pending',
            'cost' => $transaction->shipping_price, // Coût de l'expédition payé par l'acheteur (en centimes)
            'shipping_address' => $transaction->shipping_address,
            'shipping_postal_code' => $transaction->shipping_postal_code,
            'shipping_city' => $transaction->shipping_city,
            'shipping_country' => $transaction->shipping_country,
            'relay_point_id' => $transaction->relay_point_id,
        ]);
        
    $labelGenerationResult = $this->generateShippingLabel($shipping, $order, $transaction->shipping_price); 

    if ($labelGenerationResult) {
    $shipping->update([
        'tracking_number' => $labelGenerationResult['tracking_number'],
        // 'label_url' contient déjà le chemin stocké grâce à generateShippingLabel
        'label_url' => $labelGenerationResult['label_url'], 
        'status' => 'generated' 
    ]);
    
    // Notification pour l'acheteur
    $buyer = User::find($transaction->buyer_id);
    $buyer->notify(new ShippingLabelGenerated($shipping));
    
    // Notification pour le vendeur
    $seller = User::find($article->user_id);
    $seller->notify(new ShippingLabelGeneratedToSeller($shipping)); // Utilisation de la nouvelle notification pour le vendeur
    
    DB::commit();
return response()->json([
                'success' => true,
                'message' => 'Bon de livraison Mondial Relay généré !',
                'shipping_id' => $shipping->id,
                'label_url' => route('shipping.label.download', $shipping), // URL de redirection pour téléchargement
            ]);

        } else {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la génération du bon de livraison Mondial Relay. Veuillez vérifier les logs.',
            ], 500); 
        }
        
    } catch (Exception $e) {
        DB::rollBack();
        Log::error("Erreur confirmation disponibilité : " . $e->getMessage(), [
            'exception' => $e,
            'order_id' => $order->id ?? 'N/A',
        ]);
        // Retour JSON pour le frontend
        return response()->json([
            'success' => false,
            'message' => 'Erreur lors de la confirmation : ' . $e->getMessage(),
        ], 500);
    }
}


  /**
 * Génère le bon de livraison en appelant le service Mondial Relay et stocke le PDF localement.
 *
 * @param Shipping $shipping L'objet Shipping créé.
 * @param Order $order L'objet Order associé.
 * @param int $quotedCostInCents Le coût de l'expédition (en centimes) selon le devis/paiement.
 * @return array|null Tableau avec 'tracking_number', 'label_url' (le chemin stocké ou URL API) et 'cost_in_cents' ou null en cas d'erreur.
 */
private function generateShippingLabel(Shipping $shipping, Order $order, int $quotedCostInCents): ?array
{
    // Charge les relations nécessaires.
    $shipping->load(['order.seller', 'order.buyer', 'order.article']);

    $seller = $shipping->order->seller;
    $buyer = $shipping->order->buyer;
    $article = $shipping->order->article;

    // Déterminez le mode de livraison exact pour Mondial Relay.
    // Votre champ 'carrier_service' dans Shipping pourrait déjà le stocker.
    $deliveryMode = $shipping->relay_point_id ? '24R' : 'HOM'; 
    $weightInKg = ($article->weight_grams ?? 500) / 1000;

    // --- PRÉPARATION DES DONNÉES POUR MONDIAL RELAY ---
    $expeditorName = $seller->name ?? 'Vendeur Inconnu';
    $expeditorAddress1 = $seller->address_line1 ?? ''; 
    $expeditorAddress2 = $seller->address_line2 ?? ''; 
    $expeditorCity = $seller->city_name ?? ''; 
    $expeditorPostalCode = $seller->postal_code ?? ''; 
    $expeditorCountry = $seller->country_code ?? 'FR'; 
    $expeditorPhone = (string)($seller->phone ?? $article->telephone ?? ''); // Assurez-vous que c'est une chaîne
    $expeditorEmail = $seller->email ?? $article->email ?? ''; 

    if (empty($expeditorAddress1) || empty($expeditorCity) || empty($expeditorPostalCode) || empty($expeditorCountry) || empty($expeditorPhone)) {
        Log::warning("ArticleController: Données d'adresse/contact de l'expéditeur (User ID: {$seller->id}) sont incomplètes. Bon de livraison risque d'échouer.", [
            'seller_id' => $seller->id,
            'address_line1' => $expeditorAddress1,
            'city_name' => $expeditorCity,
            'postal_code' => $expeditorPostalCode,
            'country_code' => $expeditorCountry,
            'phone_number' => $expeditorPhone, 
            'email' => $expeditorEmail,
        ]);
    }

    $shippingData = [
        'expeditor_name' => $expeditorName,
        'expeditor_address1' => $expeditorAddress1,
        'expeditor_address2' => $expeditorAddress2,
        'expeditor_city' => $expeditorCity,
        'expeditor_postal_code' => $expeditorPostalCode,
        'expeditor_country' => $expeditorCountry,
        'expeditor_phone' => $expeditorPhone,
        'expeditor_email' => $expeditorEmail,

        'buyer_name' => $buyer->name,
        'shipping_address' => $shipping->shipping_address, 
        'buyer_address2' => null, 
        'buyer_city' => $shipping->shipping_city,
        'buyer_postal_code' => $shipping->shipping_postal_code,
        'buyer_country' => $shipping->shipping_country,
        'buyer_phone' => $buyer->phone_number ?? '0607080910', // Utilisez le champ réel de votre modèle User
        'buyer_email' => $buyer->email,

        'delivery_mode' => $deliveryMode,
        'parcel_weight_kg' => $weightInKg,
        'order_reference' => 'CMD-' . $shipping->order->id,
        'articles_description' => $article->name,
        'declared_value' => $article->price ?? 50, // Pensez à convertir en centimes si $article->price est en euros
        'relay_point_id' => (string) $shipping->relay_point_id,
        'recipient_country' => $shipping->shipping_country,
    ];

    try {
        $expeditionResult = $this->mondialRelayService->createShipment($shippingData);

        if (!$expeditionResult) {
            Log::error('Échec de la création d\'expédition via MondialRelayService::createShipment pour shipping ID: ' . $shipping->id);
            return null;
        }

        $trackingNumber = $expeditionResult['tracking_number'];
        $labelUrlFromApi = $expeditionResult['label_url'];
        
        // --- COÛT RÉEL DE L'ÉTIQUETTE ---
        // Idéalement, ce coût viendrait d'un champ spécifique dans $expeditionResult
        // ou d'une nouvelle méthode dans MondialRelayService qui renverrait le prix exact.
        // Pour l'instant, nous utilisons $quotedCostInCents qui est le prix de livraison payé par l'acheteur.
        // Si Mondial Relay a un coût interne différent, il faudrait l'ajuster ici.
        $actualLabelCostInCents = $quotedCostInCents; 
        // ------------------------------

        $pdfContent = null;
        $storedLabelPath = null;
        try {
            $response = $this->httpClient->get($labelUrlFromApi);
            if ($response->getStatusCode() === 200) {
                $pdfContent = $response->getBody()->getContents();
            } else {
                Log::warning("Impossible de télécharger le PDF depuis l'URL Mondial Relay. Statut HTTP: " . $response->getStatusCode() . " URL: " . $labelUrlFromApi);
            }
        } catch (\GuzzleHttp\Exception\RequestException $e) {
            Log::error("Erreur Guzzle lors du téléchargement du PDF: " . $e->getMessage() . " URL: " . $labelUrlFromApi);
        }

        if ($pdfContent) {
            $path = 'labels/mondialrelay-' . $trackingNumber . '.pdf';
            Storage::put($path, $pdfContent);
            Log::info('Bon de transport Mondial Relay stocké à : ' . $path);
            $storedLabelPath = $path; // Enregistrez le chemin local
        } else {
            Log::error("Contenu PDF vide ou échec du téléchargement pour shipping ID: " . $shipping->id . ". Retour de l'URL API.");
            // Si le téléchargement échoue, nous stockons l'URL directe de l'API.
            $storedLabelPath = $labelUrlFromApi; 
        }

        // --- ENREGISTREMENT DANS LA TABLE SHIPPINGLABEL ---
        // Vérifier si une étiquette existe déjà pour cette commande (normalement non car 'unique')
        $shippingLabel = ShippingLabel::updateOrCreate(
            ['order_id' => $order->id], // Critère de recherche
            [
                'carrier_name' => 'Mondial Relay',
                'tracking_number' => $trackingNumber,
                'label_url' => $storedLabelPath, // Utilisez le chemin local si disponible, sinon l'URL API
                'cost_in_cents' => $actualLabelCostInCents,
                'is_generated' => true,
                'is_used' => false, // Initialement, l'étiquette n'est pas utilisée
                'is_refund_processed' => false, // Initialement, pas de remboursement traité
                'generated_at' => now(),
            ]
        );
        // --- FIN ENREGISTREMENT ---

        return [
            'tracking_number' => $trackingNumber,
            'label_url' => $storedLabelPath, // Retournez le chemin stocké
            'cost_in_cents' => $actualLabelCostInCents,
        ];

    } catch (MondialRelayException $e) {
        Log::error('Erreur Mondial Relay lors de la génération de l\'étiquette (ArticleController) : ' . $e->getMessage(), [
            'context' => $e->getContext(),
            'shipping_id' => $shipping->id,
            'shipping_data_sent' => $shippingData,
        ]);
        return null;
    } catch (Exception $e) {
        Log::error('Erreur inattendue lors de la génération de l\'étiquette (ArticleController) : ' . $e->getMessage(), [
            'shipping_id' => $shipping->id,
            'shipping_data_sent' => $shippingData,
        ]);
        return null;
    }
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
     $wallet->deposit($transaction->article_price, "Paiement de la vente de l'article #{$article->id}");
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