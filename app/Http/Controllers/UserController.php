<?php

namespace App\Http\Controllers;

use App\Enums\EchangeStatus;
use App\Enums\OffreEchangeStatus;
use App\Models\Article;
use App\Models\Badge;
use App\Models\Dispute;
use App\Models\Donation;
use App\Models\Echange;
use App\Models\OffreEchange;
use App\Models\Order;
use App\Models\User;

use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Storage;
use Stripe\Account;
use Stripe\AccountLink;
use Stripe\Stripe;

class UserController extends Controller
{  
      public function index()
    {
      $users=User::All();
      $users = User::paginate(10); // pagination a 10 user
      return view('users.index', compact('users'));

    }
    public function edit($id)
    {//affichage du form edit
        $user=User::findorFail($id);
        return view('users.edit', compact('user'));
    }

public function update(Request $request, $id)
{
    $user = User::findOrFail($id);

    if (Auth::id() !== $user->id) {
        abort(403, "Vous n'avez pas le droit de modifier ce profil.");
    }

    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|string|email|max:255|unique:users,email,' . $id,
        'username' => 'required|string|max:255|unique:users,username,' . $id,
        'phone' => 'nullable|string|max:20',

        'address_line1' => 'nullable|string|max:255',
        'address_line2' => 'nullable|string|max:255',
        'city_name' => 'nullable|string|max:255',
        'country_code' => 'nullable|string|max:2|in:FR,BE,LU,ES',

        'postal_code' => [
            'nullable',
            'string',
            function ($attribute, $value, $fail) use ($request) {
                if (!$value || !$request->country_code) {
                    return;
                }

                $formats = [
                    'FR' => '/^[0-9]{5}$/',
                    'BE' => '/^[0-9]{4}$/',
                    'LU' => '/^[0-9]{4}$/',
                    'ES' => '/^(?:0[1-9]|[1-4]\d|5[0-2])\d{3}$/',
                ];

                $country = $request->country_code;

                if (isset($formats[$country]) && !preg_match($formats[$country], $value)) {
                    $fail("Le code postal ne correspond pas au format du pays sélectionné ($country).");
                }
            },
        ],

        'avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5048',
    ]);

    if ($request->hasFile('avatar')) {
        if ($user->avatar && Storage::disk('public')->exists('avatars/' . $user->avatar)) {
            Storage::disk('public')->delete('avatars/' . $user->avatar);
        }

        $fileName = time() . '_' . $request->avatar->hashName();
        $request->file('avatar')->storeAs('avatars', $fileName, 'public');
        $user->avatar = $fileName;
    }

    $user->fill([
        'name' => $request->name,
        'email' => $request->email,
        'username' => $request->username,
        'phone' => $request->phone,

        'address_line1' => $request->address_line1,
        'address_line2' => $request->address_line2,
        'city_name' => $request->city_name,
        'postal_code' => $request->postal_code,
        'country_code' => $request->country_code,
    ]);

    $user->save();

    return redirect()
        ->route('users.show', $user->id)
        ->with('success', 'Profil mis à jour avec succès.');
}
public function sendPasswordReset(Request $request, $id)
{
    $user = User::findOrFail($id);

    // ON FORCE L'EMAIL DANS LA REQUÊTE POUR SATISFAIRE LA VALIDATION INTERNE DE LARAVEL
    $request->merge(['email' => $user->email]);

    // Validation explicite (recommandé)
    $request->validate([
        'email' => 'required|email|exists:users,email',
    ]);

    // Envoi du lien
    $status = Password::sendResetLink($request->only('email'));

    return $status === Password::RESET_LINK_SENT
        ? back()->with('success', 'Lien de réinitialisation envoyé à ' . $user->email)
        : back()->with('error', 'Impossible d\'envoyer le lien. Veuillez réessayer.');
}
 public function delete($id)
 {
    $user=User::findOrFail($id);
    $user->delete();
    return redirect()->route('users.index')->with('sucess','cet utilisateur a été supprimé avec succès');   
 }
