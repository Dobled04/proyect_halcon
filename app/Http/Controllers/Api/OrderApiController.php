<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class OrderApiController extends Controller
{
    public function lookup(Request $request): JsonResponse
    {
        $data = $request->validate([
            'order_number' => 'required|string',
            'customer_number' => 'required|string',
        ]);

        $order = Order::where('order_number', $data['order_number'])
            ->where('customer_number', $data['customer_number'])
            ->first();

        if (! $order) {
            return response()->json([
                'success' => false,
                'message' => 'Order not found or mismatched customer number.'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => [
                'order_number' => $order->order_number,
                'customer_number' => $order->customer_number,
                'status' => $order->status,
                'total' => (string) $order->total,
                'notes' => $order->notes,
                'created_at' => $order->created_at->toDateTimeString(),
            ]
        ]);
    }

    public function index(Request $request): JsonResponse
    {
        $orders = Order::select('id','order_number','customer_number','status','total','created_at')
            ->orderBy('created_at','desc')
            ->paginate(20);

        return response()->json($orders);
    }
}
