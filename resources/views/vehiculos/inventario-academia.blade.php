<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('Inventario de Vehículos - Academia') }}
            </h2>
            <div class="flex space-x-2">
                <a href="{{ route('gestion.vehiculos.dashboard-inventario') }}"
                   class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                    Dashboard
                </a>
                <a href="{{ route('gestion.vehiculos.registros-mision') }}"
                   class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
                    Registros de Misión
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Estadísticas -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-6">
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-xl sm:rounded-lg p-6">
                    <div class="flex items-center">
                        <div class="p-3 rounded-full bg-blue-600 bg-opacity-75">
                            <svg class="h-8 w-8 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                            </svg>
                        </div>
                        <div class="ml-5 w-0 flex-1">
                            <dl>
                                <dt class="text-sm font-medium text-gray-500 dark:text-gray-400 truncate">Total Vehículos</dt>
                                <dd class="text-lg font-medium text-gray-900 dark:text-white">{{ $stats['total'] }}</dd>
                            </dl>
                        </div>
                    </div>
                </div>

                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-xl sm:rounded-lg p-6">
                    <div class="flex items-center">
                        <div class="p-3 rounded-full bg-green-600 bg-opacity-75">
                            <svg class="h-8 w-8 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <div class="ml-5 w-0 flex-1">
                            <dl>
                                <dt class="text-sm font-medium text-gray-500 dark:text-gray-400 truncate">Disponibles</dt>
                                <dd class="text-lg font-medium text-gray-900 dark:text-white">{{ $stats['disponibles'] }}</dd>
                            </dl>
                        </div>
                    </div>
                </div>

                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-xl sm:rounded-lg p-6">
                    <div class="flex items-center">
                        <div class="p-3 rounded-full bg-yellow-600 bg-opacity-75">
                            <svg class="h-8 w-8 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <div class="ml-5 w-0 flex-1">
                            <dl>
                                <dt class="text-sm font-medium text-gray-500 dark:text-gray-400 truncate">En Misión</dt>
                                <dd class="text-lg font-medium text-gray-900 dark:text-white">{{ $stats['en_mision'] }}</dd>
                            </dl>
                        </div>
                    </div>
                </div>

                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-xl sm:rounded-lg p-6">
                    <div class="flex items-center">
                        <div class="p-3 rounded-full bg-red-600 bg-opacity-75">
                            <svg class="h-8 w-8 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 15.5c-.77.833.192 2.5 1.732 2.5z"></path>
                            </svg>
                        </div>
                        <div class="ml-5 w-0 flex-1">
                            <dl>
                                <dt class="text-sm font-medium text-gray-500 dark:text-gray-400 truncate">Mantenimiento</dt>
                                <dd class="text-lg font-medium text-gray-900 dark:text-white">{{ $stats['mantenimiento'] }}</dd>
                            </dl>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Filtros Compactos -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-xl sm:rounded-lg mb-4">
                <form method="GET" class="p-4">
                    <div class="flex flex-wrap items-end gap-3">
                        <!-- Primera fila -->
                        <div class="flex-1 min-w-64">
                            <label for="buscar" class="block text-xs font-medium text-gray-700 dark:text-gray-300 mb-1">Buscar</label>
                            <input type="text" name="buscar" id="buscar" value="{{ request('buscar') }}"
                                   placeholder="Placa, marca, modelo..."
                                   class="focus:ring-red-500 focus:border-red-500 block w-full shadow-sm text-sm border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-md py-1.5">
                        </div>

                        <div class="w-36">
                            <label for="tipo" class="block text-xs font-medium text-gray-700 dark:text-gray-300 mb-1">Tipo</label>
                            <select name="tipo" id="tipo" class="block w-full py-1.5 px-2 border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white bg-white rounded-md shadow-sm focus:outline-none focus:ring-red-500 focus:border-red-500 text-sm">
                                <option value="">Todos</option>
                                @foreach($tipos as $tipo)
                                    <option value="{{ $tipo }}" {{ request('tipo') == $tipo ? 'selected' : '' }}>{{ $tipo }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="w-36">
                            <label for="estado" class="block text-xs font-medium text-gray-700 dark:text-gray-300 mb-1">Estado</label>
                            <select name="estado" id="estado" class="block w-full py-1.5 px-2 border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white bg-white rounded-md shadow-sm focus:outline-none focus:ring-red-500 focus:border-red-500 text-sm">
                                <option value="">Todos</option>
                                @foreach($estados as $estado)
                                    <option value="{{ $estado->IdEstadoVehiculo }}" {{ request('estado') == $estado->IdEstadoVehiculo ? 'selected' : '' }}>{{ $estado->Estado }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="w-36">
                            <label for="en_mision" class="block text-xs font-medium text-gray-700 dark:text-gray-300 mb-1">Disponibilidad</label>
                            <select name="en_mision" id="en_mision" class="block w-full py-1.5 px-2 border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white bg-white rounded-md shadow-sm focus:outline-none focus:ring-red-500 focus:border-red-500 text-sm">
                                <option value="">Todos</option>
                                <option value="0" {{ request('en_mision') === '0' ? 'selected' : '' }}>Disponibles</option>
                                <option value="1" {{ request('en_mision') === '1' ? 'selected' : '' }}>En Misión</option>
                            </select>
                        </div>

                        <div class="flex gap-2">
                            <button type="submit" class="bg-red-600 hover:bg-red-700 text-white font-medium py-1.5 px-4 rounded text-sm transition-colors">
                                Filtrar
                            </button>
                            @if(request()->hasAny(['buscar', 'tipo', 'estado', 'en_mision']))
                                <a href="{{ route('gestion.vehiculos.inventario-academia') }}" class="bg-gray-500 hover:bg-gray-600 text-white font-medium py-1.5 px-3 rounded text-sm transition-colors">
                                    Limpiar
                                </a>
                            @endif
                        </div>
                    </div>
                </form>
            </div>

            <!-- Lista de Vehículos -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-xl sm:rounded-lg">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-600">
                        <thead class="bg-gray-50 dark:bg-gray-700">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Vehículo</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Estado</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Disponibilidad</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Kilometraje</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Responsable</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Último Registro</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-600">
                            @forelse($vehiculos as $vehiculo)
                                @php
                                    $ultimoRegistro = $vehiculo->registros->first();
                                    $enMision = $ultimoRegistro && $ultimoRegistro->tipo_registro === 'salida';
                                @endphp
                                <tr class="hover:bg-gray-50 dark:hover:bg-gray-700">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center">
                                            <div>
                                                <div class="text-sm font-medium text-gray-900 dark:text-white">{{ $vehiculo->Placa }}</div>
                                                <div class="text-sm text-gray-500 dark:text-gray-400">{{ $vehiculo->Marca }} {{ $vehiculo->Modelo }}</div>
                                                <div class="text-xs text-gray-400 dark:text-gray-500">{{ $vehiculo->Tipo }} - {{ $vehiculo->Anio }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                            {{ $vehiculo->estadoVehiculo->IdEstadoVehiculo == 1 ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                            {{ $vehiculo->estadoVehiculo->Estado ?? 'Sin estado' }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        @if($enMision)
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                                En Misión
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                                Disponible
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-white">
                                        {{ number_format($vehiculo->Kilometro) }} km
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-white">
                                        {{ $vehiculo->Responsable ?? 'Sin asignar' }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">
                                        @if($ultimoRegistro)
                                            <div>{{ $ultimoRegistro->tipo_registro }} - {{ $ultimoRegistro->hora_fecha->format('d/m/Y H:i') }}</div>
                                            <div class="text-xs">Cadete: {{ $ultimoRegistro->id_cadete }}</div>
                                        @else
                                            Sin registros
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                        <div class="flex space-x-2">
                                            <a href="{{ route('gestion.vehiculos.show', $vehiculo->Placa) }}"
                                               class="text-red-600 hover:text-red-900 dark:text-red-400 dark:hover:text-red-300">
                                                Ver
                                            </a>
                                            <a href="{{ route('gestion.vehiculos.edit', $vehiculo->Placa) }}"
                                               class="text-blue-600 hover:text-blue-900 dark:text-blue-400 dark:hover:text-blue-300">
                                                Editar
                                            </a>
                                            <button onclick="mostrarFormularioRegistro('{{ $vehiculo->Placa }}')"
                                                    class="text-green-600 hover:text-green-900 dark:text-green-400 dark:hover:text-green-300">
                                                {{ $enMision ? 'Entrada' : 'Salida' }}
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400 text-center">
                                        No se encontraron vehículos.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Paginación -->
                <div class="px-6 py-3 border-t border-gray-200 dark:border-gray-600">
                    {{ $vehiculos->appends(request()->query())->links() }}
                </div>
            </div>
        </div>
    </div>

    <!-- Modal para registro de movimientos -->
    <div id="modalRegistro" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden">
        <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white dark:bg-gray-800">
            <div class="mt-3">
                <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-4">Registrar Movimiento</h3>
                <form id="formRegistro">
                    @csrf
                    <input type="hidden" id="placa_vehiculo" name="placa">

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Tipo de Registro</label>
                        <select name="tipo_registro" id="tipo_registro" required class="mt-1 block w-full py-2 px-3 border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white bg-white rounded-md shadow-sm focus:outline-none focus:ring-red-500 focus:border-red-500 sm:text-sm">
                            <option value="salida">Salida</option>
                            <option value="entrada">Entrada</option>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Kilometraje Nuevo</label>
                        <input type="number" name="kilometraje_nuevo" id="kilometraje_nuevo" required min="0"
                               class="mt-1 focus:ring-red-500 focus:border-red-500 block w-full shadow-sm sm:text-sm border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-md">
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">ID Cadete</label>
                        <input type="text" name="id_cadete" id="id_cadete" required maxlength="20"
                               class="mt-1 focus:ring-red-500 focus:border-red-500 block w-full shadow-sm sm:text-sm border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-md">
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Conductor (Opcional)</label>
                        <input type="text" name="conductor" id="conductor" maxlength="50"
                               class="mt-1 focus:ring-red-500 focus:border-red-500 block w-full shadow-sm sm:text-sm border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-md">
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Observaciones</label>
                        <textarea name="observacion" id="observacion" rows="3"
                                  class="mt-1 focus:ring-red-500 focus:border-red-500 block w-full shadow-sm sm:text-sm border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-md"></textarea>
                    </div>

                    <div class="flex justify-end space-x-2">
                        <button type="button" onclick="cerrarModal()"
                                class="bg-gray-300 hover:bg-gray-400 text-black font-bold py-2 px-4 rounded">
                            Cancelar
                        </button>
                        <button type="submit"
                                class="bg-red-600 hover:bg-red-700 text-white font-bold py-2 px-4 rounded">
                            Registrar
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
    function mostrarFormularioRegistro(placa) {
        document.getElementById('placa_vehiculo').value = placa;
        document.getElementById('modalRegistro').classList.remove('hidden');

        // Obtener estado actual del vehículo
        fetch(`/gestion-vehiculos/estado-vehiculo/${placa}`)
            .then(response => response.json())
            .then(data => {
                const tipoSelect = document.getElementById('tipo_registro');
                const kilometrajeInput = document.getElementById('kilometraje_nuevo');

                // Preseleccionar tipo basado en estado
                if (data.en_mision) {
                    tipoSelect.value = 'entrada';
                } else {
                    tipoSelect.value = 'salida';
                }

                // Establecer kilometraje mínimo
                kilometrajeInput.min = data.vehiculo.Kilometro;
                kilometrajeInput.value = data.vehiculo.Kilometro;
            });
    }

    function cerrarModal() {
        document.getElementById('modalRegistro').classList.add('hidden');
        document.getElementById('formRegistro').reset();
    }

    document.getElementById('formRegistro').addEventListener('submit', function(e) {
        e.preventDefault();

        const formData = new FormData(this);

        fetch('/gestion-vehiculos/registrar-movimiento', {
            method: 'POST',
            body: formData,
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Movimiento registrado exitosamente');
                cerrarModal();
                location.reload();
            } else {
                alert('Error: ' + (data.error || 'Error desconocido'));
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error al registrar el movimiento');
        });
    });
    </script>
</x-app-layout>