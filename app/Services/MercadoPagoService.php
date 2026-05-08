<?php
namespace App\Services;

use MercadoPago\MercadoPagoConfig;
use MercadoPago\Client\Preference\PreferenceClient;
use MercadoPago\Exceptions\MPApiException;
use Illuminate\Support\Facades\Log;
use MercadoPago\Client\Payment\PaymentClient;

class MercadoPagoService
{  

    public function __construct()
    {
        MercadoPagoConfig::setAccessToken(config('services.mercadopago.access_token'));
    
    }

    /**
     * Crea una Preference de Mercado Pago a partir de items (pueden venir de un carrito o de productos seleccionados)
     *
     * @param array $preferenceItems  // array de items con formato: [ ['title' => 'Producto 1', 'quantity' => 2, 'unit_price' => 100.00], ... ]
     * @param string|null $externalReference
     * @return \MercadoPago\Resources\Preference
     * @throws \Exception
     */
    public function createPreference(array $preferenceItems, ?string $externalReference = null)
    {
        $client = new PreferenceClient();
        $baseUrl = config('services.tunnel.tunnel_app_url');
        $request = [
            "items" => $preferenceItems,
            "back_urls" => [
                "success" => $baseUrl . "/user/orders/{$externalReference}?status=success",
                "failure" => $baseUrl . "/user/orders/{$externalReference}?status=failure",
                "pending" => $baseUrl . "/user/orders/{$externalReference}?status=pending",
            ],
            "auto_return" => "approved",
            "external_reference" => $externalReference ?? uniqid('order_'),
            "notification_url" => $baseUrl . "/api/webhook/mercadopago",
        ];

        // Sandbox mode
        $request['sandbox_mode'] = config('services.mercadopago.sandbox', true);

        try {
            return $client->create($request);
        } catch (MPApiException $e) {
            Log::error('MercadoPago API Error', [
                'message' => $e->getMessage(),
                'code'    => $e->getCode(),
                'response' => $e->getApiResponse()
            ]);
            throw new \Exception('Error al crear la preferencia de pago: ' . $e->getMessage());
        } catch (\Exception $e) {
            Log::error('MercadoPago General Error: ' . $e->getMessage());
            throw $e;
        }
    }

    public function getPaymentById($id) 
    {
        try {

                $paymentClient = new PaymentClient();
    
                $payment = $paymentClient->get($id);
    
                return $payment;
            
            } catch (MPApiException $mpe) {

                 Log::error('MercadoPago API error', [
                    'payment_id' => $id,
                    'response' => $mpe->getApiResponse()->getContent()
                ]);

                throw new \Exception(
                    "Error during the request to MercadoPago: " . $mpe->getMessage(), 
                    0, 
                    $mpe
                );
            } catch (\Exception $e) {

                Log::error('Unexpected error getting payment', [
                    'payment_id' => $id,
                    'error' => $e->getMessage()
                ]);

                throw $e;
            }
    }
}