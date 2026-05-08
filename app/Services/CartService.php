<?php
namespace App\Services;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;

class CartService
{
    public function getCart()
    {
        return Cart::with('itemsLatest.product')
            ->firstOrCreate(['user_id' => Auth::id()]);
    }

    public function add(int $productId, int $quantity = 1)
    {
        $cart = $this->getCart(); //get the cart for the current user

        $exists = CartItem::where('cart_id', $cart->id)
            ->where('product_id', $productId)
            ->exists(); //check if the product is already in the cart

        if ($exists) {

            return null;

        } else {

            CartItem::create([
                'cart_id' => $cart->id,
                'product_id' => $productId,
                'quantity' => $quantity
            ]);

        }
    }

    public function remove(int $productId): void
    {
        $cart = $this->getCart();
        CartItem::where('cart_id', $cart->id)
            ->where('product_id', $productId)
            ->delete();
    }

    public function clear(): void
    {
        $cart = Cart::where('user_id', Auth::id())->first();
        $cart->delete();
    }

    public function clearByUserId($userId): void
    {
        $cart = Cart::where('user_id', $userId)->first();
        $cart->delete();
    }

    public function getProducts()
    {}

    public function getTotal()
    {}

    public function decrease(int $productId, int $quantity = 1): void
    {}

    public function increase(int $productId, int $quantity = 1): void
    {}

    public function update(EloquentCollection $cartItemsToBeUpdated, Collection $requestedItems) 
    {
        foreach ($cartItemsToBeUpdated as $item) {

            $requestedQuantity =
                $requestedItems[$item->id]['quantity'];

            $item->quantity = $requestedQuantity;
            $item->save();
            
        }
    }
}