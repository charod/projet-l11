<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StatsController extends Controller
{
 public function index()
{
    // 1. Période : 30 derniers jours
    $days = collect(range(29, 0))->map(function($i) {
        return now()->subDays($i)->translatedFormat('d M');
    });

    $newUsers = User::select(DB::raw('DATE(created_at) as date'), DB::raw('count(*) as total'))
        ->where('created_at', '>=', now()->subDays(30))
        ->groupBy('date')->pluck('total', 'date');

    $newArticles = Article::select(DB::raw('DATE(created_at) as date'), DB::raw('count(*) as total'))
        ->where('created_at', '>=', now()->subDays(30))
        ->groupBy('date')->pluck('total', 'date');

    // NOUVEAU : Récupérer les visites groupées par date pour éviter trop de requêtes SQL
    $newVisits = DB::table('visits')
        ->select(DB::raw('DATE(created_at) as date'), DB::raw('count(DISTINCT ip_adress) as total'))
        ->where('created_at', '>=', now()->subDays(30))
        ->groupBy('date')->pluck('total', 'date');

    $userData = [];
    $articleData = [];
    $visitData = [];

    for ($i = 29; $i >= 0; $i--) {
        $date = now()->subDays($i)->format('Y-m-d');
        $userData[] = $newUsers->get($date, 0);
        $articleData[] = $newArticles->get($date, 0);
        $visitData[] = $newVisits->get($date, 0); // On récupère la visite du jour
    }

    return view('admin.stats.index', compact('days', 'userData', 'articleData', 'visitData'));
}
public function newUsers(Request $request)
{
    // 1. On commence par la base : utilisateurs des 30 derniers jours
    $query = User::where('created_at', '>=', now()->subDays(30));

    // 2. On ajoute la recherche si le paramètre 'search' est présent
    if ($request->filled('search')) {
        $search = $request->get('search');
        $query->where(function($q) use ($search) {
            $q->where('name', 'LIKE', "%{$search}%")
              ->orWhere('email', 'LIKE', "%{$search}%");
        });
    }

    // 3. On ordonne et on pagine
    $users = $query->orderBy('created_at', 'desc')->paginate(20);

    $title = 'Nouveaux Utilisateurs (30j)';

    // 4. On retourne la vue (le script JS de la page s'occupera du reste)
    return view('admin.users.index', compact('users', 'title'));
}
}
