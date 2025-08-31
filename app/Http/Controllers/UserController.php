<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Badge;
use App\Models\Dispute;
use App\Models\Order;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Stripe\Account;
use Stripe\AccountLink;
use Stripe\Stripe;

class UserController extends Controller
{    public function index()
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
    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|string|email|max:255|unique:users,email,' .$id,
        'password' => 'required|string|min:8|confirmed',
        'username' => 'required|string|max:255|unique:users,username,' .$id,
        'phone' => 'nullable|string|max:20',
    ]);
    //recuperation dans bd
    $user = User::findOrFail($id);
    
    $user->name = $request->name;
    $user->email = $request->email;
    $user->username = $request->username;
    $user->phone = $request->phone;

    // Mettre à jour le mot de passe si fourni
    if ($request->filled('password')) {
        $user->password = Hash::make($request->password);
    }

    // Sauvegarder les modifications
    $user->save();

    // Rediriger avec un message de succès
    return redirect()->route('users.index')->with('success', 'Utilisateur mis à jour avec succès.');
    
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
    $status = $request->input('status');

    $orders = Order::with([
        'transaction',
        'shipping',
        'items.article.photos',
        'items.article.seller',
    ])
    ->where('user_id', Auth::id()) // CORRECTION CLÉ : Utiliser buyer_id
    ->when($status, function ($query, $status) {
        $query->where('status', $status);
    })
    ->whereIn('status', ['paid', 'shipped', 'completed', 'processing'])
    ->latest()
    ->paginate(6);
$orders->load('dispute');
    return view('dashboard.my_purchases', [
        'orders' => $orders,
        'currentStatus' => $status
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
    $disputes = Dispute::where('seller_id', auth::id())
                ->with('order.orderItems.article')
                ->latest()
                ->get();

    return view('dashboard.my_disputes', compact('disputes'));
}
}
