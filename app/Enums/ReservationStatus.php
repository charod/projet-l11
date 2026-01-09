<?php

namespace App\Enums;

enum ReservationStatus: string
{
    case ACTIVE = 'ACTIVE';                  // La réservation est en cours, l'article est RESEVED
    case CANCELLED = 'CANCELLED';            // La réservation a été annulée
    case COMPLETED = 'COMPLETED';            // La transaction a été finalisée
    case EXPIRED = 'EXPIRED';                // La réservation a expiré

    // Nouveaux cas pour la confirmation de transaction
    case PENDING_CONFIRMATION_OWNER = 'PENDING_CONFIRMATION_OWNER';       // Réservation en attente de confirmation par le propriétaire
    case PENDING_CONFIRMATION_REQUESTER = 'PENDING_CONFIRMATION_REQUESTER'; // Réservation en attente de confirmation par le demandeur

    /**
     * Retourne le libellé lisible pour chaque statut.
     * C'est une bonne pratique d'ajouter une méthode pour cela.
     */
    public function label(): string
    {
        return match($this) {
            self::ACTIVE => 'Active',
            self::CANCELLED => 'Annulée',
            self::COMPLETED => 'Terminée',
            self::EXPIRED => 'Expirée',
            self::PENDING_CONFIRMATION_OWNER => 'En attente de confirmation du propriétaire',
            self::PENDING_CONFIRMATION_REQUESTER => 'En attente de confirmation du demandeur',
        };
    }
}