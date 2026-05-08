<?php

namespace App\Http\Controllers;

use App\Actions\Checkout\PrepareCheckout;
use App\Services\MercadoPagoService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CheckoutController extends Controller
{
    public function __construct(
        protected MercadoPagoService $mp
    ) {}

    public function create(Request $request, PrepareCheckout $checkout)
    {
        //validate the request
        $request->validate([
            'items' => 'required|array|min:1',
            'items.*.id' => 'required|integer|exists:cart_items,id',
            'items.*.quantity' => 'required|integer|min:1',
        ]);

        //get the order for the checkout
        $order = $checkout->handle($request->items);

        //Create the preferense items for mercadopago
        $preferenceItems = [];
        foreach ($order->items as $item) {
            $preferenceItems[] = [
                'id' => (string) $item->product->id,
                'title' => $item->product->title,
                'quantity' => (int) $item->quantity,
                'unit_price' => (float) $item->unit_price, //take the order price not the product price in case there are discounts or changes
                'currency_id' => $item->product->currency_id,
                'picture_url' => $item->product->image_url,
                'description' => $item->product->description,
            ];
        }


        $preference = $this->mp->createPreference($preferenceItems, (string) $order->id);

        // return new JsonResponse([
        //     'preference_id' => $preference->id,
        //     'init_point' => $preference->init_point,
        //     'order' => $order
        // ]);

        return redirect()->away($preference->init_point);
    }


}
