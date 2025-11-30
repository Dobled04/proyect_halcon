<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pedido;
use App\Models\Cliente;
use Illuminate\Http\Request;

class PedidoController extends Controller
{
    public function index()
    {
        $pedidos = Pedido::with('cliente')
                        ->latest()
                        ->paginate(10);
        
        return view('admin.pedidos.index', compact('pedidos'));
    }

    public function create()
    {
        $clientes = Cliente::where('estado', 'activo')->get();
        return view('admin.pedidos.create', compact('clientes'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'cliente_id' => 'required|exists:clientes,id',
            'fecha_pedido' => 'required|date',
            'fecha_entrega' => 'nullable|date|after_or_equal:fecha_pedido',
            'estado' => 'required|in:pendiente,procesando,completado,cancelado',
            'total' => 'required|numeric|min:0',
            'observaciones' => 'nullable|string|max:500',
        ]);

        Pedido::create($request->all());

        return redirect()->route('admin.pedidos.index')
            ->with('success', 'Pedido creado correctamente.');
    }

    public function show(Pedido $pedido)
    {
        $pedido->load('cliente');
        return view('admin.pedidos.show', compact('pedido'));
    }

    public function edit(Pedido $pedido)
    {
        $clientes = Cliente::where('estado', 'activo')->get();
        return view('admin.pedidos.edit', compact('pedido', 'clientes'));
    }

    public function update(Request $request, Pedido $pedido)
    {
        $request->validate([
            'cliente_id' => 'required|exists:clientes,id',
            'fecha_pedido' => 'required|date',
            'fecha_entrega' => 'nullable|date|after_or_equal:fecha_pedido',
            'estado' => 'required|in:pendiente,procesando,completado,cancelado',
            'total' => 'required|numeric|min:0',
            'observaciones' => 'nullable|string|max:500',
        ]);

        $pedido->update($request->all());

        return redirect()->route('admin.pedidos.index')
            ->with('success', 'Pedido actualizado correctamente.');
    }

    public function destroy(Pedido $pedido)
    {
        $pedido->delete();

        return redirect()->route('admin.pedidos.index')
            ->with('success', 'Pedido eliminado correctamente.');
    }
}