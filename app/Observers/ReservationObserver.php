<?php

namespace App\Observers;

use App\Enums\ReservationStatus;
use App\Http\Controllers\OffreEchangeController;
use App\Models\Reservation;
use Illuminate\Container\Container;

class ReservationObserver
{
    /**
     * Handle the Reservation "created" event.
     */
    public function created(Reservation $reservation): void
    {
        //
    }

    /**
     * Handle the Reservation "updated" event.
     */
      public function updated(Reservation $reservation): void
    {
        // Si le statut de la réservation est passé à COMPLETED et qu'elle est liée à une offre d'échange
        if ($reservation->isDirty('status') && $reservation->status === ReservationStatus::COMPLETED->value && $reservation->offre_echange_id) {
            $offreEchange = $reservation->offreEchange; 
            
            if ($offreEchange) {
                // Utiliser le conteneur de services pour résoudre le contrôleur
                // Cela injectera automatiquement les dépendances du constructeur
                $offreEchangeController = Container::getInstance()->make(OffreEchangeController::class);
                
                $offreEchangeController->finalizeOffreEchange($offreEchange);
            }
        }
    }

    /**
     * Handle the Reservation "deleted" event.
     */
    public function deleted(Reservation $reservation): void
    {
        //
    }

    /**
     * Handle the Reservation "restored" event.
     */
    public function restored(Reservation $reservation): void
    {
        //
    }

    /**
     * Handle the Reservation "force deleted" event.
     */
    public function forceDeleted(Reservation $reservation): void
    {
        //
    }
}
