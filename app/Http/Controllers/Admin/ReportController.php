<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Report;
use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

class ReportController extends Controller 
{
    public function index()
    {
        $reports = Report::with(['article.user', 'article.photos', 'user'])
                       ->orderBy('created_at', 'desc')
                       ->paginate(10);
        
        return view('admin.reports.index', compact('reports'));
    }

    public function destroy(Report $report)
    {
        $report->delete();
        return redirect()->back()->with('success', 'Le signalement a été supprimé avec succès.');
    }
    
   public function deleteArticle(Article $article)
{
    DB::transaction(function () use ($article) {
        // 1. Détacher les messages (met article_id à NULL)
        $article->messages()->update(['article_id' => null]);
        
        // 2. Supprimer les signalements liés à l'article
        $article->reports()->delete();
        
        // 3. Supprimer les photos liées (si nécessaire)
        $article->photos()->delete();
        
        // 4. Finalement supprimer l'article
        $article->delete();
    });

    return redirect()->route('admin.reports.index')
           ->with('success', "L'article a été supprimé. Les messages ont été conservés.");
}
}