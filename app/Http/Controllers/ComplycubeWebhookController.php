<?php

namespace App\Http\Controllers;

use App\Models\KycVerification;
use Illuminate\Http\Request;

class ComplycubeWebhookController extends Controller
{
    public function handle(Request $request)
    {
        // Validez la requête du webhook pour la sécurité

        $payload = $request->all();
        $caseId = $payload['data']['id'];
        $status = $payload['data']['status'];

        $kycVerification = KycVerification::where('complycube_case_id', $caseId)->first();

        if ($kycVerification) {
            if ($status === 'completed') {
                $kycVerification->status = 'verified';
                $kycVerification->save();
            } else if ($status === 'rejected') {
                $kycVerification->status = 'rejected';
                $kycVerification->save();
            }
        }

        return response()->json(['status' => 'ok']);
    }
}