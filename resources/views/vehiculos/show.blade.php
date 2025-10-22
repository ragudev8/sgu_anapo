@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
            <div class="p-6 lg:p-8 bg-white border-b border-gray-200">
                <div class="flex justify-between items-center mb-6">
                    <div>
                        <h1 class="text-2xl font-bold text-gray-900">Detalles del Vehículo</h1>
                        <p class="text-sm text-gray-600">Información completa del vehículo {{ $vehiculo->Placa }}</p>
                    </div>
                    <div class="flex space-x-2">
                        <a href="{{ route('gestion.vehiculos.edit', $vehiculo->Placa) }}"
                           class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-lg transition duration-150">
                            <i class="fas fa-edit mr-2"></i>Editar
                        </a>
                        <a href="{{ route('gestion.vehiculos.index') }}" 
                           class="bg-gray-600 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded-lg transition duration-150">
                            <i class="fas fa-arrow-left mr-2"></i>Volver
                        </a>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Información Básica -->
                    <div class="md:col-span-2">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4 border-b pb-2">Información Básica</h3>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-500 mb-1">Placa</label>
                        <p class="text-lg font-semibold text-gray-900">{{ $vehiculo->Placa }}</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-500 mb-1">Estado</label>
                        <span class="inline-flex px-3 py-1 text-sm font-semibold rounded-full
                            @switch($vehiculo->estado_vehiculo)
                                @case('Activo') bg-green-100 text-green-800 @break
                                @case('Mantenimiento') bg-yellow-100 text-yellow-800 @break
                                @case('Accidentado') bg-red-100 text-red-800 @break
                                @case('Inactivo') bg-gray-100 text-gray-800 @break
                            @endswitch">
                            {{ $vehiculo->estado_vehiculo }}
                        </span>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-500 mb-1">Marca</label>
                        <p class="text-gray-900">{{ $vehiculo->Marca }}</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-500 mb-1">Modelo</label>
                        <p class="text-gray-900">{{ $vehiculo->Modelo }}</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-500 mb-1">Tipo</label>
                        <p class="text-gray-900">{{ $vehiculo->Tipo }}</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-500 mb-1">Año</label>
                        <p class="text-gray-900">{{ $vehiculo->Anio }}</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-500 mb-1">Color</label>
                        <p class="text-gray-900">{{ $vehiculo->Color }}</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-500 mb-1">Kilometraje</label>
                        <p class="text-gray-900">{{ number_format($vehiculo->Kilometro) }} km</p>
                    </div>

                    <!-- Información Técnica -->
                    <div class="md:col-span-2 mt-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4 border-b pb-2">Información Técnica</h3>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-500 mb-1">Motor</label>
                        <p class="text-gray-900">{{ $vehiculo->Motor ?: 'No especificado' }}</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-500 mb-1">Número de Chasis</label>
                        <p class="text-gray-900">{{ $vehiculo->NumeroChasis ?: 'No especificado' }}</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-500 mb-1">Registro</label>
                        <p class="text-gray-900">{{ $vehiculo->Registro ?: 'No especificado' }}</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-500 mb-1">Responsable</label>
                        <p class="text-gray-900">{{ $vehiculo->Responsable ?: 'Sin asignar' }}</p>
                    </div>

                    <!-- Equipo -->
                    @if($vehiculo->Equipo)
                    <div class="md:col-span-2 mt-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4 border-b pb-2">Equipo</h3>
                        <p class="text-gray-900 whitespace-pre-line">{{ $vehiculo->Equipo }}</p>
                    </div>
                    @endif

                    <!-- Observaciones -->
                    @if($vehiculo->Observacion)
                    <div class="md:col-span-2 mt-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4 border-b pb-2">Observaciones</h3>
                        <p class="text-gray-900 whitespace-pre-line">{{ $vehiculo->Observacion }}</p>
                    </div>
                    @endif

                    <!-- Información de Auditoría -->
                    <div class="md:col-span-2 mt-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4 border-b pb-2">Información del Sistema</h3>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-500 mb-1">Fecha de Registro</label>
                        <p class="text-gray-900">{{ $vehiculo->created_at->format('d/m/Y H:i') }}</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-500 mb-1">Última Actualización</label>
                        <p class="text-gray-900">{{ $vehiculo->updated_at->format('d/m/Y H:i') }}</p>
                    </div>
                </div>

                <!-- Acciones -->
                <div class="mt-8 pt-6 border-t border-gray-200">
                    <div class="flex justify-between">
                        <div class="flex space-x-2">
                            <a href="{{ route('gestion.vehiculos.edit', $vehiculo->Placa) }}" 
                               class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-lg transition duration-150">
                                <i class="fas fa-edit mr-2"></i>Editar Vehículo
                            </a>
                        </div>
                        <div class="flex space-x-2">
                            <form method="POST" action="{{ route('gestion.vehiculos.destroy', $vehiculo->Placa) }}" class="inline"
                                  onsubmit="return confirm('¿Estás seguro de eliminar este vehículo?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" 
                                        class="bg-red-600 hover:bg-red-700 text-white font-bold py-2 px-4 rounded-lg transition duration-150">
                                    <i class="fas fa-trash mr-2"></i>Eliminar
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection