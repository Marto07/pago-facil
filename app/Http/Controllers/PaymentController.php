<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\MercadoPagoService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class PaymentController extends Controller
{
    protected $mpService;

    public function __construct(MercadoPagoService $mpService)
    {
        $this->mpService = $mpService;
    }

    public function createCheckout(Request $request)
    {
        $request->validate([
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity'   => 'required|integer|min:1',
        ]);

        try {
            $preference = $this->mpService->createPreference(
                $request->items,
                'order_' . Auth::id() . '_' . now()->timestamp  // ejemplo de referencia externa
            );

            // Redirecciona al init_point (checkout de MP)
            return redirect()->away($preference->init_point);

        } catch (\Exception $e) {
            Log::error('Error creando checkout: ' . $e->getMessage());
            return back()->with('error', 'Hubo un problema al procesar el pago. Intenta nuevamente.');
        }
    }

    public function createPreferenceJson(Request $request)
    {
        $request->validate([
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity'   => 'required|integer|min:1',
        ]);

        try {
            $preference = $this->mpService->createPreference($request->items);

            return response()->json([
                'success' => true,
                'preference_id' => $preference->id,
                'init_point'    => $preference->init_point,
                'sandbox_init_point' => $preference->sandbox_init_point ?? null,
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }
}
