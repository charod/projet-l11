<?php

namespace App\Enums;

use function Symfony\Component\String\s;

enum OrderStatus: string
{
    case PENDING           = 'pending';           // État initial d'une offre ou commande en attente de traitement
    case ACCEPTED          = 'accepted';          // <-- AJOUTEZ CETTE LIGNE ! L'offre a été acceptée (par le vendeur)
    case PENDING_PAYMENT   = 'pending_payment';   // L'offre est acceptée par le vendeur, en attente de paiement par l'acheteur
    case PAYMENT_INITIATED = 'payment_initiated'; // Le paiement a été initié par l'acheteur (ex: vers Stripe)
    case PAID              = 'paid';              // La commande/offre est payée
    case PROCESSING = 'processing';

    case SHIPPED           = 'shipped';           // (Si une commande est expédiée)
    case COMPLETED         = 'completed';         // Commande livrée/terminée
    case CANCELLED         = 'cancelled';         // Commande annulée
    case REJECTED          = 'rejected';    
  case SCHEDULED      = 'scheduled';        // pour remise en main propre fixée
    case PENDING_SCHEDULING = 'pending_scheduling';
    case DELIVERED = 'delivered'; // Commande livrée avec succès
    case RESERVED = 'reserved'; // Article réservé en attente de paiement ou d'action de l'acheteur
// Note: Vous pouvez ajouter d'autres états si nécessaire, comme "refunded" pour les remboursements, etc.
public function label(): string
{
    return match ($this) {
        self::PENDING => 'En attente',
        
        self::ACCEPTED => 'Acceptée',
        self::PENDING_PAYMENT => 'En attente de paiement',
        self::PAYMENT_INITIATED => 'Paiement initié',
        self::PAID => 'Payée',
    self::PROCESSING => 'En traitement',
      
        self::SHIPPED => 'Expédiée',
        self::COMPLETED => 'Terminée',
        self::CANCELLED => 'Annulée',
        self::REJECTED => 'Rejetée',
        self::SCHEDULED => 'Date de remise en main propre fixée',
        self::DELIVERED => 'Livrée',
        self::PENDING_SCHEDULING => 'Date de remise en main propre proposée',
        self::RESERVED => 'Réservée',

    };
}
public function color(): string
{
    return match ($this) {
        self::PENDING => 'bg-yellow-100 text-yellow-800',
        self::ACCEPTED => 'bg-green-100 text-green-800',
        self::PENDING_PAYMENT => 'bg-blue-100 text-blue-800',
        self::PAYMENT_INITIATED => 'bg-blue-200 text-blue-900',
        self::PROCESSING => 'info',
        self::PAID => 'bg-green-200 text-green-900',
        self::SHIPPED => 'bg-purple-100 text-purple-800',
        self::COMPLETED => 'bg-gray-100 text-gray-800',
        self::CANCELLED => 'bg-red-100 text-red-800',
        self::REJECTED => 'bg-red-200 text-red-900',
        self::SCHEDULED => 'bg-teal-100 text-teal-800',
        self::PENDING_SCHEDULING => 'bg-indigo-100 text-indigo-800',
        self::DELIVERED => 'bg-green-300 text-green-900',
        self::RESERVED => 'bg-orange-100 text-orange-800',
    };
}
 public function canBeCancelled(): bool
{
     return match($this) {
            self::PENDING, self::PROCESSING => true,
            default => false,
        };
}

}