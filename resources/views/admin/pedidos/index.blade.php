@extends('layouts.admin')

@section('title', 'Pedidos')

@section('content')
<div class="bg-white rounded-xl shadow-2xl p-8">
    <div class="flex justify-between items-center mb-8">
        <h2 class="text-3xl font-bold text-gray-800">Gestión de Pedidos</h2>
        <a href="{{ route('admin.pedidos.create') }}" 
           class="bg-green-500 hover:bg-green-600 text-white px-6 py-3 rounded-xl shadow-lg transition-all duration-300">
            + Nuevo Pedido
        </a>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full table-auto bg-white rounded-xl shadow-lg">
            <thead class="bg-gradient-to-r from-green-500 to-green-600 text-white">
                <tr>
                    <th class="px-6 py-4 text-left rounded-tl-xl">N° Pedido</th>
                    <th class="px-6 py-4 text-left">Cliente</th>
                    <th class="px-6 py-4 text-left">Fecha Pedido</th>
                    <th class="px-6 py-4 text-left">Fecha Entrega</th>
                    <th class="px-6 py-4 text-left">Total</th>
                    <th class="px-6 py-4 text-center">Estado</th>
                    <th class="px-6 py-4 text-center rounded-tr-xl">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($pedidos as $pedido)
                <tr class="hover:bg-gray-50 transition-colors">
                    <td class="px-6 py-4 font-medium text-gray-900">{{ $pedido->numero_pedido }}</td>
                    <td class="px-6 py-4">
                        <div>
                            <div class="font-medium">{{ $pedido->cliente->nombre }}</div>
                            <div class="text-sm text-gray-500">{{ $pedido->cliente->email }}</div>
                        </div>
                    </td>
                    <td class="px-6 py-4">{{ $pedido->fecha_pedido->format('d/m/Y') }}</td>
                    <td class="px-6 py-4">
                        {{ $pedido->fecha_entrega ? $pedido->fecha_entrega->format('d/m/Y') : 'N/A' }}
                    </td>
                    <td class="px-6 py-4 font-medium">${{ number_format($pedido->total, 2) }}</td>
                    <td class="px-6 py-4 text-center">
                        @php
                            $estadoColors = [
                                'pendiente' => 'bg-yellow-100 text-yellow-800',
                                'procesando' => 'bg-blue-100 text-blue-800',
                                'completado' => 'bg-green-100 text-green-800',
                                'cancelado' => 'bg-red-100 text-red-800'
                            ];
                        @endphp
                        <span class="px-3 py-1 rounded-full text-sm {{ $estadoColors[$pedido->estado] }}">
                            {{ ucfirst($pedido->estado) }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-center space-x-2">
                        <a href="{{ route('admin.pedidos.edit', $pedido) }}" 
                           class="text-blue-500 hover:text-blue-700 font-medium">Editar</a>
                        <form action="{{ route('admin.pedidos.destroy', $pedido) }}" method="POST" class="inline">
                            @csrf @method('DELETE')
                            <button type="submit" 
                                    onclick="return confirm('¿Eliminar este pedido?')"
                                    class="text-red-500 hover:text-red-700 font-medium">Eliminar</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="px-6 py-12 text-center text-gray-500">No hay pedidos registrados</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">
        {{ $pedidos->links() }}
    </div>
</div>
@endsection