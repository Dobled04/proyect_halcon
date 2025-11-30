<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    // Elimina el constructor si vas a manejar el middleware en las rutas
    // public function __construct()
    // {
    //     $this->middleware('auth');
    // }

    public function index()
    {
        $orders = Order::orderBy('created_at','desc')->paginate(15);
        return view('admin.orders.index', compact('orders'));
    }

    public function create()
    {
        return view('admin.orders.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'order_number' => 'required|string|unique:orders,order_number',
            'customer_number' => 'required|string',
            'status' => 'required|string|in:pending,processing,shipped,delivered,cancelled',
            'notes' => 'nullable|string',
            'total' => 'required|numeric|min:0', // Cambié a required
        ]);

        Order::create($data);

        return redirect()->route('admin.orders.index')->with('success','Order created successfully.');
    }

    public function show(Order $order)
    {
        return view('admin.orders.show', compact('order'));
    }

    public function edit(Order $order)
    {
        return view('admin.orders.edit', compact('order'));
    }

    public function update(Request $request, Order $order)
    {
        $data = $request->validate([
            'order_number' => 'required|string|unique:orders,order_number,'.$order->id,
            'customer_number' => 'required|string',
            'status' => 'required|string|in:pending,processing,shipped,delivered,cancelled',
            'notes' => 'nullable|string',
            'total' => 'required|numeric|min:0', // Cambié a required
        ]);

        $order->update($data);

        return redirect()->route('admin.orders.index')->with('success','Order updated successfully.');
    }

    public function destroy(Order $order)
    {
        $order->delete();
        return redirect()->route('admin.orders.index')->with('success','Order deleted successfully.');
    }
}