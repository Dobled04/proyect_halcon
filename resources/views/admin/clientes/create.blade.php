@extends('layouts.admin')

@section('title', 'Nuevo Cliente')

@section('content')
<div class="bg-white rounded-xl shadow-2xl p-8 max-w-4xl mx-auto">
    <h2 class="text-3xl font-bold text-gray-800 mb-8">Crear Nuevo Cliente</h2>
    
    <form method="POST" action="{{ route('admin.clientes.store') }}" enctype="multipart/form-data" class="space-y-6">
        @csrf
        
        <!-- Campo de Imagen -->
        <div class="flex justify-center mb-6">
            <div class="text-center">
                <label class="block text-sm font-medium text-gray-700 mb-4">Imagen del Cliente</label>
                <div class="w-32 h-32 bg-gray-100 rounded-2xl border-2 border-dashed border-gray-300 flex items-center justify-center cursor-pointer hover:border-brand-400 transition-all mx-auto mb-2" onclick="document.getElementById('imagen').click()">
                    <input type="file" name="imagen" class="hidden" id="imagen" accept="image/*">
                    <div id="preview-icon" class="text-center">
                        <svg class="w-8 h-8 text-gray-400 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        <p class="text-xs text-gray-500 mt-2">Click para subir</p>
                    </div>
                    <img id="preview" class="w-full h-full object-cover rounded-2xl hidden">
                </div>
                @error('imagen') 
                    <p class="text-red-500 text-sm mt-2">{{ $message }}</p> 
                @enderror
            </div>
        </div>

        <div class="grid md:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Nombre *</label>
                <input type="text" name="nombre" value="{{ old('nombre') }}" 
                       class="input-primary @error('nombre') border-red-500 @enderror"
                       required>
                @error('nombre') 
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p> 
                @enderror
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Email *</label>
                <input type="email" name="email" value="{{ old('email') }}" 
                       class="input-primary @error('email') border-red-500 @enderror"
                       required>
                @error('email') 
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p> 
                @enderror
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Teléfono</label>
                <input type="text" name="telefono" value="{{ old('telefono') }}" 
                       class="input-primary">
                @error('telefono') 
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p> 
                @enderror
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Estado *</label>
                <select name="estado" class="input-primary" required>
                    <option value="">Seleccionar Estado</option>
                    <option value="activo" {{ old('estado') == 'activo' ? 'selected' : '' }}>Activo</option>
                    <option value="inactivo" {{ old('estado') == 'inactivo' ? 'selected' : '' }}>Inactivo</option>
                </select>
                @error('estado') 
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p> 
                @enderror
            </div>
            
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-2">Dirección</label>
                <textarea name="direccion" rows="3" class="input-primary">{{ old('direccion') }}</textarea>
                @error('direccion') 
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p> 
                @enderror
            </div>
        </div>
        
        <div class="flex gap-4 pt-6">
            <a href="{{ route('admin.clientes.index') }}" 
               class="btn-secondary flex-1 text-center">
                Cancelar
            </a>
            <button type="submit" 
                    class="btn-primary flex-1">
                <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                </svg>
                Crear Cliente
            </button>
        </div>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const imageInput = document.getElementById('imagen');
    const preview = document.getElementById('preview');
    const previewIcon = document.getElementById('preview-icon');
    
    imageInput.addEventListener('change', function(e) {
        const file = e.target.files[0];
        
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                preview.src = e.target.result;
                preview.classList.remove('hidden');
                previewIcon.classList.add('hidden');
            }
            reader.readAsDataURL(file);
        }
    });
    
    // También hacer clickable el contenedor
    preview.parentElement.addEventListener('click', function() {
        imageInput.click();
    });
});
</script>
@endsection