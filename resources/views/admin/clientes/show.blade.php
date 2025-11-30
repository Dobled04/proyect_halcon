@extends('layouts.admin')

@section('title', 'Detalles de ' . $cliente->nombre)

@section('content')
<div class="bg-white rounded-xl shadow-2xl p-8 max-w-6xl mx-auto">
    <!-- Header con imagen e información básica -->
    <div class="flex flex-col md:flex-row items-start md:items-center gap-6 mb-8 pb-6 border-b border-gray-200">
        <!-- Imagen del cliente -->
        <div class="flex-shrink-0">
            @if($cliente->imagen)
                <img src="{{ asset('storage/' . $cliente->imagen) }}" 
                     alt="{{ $cliente->nombre }}"
                     class="w-32 h-32 rounded-2xl object-cover shadow-lg border-4 border-white">
            @else
                <div class="w-32 h-32 bg-gradient-to-r from-brand-500 to-accent-500 rounded-2xl flex items-center justify-center shadow-lg">
                    <svg class="w-16 h-16 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                </div>
            @endif
        </div>

        <!-- Información básica -->
        <div class="flex-1">
            <h1 class="text-3xl font-bold text-gray-800">{{ $cliente->nombre }}</h1>
            <p class="text-xl text-gray-600 mt-2">{{ $cliente->email }}</p>
            <div class="flex flex-wrap gap-4 mt-4">
                <span class="px-3 py-1 rounded-full text-sm font-medium {{ $cliente->estado == 'activo' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                    {{ ucfirst($cliente->estado) }}
                </span>
                <span class="px-3 py-1 bg-blue-100 text-blue-800 rounded-full text-sm font-medium">
                    {{ $cliente->pedidos_count ?? $cliente->pedidos()->count() }} pedidos
                </span>
            </div>
        </div>

        <!-- Botones de acción -->
        <div class="flex flex-col sm:flex-row gap-3">
            <a href="{{ route('admin.clientes.edit', $cliente) }}" 
               class="bg-brand-500 hover:bg-brand-600 text-white px-6 py-3 rounded-xl font-semibold transition-all duration-200 transform hover:scale-105 shadow-lg hover:shadow-xl flex items-center justify-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                </svg>
                Editar
            </a>
            <a href="{{ route('admin.clientes.index') }}" 
               class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-3 rounded-xl font-semibold transition-all duration-200 hover:shadow-lg flex items-center justify-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                Volver
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- Información Principal -->
        <div class="space-y-6">
            <div class="card p-6">
                <h3 class="text-xl font-semibold text-gray-800 mb-4 flex items-center">
                    <svg class="w-5 h-5 mr-2 text-brand-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                    Información Personal
                </h3>
                <dl class="space-y-4">
                    <div class="flex justify-between items-center py-2 border-b border-gray-100">
                        <dt class="text-sm font-medium text-gray-500">Nombre completo</dt>
                        <dd class="text-lg font-semibold text-gray-900">{{ $cliente->nombre }}</dd>
                    </div>
                    <div class="flex justify-between items-center py-2 border-b border-gray-100">
                        <dt class="text-sm font-medium text-gray-500">Email</dt>
                        <dd class="text-lg text-brand-600">{{ $cliente->email }}</dd>
                    </div>
                    <div class="flex justify-between items-center py-2 border-b border-gray-100">
                        <dt class="text-sm font-medium text-gray-500">Teléfono</dt>
                        <dd class="text-lg text-gray-900">{{ $cliente->telefono ?? 'N/A' }}</dd>
                    </div>
                </dl>
            </div>

            <div class="card p-6">
                <h3 class="text-xl font-semibold text-gray-800 mb-4 flex items-center">
                    <svg class="w-5 h-5 mr-2 text-brand-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    Dirección
                </h3>
                <p class="text-gray-700 leading-relaxed">
                    {{ $cliente->direccion ?? 'No especificada' }}
                </p>
            </div>
        </div>

        <!-- Información Adicional -->
        <div class="space-y-6">
            <div class="card p-6">
                <h3 class="text-xl font-semibold text-gray-800 mb-4 flex items-center">
                    <svg class="w-5 h-5 mr-2 text-brand-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    Información Adicional
                </h3>
                <dl class="space-y-4">
                    <div class="flex justify-between items-center py-2 border-b border-gray-100">
                        <dt class="text-sm font-medium text-gray-500">ID del Cliente</dt>
                        <dd class="text-sm font-mono text-gray-900">#{{ $cliente->id }}</dd>
                    </div>
                    <div class="flex justify-between items-center py-2 border-b border-gray-100">
                        <dt class="text-sm font-medium text-gray-500">Fecha de Creación</dt>
                        <dd class="text-sm text-gray-900">{{ $cliente->created_at->format('d/m/Y H:i') }}</dd>
                    </div>
                    <div class="flex justify-between items-center py-2 border-b border-gray-100">
                        <dt class="text-sm font-medium text-gray-500">Última Actualización</dt>
                        <dd class="text-sm text-gray-900">{{ $cliente->updated_at->format('d/m/Y H:i') }}</dd>
                    </div>
                    <div class="flex justify-between items-center py-2">
                        <dt class="text-sm font-medium text-gray-500">Total de Pedidos</dt>
                        <dd class="text-sm font-semibold text-brand-600">
                            {{ $cliente->pedidos_count ?? $cliente->pedidos()->count() }}
                        </dd>
                    </div>
                </dl>
            </div>
        </div>
    </div>

    <!-- Sección de Pedidos -->
    <div class="mt-8">
        <div class="card p-6">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-xl font-semibold text-gray-800 flex items-center">
                    <svg class="w-5 h-5 mr-2 text-brand-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                    </svg>
                    Pedidos del Cliente
                </h3>
                <a href="{{ route('admin.pedidos.create') }}" 
                   class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded-lg text-sm font-semibold transition-all duration-200 flex items-center">
                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    Nuevo Pedido
                </a>
            </div>
            
            @if(($cliente->pedidos_count ?? $cliente->pedidos()->count()) > 0)
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">N° Pedido</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Fecha</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Estado</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($cliente->pedidos as $pedido)
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium text-gray-900">{{ $pedido->numero_pedido }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-500">{{ $pedido->fecha_pedido->format('d/m/Y') }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-semibold text-gray-900">${{ number_format($pedido->total, 2) }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @php
                                    $estadoColors = [
                                        'pendiente' => 'bg-yellow-100 text-yellow-800',
                                        'procesando' => 'bg-blue-100 text-blue-800', 
                                        'enviado' => 'bg-indigo-100 text-indigo-800',
                                        'entregado' => 'bg-green-100 text-green-800',
                                        'cancelado' => 'bg-red-100 text-red-800'
                                    ];
                                @endphp
                                <span class="px-2 py-1 text-xs font-medium rounded-full {{ $estadoColors[$pedido->estado] }}">
                                    {{ ucfirst($pedido->estado) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                <a href="{{ route('admin.pedidos.show', $pedido) }}" 
                                   class="text-brand-600 hover:text-brand-900 mr-3">
                                    Ver
                                </a>
                                <a href="{{ route('admin.pedidos.edit', $pedido) }}" 
                                   class="text-blue-600 hover:text-blue-900">
                                    Editar
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @else
            <div class="text-center py-12">
                <svg class="mx-auto h-16 w-16 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
                <h3 class="mt-4 text-lg font-medium text-gray-900">No hay pedidos registrados</h3>
                <p class="mt-2 text-sm text-gray-500">Este cliente no tiene pedidos registrados en el sistema.</p>
                <div class="mt-6">
                    <a href="{{ route('admin.pedidos.create') }}" 
                       class="inline-flex items-center px-4 py-2 bg-brand-500 hover:bg-brand-600 text-white font-semibold rounded-lg transition-all duration-200 transform hover:scale-105">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                        </svg>
                        Crear Primer Pedido
                    </a>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection