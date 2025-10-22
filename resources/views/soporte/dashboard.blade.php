@extends('layouts.app')

@section('content')
<div class="bg-white dark:bg-gray-800 overflow-hidden shadow-xl sm:rounded-lg">
    <div class="p-6 lg:p-8 bg-white dark:bg-gray-800 dark:bg-gradient-to-bl dark:from-gray-700/50 dark:via-transparent border-b border-gray-200 dark:border-gray-700">
        <div class="flex justify-between items-center mb-8">
            <div>
                <h1 class="text-3xl font-bold text-gray-900 dark:text-white">Dashboard de Soporte TI</h1>
                <p class="text-gray-600 dark:text-gray-400">Panel de control para la gestión de tickets de soporte</p>
            </div>
            <div class="flex gap-3">
                <a href="{{ route('soporte.index') }}"
                   class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg transition-colors">
                    <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    Ver Todos los Tickets
                </a>
            </div>
        </div>

        <!-- Estadísticas principales -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-6 mb-8">
            <div class="bg-gradient-to-r from-blue-500 to-blue-600 p-6 rounded-lg text-white">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-blue-100 text-sm font-medium">Total Tickets</p>
                        <p class="text-3xl font-bold">{{ $estadisticas['total_tickets'] }}</p>
                    </div>
                    <div class="p-3 bg-blue-400 bg-opacity-30 rounded-full">
                        <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                </div>
            </div>

            <div class="bg-gradient-to-r from-orange-500 to-orange-600 p-6 rounded-lg text-white">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-orange-100 text-sm font-medium">Tickets Abiertos</p>
                        <p class="text-3xl font-bold">{{ $estadisticas['tickets_abiertos'] }}</p>
                    </div>
                    <div class="p-3 bg-orange-400 bg-opacity-30 rounded-full">
                        <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                        </svg>
                    </div>
                </div>
            </div>

            <div class="bg-gradient-to-r from-red-500 to-red-600 p-6 rounded-lg text-white">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-red-100 text-sm font-medium">Alta Prioridad</p>
                        <p class="text-3xl font-bold">{{ $estadisticas['tickets_alta_prioridad'] }}</p>
                    </div>
                    <div class="p-3 bg-red-400 bg-opacity-30 rounded-full">
                        <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                        </svg>
                    </div>
                </div>
            </div>

            <div class="bg-gradient-to-r from-gray-500 to-gray-600 p-6 rounded-lg text-white">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-100 text-sm font-medium">Sin Asignar</p>
                        <p class="text-3xl font-bold">{{ $estadisticas['tickets_sin_asignar'] }}</p>
                    </div>
                    <div class="p-3 bg-gray-400 bg-opacity-30 rounded-full">
                        <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"/>
                        </svg>
                    </div>
                </div>
            </div>

            <div class="bg-gradient-to-r from-purple-500 to-purple-600 p-6 rounded-lg text-white">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-purple-100 text-sm font-medium">Vencidos</p>
                        <p class="text-3xl font-bold">{{ $estadisticas['tickets_vencidos'] }}</p>
                        <p class="text-xs text-purple-100">+3 días sin atender</p>
                    </div>
                    <div class="p-3 bg-purple-400 bg-opacity-30 rounded-full">
                        <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"/>
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
            <!-- Gráfico por categorías -->
            <div class="bg-white dark:bg-gray-700 border border-gray-200 dark:border-gray-600 rounded-lg p-6">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Tickets por Categoría</h3>
                <div class="space-y-3">
                    @foreach($ticketsPorCategoria as $categoria => $total)
                        @php
                            $categoriaTexto = \App\Models\TicketSoporte::CATEGORIAS[$categoria] ?? $categoria;
                            $porcentaje = $estadisticas['total_tickets'] > 0 ? round(($total / $estadisticas['total_tickets']) * 100, 1) : 0;
                        @endphp
                        <div class="flex items-center justify-between">
                            <div class="flex items-center">
                                <div class="w-4 h-4 rounded-full mr-3 {{
                                    $categoria === 'hardware' ? 'bg-blue-500' :
                                    ($categoria === 'software' ? 'bg-green-500' :
                                    ($categoria === 'red' ? 'bg-yellow-500' :
                                    ($categoria === 'acceso' ? 'bg-purple-500' : 'bg-gray-500')))
                                }}"></div>
                                <span class="text-sm font-medium text-gray-900 dark:text-white">{{ $categoriaTexto }}</span>
                            </div>
                            <div class="flex items-center">
                                <span class="text-sm text-gray-600 dark:text-gray-300 mr-3">{{ $total }}</span>
                                <span class="text-xs text-gray-500">{{ $porcentaje }}%</span>
                            </div>
                        </div>
                        <div class="w-full bg-gray-200 dark:bg-gray-600 rounded-full h-2">
                            <div class="h-2 rounded-full {{
                                $categoria === 'hardware' ? 'bg-blue-500' :
                                ($categoria === 'software' ? 'bg-green-500' :
                                ($categoria === 'red' ? 'bg-yellow-500' :
                                ($categoria === 'acceso' ? 'bg-purple-500' : 'bg-gray-500')))
                            }}" style="width: {{ $porcentaje }}%"></div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Gráfico por estados -->
            <div class="bg-white dark:bg-gray-700 border border-gray-200 dark:border-gray-600 rounded-lg p-6">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Tickets por Estado</h3>
                <div class="space-y-3">
                    @foreach($ticketsPorEstado as $estado => $total)
                        @php
                            $estadoTexto = \App\Models\TicketSoporte::ESTADOS[$estado] ?? $estado;
                            $porcentaje = $estadisticas['total_tickets'] > 0 ? round(($total / $estadisticas['total_tickets']) * 100, 1) : 0;
                        @endphp
                        <div class="flex items-center justify-between">
                            <div class="flex items-center">
                                <div class="w-4 h-4 rounded-full mr-3 {{
                                    $estado === 'abierto' ? 'bg-blue-500' :
                                    ($estado === 'en_proceso' ? 'bg-orange-500' :
                                    ($estado === 'resuelto' ? 'bg-green-500' : 'bg-gray-500'))
                                }}"></div>
                                <span class="text-sm font-medium text-gray-900 dark:text-white">{{ $estadoTexto }}</span>
                            </div>
                            <div class="flex items-center">
                                <span class="text-sm text-gray-600 dark:text-gray-300 mr-3">{{ $total }}</span>
                                <span class="text-xs text-gray-500">{{ $porcentaje }}%</span>
                            </div>
                        </div>
                        <div class="w-full bg-gray-200 dark:bg-gray-600 rounded-full h-2">
                            <div class="h-2 rounded-full {{
                                $estado === 'abierto' ? 'bg-blue-500' :
                                ($estado === 'en_proceso' ? 'bg-orange-500' :
                                ($estado === 'resuelto' ? 'bg-green-500' : 'bg-gray-500'))
                            }}" style="width: {{ $porcentaje }}%"></div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Tickets urgentes -->
        <div class="bg-white dark:bg-gray-700 border border-gray-200 dark:border-gray-600 rounded-lg">
            <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-600">
                <div class="flex items-center justify-between">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Tickets Más Urgentes</h3>
                    <span class="text-sm text-gray-500 dark:text-gray-400">Ordenados por prioridad y fecha</span>
                </div>
            </div>
            <div class="p-6">
                @forelse($ticketsUrgentes as $ticket)
                    <div class="flex items-center justify-between p-4 {{ !$loop->last ? 'border-b border-gray-200 dark:border-gray-600' : '' }}">
                        <div class="flex-1">
                            <div class="flex items-center gap-3 mb-2">
                                <span class="text-sm font-mono text-gray-500 dark:text-gray-400">{{ $ticket->numero_ticket }}</span>
                                <span class="px-2 py-1 text-xs font-medium rounded-full {{ $ticket->prioridad_color }}">
                                    {{ $ticket->prioridad_texto }}
                                </span>
                                <span class="px-2 py-1 text-xs font-medium rounded-full {{ $ticket->estado_color }}">
                                    {{ $ticket->estado_texto }}
                                </span>
                            </div>
                            <h4 class="font-medium text-gray-900 dark:text-white mb-1">{{ $ticket->titulo }}</h4>
                            <div class="flex items-center gap-4 text-sm text-gray-500 dark:text-gray-400">
                                <span>{{ $ticket->categoria_texto }}</span>
                                <span>Usuario: {{ $ticket->usuario->name }}</span>
                                <span>{{ $ticket->created_at->diffForHumans() }}</span>
                                @if($ticket->asignadoA)
                                    <span>Asignado a: {{ $ticket->asignadoA->name }}</span>
                                @else
                                    <span class="text-orange-600 font-medium">Sin asignar</span>
                                @endif
                            </div>
                        </div>
                        <div class="flex gap-2 ml-4">
                            @if(!$ticket->asignadoA)
                                <form action="{{ route('soporte.asignar', $ticket) }}" method="POST" class="inline">
                                    @csrf
                                    <input type="hidden" name="asignado_a" value="{{ auth()->id() }}">
                                    <button type="submit"
                                            class="px-3 py-1 bg-green-600 hover:bg-green-700 text-white text-xs rounded transition-colors">
                                        Asignarme
                                    </button>
                                </form>
                            @endif
                            <a href="{{ route('soporte.show', $ticket) }}"
                               class="px-3 py-1 bg-blue-600 hover:bg-blue-700 text-white text-xs rounded transition-colors">
                                Ver
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-8">
                        <svg class="w-12 h-12 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <h4 class="text-lg font-medium text-gray-900 dark:text-white mb-2">¡Excelente trabajo!</h4>
                        <p class="text-gray-500 dark:text-gray-400">No hay tickets urgentes pendientes en este momento.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection