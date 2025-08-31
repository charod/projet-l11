<?php
namespace App\Services;

class ScamDetector
{
    protected array $keywords = [
        'western union',
        'paypal urgent',
        'envoyez argent',
        'je suis à l’étranger',
        'paiement sécurisé hors site',
        'code de vérification',
        'urgent virement',
        'investissement sans risque'
    ];

    public function isScam(string $text): bool
    {
        $text = mb_strtolower($text);
        foreach ($this->keywords as $word) {
            if (str_contains($text, $word)) {
                return true;
            }
        }
        return false;
    }
}
