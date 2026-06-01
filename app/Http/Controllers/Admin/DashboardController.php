<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\UserSanctionMail;
use App\Models\ActivityLog;
use App\Models\Article;
use App\Models\Conversation;
use App\Models\Dispute;
use App\Models\HelpRequest;
use App\Models\KycVerification;
use App\Models\Message;
use App\Models\Report;
use App\Models\ShippingLabel;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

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
        //Récupérer les 10 derniers logs avec leurs relations
        $activityLogs = ActivityLog::with(['admin', 'target'])
                        ->latest()
                        ->take(10)
                        ->get();
                        // Statistiques des 6 derniers mois
   
// Récupérer les 6 derniers mois (Noms des mois pour les labels)
    $labels = [];
    for ($i = 5; $i >= 0; $i--) {
        $labels[] = now()->subMonths($i)->translatedFormat('M');
    }
//--- AJOUT POUR LES ÉTIQUETTES À RÉCLAMER ---
    $labelsToClaim = \App\Models\ShippingLabel::where('is_generated', true)
                        ->where('is_used', false)
                        ->where('is_refund_processed', true)
                        ->with(['order']) // Pour afficher l'ID de la commande
                        ->get();
    // Initialiser les compteurs à 0 pour éviter les graphiques vides
    $banData = array_fill(0, 6, 0);
    $restrictData = array_fill(0, 6, 0);

    // Extraction des statistiques réelles
    $logs = ActivityLog::select(
            DB::raw('count(*) as total'),
            DB::raw('MONTH(created_at) as month'),
            'action'
        )
        ->where('created_at', '>=', now()->subMonths(6))
        ->groupBy('month', 'action')
        ->get();

    foreach ($logs as $log) {
        // On calcule l'index (0 à 5) basé sur l'écart avec le mois actuel
        $monthDiff = now()->month - $log->month;
        if ($monthDiff < 0) $monthDiff += 12; // Gestion du passage à l'année précédente
        $index = 5 - $monthDiff;

        if ($index >= 0 && $index <= 5) {
            if ($log->action == 'ban') $banData[$index] = $log->total;
            if ($log->action == 'restrict') $restrictData[$index] = $log->total;
        }
    }

    // Pour le camembert (Doughnut) : Total historique
    $totalBans = ActivityLog::where('action', 'ban')->count();
    $totalRestrictions = ActivityLog::where('action', 'restrict')->count();
    return view('admin.dashboard', compact('users','labelsToClaim', 'articles', 'reports', 'messages', 'conversations', 'disputes', 'pendingKycCount', 'pendingHelpRequests', 'totalHelpRequests', 'activityLogs',  'labels', 'banData', 'restrictData', 'totalBans', 'totalRestrictions'));
  }
  public function destroy(User $user)
{
    $user->delete();
    return redirect()->back()->with('success', "L'utilisateur a été supprimé avec succès.");
}
  public function restrict(User $user, Request $request)
  {
    $user->restricted_until = Carbon::now()->addDays(7); // Restreindre pour 7 jours
    $user->save();
    
    $this->logActivity($user->id, 'restrict', 'Restriction automatique de 7 jours');
  // Envoi d'une notification ou d'un email à l'utilisateur peut être ajouté ici
Mail::to($user->email)->send(new UserSanctionMail($user, 'restriction'));
  return redirect()->back()->with('success', 'Utilisateur restreint avec succès.');
  
}
public function unrestrict(User $user, Request $request)
{
    $user->restricted_until = null; // Supprimer la restrictions
    $user->save();
  // Journalisation de la levée de restriction
    $this->logActivity($user->id, 'unrestrict', 'Levée manuelle de la restriction');
  return redirect()->back()->with('success', 'Restriction de l\'utilisateur supprimée avec succès.');
  
}

public function ban(User $user, Request $request)
{
    $user->is_banned = true;
    $user->banned_reason = $request->input('banned_reason');
    $user->restricted_until = null; // Supprimer toute restriction existante
    $user->save();
  $this->logActivity($user->id, 'ban', $user->banned_reason);
// Envoi de l'email
    Mail::to($user->email)->send(new UserSanctionMail($user, 'ban', $user->banned_reason));
    return redirect()->back()->with('success', "L'utilisateur a été banni avec succès.");
}
public function unban(User $user)
{
    $user->is_banned = false;
    $user->save();
// Journalisation de la levée de bannissement
    $this->logActivity($user->id, 'unban', 'Le compte a été réactivé par un administrateur');
    return redirect()->back()->with('success', "L'utilisateur a été débanni avec succès.");   
}
private function logActivity($targetId, $action, $reason = null)
{
    // On vérifie que $targetId est bien un chiffre pour éviter le crash
    if (!is_numeric($targetId)) {
        Log::error("Erreur LogActivity: targetId n'est pas un nombre", ['valeur' => $targetId]);
        return;
    }

    ActivityLog::create([
        'admin_id'  => Auth::id(), 
        'target_id' => $targetId, 
        'action'    => $action,   
        'reason'    => $reason,   
    ]);
}
public function markLabelRecovered(ShippingLabel $label)
{
    
    $label->update([
        'is_refund_processed' => false, 
        'is_used' => true 
    ]);

    return back()->with('success', 'L\'argent de l\'étiquette est marqué comme récupéré.');
}
}