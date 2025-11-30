@extends('layouts.admin')

@section('title', 'Editar Pedido')

@section('content')
<div class="bg-white rounded-xl shadow-2xl p-8 max-w-4xl mx-auto">
    <h2 class="text-3xl font-bold text-gray-800 mb-8">Editar Pedido: {{ $pedido->numero_pedido }}</h2>

    <form action="{{ route('admin.pedidos.update', $pedido) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
            <div>
                <label for="cliente_id" class="block text-sm font-medium text-gray-700 mb-2">Cliente *</label>
                <select name="cliente_id" id="cliente_id" required
                        class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-green-500 focus:border-green-500">
                    <option value="">Seleccionar Cliente</option>
                    @foreach($clientes as $cliente)
                        <option value="{{ $cliente->id }}" {{ old('cliente_id', $pedido->cliente_id) == $cliente->id ? 'selected' : '' }}>
                            {{ $cliente->nombre }} - {{ $cliente->email }}
                        </option>
                    @endforeach
                </select>
                @error('cliente_id')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="fecha_pedido" class="block text-sm font-medium text-gray-700 mb-2">Fecha Pedido *</label>
                <input type="date" name="fecha_pedido" id="fecha_pedido" value="{{ old('fecha_pedido', $pedido->fecha_pedido->format('Y-m-d')) }}" required
                       class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-green-500 focus:border-green-500">
                @error('fecha_pedido')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
            <div>
                <label for="fecha_entrega" class="block text-sm font-medium text-gray-700 mb-2">Fecha Entrega</label>
                <input type="date" name="fecha_entrega" id="fecha_entrega" value="{{ old('fecha_entrega', $pedido->fecha_entrega ? $pedido->fecha_entrega->format('Y-m-d') : '') }}"
                       class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-green-500 focus:border-green-500">
                @error('fecha_entrega')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="estado" class="block text-sm font-medium text-gray-700 mb-2">Estado *</label>
                <select name="estado" id="estado" required
                        class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-green-500 focus:border-green-500">
                    <option value="pendiente" {{ old('estado', $pedido->estado) == 'pendiente' ? 'selected' : '' }}>Pendiente</option>
                    <option value="procesando" {{ old('estado', $pedido->estado) == 'procesando' ? 'selected' : '' }}>Procesando</option>
                    <option value="completado" {{ old('estado', $pedido->estado) == 'completado' ? 'selected' : '' }}>Completado</option>
                    <option value="cancelado" {{ old('estado', $pedido->estado) == 'cancelado' ? 'selected' : '' }}>Cancelado</option>
                </select>
                @error('estado')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
            <div>
                <label for="total" class="block text-sm font-medium text-gray-700 mb-2">Total *</label>
                <input type="number" name="total" id="total" value="{{ old('total', $pedido->total) }}" step="0.01" min="0" required
                       class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-green-500 focus:border-green-500">
                @error('total')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="mb-6">
            <label for="observaciones" class="block text-sm font-medium text-gray-700 mb-2">Observaciones</label>
            <textarea name="observaciones" id="observaciones" rows="3"
                      class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-green-500 focus:border-green-500">{{ old('observaciones', $pedido->observaciones) }}</textarea>
            @error('observaciones')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex justify-end space-x-3">
            <a href="{{ route('admin.pedidos.index') }}" 
               class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-2 rounded-md transition-colors">
                Cancelar
            </a>
            <button type="submit" 
                    class="bg-green-500 hover:bg-green-600 text-white px-6 py-2 rounded-md transition-colors">
                Actualizar Pedido
            </button>
        </div>
    </form>
</div>
@endsection