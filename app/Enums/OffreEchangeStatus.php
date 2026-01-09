<?php

namespace App\Enums;

enum OffreEchangeStatus: string // Ou int, selon votre implémentation
{
    case PENDING = 'pending';
    case ACCEPTED = 'accepted';
    case REJECTED = 'rejected';
    case CANCELLED = 'cancelled';
    case COMPLETED = 'completed';

    public function label(): string
    {
        return match ($this) {
            self::PENDING => 'En attente',
            self::ACCEPTED => 'Acceptée',
            self::REJECTED => 'Refusée',
            self::CANCELLED => 'Annulée',
            self::COMPLETED => 'Terminée',
        };
    }
}