<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Reservation;
use App\Models\OffreEchange;
use App\Enums\EchangeStatus;
use App\Enums\OffreEchangeStatus;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class CheckExpiredReservations extends Command
{
    protected $signature = 'reservations:check-expired';
    protected $description = 'Checks for expired reservations and updates item statuses.';

    public function handle()
    {
        Log::info('Démarrage de la vérification des réservations expirées.');

        // Récupérer les réservations expirées qui ne sont pas encore confirmées
        $expiredReservations = Reservation::where('expires_at', '<', now())
                                        ->whereHas('echange', function ($query) {
                                            $query->where('status', EchangeStatus::RESERVED);
                                        })
                                        ->get();

        $this->info(count($expiredReservations) . ' réservations expirées trouvées.');
        Log::info(count($expiredReservations) . ' réservations expirées trouvées.');

        foreach ($expiredReservations as $reservation) {
            DB::beginTransaction();
            try {
                $echange = $reservation->echange;
                $offreEchange = $reservation->offreEchange;

                if ($echange && $echange->status === EchangeStatus::RESERVED) {
                    // Si l'article est toujours RESERVED, le rendre DISPONIBLE
                    $echange->status = EchangeStatus::AVAILABLE;
                    $echange->save();
                    $this->info("Article #{$echange->id} ({$echange->name}) remis à 'disponible'.");
                    Log::info("Article #{$echange->id} remis à 'disponible' suite expiration réservation.");
                }

                if ($offreEchange && $offreEchange->status === OffreEchangeStatus::ACCEPTED) {
                    // Mettre l'offre d'échange en "expirée" ou "annulée" si l'article est redevenu disponible
                    $offreEchange->status = OffreEchangeStatus::REJECTED; // Ou un nouveau statut 'EXPIRED' si vous le créez
                    $offreEchange->save();
                    $this->info("Offre d'échange #{$offreEchange->id} marquée comme 'rejetée' suite expiration.");
                    Log::info("Offre d'échange #{$offreEchange->id} rejetée suite expiration réservation.");
                }

                // Supprimer la réservation expirée
                $reservation->delete();
                $this->info("Réservation #{$reservation->id} supprimée.");
                Log::info("Réservation #{$reservation->id} supprimée.");

                DB::commit();
            } catch (\Exception $e) {
                DB::rollBack();
                $this->error("Erreur lors du traitement de la réservation #{$reservation->id}: " . $e->getMessage());
                Log::error("Erreur lors du traitement de la réservation #{$reservation->id}: " . $e->getMessage(), ['exception' => $e]);
            }
        }

        $this->info('Vérification des réservations expirées terminée.');
        Log::info('Fin de la vérification des réservations expirées.');
    }
}