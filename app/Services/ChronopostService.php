<?php

namespace App\Services;

use Exception;
use SoapClient;
use Illuminate\Support\Facades\Log;

class ChronopostService
{
    protected $client;
    protected $accountNumber;
    protected $password;
    protected $siteId;
    protected $isTestMode; // Nouveau: pour stocker si nous sommes en mode test

    public function __construct()
    {
        $wsdl = config('services.chronopost.base_url');
        $this->accountNumber = config('services.chronopost.account_number');
        $this->password = config('services.chronopost.password');
        $this->siteId = config('services.chronopost.site_id');
        $this->isTestMode = config('services.chronopost.test_mode'); // Récupération du flag

        if (!$wsdl || !$this->accountNumber || !$this->password || !$this->siteId) {
            throw new Exception("Chronopost API configuration missing.");
        }

        try {
            $this->client = new SoapClient($wsdl, [
                'trace' => 1,
                'exception' => 1,
                'connection_timeout' => 30, // Ajout d'un timeout
                // 'cache_wsdl' => WSDL_CACHE_NONE, // Utile en développement pour éviter le cache WSDL
            ]);
        } catch (\SoapFault $e) {
            Log::error('ChronopostService: Erreur d\'initialisation SOAPClient:', ['error' => $e->getMessage(), 'wsdl' => $wsdl]);
            throw new Exception("Chronopost SOAP client initialization failed: " . $e->getMessage());
        }
    }

    /**
     * Calcule le tarif d'expédition via Chronopost.
     * @param array $expeditorData Données de l'expéditeur
     * @param array $recipientData Données du destinataire
     * @param array $parcelData Dimensions et poids du colis
     * @param string $serviceCode Code service Chronopost (ex: '1', '2', '16'...)
     * @return array|null Tableau des devis, ou null en cas d'erreur.
     */
    public function getQuote(array $expeditorData, array $recipientData, array $parcelData, string $serviceCode = '1'): ?array
    {
        $weightInKg = $parcelData['weight'] ?? 1;
        $weightInGrammes = $weightInKg * 1000;

        $params = [
            'esdValue' => 0,
            'multiParcel' => 'N',
            'headerValue' => [
                'accountNumber' => $this->accountNumber,
                'password' => $this->password,
                'idRelais' => null,
            ],
            'shipperValue' => [
                'country' => $expeditorData['country'],
                'zipCode' => $expeditorData['postal_code'],
                'city' => $expeditorData['city'],
            ],
            'recipientValue' => [
                'country' => $recipientData['country'],
                'zipCode' => $recipientData['postal_code'],
                'city' => $recipientData['city'],
            ],
            'productValue' => [
                'productCode' => $serviceCode,
                'productType' => 'N',
                'service' => null,
            ],
            'skybillValue' => [
                'weight' => $weightInGrammes,
                'bulk' => ($parcelData['length'] * $parcelData['width'] * $parcelData['height']) / 5000,
                'height' => $parcelData['height'],
                'width' => $parcelData['width'],
                'length' => $parcelData['length'],
            ],
            'specificParamsValue' => [],
        ];

        try {
            $response = $this->client->calculerTarif($params);

            if (isset($response->return->statusCode) && $response->return->statusCode === 0) {
                // En mode test, les prix peuvent être 0 ou des valeurs symboliques.
                // On peut ajouter une logique pour adapter cela si nécessaire, mais souvent on affiche le prix réel même en test.
                $price = $response->return->amountTTC;
                $delay = $response->return->deliveryDate ?? null;

                return [
                    [
                        'carrier_name'        => 'Chronopost',
                        'service_name'        => $response->return->productName ?? 'Chrono ' . $serviceCode,
                        'price_tax_exclusive' => $price / 1.20,
                        'price_tax_inclusive' => $price,
                        'delivery_date'       => $delay ? (new \DateTime($delay))->format('Y-m-d') : (new \DateTime())->modify('+2 days')->format('Y-m-d'),
                        'service_code'        => $serviceCode,
                    ]
                ];
            } else {
                Log::warning('ChronopostService: Échec du calcul de tarif Chronopost.', [
                    'status' => $response->return->statusCode ?? 'N/A',
                    'message' => $response->return->errorMessage ?? 'Aucun message',
                    'request_params' => $params, // Utile pour le débogage
                    'response' => $response,
                ]);
                return null;
            }
        } catch (\SoapFault $e) {
            Log::error('ChronopostService: Erreur SOAP lors du calcul de tarif:', [
                'error' => $e->getMessage(),
                'request' => $this->client->__getLastRequest(),
                'response' => $this->client->__getLastResponse(),
                'request_params' => $params,
            ]);
            return null;
        }
    }

