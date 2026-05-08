<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Services\CartService;
use Illuminate\Http\JsonResponse;

class CartController extends Controller
{
    public function __construct(
        protected CartService $cartService
    ) {}

    public function index()
    {
        $cart = $this->cartService->getCart();
        return view('cart.index', compact('cart'));
    }

    public function addItem(Product $product)
    {
        $this->cartService->add($product->id);

        return redirect()->back()->with('success', 'Product added to cart!');
    }

    public function removeItem(Product $product)
    {
        $this->cartService->remove(
            $product->id,
        );
        return redirect()->back()->with('success', 'Product quantity decreased in cart!');
    }

    public function clearCart()
    {
        $this->cartService->clear();

        return response()->json([
            'message' => 'Cart cleared',
            'cart' => $this->cartService->getCart(),
        ]);
    }

    public function decreaseItem(Request $request)
    {
        $request->validate([
            'product_id' => 'required|integer',
            'quantity' => 'required|integer|min:1',
        ]);
        $this->cartService->decrease(
            $request->input('product_id'),
            $request->input('quantity')
        );

        return response()->json([
            'message' => 'Item quantity decreased',
            'cart' => $this->cartService->getCart(),
        ]);
    }

    public function increaseItem(Request $request)
    {
        $request->validate([
            'product_id' => 'required|integer',
            'quantity' => 'required|integer|min:1',
        ]);
        $this->cartService->increase(
            $request->input('product_id'),
            $request->input('quantity')
        );

        return response()->json([
            'message' => 'Item quantity increased',
            'cart' => $this->cartService->getCart(),
        ]);
    }

    public function deleteItem(Product $product)
    {
        $this->cartService->remove($product->id);

        return redirect()->back()->with('success', 'Product removed from cart!');
    }
}
