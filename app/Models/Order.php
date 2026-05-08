<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;

class Order extends Model
{
    use SoftDeletes;
    protected $table = 'orders';

    protected $fillable = [
        'user_id',
        'total_amount',
        'status',
    ];

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function getTotal() {
        return $this->items->sum(function ($item) {
            return $item->quantity * $item->unit_price;
        });
    }

    public function approve()
    {
        DB::transaction(function () {

            // Evitar doble procesamiento
            if ($this->status === 'approved') {
                return;
            }

            foreach ($this->items as $item) {

                $product = $item->product;

                // Validación básica de stock
                if ($product->stock < $item->quantity) {
                    throw new \Exception("Stock insuficiente para {$product->title}");
                }

                // Descontar stock
                $product->decrement('stock', $item->quantity);
            }

            // Actualizar estado
            $this->update([
                'status' => 'approved'
            ]);

            return true;
        });
    }
}
