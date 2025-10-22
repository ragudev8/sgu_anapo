@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
            <div class="p-6 lg:p-8 bg-white border-b border-gray-200">
                <div class="flex justify-between items-center mb-6">
                    <div>
                        <h1 class="text-2xl font-bold text-gray-900">Vehículos de Academia</h1>
                        <p class="text-sm text-gray-600">Vehículos asignados a la institución y uso general</p>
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

                @if(session('success'))
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                        {{ session('success') }}
                    </div>
                @endif

                <!-- Estadísticas -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
                    <div class="bg-green-100 p-4 rounded-lg">
                        <div class="flex items-center">
                            <div class="flex-1">
                                <p class="text-sm font-medium text-green-600">Vehículos de Academia</p>
                                <p class="text-2xl font-bold text-green-900">{{ $vehiculos->count() }}</p>
                            </div>
                            <div class="p-2 bg-green-500 rounded-full">
                                <i class="fas fa-graduation-cap text-white"></i>
                            </div>
                        </div>
                    </div>
                    <div class="bg-blue-100 p-4 rounded-lg">
                        <div class="flex items-center">
                            <div class="flex-1">
                                <p class="text-sm font-medium text-blue-600">Disponibles</p>
                                <p class="text-2xl font-bold text-blue-900">{{ $vehiculos->where('estado_vehiculo', 'Activo')->count() }}</p>
                            </div>
                            <div class="p-2 bg-blue-500 rounded-full">
                                <i class="fas fa-check-circle text-white"></i>
                            </div>
                        </div>
                    </div>
                    <div class="bg-yellow-100 p-4 rounded-lg">
                        <div class="flex items-center">
                            <div class="flex-1">
                                <p class="text-sm font-medium text-yellow-600">En Mantenimiento</p>
                                <p class="text-2xl font-bold text-yellow-900">{{ $vehiculos->where('estado_vehiculo', 'Mantenimiento')->count() }}</p>
                            </div>
                            <div class="p-2 bg-yellow-500 rounded-full">
                                <i class="fas fa-tools text-white"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Tabla de vehículos de academia -->
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Placa</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Vehículo</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tipo</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Estado</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kilometraje</th>
                                <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($vehiculos as $vehiculo)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center">
                                            @if($vehiculo->foto_vehiculo)
                                                <img class="h-10 w-10 rounded mr-3 object-cover" src="{{ Storage::url($vehiculo->foto_vehiculo) }}" alt="Vehículo">
                                            @else
                                                <div class="h-10 w-10 bg-gray-200 rounded mr-3 flex items-center justify-center">
                                                    <i class="fas fa-car text-gray-400"></i>
                                                </div>
                                            @endif
                                            <div class="text-sm font-medium text-gray-900">{{ $vehiculo->Placa }}</div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-900 font-medium">{{ $vehiculo->Marca }} {{ $vehiculo->Modelo }}</div>
                                        <div class="text-sm text-gray-500">{{ $vehiculo->Anio }} • {{ $vehiculo->Color }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        {{ $vehiculo->Tipo }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full
                                            @switch($vehiculo->estado_vehiculo ?? 'Activo')
                                                @case('Activo') bg-green-100 text-green-800 @break
                                                @case('Mantenimiento') bg-yellow-100 text-yellow-800 @break
                                                @case('Accidentado') bg-red-100 text-red-800 @break
                                                @case('Inactivo') bg-gray-100 text-gray-800 @break
                                                @default bg-green-100 text-green-800
                                            @endswitch">
                                            {{ $vehiculo->estado_vehiculo ?? 'Activo' }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        {{ number_format($vehiculo->Kilometro) }} km
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-center">
                                        <div class="flex justify-center space-x-3">
                                            <button onclick="verDetalles('{{ $vehiculo->Placa }}')"
                                                    class="p-2 text-blue-600 hover:text-blue-900 hover:bg-blue-50 rounded-full transition-colors duration-200"
                                                    title="Ver detalles">
                                                <i class="fas fa-eye text-sm"></i>
                                            </button>
                                            <button onclick="editarVehiculo('{{ $vehiculo->Placa }}')"
                                                    class="p-2 text-indigo-600 hover:text-indigo-900 hover:bg-indigo-50 rounded-full transition-colors duration-200"
                                                    title="Editar">
                                                <i class="fas fa-edit text-sm"></i>
                                            </button>
                                            <button onclick="asignarVehiculo('{{ $vehiculo->Placa }}')"
                                                    class="p-2 text-green-600 hover:text-green-900 hover:bg-green-50 rounded-full transition-colors duration-200"
                                                    title="Asignar a personal">
                                                <i class="fas fa-user-plus text-sm"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-4 text-center text-gray-500">
                                        <div class="flex flex-col items-center justify-center py-8">
                                            <i class="fas fa-graduation-cap text-4xl text-gray-300 mb-4"></i>
                                            <p class="text-lg">No hay vehículos de academia registrados</p>
                                            <p class="text-sm text-gray-400 mt-2">Los vehículos sin asignar aparecerán aquí</p>
                                        </div>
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

<!-- Modal para asignar vehículo -->
<div id="modal-asignar" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
    <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
        <div class="mt-3 text-center">
            <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-green-100">
                <i class="fas fa-user-plus text-green-600 text-xl"></i>
            </div>
            <h3 class="text-lg font-medium text-gray-900 mt-4">Asignar Vehículo</h3>
            <div class="mt-2 px-7 py-3">
                <p class="text-sm text-gray-500">
                    ¿Deseas asignar este vehículo a una persona específica?
                </p>
            </div>
            <div class="items-center px-4 py-3">
                <form id="form-asignar" method="POST" action="">
                    @csrf
                    @method('PUT')
                    <div class="flex justify-center space-x-4">
                        <button type="button" onclick="cerrarModalAsignar()"
                                class="px-4 py-2 bg-gray-500 text-white text-base font-medium rounded-md shadow-sm hover:bg-gray-600">
                            Cancelar
                        </button>
                        <button type="button" onclick="editarVehiculo(document.getElementById('form-asignar').dataset.placa)"
                                class="px-4 py-2 bg-green-600 text-white text-base font-medium rounded-md shadow-sm hover:bg-green-700">
                            Asignar
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function verDetalles(placaVehiculo) {
    window.location.href = '/gestion-vehiculos/' + placaVehiculo;
}

function editarVehiculo(placaVehiculo) {
    window.location.href = '/gestion-vehiculos/' + placaVehiculo + '/edit';
}

function asignarVehiculo(placaVehiculo) {
    document.getElementById('form-asignar').dataset.placa = placaVehiculo;
    document.getElementById('modal-asignar').classList.remove('hidden');
}

function cerrarModalAsignar() {
    document.getElementById('modal-asignar').classList.add('hidden');
}

// Cerrar modal al hacer clic fuera de él
window.onclick = function(event) {
    let modal = document.getElementById('modal-asignar');
    if (event.target == modal) {
        cerrarModalAsignar();
    }
}
</script>

@php
    use Illuminate\Support\Facades\Storage;
@endphp

@endsection