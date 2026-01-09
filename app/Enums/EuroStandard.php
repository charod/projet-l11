<?php

namespace App\Enums;

// Enlève l'import d'Enum; il n'est pas nécessaire ici.

enum EuroStandard: string 
{
    // Utilisons des valeurs cohérentes avec le format de la DB
    case EURO_1 = 'EURO_1';
    case EURO_2 = 'EURO_2';
    case EURO_3 = 'EURO_3';
    case EURO_4 = 'EURO_4'; 
    case EURO_5 = 'EURO_5';
    case EURO_6 = 'EURO_6';
    case EURO_7 = 'EURO_7';

    // La méthode rules() doit être supprimée de l'Enum

    public function label(): string
    {
      
        return str_replace(['EURO_', '_'], ['Euro ', ' '], $this->value);
    }
    
    public function number(): int
    {
        // Renvoie uniquement le chiffre
        return (int) str_replace('EURO_', '', $this->value);
    }
}