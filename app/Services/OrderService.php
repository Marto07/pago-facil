<?php

namespace App\Services;

use App\Models\Order;

class OrderService
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }

    public function getOrderById($id)
    {
        return Order::findOrFail($id);
    }

}
