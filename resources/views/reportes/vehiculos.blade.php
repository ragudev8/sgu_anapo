<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('Reporte de Vehículos en Misión') }}
            </h2>
            <div class="flex space-x-2">
                <button onclick="exportarExcel()" class="bg-green-600 hover:bg-green-700 text-white font-medium py-2 px-4 rounded text-sm">
                    <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                    Exportar Excel
                </button>
                <button onclick="imprimirReporte()" class="bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-4 rounded text-sm">
                    <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path>
                    </svg>
                    Imprimir
                </button>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Estadísticas del reporte -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-6">
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-xl sm:rounded-lg p-6">
                    <div class="flex items-center">
                        <div class="p-3 rounded-full bg-blue-600 bg-opacity-75">
                            <svg class="h-8 w-8 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                            </svg>
                        </div>
                        <div class="ml-5 w-0 flex-1">
                            <dl>
                                <dt class="text-sm font-medium text-gray-500 dark:text-gray-400 truncate">Total Registros</dt>
                                <dd class="text-lg font-medium text-gray-900 dark:text-white">{{ $stats['total_registros'] }}</dd>
                            </dl>
                        </div>
                    </div>
                </div>

                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-xl sm:rounded-lg p-6">
                    <div class="flex items-center">
                        <div class="p-3 rounded-full bg-yellow-600 bg-opacity-75">
                            <svg class="h-8 w-8 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                            </svg>
                        </div>
                        <div class="ml-5 w-0 flex-1">
                            <dl>
                                <dt class="text-sm font-medium text-gray-500 dark:text-gray-400 truncate">Salidas Hoy</dt>
                                <dd class="text-lg font-medium text-gray-900 dark:text-white">{{ $stats['salidas_hoy'] }}</dd>
                            </dl>
                        </div>
                    </div>
                </div>

                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-xl sm:rounded-lg p-6">
                    <div class="flex items-center">
                        <div class="p-3 rounded-full bg-green-600 bg-opacity-75">
                            <svg class="h-8 w-8 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16l4-4m0 0l4 4m-4-4v12"></path>
                            </svg>
                        </div>
                        <div class="ml-5 w-0 flex-1">
                            <dl>
                                <dt class="text-sm font-medium text-gray-500 dark:text-gray-400 truncate">Entradas Hoy</dt>
                                <dd class="text-lg font-medium text-gray-900 dark:text-white">{{ $stats['entradas_hoy'] }}</dd>
                            </dl>
                        </div>
                    </div>
                </div>

                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-xl sm:rounded-lg p-6">
                    <div class="flex items-center">
                        <div class="p-3 rounded-full bg-purple-600 bg-opacity-75">
                            <svg class="h-8 w-8 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                            </svg>
                        </div>
                        <div class="ml-5 w-0 flex-1">
                            <dl>
                                <dt class="text-sm font-medium text-gray-500 dark:text-gray-400 truncate">Vehículos Únicos</dt>
                                <dd class="text-lg font-medium text-gray-900 dark:text-white">{{ $stats['vehiculos_diferentes'] }}</dd>
                            </dl>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Filtros del reporte -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-xl sm:rounded-lg mb-6">
                <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-600">
                    <h3 class="text-lg font-medium text-gray-900 dark:text-white">
                        Filtros del Reporte
                    </h3>
                </div>
                <form method="GET" class="p-4">
                    <div class="flex flex-wrap items-end gap-3">
                        <div class="w-32">
                            <label for="fecha_inicio" class="block text-xs font-medium text-gray-700 dark:text-gray-300 mb-1">Fecha Inicio</label>
                            <input type="date" name="fecha_inicio" id="fecha_inicio" value="{{ request('fecha_inicio') }}"
                                   class="focus:ring-red-500 focus:border-red-500 block w-full shadow-sm text-sm border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-md py-1.5">
                        </div>

                        <div class="w-32">
                            <label for="fecha_fin" class="block text-xs font-medium text-gray-700 dark:text-gray-300 mb-1">Fecha Fin</label>
                            <input type="date" name="fecha_fin" id="fecha_fin" value="{{ request('fecha_fin') }}"
                                   class="focus:ring-red-500 focus:border-red-500 block w-full shadow-sm text-sm border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-md py-1.5">
                        </div>

                        <div class="flex-1 min-w-48">
                            <label for="placa" class="block text-xs font-medium text-gray-700 dark:text-gray-300 mb-1">Vehículo</label>
                            <select name="placa" id="placa" class="block w-full py-1.5 px-3 border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white bg-white rounded-md shadow-sm focus:outline-none focus:ring-red-500 focus:border-red-500 text-sm">
                                <option value="">Todos los vehículos</option>
                                @foreach($vehiculos as $vehiculo)
                                    <option value="{{ $vehiculo->Placa }}" {{ request('placa') == $vehiculo->Placa ? 'selected' : '' }}>
                                        {{ $vehiculo->Placa }} - {{ $vehiculo->Marca }} {{ $vehiculo->Modelo }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="w-40">
                            <label for="cadete" class="block text-xs font-medium text-gray-700 dark:text-gray-300 mb-1">Cadete</label>
                            <input type="text" name="cadete" id="cadete" value="{{ request('cadete') }}"
                                   placeholder="ID o nombre"
                                   class="focus:ring-red-500 focus:border-red-500 block w-full shadow-sm text-sm border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-md py-1.5">
                        </div>

                        <div class="w-28">
                            <label for="tipo_registro" class="block text-xs font-medium text-gray-700 dark:text-gray-300 mb-1">Tipo</label>
                            <select name="tipo_registro" id="tipo_registro" class="block w-full py-1.5 px-3 border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white bg-white rounded-md shadow-sm focus:outline-none focus:ring-red-500 focus:border-red-500 text-sm">
                                <option value="">Todos</option>
                                <option value="salida" {{ request('tipo_registro') == 'salida' ? 'selected' : '' }}>Salida</option>
                                <option value="entrada" {{ request('tipo_registro') == 'entrada' ? 'selected' : '' }}>Entrada</option>
                            </select>
                        </div>

                        <div class="flex gap-2">
                            <button type="submit" class="bg-red-600 hover:bg-red-700 text-white font-medium py-1.5 px-4 rounded text-sm">
                                Filtrar
                            </button>
                            @if(request()->hasAny(['fecha_inicio', 'fecha_fin', 'placa', 'cadete', 'tipo_registro']))
                                <a href="{{ route('reportes.vehiculos') }}"
                                   class="bg-gray-500 hover:bg-gray-600 text-white font-medium py-1.5 px-4 rounded text-sm">
                                    Limpiar
                                </a>
                            @endif
                        </div>
                    </div>
                </form>
            </div>

            <!-- Tabla de registros del reporte -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-xl sm:rounded-lg">
                <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-600">
                    <h3 class="text-lg font-medium text-gray-900 dark:text-white">
                        Reporte Detallado de Vehículos en Misión ({{ $registros->total() }} registros)
                    </h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                        Registros de vehículos que salen a misiones - Reporte generado el {{ now()->format('d/m/Y H:i:s') }}
                    </p>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-600">
                        <thead class="bg-gray-50 dark:bg-gray-700">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Fecha/Hora</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Vehículo</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Tipo</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Cadete</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Conductor</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Kilometraje</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Observaciones</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Registrado Por</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-600">
                            @forelse($registros as $registro)
                                <tr class="hover:bg-gray-50 dark:hover:bg-gray-700">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-medium text-gray-900 dark:text-white">
                                            {{ $registro->hora_fecha->format('d/m/Y') }}
                                        </div>
                                        <div class="text-sm text-gray-500 dark:text-gray-400">
                                            {{ $registro->hora_fecha->format('H:i:s') }}
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center">
                                            <div>
                                                <div class="text-sm font-medium text-gray-900 dark:text-white">{{ $registro->placa }}</div>
                                                @if($registro->vehiculo)
                                                    <div class="text-sm text-gray-500 dark:text-gray-400">
                                                        {{ $registro->vehiculo->Marca }} {{ $registro->vehiculo->Modelo }}
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                            {{ $registro->tipo_registro === 'salida' ? 'bg-yellow-100 text-yellow-800' : 'bg-green-100 text-green-800' }}">
                                            {{ ucfirst($registro->tipo_registro) }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-white">
                                        {{ $registro->id_cadete }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-white">
                                        {{ $registro->conductor ?? '-' }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-white">
                                        {{ number_format($registro->kilometraje_nuevo) }} km
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="text-sm text-gray-900 dark:text-white max-w-xs truncate" title="{{ $registro->observacion }}">
                                            {{ $registro->observacion ?? '-' }}
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">
                                        @if($registro->registradoPor)
                                            {{ $registro->registradoPor->name }}
                                        @else
                                            Sistema
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400 text-center">
                                        <div class="flex flex-col items-center justify-center py-8">
                                            <svg class="h-12 w-12 text-gray-300 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                            </svg>
                                            <p class="text-lg">No se encontraron registros</p>
                                            <p class="text-sm text-gray-400 mt-2">Ajusta los filtros para ver los datos del reporte</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Paginación -->
                <div class="px-6 py-3 border-t border-gray-200 dark:border-gray-600">
                    {{ $registros->appends(request()->query())->links() }}
                </div>
            </div>
        </div>
    </div>

    <script>
    // Auto-llenar fecha de inicio con hace 30 días si no hay filtros
    document.addEventListener('DOMContentLoaded', function() {
        const fechaInicio = document.getElementById('fecha_inicio');
        const fechaFin = document.getElementById('fecha_fin');

        if (!fechaInicio.value && !fechaFin.value) {
            const hoy = new Date();
            const hace30Dias = new Date(hoy.getTime() - (30 * 24 * 60 * 60 * 1000));

            fechaInicio.value = hace30Dias.toISOString().split('T')[0];
            fechaFin.value = hoy.toISOString().split('T')[0];
        }
    });

    function exportarExcel() {
        // Obtener parámetros actuales de la URL
        const params = new URLSearchParams(window.location.search);
        params.append('export', 'excel');

        // Crear y activar enlace de descarga
        const url = '{{ route("reportes.vehiculos") }}?' + params.toString();
        window.open(url, '_blank');
    }

    function imprimirReporte() {
        window.print();
    }
    </script>

    <style>
    @media print {
        .no-print {
            display: none !important;
        }

        .print-full-width {
            width: 100% !important;
            margin: 0 !important;
            padding: 0 !important;
        }
    }
    </style>
</x-app-layout>