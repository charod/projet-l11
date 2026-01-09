<?php
namespace App\Enums;

enum EchangeStatus:string
{
    case AVAILABLE = 'available';
    case RESERVED  = 'reserved';
    case EXCHANGED = 'exchanged';
    case SOLD      = 'sold';
    case RETIRED   = 'retired';
    case PENDING   = 'pending'; 
    case COMPLETED  = 'completed';

    public function label(): string
    {
        return match ($this) {
            self::AVAILABLE => 'Disponible',
            self::RESERVED  => 'Réservé',
            self::EXCHANGED => 'Échangé',
            self::SOLD      => 'Vendu',
            self::RETIRED   => 'Retiré',
            self::PENDING   => 'En attente de validation',
            self::COMPLETED  => 'Terminé',
        };
    }
}