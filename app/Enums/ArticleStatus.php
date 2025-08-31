<?php

namespace App\Enums;

enum ArticleStatus: string
{
    case AVAILABLE       = 'available';
    case PENDING_PAYMENT = 'pending_payment'; // Quand une offre est acceptée et en attente de paiement de l'acheteur
    case SOLD            = 'sold';
    case SHIPPED         = 'shipped';
    case DELIVERED       = 'delivered';
}