<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Report;
use App\Models\Article;
use App\Models\Echange;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ReportController extends Controller 
{
    public function index()
    {
        $reports = Report::with(['user'])
                         ->with(['article.user', 'article.photos']) // Charger l'article si article_id n'est pas null
                       
                         ->orderBy('status', 'asc') // Afficher les "pending" en premier
                         ->orderBy('created_at', 'desc')
                         ->paginate(10);
        
        return view('admin.reports.index', compact('reports'));
    }
       public function updateStatus(Request $request, Report $report)
    {
        $request->validate([
            'status' => ['required', 'string', Rule::in([
                Report::STATUS_PENDING,
                Report::STATUS_IN_REVIEW,
                Report::STATUS_RESOLVED,
                Report::STATUS_DISMISSED,
                Report::STATUS_ACTION_TAKEN,
            ])],
        ]);

        $report->status = $request->status;
        $report->save();

        return redirect()->back()->with('success', 'Le statut du signalement a été mis à jour.');
    }

    public function destroy(Report $report)
    {
        $report->delete();
        return redirect()->back()->with('success', 'Le signalement a été supprimé avec succès.');
    }
    
    /**
     * Supprime un Article signalé et ses dépendances.
     */
    public function deleteArticle(Article $article)
    {
        DB::transaction(function () use ($article) {
          if (method_exists($article, 'messages')) {
                $article->messages()->update(['article_id' => null]);
            }
            
           
            if (method_exists($article, 'reports')) {
                $article->reports()->update(['status' => Report::STATUS_ACTION_TAKEN]);
            }
            
            // 3. Supprimer les photos liées (si nécessaire)
            if (method_exists($article, 'photos')) {
                foreach ($article->photos as $photo) {
                    // Supprimer le fichier physique si vous le stockez sur disque
                    Storage::delete($photo->path); // Exemple, nécessite use Illuminate\Support\Facades\Storage;
                    $photo->delete(); // Supprimer l'entrée de la BDD
                }
            }
            
            // 4. Finalement supprimer l'article
            $article->delete();
        });

        return redirect()->route('admin.reports.index')
                         ->with('success', "L'article a été supprimé et les signalements associés ont été mis à jour.");
    }

    /**
     * Supprime un Echange signalé et ses dépendances.
     * NOUVEAU: Méthode pour gérer la suppression d'échanges.
     */
    public function deleteEchange(Echange $echange)
    {
     
        DB::transaction(function () use ($echange) {
             if (method_exists($echange, 'reports')) {
                $echange->reports()->update(['status' => Report::STATUS_ACTION_TAKEN]);
            }
            
            // 3. Finalement supprimer l'échange
            $echange->delete();
        });

        return redirect()->route('admin.reports.index')
                         ->with('success', "L'échange a été supprimé et les signalements associés ont été mis à jour.");
    }
}