    /**
     * Crée un envoi (expédition) Chronopost et génère une étiquette.
     * @param array $shippingData Données complètes de l'expédition.
     * @param string $serviceCode Code service Chronopost (ex: '1' pour Chrono 13)
     * @return array|null Les détails de l'envoi et l'URL de l'étiquette.
     */
    public function createShipment(array $shippingData, string $serviceCode = '1'): ?array
    {
        $weightInKg = $shippingData['parcel_weight_kg'] ?? 1;
        $weightInGrammes = $weightInKg * 1000;

        $params = [
            'headerValue' => [
                'accountNumber' => $this->accountNumber,
                'password' => $this->password,
                'idRelais' => $shippingData['relay_point_id'] ?? null, // Utiliser si livraison en point relais
            ],
            'shipperValue' => [
                'shipperAdress1' => $shippingData['expeditor_address1'],
                'shipperAdress2' => $shippingData['expeditor_address2'] ?? '',
                'shipperCity' => $shippingData['expeditor_city'],
                'shipperZipCode' => $shippingData['expeditor_postal_code'],
                'shipperCountry' => $shippingData['expeditor_country'],
                'shipperName' => $shippingData['expeditor_name'],
                'shipperContactName' => $shippingData['expeditor_first_name'] . ' ' . $shippingData['expeditor_name'],
                'shipperEmail' => $shippingData['expeditor_email'] ?? '',
                'shipperPhone' => $shippingData['expeditor_phone'] ?? '',
            ],
            'customerValue' => [
                'customerBoutiqueId' => $this->siteId,
                'customerSkybillId' => $this->accountNumber,
            ],
            'recipientValue' => [
                'recipientAdress1' => $shippingData['recipient_address1'],
                'recipientAdress2' => $shippingData['recipient_address2'] ?? '',
                'recipientCity' => $shippingData['recipient_city'],
                'recipientZipCode' => $shippingData['recipient_postal_code'],
                'recipientCountry' => $shippingData['recipient_country'],
                'recipientName' => $shippingData['recipient_name'],
                'recipientContactName' => $shippingData['recipient_first_name'] . ' ' . $shippingData['recipient_name'],
                'recipientEmail' => $shippingData['recipient_email'] ?? '',
                'recipientPhone' => $shippingData['recipient_phone'] ?? '',
            ],
            'refValue' => [
                'shipperRef' => $shippingData['order_reference'],
            ],
            'skybillValue' => [
                'bulkNumber' => 1,
                'codValue' => $shippingData['cod_amount'] ?? 0,
                'customsValue' => $shippingData['customs_value'] ?? 0,
                'height' => $shippingData['parcel_height_cm'],
                'width' => $shippingData['parcel_width_cm'],
                'length' => $shippingData['parcel_length_cm'],
                'weight' => $weightInGrammes,
                'contentCode' => 'MARCHANDISE',
                'productCode' => $serviceCode,
                'service' => '001',
                'type' => 'COL',
            ],
            'scheduledValue' => null,
            'contentValue' => [
                'contentDescription' => $shippingData['item_description'],
                'contentQuantity' => $shippingData['item_quantity'],
            ],
            'version' => '2.0',
        ];

        // Pour les envois en point relais Chronopost, le recipientValue peut nécessiter des champs
        // supplémentaires pour l'ID du point relais.
        // Vérifiez la documentation Chronopost si c'est le cas pour votre serviceCode.
        if ($serviceCode === '16' && !empty($shippingData['relay_point_id'])) { // '16' est souvent Chrono Relais
            $params['recipientValue']['recipientPhone'] = $shippingData['recipient_phone'] ?? ''; // S'assure que le téléphone est là
            $params['recipientValue']['recipientMobilePhone'] = $shippingData['recipient_phone'] ?? ''; // Peut-être requis
            $params['recipientValue']['recipientEmail'] = $shippingData['recipient_email'] ?? ''; // Peut-être requis
            // L'ID du point relais est souvent passé dans un paramètre spécifique,
            // ou directement dans headerValue['idRelais'] ou recipientValue['recipientIdRelais']
            // à VERIFIER DANS LA DOC CHRONOPOST. L'exemple ci-dessus utilise headerValue['idRelais'].
        }

        try {
            $response = $this->client->shipping($params);

            if (isset($response->return->errorCode) && $response->return->errorCode === 0) {
                return [
                    'parcel_number' => $response->return->skybillNumber,
                    'label_url' => $response->return->skybillContent->url,
                ];
            } else {
                Log::error('ChronopostService: Échec de la création d\'expédition Chronopost.', [
                    'error_code' => $response->return->errorCode ?? 'N/A',
                    'error_message' => $response->return->errorMessage ?? 'Aucun message',
                    'request_params' => $params, // Utile pour le débogage
                    'response' => $response,
                ]);
                return null;
            }
        } catch (\SoapFault $e) {
            Log::error('ChronopostService: Erreur SOAP lors de la création d\'expédition:', [
                'error' => $e->getMessage(),
                'request' => $this->client->__getLastRequest(),
                'response' => $this->client->__getLastResponse(),
                'request_params' => $params,
            ]);
            return null;
        }
    }

