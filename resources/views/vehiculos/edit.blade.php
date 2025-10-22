@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg mb-6">
            <div class="p-6 sm:px-20 bg-white border-b border-gray-200">
                <div class="flex justify-between items-center">
                    <div>
                        <h1 class="text-2xl font-semibold text-gray-900">
                            <i class="fas fa-edit mr-2 text-blue-600"></i>
                            Editar Vehículo
                        </h1>
                        <p class="mt-1 text-sm text-gray-600">Modifica la información del vehículo {{ $vehiculo->Placa }}</p>
                    </div>
                    <a href="{{ route('gestion.vehiculos.index') }}"
                       class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded-lg transition duration-200">
                        <i class="fas fa-arrow-left mr-2"></i>Regresar
                    </a>
                </div>
            </div>
        </div>

        <!-- Formulario -->
        <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
            <form method="POST" action="{{ route('gestion.vehiculos.update', $vehiculo->Placa) }}" enctype="multipart/form-data" class="p-6">
                @csrf
                @method('PUT')

                <!-- Errores de validación -->
                @if($errors->any())
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6" role="alert">
                        <div class="flex">
                            <div class="py-1"><i class="fas fa-exclamation-circle mr-2"></i></div>
                            <div>
                                <strong class="font-bold">Error en el formulario:</strong>
                                <ul class="mt-1 ml-2">
                                    @foreach($errors->all() as $error)
                                        <li>• {{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </div>
                @endif

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Información Básica -->
                    <div class="md:col-span-2">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Información Básica</h3>
                    </div>

                    <div>
                        <label for="placa" class="block text-sm font-medium text-gray-700 mb-1">Placa *</label>
                        <input type="text" name="placa" id="placa" value="{{ old('placa', $vehiculo->Placa) }}" required
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 @error('placa') border-red-500 @enderror">
                        @error('placa')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="tipo" class="block text-sm font-medium text-gray-700 mb-1">Tipo *</label>
                        <input type="text" name="tipo" id="tipo" value="{{ old('tipo', $vehiculo->Tipo) }}" required
                               placeholder="Ej: Automóvil, Camioneta, Bus, etc."
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 @error('tipo') border-red-500 @enderror">
                        @error('tipo')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="marca" class="block text-sm font-medium text-gray-700 mb-1">Marca *</label>
                        <input type="text" name="marca" id="marca" value="{{ old('marca', $vehiculo->Marca) }}" required
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 @error('marca') border-red-500 @enderror">
                        @error('marca')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="modelo" class="block text-sm font-medium text-gray-700 mb-1">Modelo *</label>
                        <input type="text" name="modelo" id="modelo" value="{{ old('modelo', $vehiculo->Modelo) }}" required
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 @error('modelo') border-red-500 @enderror">
                        @error('modelo')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="anio" class="block text-sm font-medium text-gray-700 mb-1">Año *</label>
                        <input type="number" name="anio" id="anio" value="{{ old('anio', $vehiculo->Anio) }}" required
                               min="1900" max="{{ date('Y') + 1 }}"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 @error('anio') border-red-500 @enderror">
                        @error('anio')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="color" class="block text-sm font-medium text-gray-700 mb-1">Color *</label>
                        <input type="text" name="color" id="color" value="{{ old('color', $vehiculo->Color) }}" required
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 @error('color') border-red-500 @enderror">
                        @error('color')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Información Técnica -->
                    <div class="md:col-span-2 mt-6">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Información Técnica</h3>
                    </div>

                    <div>
                        <label for="motor" class="block text-sm font-medium text-gray-700 mb-1">Motor</label>
                        <input type="text" name="motor" id="motor" value="{{ old('motor', $vehiculo->Motor) }}"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 @error('motor') border-red-500 @enderror">
                        @error('motor')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="numero_chasis" class="block text-sm font-medium text-gray-700 mb-1">Número de Chasis</label>
                        <input type="text" name="numero_chasis" id="numero_chasis" value="{{ old('numero_chasis', $vehiculo->NumeroChasis) }}"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 @error('numero_chasis') border-red-500 @enderror">
                        @error('numero_chasis')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="registro" class="block text-sm font-medium text-gray-700 mb-1">Registro</label>
                        <input type="text" name="registro" id="registro" value="{{ old('registro', $vehiculo->Registro) }}"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 @error('registro') border-red-500 @enderror">
                        @error('registro')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="kilometro" class="block text-sm font-medium text-gray-700 mb-1">Kilometraje *</label>
                        <input type="number" name="kilometro" id="kilometro" value="{{ old('kilometro', $vehiculo->Kilometro) }}" min="0" required
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 @error('kilometro') border-red-500 @enderror">
                        @error('kilometro')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="estado_vehiculo" class="block text-sm font-medium text-gray-700 mb-1">Estado *</label>
                        <select name="estado_vehiculo" id="estado_vehiculo" required
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 @error('estado_vehiculo') border-red-500 @enderror">
                            <option value="">Selecciona un estado</option>
                            <option value="Activo" {{ old('estado_vehiculo', $vehiculo->estado_vehiculo) == 'Activo' ? 'selected' : '' }}>Activo</option>
                            <option value="Inactivo" {{ old('estado_vehiculo', $vehiculo->estado_vehiculo) == 'Inactivo' ? 'selected' : '' }}>Inactivo</option>
                            <option value="Mantenimiento" {{ old('estado_vehiculo', $vehiculo->estado_vehiculo) == 'Mantenimiento' ? 'selected' : '' }}>Mantenimiento</option>
                            <option value="Accidentado" {{ old('estado_vehiculo', $vehiculo->estado_vehiculo) == 'Accidentado' ? 'selected' : '' }}>Accidentado</option>
                        </select>
                        @error('estado_vehiculo')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="md:col-span-2">
                        <label for="equipo" class="block text-sm font-medium text-gray-700 mb-1">Equipo</label>
                        <textarea name="equipo" id="equipo" rows="3"
                                  class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 @error('equipo') border-red-500 @enderror">{{ old('equipo', $vehiculo->Equipo) }}</textarea>
                        @error('equipo')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Asignación y Fotos -->
                    <div class="md:col-span-2 mt-6">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Asignación y Observaciones</h3>
                    </div>

                    <div>
                        <label for="responsable" class="block text-sm font-medium text-gray-700 mb-1">Responsable</label>
                        <input type="text" name="responsable" id="responsable" value="{{ old('responsable', $vehiculo->Responsable) }}"
                               placeholder="Nombre del responsable"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 @error('responsable') border-red-500 @enderror">
                        @error('responsable')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="identidad" class="block text-sm font-medium text-gray-700 mb-1">Identidad</label>
                        <input type="text" name="identidad" id="identidad" value="{{ old('identidad', $vehiculo->identidad) }}"
                               placeholder="Número de identidad"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 @error('identidad') border-red-500 @enderror">
                        @error('identidad')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="nombre_completo" class="block text-sm font-medium text-gray-700 mb-1">Nombre Completo</label>
                        <input type="text" name="nombre_completo" id="nombre_completo" value="{{ old('nombre_completo', $vehiculo->nombre_completo) }}"
                               placeholder="Nombre completo del responsable"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 @error('nombre_completo') border-red-500 @enderror">
                        @error('nombre_completo')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="grado" class="block text-sm font-medium text-gray-700 mb-1">Grado</label>
                        <input type="text" name="grado" id="grado" value="{{ old('grado', $vehiculo->grado) }}"
                               placeholder="Grado militar o posición"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 @error('grado') border-red-500 @enderror">
                        @error('grado')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="celular" class="block text-sm font-medium text-gray-700 mb-1">Celular</label>
                        <input type="tel" name="celular" id="celular" value="{{ old('celular', $vehiculo->celular) }}"
                               placeholder="Número de teléfono"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 @error('celular') border-red-500 @enderror">
                        @error('celular')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="foto_perfil" class="block text-sm font-medium text-gray-700 mb-1">Foto del Responsable</label>
                        @if($vehiculo->foto_perfil)
                            <div class="mb-2">
                                <img src="{{ Storage::url($vehiculo->foto_perfil) }}" alt="Foto actual" class="h-20 w-20 rounded-full object-cover">
                                <p class="text-xs text-gray-500">Foto actual</p>
                            </div>
                        @endif
                        <input type="file" name="foto_perfil" id="foto_perfil" accept="image/*"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 @error('foto_perfil') border-red-500 @enderror">
                        <p class="mt-1 text-xs text-gray-500">Formatos permitidos: JPG, PNG. Tamaño máximo: 2MB. Deja vacío para mantener la actual.</p>
                        @error('foto_perfil')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="foto_vehiculo" class="block text-sm font-medium text-gray-700 mb-1">Foto del Vehículo</label>
                        @if($vehiculo->foto_vehiculo)
                            <div class="mb-2">
                                <img src="{{ Storage::url($vehiculo->foto_vehiculo) }}" alt="Foto actual del vehículo" class="h-20 w-20 rounded object-cover">
                                <p class="text-xs text-gray-500">Foto actual del vehículo</p>
                            </div>
                        @endif
                        <input type="file" name="foto_vehiculo" id="foto_vehiculo" accept="image/*"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 @error('foto_vehiculo') border-red-500 @enderror">
                        <p class="mt-1 text-xs text-gray-500">Formatos permitidos: JPG, PNG. Tamaño máximo: 2MB. Deja vacío para mantener la actual.</p>
                        @error('foto_vehiculo')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="md:col-span-2">
                        <label for="observacion" class="block text-sm font-medium text-gray-700 mb-1">Observaciones</label>
                        <textarea name="observacion" id="observacion" rows="3"
                                  class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 @error('observacion') border-red-500 @enderror">{{ old('observacion', $vehiculo->Observacion) }}</textarea>
                        @error('observacion')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Botones -->
                <div class="flex justify-end space-x-4 mt-8 pt-6 border-t border-gray-200">
                    <a href="{{ route('gestion.vehiculos.index') }}"
                       class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-6 rounded-lg transition duration-200">
                        Cancelar
                    </a>
                    <button type="submit"
                            class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded-lg transition duration-200">
                        <i class="fas fa-save mr-2"></i>Actualizar Vehículo
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@php
    use Illuminate\Support\Facades\Storage;
@endphp

@endsection