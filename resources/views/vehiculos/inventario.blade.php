@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
            <div class="p-6 lg:p-8 bg-white border-b border-gray-200">
                <div class="flex justify-between items-center mb-6">
                    <div>
                        <h1 class="text-2xl font-bold text-gray-900">Inventario de Vehículos</h1>
                        <p class="text-sm text-gray-600">Listado completo de todos los vehículos ordenados por marca y modelo</p>
                    </div>
                    <div class="flex space-x-2">
                        <a href="{{ route('gestion.vehiculos.create') }}" 
                           class="bg-red-600 hover:bg-red-700 text-white font-bold py-2 px-4 rounded-lg transition duration-150">
                            <i class="fas fa-plus mr-2"></i>Nuevo Vehículo
                        </a>
                        <a href="{{ route('gestion.vehiculos.index') }}" 
                           class="bg-gray-600 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded-lg transition duration-150">
                            <i class="fas fa-arrow-left mr-2"></i>Volver
                        </a>
                    </div>
                </div>

                <!-- Estadísticas -->
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
                    <div class="bg-green-100 p-4 rounded-lg">
                        <div class="flex items-center">
                            <div class="flex-1">
                                <p class="text-sm font-medium text-green-600">Activos</p>
                                <p class="text-2xl font-bold text-green-900">{{ $vehiculos->where('estado_vehiculo', 'Activo')->count() }}</p>
                            </div>
                            <div class="p-2 bg-green-500 rounded-full">
                                <i class="fas fa-check text-white"></i>
                            </div>
                        </div>
                    </div>
                    <div class="bg-yellow-100 p-4 rounded-lg">
                        <div class="flex items-center">
                            <div class="flex-1">
                                <p class="text-sm font-medium text-yellow-600">Mantenimiento</p>
                                <p class="text-2xl font-bold text-yellow-900">{{ $vehiculos->where('estado_vehiculo', 'Mantenimiento')->count() }}</p>
                            </div>
                            <div class="p-2 bg-yellow-500 rounded-full">
                                <i class="fas fa-wrench text-white"></i>
                            </div>
                        </div>
                    </div>
                    <div class="bg-red-100 p-4 rounded-lg">
                        <div class="flex items-center">
                            <div class="flex-1">
                                <p class="text-sm font-medium text-red-600">Accidentados</p>
                                <p class="text-2xl font-bold text-red-900">{{ $vehiculos->where('estado_vehiculo', 'Accidentado')->count() }}</p>
                            </div>
                            <div class="p-2 bg-red-500 rounded-full">
                                <i class="fas fa-exclamation-triangle text-white"></i>
                            </div>
                        </div>
                    </div>
                    <div class="bg-gray-100 p-4 rounded-lg">
                        <div class="flex items-center">
                            <div class="flex-1">
                                <p class="text-sm font-medium text-gray-600">Total</p>
                                <p class="text-2xl font-bold text-gray-900">{{ $vehiculos->count() }}</p>
                            </div>
                            <div class="p-2 bg-gray-500 rounded-full">
                                <i class="fas fa-car text-white"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Tabla de inventario -->
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">#</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Placa</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Marca/Modelo</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tipo</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Año</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Color</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Estado</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kilometraje</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Responsable</th>
                                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($vehiculos as $index => $vehiculo)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        {{ $index + 1 }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="font-medium text-gray-900">{{ $vehiculo->Placa }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-900 font-medium">{{ $vehiculo->Marca }}</div>
                                        <div class="text-sm text-gray-500">{{ $vehiculo->Modelo }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        {{ $vehiculo->Tipo }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        {{ $vehiculo->Anio }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        {{ $vehiculo->Color }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full
                                            @switch($vehiculo->estado_vehiculo)
                                                @case('Activo') bg-green-100 text-green-800 @break
                                                @case('Mantenimiento') bg-yellow-100 text-yellow-800 @break
                                                @case('Accidentado') bg-red-100 text-red-800 @break
                                                @case('Inactivo') bg-gray-100 text-gray-800 @break
                                            @endswitch">
                                            {{ $vehiculo->estado_vehiculo }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        {{ number_format($vehiculo->Kilometro) }} km
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        {{ $vehiculo->Responsable ?: 'Sin asignar' }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                        <div class="flex justify-end space-x-2">
                                            <a href="{{ route('gestion.vehiculos.show', $vehiculo->Placa) }}" 
                                               class="text-blue-600 hover:text-blue-900" title="Ver detalles">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('gestion.vehiculos.edit', $vehiculo->Placa) }}" 
                                               class="text-indigo-600 hover:text-indigo-900" title="Editar">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="10" class="px-6 py-4 text-center text-gray-500">
                                        No hay vehículos registrados en el inventario
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection