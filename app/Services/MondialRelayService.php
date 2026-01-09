<?php

namespace App\Services;

use Bmwsly\MondialRelayApi\MondialRelayClient;
use Exception;
use Illuminate\Support\Facades\Log;
use App\Models\Article; // Pas directement utilisé ici, mais peut l'être si besoin de données article

class MondialRelayService
{
    protected $api;

    public function __construct(MondialRelayClient $mondialRelayClient)
    {
        $this->api = $mondialRelayClient;
    }
/**
     * Recherche des points Mondial Relay selon le mode de livraison spécifié.
     *
     * @param string $zipCode Code postal de recherche.
     * @param string $countryCode Code pays.
     * @param float $weight Poids du colis en kg (utilisé pour la recherche de points compatibles).
     * @param int $maxDistance Rayon de recherche en km.
     * @param string|null $deliveryMode Le mode de livraison Mondial Relay (ex: '24R', '24X'). Si null, le mode par défaut du package sera utilisé.
     * @return array Tableau de points relais.
     */
    public function searchRelayPoints(string $zipCode, string $countryCode, float $weight = 1.0, int $maxDistance = 20, ?string $deliveryMode = null): array
    {
        try {
            $searchParams = [
                'postal_code' => $zipCode,
                'country' => $countryCode,
               'weight' => intval(round($weight * 1000)), // Le client s'attend à des grammes pour la recherche de points
                'search_radius' => $maxDistance,
            ];

            // Si un deliveryMode est spécifié, nous le passons à l'API.
            // Le package bmwsly/mondial-relay-api devrait alors filtrer les résultats en conséquence.
            if ($deliveryMode) {
                $searchParams['delivery_mode'] = $deliveryMode;
            } else {
                // Par défaut, si aucun mode n'est spécifié, chercher les points relais classiques
                // Assurez-vous que '24R' est le mode par défaut souhaité pour les points relais.
                $searchParams['delivery_mode'] = '24R';
            }

            $pointsRelais = $this->api->searchRelayPoints($searchParams);
            return $pointsRelais;

        } catch (\Bmwsly\MondialRelayApi\Exceptions\MondialRelayException $e) {
            Log::warning('MondialRelayService: Échec de la recherche de points relais (package).', [
                'error_message' => $e->getMessage(),
                'context' => $e->getContext(),
                'search_params' => $searchParams, // Ajoutez les paramètres de recherche pour le debug
            ]);
            return [];
        } catch (Exception $e) {
            Log::error('MondialRelayService: Erreur inattendue lors de la recherche de points relais:', ['error' => $e->getMessage()]);
            return [];
        }
    }

    /**
     * Récupère un devis de livraison Mondial Relay.
     *
     * @param array $expeditorData Données de l'expéditeur.
     * @param array $recipientData Données du destinataire.
     * @param array $parcelData Données du colis (poids, dimensions).
     * @param string|null $relayPointId L'identifiant du point relais de destination (requis pour 24R/24X, null pour HOM).
     * @param string $deliveryMode Le mode de livraison Mondial Relay (ex: '24R', 'HOM', '24X').
     * @return array|null Un tableau de devis ou null en cas d'échec.
     */
   public function getQuote(array $expeditorData, array $recipientData, array $parcelData, ?string $relayPointId, string $deliveryMode): ?array
    {
        try {
            $simulatedPrice = $this->simulateMondialRelayPriceInternal($parcelData, $expeditorData, $recipientData, $deliveryMode);

            if ($simulatedPrice === null) {
                Log::warning('MondialRelayService: Impossible de simuler le prix pour le devis.');
                return null;
            }

            return [
                [
                    'carrier_name'        => 'Mondial Relay',
                    'service_name'        => match ($deliveryMode) {
                        '24R' => 'Livraison en Point Relais',
                        'HOM' => 'Livraison à Domicile',
                        '24X' => 'Livraison en Locker',
                        default => 'Livraison Standard'
                    },
                    'price_tax_exclusive' => $simulatedPrice,
                    'price_tax_inclusive' => $simulatedPrice * 1.20, // Exemple TVA 20%
                    'delivery_date'       => (new \DateTime())->modify('+4 days')->format('Y-m-d'), // Simulé
                    'relay_point_id'      => $relayPointId, // Peut être null
                ]
            ];

        } catch (Exception $e) {
            Log::error('MondialRelayService: Erreur lors de la récupération du devis (package):', ['error' => $e->getMessage()]);
            return null;
        }
    }

    protected function simulateMondialRelayPriceInternal(array $parcelData, array $expeditorData, array $recipientData, string $deliveryMode): ?float
    {
     $weight = (float) ($parcelData['weight'] ?? 1.0); // En kg
        $country = $recipientData['country'];

        // Si la destination n'est pas la France, on refuse le devis
        if ($country !== 'FR') {
            return null;
        }

        // Grille tarifaire mise à jour pour la France uniquement, basée sur les données fournies
        $rates = [
            'FR' => [
                // 24R: Livraison en Point Relais (la majorité des modes de livraison MR en Point Relais)
                '24R' => [
                    1.0 => 5.69,
                    2.0 => 6.99,
                    3.0 => 7.69,
                    4.0 => 9.29,
                    5.0 => 12.99,
                    6.0 => 14.99,
                    7.0 => 14.99, // Doublon (ajusté pour couvrir 6.01kg à 7.0kg)
                    8.0 => 15.99,
                    10.0 => 15.99, // Doublon (ajusté pour couvrir 8.01kg à 10.0kg)
                    11.0 => 23.49,
                    16.0 => 23.99,
                    21.0 => 34.99, // Poids max MR est souvent 30kg, mais on se base sur votre 21kg
                    999.0 => 34.99, // Catégorie catch-all si un poids dépasse 21kg
                ],
                // HOM: Livraison à Domicile (pour Mondial Relay, cela correspond souvent à 24L ou LD1)
                'HOM' => [
                    1.0 => 8.79,
                    2.0 => 9.99,
                    3.0 => 14.99,
                    4.0=> 14.99, // Doublon, on utilise 4.5 pour couvrir jusqu'à 4.5kg
                    6.0 => 18.99,
                    8.0 => 23.99,
                    11.0 => 28.99,
                    16.0 => 39.99,
                    999.0 => 39.99, // Catégorie catch-all
                ],
                // 24X: Locker France (on garde une valeur par défaut au cas où)
                // On peut la baser sur 24R si vous n'avez pas de tarifs spécifiques
                '24X' => [
                    1.0 => 5.69,
                    2.0 => 6.99,
                    999.0 => 12.99,
                ],
            ],
        ];

        // On vérifie si le mode de livraison demandé est dans notre grille (uniquement '24R', 'HOM', '24X' dans FR)
        if (!isset($rates['FR'][$deliveryMode])) {
            // Mode non supporté ou mode international non désiré
            return null;
        }

        // Récupérer la grille tarifaire spécifique pour le mode demandé en France
        $countryModeRates = $rates['FR'][$deliveryMode];

        // Trouver le prix correspondant au poids
        foreach ($countryModeRates as $maxWeight => $price) {
            if ($weight <= $maxWeight) {
                return $price;
            }
        }

        return null; // Devrait être couvert par 999.0
    }

    public function createShipment(array $shippingData): ?array
    {
        try {
            // Préparer les paramètres dans le format attendu par buildExpeditionParams / WSI2_CreationEtiquette
            // Ces clés sont celles attendues par le client SOAP 'bmwsly/mondial-relay-api'
            $clientParams = [
                'delivery_mode' => $shippingData['delivery_mode'] ?? '24R', // Ex: '24R' pour Point Relais
                'order_number' => $shippingData['order_reference'],

                // Informations de l'expéditeur (le vendeur)
              'sender' => [
                    'line1' => $shippingData['expeditor_name'] ?? ($shippingData['expeditor_address1'] ?? ''), 
                    'line2' => $shippingData['expeditor_address2'] ?? '',
                   'line3' => $shippingData['expeditor_address1'] ?? '', 
                    'line4' => '', 
                    'city' => $shippingData['expeditor_city'],
                    'postal_code' => (string) $shippingData['expeditor_postal_code'], // Assurez-vous que c'est une string
                    'country' => $shippingData['expeditor_country'],
                    'phone' => $shippingData['expeditor_phone'],
                    'email' => $shippingData['expeditor_email'] ?? '',
                ],

                // Informations du destinataire (l'acheteur, même si livraison en point relais)
           'recipient' => [
                    'line1' => $shippingData['buyer_name'], 
                    'line2' => $shippingData['buyer_address2'] ?? '',
                    // Correction ici: Utilisez 'shipping_address' qui contient la ligne de rue.
                    'line3' => $shippingData['shipping_address'] ?? '', 
                    'line4' => '',
                    'city' => $shippingData['buyer_city'],
                    'postal_code' => $shippingData['buyer_postal_code'],
                    'country' => $shippingData['buyer_country'],
                    'phone' => $shippingData['buyer_phone'] ?? '',
                    'email' => $shippingData['buyer_email'] ?? '',
                ],
'weight' => (string) intval(round($shippingData['parcel_weight_kg'] * 1000)),
                'length' => (string) ($shippingData['parcel_length_cm'] ?? 20), 
                'package_count' => (string) ($shippingData['nb_colis'] ?? 1), 
                'declared_value' => (string) ($shippingData['declared_value'] ?? 50), 
                'articles_description' => $shippingData['articles_description'] ?? 'Produits',
                'instructions' => $shippingData['instructions'] ?? '',

                'relay_number' => $shippingData['relay_point_id'] ?? '', 
                'relay_country' => $shippingData['recipient_country'] ?? '', 
            ];

         /** @var \Bmwsly\MondialRelayApi\Models\ExpeditionWithLabel $expedition */
            $expedition = $this->api->createExpeditionWithLabel($clientParams); 

            return [
                'tracking_number' => $expedition->expeditionNumber,
                'label_url' => $expedition->getLabelUrl(), 
            ];

        } catch (\Bmwsly\MondialRelayApi\Exceptions\MondialRelayException $e) {
            Log::error('MondialRelayService: Échec de la création d\'expédition (package).', [
                'error_message' => $e->getMessage(),
                'context' => $e->getContext(), // Si le package fournit un contexte utile
                'shipping_data' => $shippingData, // Log les données d'entrée pour le debug
                'client_params_sent' => $clientParams ?? 'N/A' // Et les paramètres transformés
            ]);
            return null;
        } catch (Exception $e) {
            Log::error('MondialRelayService: Erreur inattendue lors de la création d\'expédition:', [
                'error' => $e->getMessage(),
                'shipping_data' => $shippingData, // Log les données d'entrée pour le debug
                'client_params_sent' => $clientParams ?? 'N/A' // Et les paramètres transformés
            ]);
            return null;
        }
    }
    /**
     * Télécharge un PDF d'étiquette depuis l'API Mondial Relay.
     *
     * @param string $labelUrl L'URL de l'étiquette fournie par l'API.
     * @return string|null Le contenu binaire du PDF, ou null en cas d'échec.
     */
 
}