<?php

namespace App\Http\Controllers;

use App\Enums\EchangeStatus;
use App\Enums\OffreEchangeStatus;
use App\Models\Message;
use App\Models\OffreEchange;
use App\Models\Reservation;
use App\Models\ReservationConfirmation; // N'oubliez pas d'importer
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class EchangeFinalisationController extends Controller
{
    public function confirm(OffreEchange $offreEchange)
    {
        // Vérifier que l'utilisateur est bien impliqué dans cette offre
        if (Auth::id() !== $offreEchange->proposeur_id && Auth::id() !== $offreEchange->receveur_id) {
            abort(403, 'Vous n\'êtes pas autorisé à confirmer cet échange.');
        }

        // Vérifier que l'offre est bien acceptée
        if ($offreEchange->status !== OffreEchangeStatus::ACCEPTED) {
            return back()->withErrors(['error' => 'Cette offre n\'est pas dans un état "accepté" pour être confirmée.']);
        }

        // Vérifier si l'utilisateur a déjà confirmé
        if (ReservationConfirmation::where('offre_echange_id', $offreEchange->id)->where('user_id', Auth::id())->exists()) {
            return back()->withErrors(['error' => 'Vous avez déjà confirmé cet échange.']);
        }

        DB::beginTransaction();
        try {
            // Enregistrer la confirmation de l'utilisateur
            ReservationConfirmation::create([
                'offre_echange_id' => $offreEchange->id,
                'user_id' => Auth::id(),
             'receveur_id'      => (Auth::id() === $offreEchange->proposeur_id) 
                            ? $offreEchange->receveur_id 
                            : $offreEchange->proposeur_id,
            'status' => 'confirmed',
                'confirmed_at' => now(),
            ]);

            Log::info('Confirmation enregistrée pour l\'offre d\'échange ID: ' . $offreEchange->id . ' par l\'utilisateur ID: ' . Auth::id());

            // Vérifier si les deux parties ont confirmé
            $proposeurConfirmed = ReservationConfirmation::where('offre_echange_id', $offreEchange->id)
                                ->where('user_id', $offreEchange->proposeur_id)
                                ->exists();
            $receveurConfirmed = ReservationConfirmation::where('offre_echange_id', $offreEchange->id)
                               ->where('user_id', $offreEchange->receveur_id)
                               ->exists();

            if ($proposeurConfirmed && $receveurConfirmed) {
                // Les deux parties ont confirmé, finaliser l'échange

                $articleCible = $offreEchange->echangeCible;
                $articlePropose = $offreEchange->echangePropose;

                // --- Transfert de propriété ---
                if ($articlePropose && $articleCible) {
                    $originalOwnerPropose = $articlePropose->user_id; // Le proposeur de l'offre
                    $originalOwnerCible = $articleCible->user_id;     // Le receveur de l'offre

                    $articlePropose->user_id = $originalOwnerCible; // L'article du proposeur va au receveur
                    $articlePropose->save();

                    $articleCible->user_id = $originalOwnerPropose; // L'article du receveur va au proposeur
                    $articleCible->save();

                    // Marquer les articles comme ÉCHANGÉS
                    $articlePropose->status = EchangeStatus::COMPLETED; // Ou SOLD, selon votre enum
                    $articlePropose->save();
                    $articleCible->status = EchangeStatus::COMPLETED; // Ou SOLD
                    $articleCible->save();

                    Log::info('Échange finalisé pour l\'offre ID: ' . $offreEchange->id . '. Articles ID ' . $articlePropose->id . ' et ' . $articleCible->id . ' mis à jour.');
                } elseif ($articleCible) {
                    // Cas où seul l'article cible est un article BDD (ex: article proposé hors BDD)
                    $originalOwnerCible = $articleCible->user_id;

                    $articleCible->user_id = $offreEchange->proposeur_id; // L'article cible va au proposeur
                    $articleCible->save();

                    $articleCible->status = EchangeStatus::COMPLETED; // Ou SOLD
                    $articleCible->save();
                    Log::info('Échange finalisé (article cible) pour l\'offre ID: ' . $offreEchange->id . '. Article ID ' . $articleCible->id . ' mis à jour.');
                }
                // Si l'article proposé était hors BDD, il n'y a pas d'objet Echange à mettre à jour.

                // Supprimer les réservations associées à cette offre
                Reservation::where('offre_echange_id', $offreEchange->id)->delete();
                Log::info('Réservations supprimées pour l\'offre ID: ' . $offreEchange->id . ' après confirmation finale.');

                // Marquer l'offre comme COMPLETED ou ARCHIVED si vous avez un tel statut
                // Pour l'instant, on la laisse en ACCEPTED. Le statut EXCHANGED/SOLD des articles est la finalité.

                // Envoyer un message de finalisation
                Message::create([
                    'conversation_id' => $offreEchange->conversation_id,
                    'sender_id' => Auth::id(), // Celui qui confirme en dernier
                    'recipient_id' => (Auth::id() === $offreEchange->proposeur_id) ? $offreEchange->receveur_id : $offreEchange->proposeur_id,
                    'content' => 'L\'échange pour les articles a été finalisé et confirmé par les deux parties !',
                    'read' => false,
                ]);

                DB::commit();
                return back()->with('success', 'Échange confirmé et finalisé avec succès !');

            } else {
                DB::commit();
                return back()->with('success', 'Votre confirmation a été enregistrée. En attente de l\'autre partie.');
            }

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Erreur lors de la confirmation de l\'échange: ' . $e->getMessage(), ['exception' => $e]);
            return back()->with('error', 'Une erreur est survenue lors de la confirmation de l\'échange.');
        }
    }

    public function cancelReservation(OffreEchange $offreEchange)
    {
        // Vérifier que l'utilisateur est bien impliqué dans cette offre
        if (Auth::id() !== $offreEchange->proposeur_id && Auth::id() !== $offreEchange->receveur_id) {
            abort(403, 'Vous n\'êtes pas autorisé à annuler cette réservation.');
        }

        // Vérifier que l'offre est bien acceptée
        if ($offreEchange->status !== OffreEchangeStatus::ACCEPTED) {
            return back()->withErrors(['error' => 'Cette offre n\'est pas dans un état "accepté" pour être annulée.']);
        }

        DB::beginTransaction();
        try {
            // Mettre l'offre en REJECTED
            $offreEchange->status = OffreEchangeStatus::REJECTED;
            $offreEchange->save();

            // Rendre les articles disponibles (si réservés)
            $reservations = Reservation::where('offre_echange_id', $offreEchange->id)->get();
            foreach ($reservations as $reservation) {
                $echange = $reservation->echange;
                if ($echange && $echange->status === EchangeStatus::RESERVED) {
                    $echange->status = EchangeStatus::AVAILABLE;
                    $echange->save();
                }
                $reservation->delete(); // Supprimer la réservation
            }
            
            // Supprimer les confirmations s'il y en avait
            ReservationConfirmation::where('offre_echange_id', $offreEchange->id)->delete();

            // Envoyer un message d'annulation
            Message::create([
                'conversation_id' => $offreEchange->conversation_id,
                'sender_id' => Auth::id(),
                'recipient_id' => (Auth::id() === $offreEchange->proposeur_id) ? $offreEchange->receveur_id : $offreEchange->proposeur_id,
                'content' => 'La réservation pour les articles a été annulée par l\'une des parties.',
                'read' => false,
            ]);

            DB::commit();
            return back()->with('success', 'La réservation a été annulée et les articles sont de nouveau disponibles.');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Erreur lors de l\'annulation de la réservation: ' . $e->getMessage(), ['exception' => $e]);
            return back()->with('error', 'Une erreur est survenue lors de l\'annulation de la réservation.');
        }
    }
}