<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\JsonResponse;
class OrderController extends Controller
{
    //we accept the request for future filters
    public function index(Request $request)
    {

        $orders = Order::where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        $orders->load('items.product');

        return view('order.index', compact('orders'));
    }

    public function show(Request $request, Order $order)
    {

        $this->authorize('view', $order);

        $user = Auth::user();

        $order->load('items.product.category');

        $totalPrice = $order->getTotal();

        $order->totalPrice = $totalPrice;

        return view('order.show', compact('order', 'user'));

        return new JsonResponse([
            'order_id' => $orderId,
            'status' => $status,
            'order' => $order ?? "Order not found",
        ]);
    }
}
