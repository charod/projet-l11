<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Report;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReportController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'article_id' => 'required|exists:articles,id',
            'reason' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
        ]);

        // Vérifier si l'utilisateur a déjà signalé cet article
        $existingReport = Report::where('article_id', $request->article_id)
                                ->where('user_id', Auth::id())
                                ->first();

        if ($existingReport) {
            // Retourner une réponse JSON en cas d'erreur (conflit)
            return response()->json([
                'success' => false,
                'message' => 'Vous avez déjà signalé cet article.'
            ], 409); // Code 409 Conflict
        }

        try {
            // Créer le signalement
            $report = new Report();
            $report->user_id = Auth::id();
            $report->article_id = $request->article_id;
            $report->reason = $request->reason;
            $report->description = $request->description;
            $report->save();

            // Retourner une réponse JSON en cas de succès
            // C'est la partie CRUCIALE pour votre frontend AJAX
            return response()->json([
                'success' => true,
                'message' => 'Signalement créé avec succès.'
            ], 201); // Code 201 Created
        } catch (\Exception $e) {
            // Gérer toute autre erreur serveur
            return response()->json([
                'success' => false,
                'message' => 'Une erreur est survenue lors de l\'enregistrement du signalement.',
                'error_details' => $e->getMessage() // Optionnel: pour le débogage
            ], 500); // Code 500 Internal Server Error
        }
    }
}