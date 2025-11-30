@extends('layouts.admin')

@section('title', 'Crear Pedido')

@section('content')
<div class="bg-white rounded-xl shadow-2xl p-8 max-w-4xl mx-auto">
    <h2 class="text-3xl font-bold text-gray-800 mb-8">Crear Nuevo Pedido</h2>

    <form action="{{ route('admin.pedidos.store') }}" method="POST">
        @csrf

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
            <div>
                <label for="cliente_id" class="block text-sm font-medium text-gray-700 mb-2">Cliente *</label>
                <select name="cliente_id" id="cliente_id" required
                        class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-brand-500 focus:border-transparent transition-all duration-200">
                    <option value="">Seleccionar Cliente</option>
                    @foreach($clientes as $cliente)
                        <option value="{{ $cliente->id }}" {{ old('cliente_id') == $cliente->id ? 'selected' : '' }}>
                            {{ $cliente->nombre }} - {{ $cliente->email }}
                        </option>
                    @endforeach
                </select>
                @error('cliente_id')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="fecha_pedido" class="block text-sm font-medium text-gray-700 mb-2">Fecha Pedido *</label>
                <input type="date" name="fecha_pedido" id="fecha_pedido" value="{{ old('fecha_pedido', date('Y-m-d')) }}" required
                       class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-brand-500 focus:border-transparent transition-all duration-200">
                @error('fecha_pedido')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
            <div>
                <label for="numero_pedido" class="block text-sm font-medium text-gray-700 mb-2">Número de Pedido</label>
                <input type="text" name="numero_pedido" id="numero_pedido" value="{{ old('numero_pedido') }}"
                       class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-brand-500 focus:border-transparent transition-all duration-200"
                       placeholder="Ej: PED-20241201-001">
                <p class="text-xs text-gray-500 mt-1">Dejar vacío para generar automáticamente</p>
                @error('numero_pedido')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="fecha_entrega" class="block text-sm font-medium text-gray-700 mb-2">Fecha Entrega</label>
                <input type="date" name="fecha_entrega" id="fecha_entrega" value="{{ old('fecha_entrega') }}"
                       class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-brand-500 focus:border-transparent transition-all duration-200">
                @error('fecha_entrega')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
            <div>
                <label for="estado" class="block text-sm font-medium text-gray-700 mb-2">Estado *</label>
                <select name="estado" id="estado" required
                        class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-brand-500 focus:border-transparent transition-all duration-200">
                    <option value="">Seleccionar Estado</option>
                    <option value="pendiente" {{ old('estado') == 'pendiente' ? 'selected' : '' }}>🟡 Pendiente</option>
                    <option value="procesando" {{ old('estado') == 'procesando' ? 'selected' : '' }}>🟠 Procesando</option>
                    <option value="enviado" {{ old('estado') == 'enviado' ? 'selected' : '' }}>🔵 Enviado</option>
                    <option value="entregado" {{ old('estado') == 'entregado' ? 'selected' : '' }}>🟢 Entregado</option>
                    <option value="cancelado" {{ old('estado') == 'cancelado' ? 'selected' : '' }}>🔴 Cancelado</option>
                </select>
                @error('estado')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="total" class="block text-sm font-medium text-gray-700 mb-2">Total *</label>
                <div class="relative">
                    <span class="absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-500">$</span>
                    <input type="number" name="total" id="total" value="{{ old('total', 0) }}" step="0.01" min="0" required
                           class="w-full pl-8 pr-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-brand-500 focus:border-transparent transition-all duration-200"
                           placeholder="0.00">
                </div>
                @error('total')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="mb-6">
            <label for="observaciones" class="block text-sm font-medium text-gray-700 mb-2">Observaciones</label>
            <textarea name="observaciones" id="observaciones" rows="4"
                      class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-brand-500 focus:border-transparent transition-all duration-200"
                      placeholder="Notas adicionales sobre el pedido, instrucciones especiales, etc...">{{ old('observaciones') }}</textarea>
            @error('observaciones')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex gap-4 pt-6">
            <a href="{{ route('admin.pedidos.index') }}" 
               class="flex-1 bg-white hover:bg-gray-50 text-gray-700 border border-gray-300 font-semibold py-3 px-6 rounded-xl text-center transition-all duration-200 hover:shadow-lg">
                <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                Cancelar
            </a>
            <button type="submit" 
                    class="flex-1 bg-brand-500 hover:bg-brand-600 text-white font-semibold py-3 px-6 rounded-xl transition-all duration-200 transform hover:scale-105 shadow-lg hover:shadow-xl">
                <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                </svg>
                Crear Pedido
            </button>
        </div>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const numeroPedidoInput = document.getElementById('numero_pedido');
    const fechaPedidoInput = document.getElementById('fecha_pedido');
    
    // Generar sugerencia de número de pedido cuando se cambia la fecha
    fechaPedidoInput.addEventListener('change', function() {
        if (!numeroPedidoInput.value) {
            const fecha = new Date(this.value);
            const year = fecha.getFullYear();
            const month = String(fecha.getMonth() + 1).padStart(2, '0');
            const day = String(fecha.getDate()).padStart(2, '0');
            numeroPedidoInput.placeholder = `PED-${year}${month}${day}-001`;
        }
    });

    // Validación de fechas
    const fechaEntregaInput = document.getElementById('fecha_entrega');
    
    fechaPedidoInput.addEventListener('change', function() {
        if (fechaEntregaInput.value && fechaEntregaInput.value < this.value) {
            fechaEntregaInput.setCustomValidity('La fecha de entrega no puede ser anterior a la fecha del pedido');
        } else {
            fechaEntregaInput.setCustomValidity('');
        }
    });

    fechaEntregaInput.addEventListener('change', function() {
        if (this.value && this.value < fechaPedidoInput.value) {
            this.setCustomValidity('La fecha de entrega no puede ser anterior a la fecha del pedido');
        } else {
            this.setCustomValidity('');
        }
    });

    // Sugerir formato al hacer focus en el campo número de pedido
    numeroPedidoInput.addEventListener('focus', function() {
        if (!this.value && fechaPedidoInput.value) {
            const fecha = new Date(fechaPedidoInput.value);
            const year = fecha.getFullYear();
            const month = String(fecha.getMonth() + 1).padStart(2, '0');
            const day = String(fecha.getDate()).padStart(2, '0');
            this.placeholder = `PED-${year}${month}${day}-001`;
        }
    });
});
</script>
@endsection