<?php


namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\Models\Echange;
use App\Models\Avis;
use App\Models\Reservation;
use App\Models\OffreEchange; // <-- AJOUTÉ
use App\Enums\EchangeStatus;
use App\Enums\ReservationStatus;

class ProcessAutomaticAvis implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct()
    {
        //
    }

    public function handle(): void
    {
        $echangesToReview = Echange::where('status', EchangeStatus::SOLD)
            ->whereNotNull('completed_at')
            ->where('completed_at', '<=', now()->subDays(3))
            ->with(['user', 'reservations' => function($query) {
                $query->where('status', ReservationStatus::COMPLETED);
            }])
            ->get();

        foreach ($echangesToReview as $echange) {
            $owner = $echange->user; // Propriétaire de l'échange (article)
            
            $requester = null;
            $otherParty = null; // Nous allons utiliser otherParty pour généraliser

            // Tenter de trouver la ou les réservations finalisées pour cet échange
            $completedReservations = $echange->reservations->filter(fn($res) => $res->status === ReservationStatus::COMPLETED->value);

            if ($completedReservations->isEmpty()) {
                continue; // Pas de réservation complétée trouvée, on passe
            }

            // Cas 1 : Réservation directe (offre_echange_id est null)
            if ($completedReservations->count() === 1 && is_null($completedReservations->first()->offre_echange_id)) {
                $finalReservation = $completedReservations->first();
                $requester = $finalReservation->user;
                $otherParty = $requester; // L'autre partie est le demandeur direct
            } 
            // Cas 2 : Échange via offre_echange_id
            elseif ($completedReservations->first()->offre_echange_id) {
                $offreEchangeId = $completedReservations->first()->offre_echange_id;
                $offreEchange = OffreEchange::find($offreEchangeId);

                if (!$offreEchange) {
                    continue; // Offre d'échange introuvable, on passe
                }

                // Pour un échange, les deux parties sont le proposeur et le receveur de l'offre
                // On doit déterminer laquelle est l'owner de l'echange actuel
                if ($owner->id === $offreEchange->receveur_id) { // Si l'owner de l'echange est le receveur de l'offre
                    $otherParty = $offreEchange->proposeur;
                } elseif ($owner->id === $offreEchange->proposeur_id) { // Si l'owner de l'echange est le proposeur de l'offre
                    $otherParty = $offreEchange->receveur;
                } else {
                    // C'est un cas où l'echange n'est pas directement la cible ou la source de l'offre
                    // (peut arriver si vous avez un echange_propose qui n'est pas en bdd par exemple)
                    continue;
                }
            } else {
                continue; // Cas non géré ou plusieurs réservations sans offre_echange_id
            }


            if (!$owner || !$otherParty || $owner->id === $otherParty->id) {
                continue;
            }

            $defaultNote = 5;
            $defaultComment = "Avis automatique laissé suite à la finalisation de l'échange.";

            // Créer un avis de l'owner vers l'otherParty
            if (!Avis::where('author_id', $owner->id)
                    ->where('user_id', $otherParty->id)
                    ->where('echange_id', $echange->id)
                    ->exists()) {
                Avis::create([
                    'author_id' => $owner->id,
                    'user_id' => $otherParty->id,
                    'echange_id' => $echange->id,
                    'note' => $defaultNote,
                    'comment' => $defaultComment,
                ]);
            }

            // Créer un avis de l'otherParty vers l'owner
            if (!Avis::where('author_id', $otherParty->id)
                    ->where('user_id', $owner->id)
                    ->where('echange_id', $echange->id)
                    ->exists()) {
                Avis::create([
                    'author_id' => $otherParty->id,
                    'user_id' => $owner->id,
                    'echange_id' => $echange->id,
                    'note' => $defaultNote,
                    'comment' => $defaultComment,
                ]);
            }
        }
    }
}