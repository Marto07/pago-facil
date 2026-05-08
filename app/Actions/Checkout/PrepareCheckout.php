<?php

namespace App\Actions\Checkout;

use App\Models\CartItem;
use App\Models\Order;
use Illuminate\Validation\ValidationException;
use App\Services\CartService;
use App\Services\ProductService;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PrepareCheckout
{
    public function __construct(
        protected CartService $cartService,
        protected ProductService $productService
    ) {}

    public function handle(array $itemsToBuy)
    {
        //Get the cart items from the array given
        $requestedItems = collect($itemsToBuy)->keyBy('id');
        $itemsIds = $requestedItems->keys();
        $cartItems = CartItem::whereIn('id', $itemsIds)
            ->whereHas('cart', function ($query) {
                $query->where('user_id', Auth::id());
            })
            ->with('product')
            ->get();

        $this->validateCount($cartItems, $requestedItems);
            
        return DB::transaction(function () use ($cartItems, $requestedItems) {

            //Check if the requested quantities are available in stock
            $this->productService->validateItemsStock($cartItems, $requestedItems);

            //update cart items with the new quantity when the stock is validated
            $this->cartService->update($cartItems, $requestedItems);
    
            return $this->createOrder($cartItems);

        });

    }

    private function createOrder(EloquentCollection $cartItems)
    {
        $order = Order::create([

            'user_id' => Auth::id(),

            'total_amount' => $cartItems->sum(function ($item) {
                return $item->quantity * $item->product->price;
            }),

            'status' => 'pending',
        ]);
        
        foreach ($cartItems as $item) {
            $order->items()->create([
                'product_id' => $item->product_id,
                'quantity' => $item->quantity,
                'unit_price' => $item->product->price,
            ]);
        }

        return $order->load('items.product');
    }

    private function validateCount(EloquentCollection $cartItems, Collection $requestedItems)
    {
        if ($cartItems->count() !== $requestedItems->count()) {
            throw ValidationException::withMessages([
                'items' => ['Alguns itens não foram encontrados no carrinho.']
            ]);
        }
    }
}
