<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\KycVerification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class TiigWebhookController extends Controller
{
  public function handle(Request $request)
    {
        Log::info('Webhook Didit reçu :', $request->all());

        $verificationId = $request->input('data.verification_id');
        $status = $request->input('data.status');

        if (!$verificationId || !$status) {
            return response()->json(['error' => 'Payload invalide'], 400);
        }

        $kycVerification = KycVerification::where('didit_verification_id', $verificationId)->first();

        if ($kycVerification) {
            if ($status === 'approved') {
                $kycVerification->status = 'verified';
            } elseif ($status === 'rejected') {
                $kycVerification->status = 'rejected';
            } else {
                $kycVerification->status = $status;
            }
            $kycVerification->save();
        }

        return response()->json(['status' => 'ok']);
    }
}