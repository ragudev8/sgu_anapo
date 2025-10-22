@extends('layouts.app')

@section('content')
<div class="bg-white dark:bg-gray-800 overflow-hidden shadow-xl sm:rounded-lg">
    <div class="p-6 lg:p-8 bg-white dark:bg-gray-800 dark:bg-gradient-to-bl dark:from-gray-700/50 dark:via-transparent border-b border-gray-200 dark:border-gray-700">
        <div class="flex justify-between items-center mb-6">
            <div>
                <h1 class="text-2xl font-semibold text-gray-900 dark:text-white">
                    @can('soporte-admin-gestionar-tickets')
                        Panel de Soporte - Gestión de Tickets
                    @else
                        Mis Tickets de Soporte
                    @endcan
                </h1>
                <p class="text-gray-600 dark:text-gray-400">
                    @can('soporte-admin-gestionar-tickets')
                        Gestiona todos los tickets del sistema organizados por prioridad
                    @else
                        Revisa el estado de tus solicitudes de soporte técnico
                    @endcan
                </p>
            </div>

            @can('soporte-admin-dashboard')
                <a href="{{ route('soporte.dashboard') }}"
                   class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg transition-colors">
                    <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M3 4a1 1 0 011-1h12a1 1 0 011 1v2a1 1 0 01-1 1H4a1 1 0 01-1-1V4zM3 10a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H4a1 1 0 01-1-1v-6zM14 9a1 1 0 00-1 1v6a1 1 0 001 1h2a1 1 0 001-1v-6a1 1 0 00-1-1h-2z"/>
                    </svg>
                    Dashboard
                </a>
            @elsecan('soporte-user-crear-tickets')
                <a href="{{ route('soporte.create') }}"
                   class="inline-flex items-center px-4 py-2 bg-green-600 hover:bg-green-700 text-white font-medium rounded-lg transition-colors">
                    <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z" clip-rule="evenodd"/>
                    </svg>
                    Nuevo Ticket
                </a>
            @endcan
        </div>

        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
                {{ session('success') }}
            </div>
        @endif

        <!-- Estadísticas -->
        @can('soporte-admin-gestionar-tickets')
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
            <div class="bg-blue-50 dark:bg-blue-900/20 p-4 rounded-lg">
                <div class="flex items-center">
                    <div class="p-2 bg-blue-600 rounded-lg">
                        <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-blue-600 dark:text-blue-400">Total Tickets</p>
                        <p class="text-2xl font-semibold text-gray-900 dark:text-white">{{ $estadisticas['total'] }}</p>
                    </div>
                </div>
            </div>

            <div class="bg-orange-50 dark:bg-orange-900/20 p-4 rounded-lg">
                <div class="flex items-center">
                    <div class="p-2 bg-orange-600 rounded-lg">
                        <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                        </svg>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-orange-600 dark:text-orange-400">Abiertos</p>
                        <p class="text-2xl font-semibold text-gray-900 dark:text-white">{{ $estadisticas['abiertos'] }}</p>
                    </div>
                </div>
            </div>

            <div class="bg-red-50 dark:bg-red-900/20 p-4 rounded-lg">
                <div class="flex items-center">
                    <div class="p-2 bg-red-600 rounded-lg">
                        <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                        </svg>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-red-600 dark:text-red-400">Alta Prioridad</p>
                        <p class="text-2xl font-semibold text-gray-900 dark:text-white">{{ $estadisticas['alta_prioridad'] }}</p>
                    </div>
                </div>
            </div>

            <div class="bg-gray-50 dark:bg-gray-700/20 p-4 rounded-lg">
                <div class="flex items-center">
                    <div class="p-2 bg-gray-600 rounded-lg">
                        <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"/>
                        </svg>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Sin Asignar</p>
                        <p class="text-2xl font-semibold text-gray-900 dark:text-white">{{ $estadisticas['sin_asignar'] }}</p>
                    </div>
                </div>
            </div>
        </div>
        @endcan

        <!-- Filtros -->
        <form method="GET" class="bg-gray-50 dark:bg-gray-700 p-4 rounded-lg mb-6">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Estado</label>
                    <select name="estado" class="w-full border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-white rounded-lg focus:ring-blue-500 focus:border-blue-500">
                        <option value="">Todos los estados</option>
                        @foreach(\App\Models\TicketSoporte::ESTADOS as $key => $value)
                            <option value="{{ $key }}" {{ request('estado') == $key ? 'selected' : '' }}>{{ $value }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Prioridad</label>
                    <select name="prioridad" class="w-full border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-white rounded-lg focus:ring-blue-500 focus:border-blue-500">
                        <option value="">Todas las prioridades</option>
                        @foreach(\App\Models\TicketSoporte::PRIORIDADES as $key => $value)
                            <option value="{{ $key }}" {{ request('prioridad') == $key ? 'selected' : '' }}>{{ $value }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Categoría</label>
                    <select name="categoria" class="w-full border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-white rounded-lg focus:ring-blue-500 focus:border-blue-500">
                        <option value="">Todas las categorías</option>
                        @foreach(\App\Models\TicketSoporte::CATEGORIAS as $key => $value)
                            <option value="{{ $key }}" {{ request('categoria') == $key ? 'selected' : '' }}>{{ $value }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="mt-4 flex gap-3">
                <button type="submit" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition-colors">
                    Aplicar Filtros
                </button>
                <a href="{{ route('soporte.index') }}" class="px-4 py-2 bg-gray-500 hover:bg-gray-600 text-white rounded-lg transition-colors">
                    Limpiar
                </a>
            </div>
        </form>

        <!-- Lista de Tickets -->
        <div class="space-y-4">
            @forelse($tickets as $ticket)
                <div class="bg-white dark:bg-gray-700 border border-gray-200 dark:border-gray-600 rounded-lg p-6 hover:shadow-md transition-shadow">
                    <div class="flex justify-between items-start mb-4">
                        <div class="flex-1">
                            <div class="flex items-center gap-3 mb-2">
                                <h3 class="text-lg font-semibold text-gray-900 dark:text-white">
                                    {{ $ticket->titulo }}
                                </h3>
                                <span class="px-2 py-1 text-xs font-medium rounded-full {{ $ticket->prioridad_color }}">
                                    {{ $ticket->prioridad_texto }}
                                </span>
                                <span class="px-2 py-1 text-xs font-medium rounded-full {{ $ticket->estado_color }}">
                                    {{ $ticket->estado_texto }}
                                </span>
                            </div>
                            <p class="text-gray-600 dark:text-gray-300 mb-2">{{ Str::limit($ticket->descripcion, 150) }}</p>
                            <div class="flex items-center gap-4 text-sm text-gray-500 dark:text-gray-400">
                                <span>{{ $ticket->numero_ticket }}</span>
                                <span>{{ $ticket->categoria_texto }}</span>
                                <span>{{ $ticket->created_at->format('d/m/Y H:i') }}</span>
                                @if($ticket->usuario)
                                    <span>Usuario: {{ $ticket->usuario->name }}</span>
                                @endif
                                @if($ticket->asignadoA)
                                    <span>Asignado a: {{ $ticket->asignadoA->name }}</span>
                                @endif
                            </div>
                        </div>
                        <div class="flex gap-2 ml-4">
                            <a href="{{ route('soporte.show', $ticket) }}"
                               class="px-3 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm rounded-lg transition-colors">
                                Ver Detalles
                            </a>

                            @if($ticket->usuario_id === Auth::id() && $ticket->rol_id === Auth::user()->activeRole->id && $ticket->estado === 'abierto')
                                <a href="{{ route('soporte.edit', $ticket) }}"
                                   class="px-3 py-2 bg-green-600 hover:bg-green-700 text-white text-sm rounded-lg transition-colors">
                                    <svg class="w-4 h-4 inline mr-1" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z"/>
                                    </svg>
                                    Editar
                                </a>

                                <form action="{{ route('soporte.destroy', $ticket) }}" method="POST" class="inline"
                                      onsubmit="return confirm('¿Estás seguro de que quieres eliminar este ticket? Esta acción no se puede deshacer.')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="px-3 py-2 bg-red-600 hover:bg-red-700 text-white text-sm rounded-lg transition-colors">
                                        <svg class="w-4 h-4 inline mr-1" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M9 2a1 1 0 000 2h2a1 1 0 100-2H9z" clip-rule="evenodd"/>
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8 7a1 1 0 012 0v4a1 1 0 11-2 0V7zm5-1a1 1 0 00-1 1v4a1 1 0 102 0V7a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                        </svg>
                                        Eliminar
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <div class="text-center py-12">
                    <svg class="w-12 h-12 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                    </svg>
                    <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-2">No hay tickets</h3>
                    <p class="text-gray-500 dark:text-gray-400 mb-4">
                        @can('soporte-admin-gestionar-tickets')
                            No se encontraron tickets con los filtros aplicados.
                        @else
                            Aún no has creado ningún ticket de soporte.
                        @endcan
                    </p>
                    @can('soporte-user-crear-tickets')
                        <a href="{{ route('soporte.create') }}"
                           class="inline-flex items-center px-4 py-2 bg-green-600 hover:bg-green-700 text-white font-medium rounded-lg transition-colors">
                            <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z" clip-rule="evenodd"/>
                            </svg>
                            Crear mi primer ticket
                        </a>
                    @endcan
                </div>
            @endforelse
        </div>

        <!-- Paginación -->
        @if($tickets->hasPages())
            <div class="mt-8">
                {{ $tickets->appends(request()->query())->links() }}
            </div>
        @endif
    </div>
</div>
@endsection