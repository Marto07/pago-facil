<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Services\CartService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ShopController extends Controller
{

    public function __construct(protected CartService $cartService)
    {}
    public function index(Request $request)
    {
        // Logic to fetch products from the database
        $products = Product::paginate(12);

        $cartProductsIds = collect();
        $cart = $this->cartService->getCart();
        $cartProductsIds = $cart->items()->pluck('product_id');

        $products->getCollection()->transform(function ($product) use ($cartProductsIds) {
            $product->in_cart = $cartProductsIds->contains($product->id);
            return $product;
        });

        // Return the view with the products data
        return view('shop.index', compact('products'));
    }
}