public function show($id)
    {
        $user = User::with('articles', 'badges')->findOrFail($id);

        // Définir les critères pour chaque badge
        $badgesToAward = [
            'nouveau-membre' => [
                'condition' => $user->created_at->diffInDays(Carbon::now()) <= 30,
                'data' => [
                    'name' => 'Nouveau membre',
                    'description' => 'Membre depuis moins d\'un mois.',
                ],
            ],
            'ancien' => [
                'condition' => $user->created_at->diffInDays(Carbon::now()) >= 365,
                'data' => [
                    'name' => 'Ancien',
                    'description' => 'Membre depuis plus d\'un an.',
                ],
            ],
            'vendeur-chevronne' => [
                'condition' => $user->articles()->where('status', 'sold')->count() >= 10,
                'data' => [
                    'name' => 'Vendeur chevronné',
                    'description' => 'A vendu 10 articles ou plus.',
                ],
            ],
            // Ajoutez ici d'autres badges comme 'bonne-reputation'
        ];

        // Boucler sur les badges et les attribuer si les conditions sont remplies
        foreach ($badgesToAward as $slug => $badgeInfo) {
            // On vérifie si la condition est remplie et si l'utilisateur ne possède pas déjà le badge
            if ($badgeInfo['condition'] && !$user->badges->contains('slug', $slug)) {
                $badge = Badge::firstOrCreate(['slug' => $slug], $badgeInfo['data']);
                $user->badges()->attach($badge->id);
            }
        }
        
        // Rafraîchir l'utilisateur pour inclure les nouveaux badges avant d'afficher la vue
        $user->refresh();

        // Récupérer le nombre de litiges en cours
        $openDisputesCount = 0;
        if (Auth::check() && Auth::id() === $user->id) {
            $openDisputesCount = Dispute::where('status', 'open')
                ->where(function ($query) use ($user) {
                    $query->where('user_id', $user->id)
                          ->orWhere('seller_id', $user->id);
                })->count();
        }
        
        return view('users.show', compact('user', 'openDisputesCount'));
    }
    public function select($id)
    {
        $user = User::with('articles', 'badges')->findOrFail($id);
$user->load([
        'articles', 
        'echanges', 
        'donations', // NOUVEAU : Chargement des donations
        'badges'
    ]);
        // Définir les critères pour chaque badge
        $badgesToAward = [
            'nouveau-membre' => [
                'condition' => $user->created_at->diffInDays(Carbon::now()) <= 30,
                'data' => [
                    'name' => 'Nouveau membre',
                    'description' => 'Membre depuis moins d\'un mois.',
                ],
            ],
            'ancien' => [
                'condition' => $user->created_at->diffInDays(Carbon::now()) >= 365,
                'data' => [
                    'name' => 'Ancien',
                    'description' => 'Membre depuis plus d\'un an.',
                ],
            ],
            'vendeur-chevronne' => [
                'condition' => $user->articles()->where('status', 'sold')->count() >= 10,
                'data' => [
                    'name' => 'Vendeur chevronné',
                    'description' => 'A vendu 10 articles ou plus.',
                ],
            ],
            // Ajoutez ici d'autres badges comme 'bonne-reputation'
        ];

        // Boucler sur les badges et les attribuer si les conditions sont remplies
        foreach ($badgesToAward as $slug => $badgeInfo) {
            // On vérifie si la condition est remplie et si l'utilisateur ne possède pas déjà le badge
            if ($badgeInfo['condition'] && !$user->badges->contains('slug', $slug)) {
                $badge = Badge::firstOrCreate(['slug' => $slug], $badgeInfo['data']);
                $user->badges()->attach($badge->id);
            }
        }
        
        // Rafraîchir l'utilisateur pour inclure les nouveaux badges avant d'afficher la vue
        $user->refresh();
// 3. Fusionner toutes les annonces
    $advertisements = $user->articles
        ->merge($user->echanges)
        ->merge($user->donations)
        ->sortByDesc('created_at');
        // Récupérer le nombre de litiges en cours
        $openDisputesCount = 0;
        if (Auth::check() && Auth::id() === $user->id) {
            $openDisputesCount = Dispute::where('status', 'open')
                ->where(function ($query) use ($user) {
                    $query->where('user_id', $user->id)
                          ->orWhere('seller_id', $user->id);
                })->count();
        }
        
        return view('users.select', compact('user', 'openDisputesCount', 'advertisements'));
    }
 public function connectStripe(Request $request)
    {
        $user = $request->user();

        // Initialisation de la clé secrète Stripe
        Stripe::setApiKey(config('services.stripe.secret'));

        // 1) Création du compte Express
        $account = Account::create([
            'type'         => 'express',
            'country'      => 'FR',
            'email'        => $user->email,
            'capabilities' => [
                'transfers' => ['requested' => true],
            ],
        ]);

        // 2) Sauvegarde de l’ID de compte dans la BDD
        $user->update([
            'stripe_account_id' => $account->id,
        ]);

        // 3) Génération du lien d’onboarding
        $accountLink = AccountLink::create([
            'account'     => $account->id,
            'refresh_url' => route('stripe.connect'),  // En cas d’échec ou d’annulation
            'return_url'  => route('profile'),         // Page de retour après onboarding
            'type'        => 'account_onboarding',
        ]);

        // 4) Redirection vers Stripe pour compléter l’onboarding
        return redirect($accountLink->url);
    }
    
