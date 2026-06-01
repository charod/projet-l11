<?php

namespace App\Http\Controllers;

use App\Enums\ArticleStatus;
use App\Models\Donation;
use App\Models\DonationReservationsRequest;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class DonationReservationRequestController extends Controller
{
    public function store(Donation $donation)
    {
        if ($donation->status === ArticleStatus::GIVEN) {
            return response()->json(['error' => 'Ce don a déjà été donné.'], 400);
        }

        if (Auth::id() === $donation->user_id) {
            return response()->json(['error' => 'Vous ne pouvez pas réserver votre propre don.'], 400);
        }

        $userId = Auth::id();
        $message = '';

        $existingRequest = DonationReservationsRequest::where('donation_id', $donation->id)
            ->where('user_id', $userId)
            ->first();

        if ($existingRequest) {
            if (in_array($existingRequest->status, ['pending', 'accepted'], true)) {
                return response()->json(['error' => 'Vous avez déjà une demande en cours pour ce don.'], 400);
            }

            $existingRequest->update([
                'status' => 'pending',
                'requested_at' => Carbon::now(), // 24h à partir de maintenant
                'accepted_at' => null,
            ]);

            $requestModel = $existingRequest;
            $message = 'Votre demande précédente a été réactivée.';
        } else {
            $requestModel = DonationReservationsRequest::create([
                'donation_id' => $donation->id,
                'user_id' => $userId,
                'status' => 'pending',
                'requested_at' => Carbon::now(), // deadline implicite = requested_at + 24h
            ]);
            $message = 'Votre demande de réservation a été ajoutée à la file d\'attente !';
        }

        if ($donation->status === ArticleStatus::AVAILABLE) {
            $donation->update(['status' => ArticleStatus::PENDING]);
        }

        Log::info('Demande de réservation (don) créée/réactivée.', [
            'request_id' => $requestModel->id,
            'user_id' => $userId,
            'donation_id' => $donation->id,
            'requested_at' => $requestModel->requested_at,
        ]);

        if (request()->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => $message,
                'expires_at' => optional($requestModel->requested_at)->addHours(24)?->toIso8601String(),
            ]);
        }

        return redirect()
            ->back()
            ->with('success', $message);
    }

    public function accept(DonationReservationsRequest $reservationRequest)
    {
        $donation = $reservationRequest->donation;

        if (!$donation) {
            return response()->json(['error' => 'Le don n\'existe plus.'], 404);
        }

        if (Auth::id() !== $donation->user_id) {
            return response()->json(['error' => 'Action non autorisée.'], 403);
        }

        if ($reservationRequest->status !== 'pending') {
            return response()->json(['error' => 'Cette demande n\'est plus en attente.'], 400);
        }

        if ($reservationRequest->isExpired()) {
            $reservationRequest->expireRequest();
            return response()->json(['error' => 'Le délai pour accepter cette demande a expiré.'], 400);
        }

        // Accepter la demande
        $reservationRequest->update([
            'status' => 'accepted',
            'accepted_at' => now(),
        ]);

        // Mettre le don en réservé
        $donation->update([
            'status' => ArticleStatus::RESERVED,
            'reserved_by' => $reservationRequest->user_id,
            'reserved_at' => now(),
        ]);

        // Rejeter les autres demandes
        $donation->donationReservationsRequests()
            ->where('status', 'pending')
            ->where('id', '!=', $reservationRequest->id)
            ->update(['status' => 'rejected']);

        if (request()->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Demande acceptée avec succès !'
            ]);
        }

        return redirect()
            ->back()
            ->with('success', 'Demande acceptée avec succès !');
    }

    public function reject(DonationReservationsRequest $reservationRequest)
    {
        $donation = $reservationRequest->donation;

        if (!$donation) {
            return response()->json(['error' => 'Le don n\'existe plus.'], 404);
        }

        if (Auth::id() !== $donation->user_id) {
            return response()->json(['error' => 'Action non autorisée.'], 403);
        }

        if ($reservationRequest->status !== 'pending') {
            return response()->json(['error' => 'Cette demande n\'est plus en attente.'], 400);
        }

        $reservationRequest->update([
            'status' => 'rejected',
            'accepted_at' => null,
        ]);

        // Si plus de demandes pending → remettre en AVAILABLE
        if (!$donation->donationReservationsRequests()->where('status', 'pending')->exists()) {
            $donation->update(['status' => ArticleStatus::AVAILABLE]);
        }

        if (request()->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Demande refusée avec succès.'
            ]);
        }

        return redirect()
            ->back()
            ->with('success', 'Demande refusée avec succès.');
    }
}