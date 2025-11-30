@extends('layouts.admin')

@section('title', 'Editar Pedido')

@section('content')
<div class="bg-white rounded-xl shadow-2xl p-8 max-w-4xl mx-auto">
    <h2 class="text-3xl font-bold text-gray-800 mb-8">Editar Pedido: {{ $pedido->numero_pedido }}</h2>

    <form action="{{ route('admin.pedidos.update', $pedido) }}" method="POST">
        @csrf
        @method('PUT')

        <!-- Información Principal del Pedido -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
            <div>
                <label for="cliente_id" class="block text-sm font-medium text-gray-700 mb-2">Cliente *</label>
                <select name="cliente_id" id="cliente_id" required
                        class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-transparent transition-all duration-200">
                    <option value="">Seleccionar Cliente</option>
                    @foreach($clientes as $cliente)
                        <option value="{{ $cliente->id }}" {{ old('cliente_id', $pedido->cliente_id) == $cliente->id ? 'selected' : '' }}>
                            {{ $cliente->nombre }} - {{ $cliente->email }}
                        </option>
                    @endforeach
                </select>
                @error('cliente_id')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="numero_pedido" class="block text-sm font-medium text-gray-700 mb-2">Número de Pedido *</label>
                <input type="text" name="numero_pedido" id="numero_pedido" 
                       value="{{ old('numero_pedido', $pedido->numero_pedido) }}" required
                       class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-transparent transition-all duration-200">
                @error('numero_pedido')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <!-- Fechas -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
            <div>
                <label for="fecha_pedido" class="block text-sm font-medium text-gray-700 mb-2">Fecha Pedido *</label>
                <input type="date" name="fecha_pedido" id="fecha_pedido" 
                       value="{{ old('fecha_pedido', $pedido->fecha_pedido->format('Y-m-d')) }}" required
                       class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-transparent transition-all duration-200">
                @error('fecha_pedido')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="fecha_entrega" class="block text-sm font-medium text-gray-700 mb-2">Fecha Entrega</label>
                <input type="date" name="fecha_entrega" id="fecha_entrega" 
                       value="{{ old('fecha_entrega', $pedido->fecha_entrega ? $pedido->fecha_entrega->format('Y-m-d') : '') }}"
                       class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-transparent transition-all duration-200">
                @error('fecha_entrega')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <!-- Estado y Total -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
            <div>
                <label for="estado" class="block text-sm font-medium text-gray-700 mb-2">Estado *</label>
                <select name="estado" id="estado" required
                        class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-transparent transition-all duration-200">
                    <option value="pendiente" {{ old('estado', $pedido->estado) == 'pendiente' ? 'selected' : '' }}>🟡 Pendiente</option>
                    <option value="procesando" {{ old('estado', $pedido->estado) == 'procesando' ? 'selected' : '' }}>🟠 Procesando</option>
                    <option value="enviado" {{ old('estado', $pedido->estado) == 'enviado' ? 'selected' : '' }}>🔵 Enviado</option>
                    <option value="entregado" {{ old('estado', $pedido->estado) == 'entregado' ? 'selected' : '' }}>🟢 Entregado</option>
                    <option value="cancelado" {{ old('estado', $pedido->estado) == 'cancelado' ? 'selected' : '' }}>🔴 Cancelado</option>
                </select>
                @error('estado')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="total" class="block text-sm font-medium text-gray-700 mb-2">Total *</label>
                <div class="relative">
                    <span class="absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-500">$</span>
                    <input type="number" name="total" id="total" 
                           value="{{ old('total', $pedido->total) }}" step="0.01" min="0" required
                           class="w-full pl-8 pr-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-transparent transition-all duration-200">
                </div>
                @error('total')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <!-- Observaciones -->
        <div class="mb-6">
            <label for="observaciones" class="block text-sm font-medium text-gray-700 mb-2">Observaciones</label>
            <textarea name="observaciones" id="observaciones" rows="4"
                      class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-transparent transition-all duration-200">{{ old('observaciones', $pedido->observaciones) }}</textarea>
            @error('observaciones')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Botones de Acción -->
        <div class="flex gap-4 pt-6 border-t border-gray-200">
            <a href="{{ route('admin.pedidos.index') }}" 
               class="flex-1 bg-white hover:bg-gray-50 text-gray-700 border border-gray-300 font-semibold py-3 px-6 rounded-xl text-center transition-all duration-200 hover:shadow-lg">
                Cancelar
            </a>
            <button type="submit" 
                    class="flex-1 bg-green-500 hover:bg-green-600 text-white font-semibold py-3 px-6 rounded-xl transition-all duration-200 transform hover:scale-105 shadow-lg hover:shadow-xl">
                Actualizar Pedido
            </button>
        </div>
    </form>
</div>
@endsection