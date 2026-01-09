<?php

namespace App\Http\Controllers;

use App\Models\Echange;
use App\Models\Reservation; // La table des réservations finales
use App\Models\ReservationRequest; // La nouvelle table de demande
use App\Enums\EchangeStatus;
use App\Enums\ReservationRequestStatus;
use App\Enums\ReservationStatus;
use App\Models\Message; // Pour envoyer des messages de notification
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ReservationRequestController extends Controller
{
   

     public function store(Request $request, Echange $echange)
    {
        // ... (Vérifications préliminaires comme avant) ...
        $requester = Auth::user();
        $owner = $echange->user;

        if ($requester->id === $owner->id) {
            return back()->withErrors(['error' => 'Vous ne pouvez pas demander la réservation de votre propre article.']);
        }

        if ($echange->status !== EchangeStatus::AVAILABLE) {
            return back()->withErrors(['error' => 'Cet article n\'est pas disponible pour la réservation.']);
        }

        if (ReservationRequest::where('echange_id', $echange->id)
                             ->where('requester_id', $requester->id)
                             ->where('status', ReservationRequestStatus::PENDING)
                             ->exists()) {
            return back()->withErrors(['error' => 'Vous avez déjà une demande de réservation en attente pour cet article.']);
        }

        $request->validate([
            'message' => 'nullable|string|max:1000',
        ]);

        DB::beginTransaction();
        try {
            // *** CORRECTION ICI ***
            // Appelez la méthode mise à jour sur l'objet User du propriétaire
            // en lui passant le demandeur ET l'objet Echange.
            $conversation = $owner->getOrCreateConversationWith($requester, $echange);

            if (!$conversation) {
                // Cela ne devrait pas arriver si la méthode User::getOrCreateConversationWith retourne toujours une Conversation
                throw new \Exception('Impossible de créer ou récupérer la conversation d\'échange.');
            }

            // ... (Reste de votre logique pour créer ReservationRequest et Message) ...
            $reservationRequest = ReservationRequest::create([
                'echange_id'      => $echange->id,
                'requester_id'    => $requester->id,
                'owner_id'        => $owner->id,
                'conversation_id' => $conversation->id,
                'message'         => $request->input('message'),
                'status'          => ReservationRequestStatus::PENDING,
            ]);

            $messageContent = 'Demande de réservation pour votre article "' . $echange->name . '".';
            if ($request->input('message')) {
                $messageContent .= ' Message joint : "' . $request->input('message') . '".';
            }

            Message::create([
                'conversation_id' => $conversation->id,
                'sender_id'       => $requester->id,
                'recipient_id'    => $owner->id,
                'echange_id'      => $echange->id, // Lier le message à l'échange aussi
                'content'         => $messageContent,
                'read'            => false,
            ]);

            DB::commit();

            return redirect()->route('messages.show_exchange_conversation', $conversation->id)
                             ->with('success', 'Votre demande de réservation a été envoyée au propriétaire et une conversation spécifique à l\'échange a été initiée.');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("Erreur lors de l'envoi de la demande de réservation pour article {$echange->id}: " . $e->getMessage(), ['exception' => $e]);
            return back()->withErrors(['error' => 'Une erreur est survenue lors de l\'envoi de votre demande de réservation.']);
        }
    }
 
    public function accept(ReservationRequest $reservationRequest)
    {
        // Vérifier que l'utilisateur connecté est le propriétaire de l'article
        if (Auth::id() !== $reservationRequest->echange->user_id) {
            abort(403, 'Vous n\'êtes pas autorisé à accepter cette demande.');
        }

        // Vérifier que la demande est en attente
        if ($reservationRequest->status !== ReservationRequestStatus::PENDING) {
            return back()->withErrors(['error' => 'Cette demande de réservation n\'est plus en attente.']);
        }

        DB::beginTransaction();
        try {
            // Marquer la demande comme ACCEPTÉE
            $reservationRequest->status = ReservationRequestStatus::ACCEPTED;
            $reservationRequest->save();

            $expiresAt = now()->addHours(336);

            Reservation::create([
                'echange_id'       => $reservationRequest->echange_id,
                'user_id'          => $reservationRequest->requester_id, // L'utilisateur qui a demandé la réservation
                'offre_echange_id' => null, // Pas d'offre d'échange ici
                'reserved_at'      => now(),
                'expires_at'       => $expiresAt,
                'notes'            => 'Réservation directe acceptée suite à la demande #' . $reservationRequest->id,
            ]);

            // Marquer l'article comme réservé
            $echange = $reservationRequest->echange;
            $echange->status = EchangeStatus::RESERVED;
            $echange->save();

            // Refuser toutes les autres demandes de réservation PENDING pour cet article
            ReservationRequest::where('echange_id', $echange->id)
                                ->where('id', '!=', $reservationRequest->id)
                                ->where('status', ReservationRequestStatus::PENDING)
                                ->update(['status' => ReservationRequestStatus::REJECTED]);

            // Envoyer une notification au demandeur
           $conversation = Auth::user()->getOrCreateConversationWith(
                $reservationRequest->requester,
                $echange // Lier la conversation à l'échange
            );

            // Envoyer une notification au demandeur
            Message::create([
                'conversation_id' => $conversation->id, // Utiliser l'objet Conversation obtenu
                'sender_id'       => Auth::id(),
                'recipient_id'    => $reservationRequest->requester_id,
                'echange_id'      => $echange->id, // Lier le message à l'échange
                'content'         => 'Votre demande de réservation pour "' . $echange->name . '" a été acceptée. Vous avez 48h pour finaliser l\'échange.',
                'read'            => false,
            ]);

            DB::commit();
            return back()->with('success', 'La demande de réservation a été acceptée et l\'article est maintenant réservé.');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("Erreur lors de l'acceptation de la demande de réservation {$reservationRequest->id}: " . $e->getMessage(), ['exception' => $e]);
            return back()->withErrors(['error' => 'Une erreur est survenue lors de l\'acceptation de la demande.']);
        }
    }

    // Le propriétaire rejette la demande de réservation
    public function reject(ReservationRequest $reservationRequest)
    {
        // Vérifier que l'utilisateur connecté est le propriétaire de l'article
        if (Auth::id() !== $reservationRequest->echange->user_id) {
            abort(403, 'Vous n\'êtes pas autorisé à refuser cette demande.');
        }

        // Vérifier que la demande est en attente
        if ($reservationRequest->status !== ReservationRequestStatus::PENDING) {
            return back()->withErrors(['error' => 'Cette demande de réservation n\'est plus en attente.']);
        }

        DB::beginTransaction();
        try {
            // Marquer la demande comme REJETÉE
            $reservationRequest->status = ReservationRequestStatus::REJECTED;
            $reservationRequest->save();

            // Envoyer une notification au demandeur
            Message::create([
                'conversation_id' => $reservationRequest->echange->getOrCreateConversationWith($reservationRequest->requester)->id,
                'sender_id'       => Auth::id(),
                'recipient_id'    => $reservationRequest->requester_id,
                'content'         => 'Votre demande de réservation pour "' . $reservationRequest->echange->name . '" a été refusée.',
                'read'            => false,
            ]);

            DB::commit();
            return back()->with('success', 'La demande de réservation a été refusée.');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("Erreur lors du refus de la demande de réservation {$reservationRequest->id}: " . $e->getMessage(), ['exception' => $e]);
            return back()->withErrors(['error' => 'Une erreur est survenue lors du refus de la demande.']);
        }
    }
       public function confirmReservationTransaction(Request $request, Reservation $reservation)
    {
        $articleOwnerId = $reservation->echange->user_id;
        $requesterId = $reservation->user_id; // Le user_id de la réservation est le demandeur

        if (Auth::id() !== $requesterId && Auth::id() !== $articleOwnerId) {
            abort(403, 'Vous n\'êtes pas autorisé à confirmer cette transaction de réservation.');
        }

        // Vérifier que la réservation est active
        if ($reservation->status !== ReservationStatus::ACTIVE->value || $reservation->echange->status !== EchangeStatus::RESERVED) {
            return back()->withErrors(['error' => 'Cette réservation n\'est pas active ou l\'article n\'est pas réservé pour être confirmée.']);
        }

        DB::beginTransaction();
        try {
            if (Auth::id() === $articleOwnerId) {
                // Le propriétaire confirme
                if ($reservation->owner_confirmed_at) {
                    DB::rollBack();
                    return back()->withErrors(['error' => 'Le propriétaire a déjà confirmé cette réservation.']);
                }
                $reservation->owner_confirmed_at = now();
            } elseif (Auth::id() === $requesterId) {
                // Le demandeur confirme
                if ($reservation->requester_confirmed_at) {
                    DB::rollBack();
                    return back()->withErrors(['error' => 'Le demandeur a déjà confirmé cette réservation.']);
                }
                $reservation->requester_confirmed_at = now();
            }
            $reservation->save(); // Sauvegarder la confirmation

            Log::info('Confirmation enregistrée pour la réservation ID: ' . $reservation->id . ' par l\'utilisateur ID: ' . Auth::id());

            // Vérifier si les deux parties ont confirmé
            if ($reservation->owner_confirmed_at && $reservation->requester_confirmed_at) {
                $articleConcerne = $reservation->echange;
                if ($articleConcerne) {
                    $articleConcerne->status = EchangeStatus::SOLD; // Ou EXCHANGED si c'est un échange
                    $articleConcerne->completed_at = now(); // Marquer la date de complétion
                    $articleConcerne->save();
                    Log::info('Réservation ID: ' . $reservation->id . ' finalisée. Article ID ' . $articleConcerne->id . ' mis à jour à SOLD.');
                }
                // Marquer la réservation comme complétée
                $reservation->status = ReservationStatus::COMPLETED->value;
                $reservation->save();

                // Envoyer un message dans la conversation
                $conversation = \App\Models\Conversation::between($requesterId, $articleOwnerId)->first();
                if ($conversation) {
                    Message::create([
                        'conversation_id' => $conversation->id,
                        'sender_id' => Auth::id(),
                        'recipient_id' => (Auth::id() === $requesterId) ? $articleOwnerId : $requesterId,
                        'content' => 'La transaction de réservation pour l\'article "' . $articleConcerne->titre . '" a été finalisée et confirmée par les deux parties !',
                        'read' => false,
                    ]);
                }

                DB::commit();
                return back()->with('success', 'Transaction de réservation confirmée et finalisée avec succès ! L\'article est maintenant marqué comme vendu.');

            } else {
                DB::commit();
                return back()->with('success', 'Votre confirmation a été enregistrée. En attente de la confirmation de l\'autre partie.');
            }

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Erreur lors de la confirmation de la transaction de réservation: ' . $e->getMessage(), ['exception' => $e]);
            return back()->with('error', 'Une erreur est survenue lors de la confirmation de la transaction de réservation.');
        }
    }

    public function cancelReservationTransaction(Request $request, Reservation $reservation)
    {
        $articleOwnerId = $reservation->echange->user_id;
        $requesterId = $reservation->user_id;

        if (Auth::id() !== $requesterId && Auth::id() !== $articleOwnerId) {
            abort(403, 'Vous n\'êtes pas autorisé à annuler cette réservation.');
        }

        if ($reservation->status !== ReservationStatus::ACTIVE->value || $reservation->echange->status !== EchangeStatus::RESERVED) {
            return back()->withErrors(['error' => 'Cette réservation ne peut pas être annulée car elle n\'est pas active ou l\'article n\'est pas réservé.']);
        }

        DB::beginTransaction();
        try {
            $reservation->status = ReservationStatus::CANCELLED->value;
            $reservation->cancelled_at = now();
            // Réinitialiser les confirmations en cas d'annulation
            $reservation->owner_confirmed_at = null;
            $reservation->requester_confirmed_at = null;
            $reservation->save();

            $articleConcerne = $reservation->echange;
            if ($articleConcerne) {
                $articleConcerne->status = EchangeStatus::AVAILABLE;
                $articleConcerne->save();
                Log::info('Réservation ID: ' . $reservation->id . ' annulée. Article ID ' . $articleConcerne->id . ' mis à jour à AVAILABLE.');
            }

            // Envoyer un message à l'autre partie
            $otherPartyId = (Auth::id() === $requesterId) ? $articleOwnerId : $requesterId;
            $conversation = \App\Models\Conversation::between($requesterId, $articleOwnerId)->first();
            if ($conversation) {
                Message::create([
                    'conversation_id' => $conversation->id,
                    'sender_id' => Auth::id(),
                    'recipient_id' => $otherPartyId,
                    'content' => 'La réservation pour l\'article "' . $articleConcerne->titre . '" a été annulée par ' . Auth::user()->name . '.',
                    'read' => false,
                ]);
            }

            DB::commit();
            return back()->with('success', 'Réservation annulée avec succès. L\'article est de nouveau disponible.');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Erreur lors de l\'annulation de la transaction de réservation: ' . $e->getMessage(), ['exception' => $e]);
            return back()->with('error', 'Une erreur est survenue lors de l\'annulation de la transaction de réservation.');
        }
    }
}