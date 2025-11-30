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
        $data = $request->validate([
            'cliente_id' => 'required|exists:clientes,id',
            'fecha_pedido' => 'required|date',
            'fecha_entrega' => 'nullable|date|after_or_equal:fecha_pedido',
            'estado' => 'required|in:pendiente,procesando,enviado,entregado,cancelado',
            'total' => 'required|numeric|min:0',
            'observaciones' => 'nullable|string|max:500',
            'numero_pedido' => 'nullable|string|unique:pedidos,numero_pedido', // ✅ Campo agregado
        ]);

        // Generar número de pedido automáticamente si no se proporciona
        if (empty($data['numero_pedido'])) {
            $data['numero_pedido'] = 'PED-' . date('Ymd') . '-' . str_pad(Pedido::count() + 1, 3, '0', STR_PAD_LEFT);
        }

        Pedido::create($data);

        return redirect()->route('admin.pedidos.index')
            ->with('success', 'Pedido creado exitosamente.');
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
        $data = $request->validate([
            'cliente_id' => 'required|exists:clientes,id',
            'fecha_pedido' => 'required|date',
            'fecha_entrega' => 'nullable|date|after_or_equal:fecha_pedido',
            'estado' => 'required|in:pendiente,procesando,enviado,entregado,cancelado',
            'total' => 'required|numeric|min:0',
            'observaciones' => 'nullable|string|max:500',
            'numero_pedido' => 'nullable|string|unique:pedidos,numero_pedido,' . $pedido->id, // ✅ Campo agregado con excepción
        ]);

        $pedido->update($data);

        return redirect()->route('admin.pedidos.index')
            ->with('success', 'Pedido actualizado exitosamente.');
    }

    public function destroy(Pedido $pedido)
    {
        $pedido->delete();

        return redirect()->route('admin.pedidos.index')
            ->with('success', 'Pedido eliminado exitosamente.');
    }
}