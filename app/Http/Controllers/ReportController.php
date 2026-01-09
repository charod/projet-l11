<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Report;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class ReportController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'article_id' =>  [
                'nullable',
                'exists:articles,id',
                 'required_without_all:echange_id',
            ],
 'echange_id' =>  [
                'nullable',
                'exists:echanges,id',
               'required_without_all:article_id',
            ],
            'reason' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',

        ]); // Déterminer l'ID de l'élément (article ou échange) et le type de colonne
        $itemId = null;
        $itemTypeColumn = null;

        if ($request->has('article_id') && $request->article_id !== null) {
            $itemId = $request->article_id;
            $itemTypeColumn = 'article_id';
        } elseif ($request->has('echange_id') && $request->echange_id !== null) {
            $itemId = $request->echange_id;
            $itemTypeColumn = 'echange_id';
        }

        // Si pour une raison quelconque ni article_id ni echange_id n'est valide (bien que la validation doive l'empêcher)
        if ($itemId === null || $itemTypeColumn === null) {
            return response()->json([
                'success' => false,
                'message' => 'L\'identifiant de l\'article ou de l\'échange est manquant ou invalide.'
            ], 400); // Bad Request
        }
        // Vérifier si l'utilisateur a déjà signalé cet article
      $existingReport = Report::where($itemTypeColumn, $itemId) // CORRECTION ICI : Utiliser la variable dynamique
                                 ->where('user_id', Auth::id())
                                 ->first();

        if ($existingReport) {
            return response()->json([
                'success' => false,
                'message' => 'Vous avez déjà signalé cette annonce.' // Message plus générique
            ], 409); // Code 409 Conflict
        }

        try {
            $report = new Report();
            $report->user_id = Auth::id();
            
            // Assignation conditionnelle des IDs
            if ($itemTypeColumn === 'article_id') {
                $report->article_id = $itemId;
                $report->echange_id = null; // S'assurer que l'autre est null
            } elseif ($itemTypeColumn === 'echange_id') {
                $report->echange_id = $itemId;
                $report->article_id = null; // S'assurer que l'autre est null
            }
            // Le status par défaut 'pending' sera géré par la migration et le modèle.

            $report->reason = $request->reason;
            $report->description = $request->description;
            $report->save();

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