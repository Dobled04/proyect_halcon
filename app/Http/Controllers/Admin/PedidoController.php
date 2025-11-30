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
        $pedidos = Pedido::with('cliente')->latest()->paginate(10);
        return view('admin.pedidos.index', compact('pedidos'));
    }

    public function create()
    {
        $clientes = Cliente::pluck('nombre', 'id');
        return view('admin.pedidos.create', compact('clientes'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'numero_pedido' => 'required|string|max:20|unique:pedidos',
            'cliente_id' => 'required|exists:clientes,id',
            'total' => 'required|numeric|min:0',
            'estado' => 'required|in:pendiente,procesando,enviado,entregado,cancelado',
            'detalles' => 'nullable|string',
            'fecha_entrega' => 'nullable|date|after:today'
        ]);

        Pedido::create($request->all());

        return redirect()->route('admin.pedidos.index')
            ->with('success', 'Pedido creado exitosamente');
    }

    // ... métodos edit, update, destroy similares al ClienteController
}
