<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KycVerification;
use Illuminate\Http\Request;

class KycAdminController extends Controller
{
  
  public function index()
    {
        // Récupérer les demandes de vérification en attente
        $manualVerifications = KycVerification::where('status', 'pending','in_review')
                                             ->with('user') // Chargez l'utilisateur associé
                                             ->latest()
                                             ->paginate(10); // Pagination pour une meilleure performance

        return view('admin.kyc.index', compact('manualVerifications'));
    }
public function approve(Request $request)
{
    $kyc = KycVerification::find($request->id);
    if (!$kyc) {
        return back()->with('error', 'Vérification KYC introuvable.');
    }

    // Mettre à jour le statut du KYC
    $kyc->status = 'verified';
    $kyc->rejection_reason = null;
    $kyc->save();

    // Mettre à jour le statut de l'utilisateur
    $kyc->user->is_kyc_verified = true;
    $kyc->user->save();

    return back()->with('success', 'KYC approuvé avec succès.');
}
  public function reject(Request $request){
    $validated=$request->validate([
        'rejection_reason'=>'required|string|max:255',
   
    ]);
    $kyc = KycVerification::find($request->id);
    $kyc->status='rejected';
    $kyc->rejection_reason=$request->rejection_reason;
    $kyc->save();
    return back()->with('success', 'KYC rejeté avec succès.');
  }
}

