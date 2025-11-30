@extends('layouts.admin')

@section('title', 'Clientes')

@section('content')
<div class="bg-white rounded-xl shadow-2xl p-8">
    <div class="flex justify-between items-center mb-8">
        <h2 class="text-3xl font-bold text-gray-800">Gestión de Clientes</h2>
        <a href="{{ route('admin.clientes.create') }}" 
           class="bg-blue-500 hover:bg-blue-600 text-white px-6 py-3 rounded-xl shadow-lg transition-all duration-300">
            + Nuevo Cliente
        </a>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full table-auto bg-white rounded-xl shadow-lg">
            <thead class="bg-gradient-to-r from-blue-500 to-blue-600 text-white">
                <tr>
                    <th class="px-6 py-4 text-left rounded-tl-xl">ID</th>
                    <th class="px-6 py-4 text-left">Nombre</th>
                    <th class="px-6 py-4 text-left">Email</th>
                    <th class="px-6 py-4 text-left">Teléfono</th>
                    <th class="px-6 py-4 text-center">Pedidos</th>
                    <th class="px-6 py-4 text-center rounded-tr-xl">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($clientes as $cliente)
                <tr class="hover:bg-gray-50 transition-colors">
                    <td class="px-6 py-4 font-medium text-gray-900">{{ $cliente->id }}</td>
                    <td class="px-6 py-4">{{ $cliente->nombre }}</td>
                    <td class="px-6 py-4 text-blue-600">{{ $cliente->email }}</td>
                    <td class="px-6 py-4">{{ $cliente->telefono ?? 'N/A' }}</td>
                    <td class="px-6 py-4 text-center">
                        <span class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-sm">
                            {{ $cliente->pedidos_count }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-center space-x-2">
                        <a href="{{ route('admin.clientes.edit', $cliente) }}" 
                           class="text-blue-500 hover:text-blue-700 font-medium">Editar</a>
                        <form action="{{ route('admin.clientes.destroy', $cliente) }}" method="POST" class="inline">
                            @csrf @method('DELETE')
                            <button type="submit" 
                                    onclick="return confirm('¿Eliminar este cliente?')"
                                    class="text-red-500 hover:text-red-700 font-medium">Eliminar</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-6 py-12 text-center text-gray-500">No hay clientes registrados</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">
        {{ $clientes->links() }}
    </div>
</div>
@endsection
