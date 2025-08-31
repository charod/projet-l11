<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;

class KycController extends Controller
{
    // Affiche la page KYC
    public function show()
    {
        $kycVerification = Auth::user()->kycVerification;
        return view('profile.kyc', compact('kycVerification'));
    }

    // Démarre une vérification Didit
    public function startVerification($type = 'custom')
    {
        try {
            $workflowId = config("services.didit.workflows.$type");

            if (!$workflowId) {
                throw new Exception("Workflow Didit non configuré pour $type");
            }

            // Appel à Didit pour créer une session
            $response = Http::withHeaders([
                'X-API-Key' => config('services.didit.key'),
                'Accept' => 'application/json',
            ])->post(config('services.didit.base_url') . '/session', [
                'workflow_id' => $workflowId,
            ]);

            if ($response->failed()) {
                throw new Exception("Erreur Didit : " . $response->body());
            }

            $sessionUrl = $response->json()['url'] ?? null;
            $sessionId = $response->json()['id'] ?? null;

            if (!$sessionUrl) {
                throw new Exception("Didit n'a pas renvoyé d'URL de session.");
            }

            // Mise à jour ou création de l'enregistrement KYC
            Auth::user()->kycVerification()->updateOrCreate(
                ['user_id' => Auth::id()],
                [
                    'status' => 'pending',
                    'didit_session_id' => $sessionId,
                    'workflow_type' => $type,
                ]
            );

            // Redirection vers la session Didit
            return redirect($sessionUrl);

        } catch (Exception $e) {
            return back()->with('error', 'Une erreur est survenue : ' . $e->getMessage());
        }
    }
    public function store(Request $request)
    {
        $request->validate([
            'document_type' => 'required|string|in:cni,passport',
            'document_front' => 'required|file|mimes:jpeg,png,pdf|max:5048',
            'document_back' => 'required_if:document_type,cni|nullable|file|mimes:jpeg,png,pdf|max:5048',
            'selfie_with_document' => 'nullable|file|mimes:jpeg,png,jpg|max:5048',
        ]);

        $user = Auth::user();

        // Stocker les fichiers localement
        $documentFrontPath = $request->file('document_front')->store('kyc/' . $user->id);
        $documentBackPath = $request->hasFile('document_back') 
            ? $request->file('document_back')->store('kyc/' . $user->id) 
            : null;
        $selfiePath = $request->hasFile('selfie_with_document') 
            ? $request->file('selfie_with_document')->store('kyc/' . $user->id) 
            : null;

        // Créer ou mettre à jour l'enregistrement KYC
        $user->kycVerification()->updateOrCreate(
            ['user_id' => $user->id],
            [
                'document_type' => $request->document_type,
                'document_front_path' => $documentFrontPath,
                'document_back_path' => $documentBackPath,
                'selfie_with_document_path' => $selfiePath,
                'status' => 'pending', // initial status
                'rejection_reason' => null,
            ]
        );

        return back()->with('success', 'Vos documents ont été soumis et sont en attente de vérification.');
    }



    // Méthode pour rejeter manuellement un utilisateur (admin)
  
}
