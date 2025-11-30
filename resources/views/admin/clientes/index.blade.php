@extends('layouts.admin')

@section('title', 'Clientes')
@section('page-title', 'Gestión de Clientes')

@section('content')
<div class="bg-white rounded-3xl shadow-2xl p-10">
    <!-- Header -->
    <div class="flex justify-between items-center mb-10">
        <h1 class="text-4xl font-bold bg-gradient-to-r from-indigo-600 to-purple-600 bg-clip-text text-transparent">
            Clientes
        </h1>
        <a href="{{ route('admin.clientes.create') }}" 
           class="bg-gradient-to-r from-indigo-500 to-blue-600 hover:from-indigo-600 hover:to-blue-700 text-white px-8 py-4 rounded-2xl shadow-xl hover:shadow-2xl transform hover:-translate-y-1 transition-all duration-300 font-semibold">
            <i class="fas fa-plus mr-2"></i>
            Nuevo Cliente
        </a>
    </div>

    <!-- Tabla -->
    <div class="overflow-x-auto">
        <table class="w-full table-auto">
            <thead>
                <tr class="bg-gradient-to-r from-indigo-50 to-blue-50">
                    <th class="px-8 py-6 text-left rounded-tl-2xl font-bold text-indigo-800">#</th>
                    <th class="px-8 py-6 text-left font-bold text-indigo-800">Imagen</th>
                    <th class="px-8 py-6 text-left font-bold text-indigo-800">Nombre</th>
                    <th class="px-8 py-6 text-left font-bold text-indigo-800">Email</th>
                    <th class="px-8 py-6 text-left font-bold text-indigo-800">Teléfono</th>
                    <th class="px-8 py-6 text-left font-bold text-indigo-800">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-indigo-100">
                @forelse($clientes as $cliente)
                <tr class="hover:bg-indigo-50 transition-colors duration-200">
                    <td class="px-8 py-6 font-medium text-gray-900">{{ $cliente->id }}</td>
                    <td class="px-8 py-6">
                        @if($cliente->imagen)
                            <img src="{{ asset('storage/' . $cliente->imagen) }}" 
                                 alt="Foto {{ $cliente->nombre }}" 
                                 class="w-16 h-16 rounded-2xl object-cover shadow-lg border-4 border-white">
                        @else
                            <div class="w-16 h-16 bg-gradient-to-r from-gray-200 to-gray-300 rounded-2xl flex items-center justify-center">
                                <i class="fas fa-user text-gray-500 text-xl"></i>
                            </div>
                        @endif
                    </td>
                    <td class="px-8 py-6 font-semibold text-xl text-gray-900">{{ $cliente->nombre }}</td>
                    <td class="px-8 py-6 text-gray-700">{{ $cliente->email }}</td>
                    <td class="px-8 py-6 text-gray-700">{{ $cliente->telefono }}</td>
                    <td class="px-8 py-6">
                        <div class="flex space-x-2">
                            <a href="{{ route('admin.clientes.show', $cliente) }}" 
                               class="p-3 bg-blue-100 hover:bg-blue-200 text-blue-700 rounded-xl hover:shadow-md transition-all">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="{{ route('admin.clientes.edit', $cliente) }}" 
                               class="p-3 bg-yellow-100 hover:bg-yellow-200 text-yellow-700 rounded-xl hover:shadow-md transition-all">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form method="POST" action="{{ route('admin.clientes.destroy', $cliente) }}" class="inline">
                                @csrf @method('DELETE')
                                <button type="submit" 
                                        onclick="return confirm('¿Eliminar este cliente?')"
                                        class="p-3 bg-red-100 hover:bg-red-200 text-red-700 rounded-xl hover:shadow-md transition-all">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-8 py-12 text-center">
                        <div class="text-gray-500">
                            <i class="fas fa-users text-6xl mb-4 opacity-50"></i>
                            <p class="text-2xl font-semibold">No hay clientes registrados</p>
                            <a href="{{ route('admin.clientes.create') }}" class="mt-4 inline-block bg-indigo-500 hover:bg-indigo-600 text-white px-6 py-3 rounded-xl font-semibold">
                                Crear primer cliente
                            </a>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Paginación -->
    <div class="mt-10 flex justify-center">
        {{ $clientes->links() }}
    </div>
</div>
@endsection
