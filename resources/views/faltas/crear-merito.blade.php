@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="bg-white rounded-lg shadow-lg p-6">
        <div class="flex items-center mb-6">
            <a href="{{ route('faltas.historial') }}" class="mr-4 text-gray-600 hover:text-gray-800">
                <i class="fas fa-arrow-left text-xl"></i>
            </a>
            <h1 class="text-3xl font-bold text-gray-800">Crear Nuevo Mérito</h1>
        </div>

        <form action="{{ route('faltas.store-merito') }}" method="POST" class="max-w-2xl">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Cadete -->
                <div>
                    <label for="IdCadete" class="block text-sm font-medium text-gray-700 mb-2">Cadete *</label>
                    <select name="IdCadete" id="IdCadete" required class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent">
                        <option value="">Seleccionar cadete</option>
                        @foreach($cadetes as $cadete)
                            <option value="{{ $cadete->Identidad }}" {{ old('IdCadete') == $cadete->Identidad ? 'selected' : '' }}>
                                {{ $cadete->Nombre }} ({{ $cadete->Identidad }})
                            </option>
                        @endforeach
                    </select>
                    @error('IdCadete')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Cantidad -->
                <div>
                    <label for="Cantidad" class="block text-sm font-medium text-gray-700 mb-2">Cantidad de Méritos *</label>
                    <input type="number" name="Cantidad" id="Cantidad" min="1" max="50" value="{{ old('Cantidad') }}" required 
                           class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent">
                    @error('Cantidad')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Acción -->
                <div class="md:col-span-2">
                    <label for="Accion" class="block text-sm font-medium text-gray-700 mb-2">Acción Meritoria *</label>
                    <textarea name="Accion" id="Accion" rows="4" required 
                              class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent"
                              placeholder="Describe la acción que merece reconocimiento...">{{ old('Accion') }}</textarea>
                    @error('Accion')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Manual -->
                <div>
                    <label for="Manual" class="block text-sm font-medium text-gray-700 mb-2">Manual/Referencia</label>
                    <input type="text" name="Manual" id="Manual" value="{{ old('Manual') }}" 
                           class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent"
                           placeholder="Ej: Manual de disciplina, Artículo 15">
                    @error('Manual')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Año -->
                <div>
                    <label for="Anio" class="block text-sm font-medium text-gray-700 mb-2">Año *</label>
                    <input type="number" name="Anio" id="Anio" min="2020" max="{{ date('Y') + 1 }}" value="{{ old('Anio', date('Y')) }}" required 
                           class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent">
                    @error('Anio')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Nombre Oficial -->
                <div class="md:col-span-2">
                    <label for="NombreOficial" class="block text-sm font-medium text-gray-700 mb-2">Nombre del Oficial *</label>
                    <input type="text" name="NombreOficial" id="NombreOficial" value="{{ old('NombreOficial') }}" required 
                           class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent"
                           placeholder="Nombre completo del oficial que otorga el mérito">
                    @error('NombreOficial')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="flex justify-end space-x-4 mt-8">
                <a href="{{ route('faltas.historial') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-2 rounded-md transition duration-200">
                    Cancelar
                </a>
                <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-6 py-2 rounded-md transition duration-200">
                    <i class="fas fa-save mr-2"></i>Guardar Mérito
                </button>
            </div>
        </form>
    </div>
</div>
@endsection