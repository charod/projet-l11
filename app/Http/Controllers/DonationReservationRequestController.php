<?php

namespace App\Http\Controllers;

use App\Enums\ArticleStatus;
use App\Models\DonationReservationsRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DonationReservationRequestController extends Controller
{
    public function accept(DonationReservationsRequest $request)
    {
        $donation = $request->donation;

        if (!$donation) {
            return response()->json(['error' => 'Le don n\'existe plus.'], 404);
        }

        if (Auth::id() !== $donation->user_id) {
            return response()->json(['error' => 'Action non autorisée.'], 403);
        }

        if ($request->status !== 'pending') {
            return response()->json(['error' => 'Cette demande n\'est plus en attente.'], 400);
        }

        if ($request->isExpired()) {
            $request->expireRequest();
            return response()->json(['error' => 'Le délai pour accepter cette demande a expiré.'], 400);
        }

        // Accepter la demande
        $request->update(['status' => 'accepted']);

        // Mettre le don en réservé
        $donation->update([
            'status' => ArticleStatus::RESERVED,
            'reserved_by' => $request->user_id,
            'reserved_at' => now(),
        ]);

        // Rejeter les autres demandes
        $donation->donationReservationsRequests()
            ->where('status', 'pending')
            ->where('id', '!=', $request->id)
            ->update(['status' => 'rejected']);

        return response()->json([
            'success' => true,
            'message' => 'Demande acceptée avec succès !'
        ]);
    }

    public function reject(DonationReservationsRequest $request)
    {
        $donation = $request->donation;

        if (!$donation) {
            return response()->json(['error' => 'Le don n\'existe plus.'], 404);
        }

        if (Auth::id() !== $donation->user_id) {
            return response()->json(['error' => 'Action non autorisée.'], 403);
        }

        if ($request->status !== 'pending') {
            return response()->json(['error' => 'Cette demande n\'est plus en attente.'], 400);
        }

        $request->update([
            'status' => 'rejected',
            'reserved_at' => null,
            'reserved_by' => null,
        ]);

        // Si plus de demandes pending → remettre en AVAILABLE
        if (!$donation->donationReservationsRequests()->where('status', 'pending')->exists()) {
            $donation->update(['status' => ArticleStatus::AVAILABLE]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Demande refusée avec succès.'
        ]);
    }
}