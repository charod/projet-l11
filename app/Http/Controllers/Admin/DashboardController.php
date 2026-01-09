<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Conversation;
use App\Models\Dispute;
use App\Models\HelpRequest;
use App\Models\KycVerification;
use App\Models\Message;
use App\Models\Report;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
  public function index()
  {
    $users= User::orderBy('created_at', 'desc')->paginate(10);
    $articles = Article::orderBy('created_at', 'desc')->paginate(10);
    $reports = Report::orderBy('created_at', 'desc')->paginate(10);
    $messages = Message::orderBy('created_at', 'desc')->paginate(10);
    $disputes= Dispute::where('status','open')->get();
     $pendingKycCount = KycVerification::where('status', 'pending')->count();
    $conversations = Conversation::with(['userOne', 'userTwo', 'article'])
                     ->orderBy('created_at', 'desc')
                     ->paginate(10);
// Ajout de la récupération des requêtes d'aide en attente
        $pendingHelpRequests = HelpRequest::where('status', 'pending')->get();
        $totalHelpRequests = HelpRequest::count();

    return view('admin.dashboard', compact('users', 'articles', 'reports', 'messages', 'conversations', 'disputes', 'pendingKycCount', 'pendingHelpRequests', 'totalHelpRequests'));
  }
  public function restrict(User $user, Request $request)
  {
    $user->restricted_until = Carbon::now()->addDays(7); // Restreindre pour 7 jours
    $user->save();
  
  return redirect()->back()->with('success', 'Utilisateur restreint avec succès.');
  
}
public function unrestrict(User $user, Request $request)
{
    $user->restricted_until = null; // Supprimer la restriction
    $user->save();
  
  return redirect()->back()->with('success', 'Restriction de l\'utilisateur supprimée avec succès.');
  
}
public function destroy(User $user)
{
    $user->delete();
    return redirect()->back()->with('success', "L'utilisateur a été supprimé avec succès.");
}
}