public function myPurchases(Request $request)
{
    $validated = $request->validate([
        'status' => ['nullable', 'string'],
    ]);

    $allowedStatuses = [
        \App\Enums\OrderStatus::PAID->value,
        \App\Enums\OrderStatus::DELIVERED->value,
        \App\Enums\OrderStatus::SCHEDULED->value,
        \App\Enums\OrderStatus::COMPLETED->value,
        \App\Enums\OrderStatus::PROCESSING->value,
        \App\Enums\OrderStatus::PENDING_SCHEDULING->value,
        \App\Enums\OrderStatus::SHIPPED->value,
        \App\Enums\OrderStatus::CANCELLED->value,
        \App\Enums\OrderStatus::RESERVED->value,
    ];

    $status = $validated['status'] ?? null;

    if ($status !== null && !in_array($status, $allowedStatuses, true)) {
        abort(400, 'Statut de filtre invalide.');
    }

    $orders = Order::with([
            'transaction',
            'shipping',
            'items.article.photos',
            'items.article.seller',
            'dispute',
        ])
        ->where('user_id', Auth::id())
        ->whereIn('status', $allowedStatuses)
        ->when($status, fn ($query) => $query->where('status', $status))
        ->latest()
        ->paginate(6)
        ->withQueryString();

    return view('dashboard.my_purchases', [
        'orders' => $orders,
        'currentStatus' => $status,
    ]);
}
public function showOrder(Order $order)
{
      $sellerId = $order->seller_id;
    // Vérification de sécurité pour s'assurer que l'utilisateur est bien le propriétaire de la commande
  if ($order->user_id !== Auth::id() && $sellerId !== Auth::id()) {
        abort(403, 'Accès non autorisé à cette commande.');
    }
    // Chargement Eager Loading des relations nécessaires
    // Laravel charge les articles, leurs photos et leur vendeur en une seule requête optimisée
  $order->load([
    'items.article.photos',
    'items.article.seller',
    'user',
    'seller'
]);
    
    return view('dashboard.show_order', compact('order'));
}
public function download(Order $order)
{
  if ($order->user_id !==Auth::id() && $order->seller_id !== Auth::id()) {
    abort(403, 'Accès non autorisé à cette facture.');
  }
  $pdf =Pdf::loadView('orders.pdf', compact('order'));
  return $pdf->download('facture_order_'.$order->id.'.pdf');  
}
  public function salesInProgress()
  {
    $articles= Article::where('is_sold',true)-> paginate(10);
    return view('articles.sales_in_progress', compact('articles'));
  }
