<?php

namespace App\Http\Controllers\WebHooks;

use App\Http\Controllers\Controller;
use App\Services\CartService;
use App\Services\MercadoPagoService;
use App\Services\OrderService;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use MercadoPago\Client\Payment\PaymentClient;
use MercadoPago\Exceptions\MPApiException;

class MercadoPagoWebHookController extends Controller
{
    public function __construct(
        protected MercadoPagoService $mp,
        protected OrderService $orderService,
        protected CartService $cartService
    ) {}

    public function __invoke(Request $request)
    {   

        //=========================== CODIGO REAL =============================================

        if ($request->filled('data.id')) {
            
            // Log the incoming webhook data for debugging
            Log::info('MercadoPago Webhook received', $request->all());

            $id = $request->input('data.id');
            
            //get paymentClient from MercadoPagoService
            $payment = $this->mp->getPaymentById($id);

            if ($payment->status !== 'approved') {
                return;
            }

            $order = $this->orderService->getOrderById($payment->external_reference);

            if ($order->approve()) {
                $this->cartService->clearByUserId($order->user_id);
            }

        } else {
            return ['status' => 'ignored'];
        }

        return response()->json(['message' => 'Webhook received successfully', 'status' => 'success'], 200);
    }

    private function debug(Request $request) {
        //Search for the paymentClient if exists
        
    }
}
