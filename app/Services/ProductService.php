<?php
namespace App\Services;


use Illuminate\Support\Collection;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Validation\ValidationException;
use App\Models\Product;
use Illuminate\Support\Facades\DB;

class ProductService 
{

    public function validateItemsStock(EloquentCollection $cartItems, Collection $requestedItems)
    {
        // validate the stock
        foreach ($cartItems as $item) {
            $requestedQuantity =
                $requestedItems[$item->id]['quantity'];
            if ($requestedQuantity > $item->product->stock) {
                throw ValidationException::withMessages([
                    'items' => [
                        "Stock insuficiente para {$item->product->title}"
                    ]
                ]);
            }
        }
    }

    public function decrementStock(Collection $items): void
    {
        DB::transaction(function () use ($items) {

            $productIds = $items
                ->pluck('product_id')
                ->unique();

            $products = Product::whereIn('id', $productIds)
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            foreach ($items as $item) {

                $product = $products->get($item['product_id']);

                if (!$product) {
                    throw ValidationException::withMessages([
                        'items' => [
                            "Producto no encontrado"
                        ]
                    ]);
                }

                $quantity = $item['quantity'];

                if ($quantity > $product->stock) {
                    throw ValidationException::withMessages([
                        'items' => [
                            "Stock insuficiente para {$product->title}"
                        ]
                    ]);
                }

                $product->decrement('stock', $quantity);
            }

        });
    }

}