public function mySoldItems()
{
    $user = Auth::user();

    $articles = $user->sellingArticles()
        ->whereHas('orderItems.order', function ($query) {
            $query->where('status', '!=', \App\Enums\OrderStatus::CANCELLED)
                  ->orWhereHas('dispute');
        })
        ->with(['orderItems.order.dispute', 'photos', 'category', 'city'])
        ->latest()
        ->paginate(6);

    // Test ciblé pour l'article qui a une dispute (ID 35, commande 72)
    $testArticle = $articles->firstWhere('id', 35);
    if ($testArticle) {
        $orderItemWithDispute = $testArticle->orderItems->firstWhere('order_id', 72);
        if ($orderItemWithDispute) {
            dd($orderItemWithDispute->order->dispute);
        }
    }

    return view('dashboard.my_sold_items', compact('articles'));
}
  public function ShowProfile()
    {
        $user = Auth::user();
        if (Auth::id() !== $user->id) {
            abort(403, 'Accès non autorisé à ce profil.');
            return redirect()->route('home');
        }
        return view('users.profile', compact('user'));
    }
 public function myDisputes()
{
    if (!Auth::check()) {
        abort(403, 'Vous devez être connecté pour accéder à vos litiges.');
    }
    $disputes = Dispute::where('seller_id', auth::id())
                ->with('order.orderItems.article')
                ->latest()
                ->get();

    return view('dashboard.my_disputes', compact('disputes'));
}
public function articles(Request $request, $id)
{
    $user = User::with('badges')->findOrFail($id);

    // Filtrer par statut si demandé
    $status = $request->query('status', null);

    $articlesQuery = $user->articles()->with(['category', 'city']);

    // --- LOGIQUE DE FILTRAGE DES ARTICLES PAR STATUT ---
    if ($status) {
        // Si le statut est 'sold', nous voulons inclure 'sold' et 'completed'
        if ($status === 'sold') {
            $articlesQuery->whereIn('status', ['sold', 'completed']);
        }
        // Si le statut est 'shipped', nous le gérons spécifiquement
        else if ($status === 'shipped') {
            $articlesQuery->where('status', 'shipped');
        }
        // Pour les autres statuts ('available' ou un autre statut spécifique)
        else {
            $articlesQuery->where('status', $status);
        }
    }

    // Trier d’abord par mis en avant, puis par prix
    $articlesQuery->orderBy('is_featured', 'desc')
                  ->orderBy('price', 'asc');

    // Pagination (10 annonces par page)
    $articles = $articlesQuery->paginate(10)->withQueryString();

    // --- CALCUL DES COMPTEURS D'ARTICLES ---
    $allArticlesCount = $user->articles()->count();
    $availableArticlesCount = $user->articles()->where('status', 'available')->count();

    // Compteur pour le groupe 'Vendues' (sold, completed)
    $allSoldArticlesCount = $user->articles()->whereIn('status', ['sold', 'completed'])->count();
    $shippedArticlesCount = $user->articles()->where('status', 'shipped')->count();
    $completedArticlesCount = $user->articles()->where('status', 'completed')->count(); // Gardé au cas où vous voudriez l'utiliser ailleurs
    $soldArticlesCount = $user->articles()->where('status', 'sold')->count(); // Gardé au cas où vous voudriez l'utiliser ailleurs


    // --- Logique pour les offres d'échange (trocs) ---

    $offresRecues = collect();
    $offresEnvoyees = collect();
    $pendingRecuesCount = 0;
    $pendingEnvoyeesCount = 0;
    $acceptedRecuesCount = 0;
    $rejectedRecuesCount = 0;
    $cancelledRecuesCount = 0;
    $acceptedEnvoyeesCount = 0;
    $rejectedEnvoyeesCount = 0;
    $cancelledEnvoyeesCount = 0;
    $totalRecuesCount = 0; // Initialisation
    $totalEnvoyeesCount = 0; // Initialisation


    if (Auth::id() === $user->id) {
        // Récupère le statut des échanges demandé (ex: 'pending', 'accepted', 'rejected', 'cancelled')
        $exchangeStatus = $request->query('exchange_status', null);
        $exchangeTab = $request->query('exchange_tab', 'recues'); // Pour savoir quel sous-onglet est actif

        // 1. Offres Reçues
      $recuesQuery = OffreEchange::whereHas('echangeCible', function ($query) use ($user) {
                                        $query->where('user_id', $user->id); // echangeCible appartient à $user
                                    })
                                    ->with(['proposeur', 'echangePropose', 'echangeCible']);

        if ($exchangeStatus) {
            $recuesQuery->where('status', $exchangeStatus);
        }
        $offresRecues = $recuesQuery->orderBy('created_at', 'desc')->paginate(5, ['*'], 'recues_page')->withQueryString(); // Paginer aussi les offres

        // Compteurs pour les offres reçues (tous statuts)
        $offresRecuesAll = OffreEchange::whereHas('echangeCible', function ($query) use ($user) {
                                $query->where('user_id', $user->id);
                            })->get(); // Récupérer tout pour les compteurs
        $totalRecuesCount = $offresRecuesAll->count();
        $pendingRecuesCount = $offresRecuesAll->where('status', OffreEchangeStatus::PENDING)->count();
        $acceptedRecuesCount = $offresRecuesAll->where('status', OffreEchangeStatus::ACCEPTED)->count();
        $rejectedRecuesCount = $offresRecuesAll->where('status', OffreEchangeStatus::REJECTED)->count();
        $cancelledRecuesCount = $offresRecuesAll->where('status', OffreEchangeStatus::CANCELLED)->count();


        // 2. Offres Envoyées
  $envoyeesQuery = OffreEchange::where('proposeur_id', $user->id)
    ->with([
        'receveur',
        'echangePropose.photos',   // Article proposé dans la BDD
        'echangeCible.photos'      // Article cible (toujours dans la BDD)
    ]);

if ($exchangeStatus) {
    $envoyeesQuery->where('status', $exchangeStatus);
}
        $offresEnvoyees = $envoyeesQuery->orderBy('created_at', 'desc')->paginate(5, ['*'], 'envoyees_page')->withQueryString(); // Paginer aussi les offres

        // Compteurs pour les offres envoyées (tous statuts)
        $offresEnvoyeesAll = OffreEchange::where('proposeur_id', $user->id)->get(); // Récupérer tout pour les compteurs
        $totalEnvoyeesCount = $offresEnvoyeesAll->count();
        $pendingEnvoyeesCount = $offresEnvoyeesAll->where('status', OffreEchangeStatus::PENDING)->count();
        $acceptedEnvoyeesCount = $offresEnvoyeesAll->where('status', OffreEchangeStatus::ACCEPTED)->count();
        $rejectedEnvoyeesCount = $offresEnvoyeesAll->where('status', OffreEchangeStatus::REJECTED)->count();
        $cancelledEnvoyeesCount = $offresEnvoyeesAll->where('status', OffreEchangeStatus::CANCELLED)->count();

    } else {
        $exchangeStatus = null; // Pas de filtre si l'utilisateur n'est pas le propriétaire
        $exchangeTab = null;
        // Les compteurs restent à 0 par défaut
    }


    return view('users.articles', compact(
        'user',
        'articles',
        'status',
        'allArticlesCount',
        'availableArticlesCount',
        'allSoldArticlesCount',     // Compteur pour "Vendues" (regroupe sold, completed)
        'shippedArticlesCount',     // Compteur pour "Envoyées"
        // 'soldArticlesCount',       // Ces deux ne sont plus nécessaires directement pour les filtres mais peuvent être utiles ailleurs
        // 'completedArticlesCount',
        'offresRecues',
        'offresEnvoyees',
        'exchangeStatus',
        'exchangeTab',
        'totalRecuesCount',
        'pendingRecuesCount',
        'acceptedRecuesCount',
        'rejectedRecuesCount',
        'cancelledRecuesCount',
        'totalEnvoyeesCount',
        'pendingEnvoyeesCount',
        'acceptedEnvoyeesCount',
        'rejectedEnvoyeesCount',
        'cancelledEnvoyeesCount'
    ));
}
public function history(Request $request)
{
    $userId = Auth::id();
    $tab = $request->query('tab', 'all');           // all, dons, echanges
    $subfilter = $request->query('subfilter', 'all'); // all, given, received

    // Colonnes communes pour éviter l'erreur SQL 1222
    $columns = ['id', 'name', 'description', 'status', 'created_at', 'completed_at', 'city_id', 'category_id', 'user_id'];

    // Query dons
    $donationsQuery = Donation::with(['photos', 'city', 'category', 'acceptedReservationRequest.user'])
        ->select($columns)
        ->addSelect(DB::raw("'don' as type"));

    // Query échanges
    $echangesQuery = Echange::with([
        'photos',
        'city',
        'category',
        'acceptedOffre.proposeur',
        'acceptedOffre.receveur',
        'acceptedOffre.echangePropose',
        'acceptedOffre.echangeCible'
    ])
        ->select($columns)
        ->addSelect(DB::raw("'echange' as type"));

    // Filtre principal par onglet
    if ($tab === 'dons') {
        $echangesQuery = null;
    } elseif ($tab === 'echanges') {
        $donationsQuery = null;
    }

    // Sous-filtre donné / reçu
    if ($donationsQuery) {
        if ($subfilter === 'given') {
            $donationsQuery->where('user_id', $userId);
        } elseif ($subfilter === 'received') {
            $donationsQuery->whereHas('acceptedReservationRequest', fn($q) => $q->where('user_id', $userId));
        } else {
            $donationsQuery->where(fn($q) => $q->where('user_id', $userId)
                ->orWhereHas('acceptedReservationRequest', fn($q2) => $q2->where('user_id', $userId)));
        }
        $donationsQuery->whereIn('status', ['given', 'completed']);
    }

    if ($echangesQuery) {
        if ($subfilter === 'given') {
            $echangesQuery->where('user_id', $userId);
        } elseif ($subfilter === 'received') {
            $echangesQuery->whereHas('acceptedOffre', fn($q) => $q->where('receveur_id', $userId));
        } else {
            $echangesQuery->where(fn($q) => $q->where('user_id', $userId)
                ->orWhereHas('acceptedOffre', fn($q2) => $q2->where('receveur_id', $userId)));
        }
        $echangesQuery->where('status', EchangeStatus::COMPLETED);
    }

    // Union sécurisée
    $query = $donationsQuery;
    if ($echangesQuery) {
        $query = $query ? $query->union($echangesQuery) : $echangesQuery;
    }

    $history = $query
        ? DB::query()->fromSub($query, 'union_table')
            ->orderByDesc('completed_at')
            ->orderByDesc('created_at')
            ->paginate(12)
        : collect()->paginate();

    $history->appends(['tab' => $tab, 'subfilter' => $subfilter]);
  $history->getCollection()->transform(function ($item) use ($userId) {
    $modelClass = $item->type === 'don' ? Donation::class : Echange::class;
    $with = ['photos', 'city', 'category', 'user'];

    if ($item->type === 'don') {
        $with[] = 'acceptedReservationRequest.user';
    } else {
        $with[] = 'acceptedOffre.proposeur';
        $with[] = 'acceptedOffre.receveur';
        $with[] = 'acceptedOffre.echangePropose.photos';
    }

    $model = $modelClass::with($with)->find($item->id);

    if ($model) {
        $model->type = $item->type;
        if ($item->type === 'echange') {
            $offre = $model->acceptedOffre;
            if ($offre) {
                if ($model->user_id == $userId) {
                    $model->article_recu_name = $offre->echangePropose?->name ?? $offre->description_propose_hors_bdd ?? 'Article reçu';
                    $model->partner_name = $offre->proposeur->name ?? 'Anonyme';
                    $model->is_hors_bdd = is_null($offre->echange_propose_id);
                } else {
                    $model->article_recu_name = "Cet article";
                    $model->partner_name = $model->user->name ?? 'Anonyme';
                    $model->is_hors_bdd = false;
                }
            } else {
                $model->partner_name = "Anonyme";
                $model->article_recu_name = "Transaction terminée";
            }
        }
    }
    return $model ?? $item;
});
    return view('history.index', compact('history', 'tab', 'subfilter'));
}
public function favorites(Request $request)
{
    $user = Auth::user(); // Déjà géré par le middleware auth

    $filter = $request->get('type', 'all');

    // On utilise paginate pour éviter de charger trop d'un coup
    $articles = ($filter === 'all' || $filter === 'articles') 
        ? $user->favoriteArticles()->with(['photos', 'category', 'city'])->paginate(12) 
        : collect();

    $echanges = ($filter === 'all' || $filter === 'echanges') 
        ? $user->favoriteEchanges()->with(['photos', 'category', 'city'])->paginate(12) 
        : collect();

    // Vérifie si c'est favoriteDons ou favoriteDonations dans ton Model User
    $donations = ($filter === 'all' || $filter === 'donations') 
        ? $user->favoriteDonations()->with(['photos', 'category', 'city'])->paginate(12) 
        : collect();

    return view('favorites.index', compact('articles', 'echanges', 'donations', 'filter', 'user'));
}
}