    /**
     * Recherche les points relais Chronopost (Chrono Relais).
     * Chronopost a un service dédié pour cela, souvent 'PointRelaisServiceWS'.
     * Vous devrez peut-être ajouter un nouveau client SOAP pour ce service spécifique.
     *
     * Pour l'instant, je vais juste esquisser l'idée.
     * @param string $zipCode Code postal de recherche.
     * @param string $countryCode Code pays (ex: 'FR').
     * @return array Tableau des points relais.
     */
    public function searchChronopostRelayPoints(string $zipCode, string $countryCode): array
    {
        // ATTENTION : Cette fonctionnalité nécessite un autre WSDL spécifique à la recherche de points relais.
        // Par exemple, l'URL pourrait être https://ws.chronopost.fr/rdv-cxf/PointRelaisServiceWS?wsdl
        // Il faudrait donc un autre SoapClient ou une logique plus complexe pour gérer plusieurs WSDLs.

        Log::warning('ChronopostService: La méthode searchChronopostRelayPoints n\'est pas encore complètement implémentée car nécessite un WSDL différent.');
        // Simulation pour l'exemple
        if ($zipCode === '75001' && $countryCode === 'FR') {
            return [
                [
                    'id' => 'PR_CHRONO_001',
                    'name' => 'Point Relais Chrono 1 (Test)',
                    'address' => '10 Rue de la Paix',
                    'city' => 'Paris',
                    'postal_code' => '75001',
                    'distance_km' => 0.5,
                ],
                [
                    'id' => 'PR_CHRONO_002',
                    'name' => 'Point Relais Chrono 2 (Test)',
                    'address' => '25 Avenue des Champs',
                    'city' => 'Paris',
                    'postal_code' => '75008',
                    'distance_km' => 2.1,
                ],
            ];
        }
        return [];
    }
}