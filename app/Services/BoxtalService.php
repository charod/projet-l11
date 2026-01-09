<?php

namespace App\Services;

use Exception;

class BoxtalService
{
    /**
     * Initialise la librairie Boxtal v1
     * (pour les devis / estimations de livraison)
     */
    private function initializeBoxtalV1()
    {
        // 📦 Définir le dossier parent de la librairie Boxtal
        if (!defined('EMC_PARENT_DIR')) {
            define('EMC_PARENT_DIR', base_path('vendor/boxtale/php-library/'));
        }

        // ✅ Charger manuellement l’autoloader Boxtal
        $autoloadPath = EMC_PARENT_DIR . 'Emc/Autoloader.php';
        if (!file_exists($autoloadPath)) {
            throw new Exception("Autoloader Boxtal introuvable à l’emplacement : {$autoloadPath}");
        }

        require_once $autoloadPath;

        // ✅ Enregistrer l’autoloader interne Boxtal
        \Emc\Autoloader::register();

        // ✅ Définir les constantes API si non déjà définies
        if (!defined('EMC_API_KEY')) define('EMC_API_KEY', config('services.boxtal_v1.access_key'));
        if (!defined('EMC_SECRET_KEY')) define('EMC_SECRET_KEY', config('services.boxtal_v1.secret_key'));
        if (!defined('EMC_API_URL')) define('EMC_API_URL', config('services.boxtal_v1.base_url'));
    }

    /**
     * Obtenir un devis de transport (Boxtal V1)
     */
    public function getQuote(object $from, array $to, array $dimensions, float $weight)
    {
        $this->initializeBoxtalV1();

        try {
            // ⚙️ Créer l’instance de devis
            $quotation = new \Emc\Quotation();

            // Définir les paramètres expéditeur et destinataire
            $quotation->setFromCountry($from->country_code ?? 'FR');
            $quotation->setFromZipCode($from->postal_code ?? '');
            $quotation->setFromCity($from->name ?? '');

            $quotation->setToCountry($to['country'] ?? 'FR');
            $quotation->setToZipCode($to['postal_code'] ?? '');
            $quotation->setToCity($to['city'] ?? '');

            // Définir le colis
            $quotation->setParcel($weight, $dimensions['length'], $dimensions['width'], $dimensions['height']);

            // 🔑 Authentification Boxtal
            $quotation->setAuth(EMC_API_KEY, EMC_SECRET_KEY);
            $quotation->setUrl(EMC_API_URL);

            // 🧾 Exécution du devis
            $result = $quotation->getQuotation();

            // 🔍 Retourne les résultats formatés
            return [
                'success' => true,
                'offers' => $result['offers'] ?? [],
                'raw' => $result,
            ];

        } catch (Exception $e) {
            // 🧨 Gestion propre des erreurs
            return [
                'success' => false,
                'error' => $e->getMessage(),
            ];
        }
    }
}
