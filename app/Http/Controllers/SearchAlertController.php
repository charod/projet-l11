<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\SearchAlert;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SearchAlertController extends Controller
{
    public function subscribe(Request $request)
    {
        $request->validate([
            'search_query' => 'required|string|max:255',
            
        ]);
 // Eviter doublons
 $existingAlert = SearchAlert::where('user_id', Auth::id())
            ->where('search_query', $request->input('search_query'))
            ->first();
        if ($existingAlert) {
            return redirect()->back()->with('info', 'Vous êtes déjà abonné aux alertes
    pour cette requête.');
        }

        // Logique pour enregistrer l'alerte de recherche
        SearchAlert::create([
            'user_id' => Auth::id(),
            'search_query' => $request->input('search_query'),
        ]);
        return back()->with('success', 'Vous êtes abonné aux alertes de recherche pour cette requête.');
    
    }
        public function unsubscribe(SearchAlert $alert)
    {
       if ($alert->user_id !== Auth::id()) {
            return redirect()->back()->with('error', 'Vous ne pouvez pas vous désabonner de cette alerte.');
        }
        $alert->delete();
        return back()->with('success', 'Vous êtes désabonné des alertes de recherche pour cette requête.');
    }
      public function index()
      {
        $searchAlerts= Auth::user()->searchAlerts()->latest()->paginate(10);
        return view('search_alerts.index',compact('searchAlerts'));
      }
      
    
}
