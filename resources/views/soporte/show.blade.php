@extends('layouts.app')

@section('content')
<div class="bg-white dark:bg-gray-800 overflow-hidden shadow-xl sm:rounded-lg">
    <div class="p-6 lg:p-8 bg-white dark:bg-gray-800 dark:bg-gradient-to-bl dark:from-gray-700/50 dark:via-transparent border-b border-gray-200 dark:border-gray-700">
        <div class="flex justify-between items-center mb-6">
            <div>
                <h1 class="text-2xl font-semibold text-gray-900 dark:text-white">
                    Ticket {{ $ticket->numero_ticket }}
                </h1>
                <p class="text-gray-600 dark:text-gray-400">Detalles del ticket de soporte</p>
            </div>
            <a href="{{ route('soporte.index') }}"
               class="inline-flex items-center px-4 py-2 bg-gray-600 hover:bg-gray-700 text-white font-medium rounded-lg transition-colors">
                <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M9.707 16.707a1 1 0 01-1.414 0l-6-6a1 1 0 010-1.414l6-6a1 1 0 011.414 1.414L5.414 9H17a1 1 0 110 2H5.414l4.293 4.293a1 1 0 010 1.414z" clip-rule="evenodd"/>
                </svg>
                Volver
            </a>
        </div>

        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
                <ul class="list-disc list-inside">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Información principal del ticket -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Cabecera del ticket -->
                <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-6">
                    <div class="flex items-start justify-between mb-4">
                        <div>
                            <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-2">
                                {{ $ticket->titulo }}
                            </h2>
                            <div class="flex items-center gap-3">
                                <span class="px-3 py-1 text-sm font-medium rounded-full {{ $ticket->prioridad_color }}">
                                    {{ $ticket->prioridad_texto }}
                                </span>
                                <span class="px-3 py-1 text-sm font-medium rounded-full {{ $ticket->estado_color }}">
                                    {{ $ticket->estado_texto }}
                                </span>
                                <span class="text-sm text-gray-500 dark:text-gray-400">
                                    {{ $ticket->categoria_texto }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4 text-sm">
                        <div>
                            <span class="font-medium text-gray-900 dark:text-white">Creado:</span>
                            <span class="text-gray-600 dark:text-gray-300">{{ $ticket->created_at->format('d/m/Y H:i') }}</span>
                        </div>
                        <div>
                            <span class="font-medium text-gray-900 dark:text-white">Usuario:</span>
                            <span class="text-gray-600 dark:text-gray-300">{{ $ticket->usuario->name }}</span>
                        </div>
                        @if($ticket->fecha_asignacion)
                        <div>
                            <span class="font-medium text-gray-900 dark:text-white">Asignado:</span>
                            <span class="text-gray-600 dark:text-gray-300">{{ $ticket->fecha_asignacion->format('d/m/Y H:i') }}</span>
                        </div>
                        @endif
                        @if($ticket->fecha_resolucion)
                        <div>
                            <span class="font-medium text-gray-900 dark:text-white">Resuelto:</span>
                            <span class="text-gray-600 dark:text-gray-300">{{ $ticket->fecha_resolucion->format('d/m/Y H:i') }}</span>
                        </div>
                        @endif
                        <div>
                            <span class="font-medium text-gray-900 dark:text-white">Tiempo transcurrido:</span>
                            <span class="text-gray-600 dark:text-gray-300">{{ $ticket->tiempo_transcurrido }}</span>
                        </div>
                        @if($ticket->asignadoA)
                        <div>
                            <span class="font-medium text-gray-900 dark:text-white">Asignado a:</span>
                            <span class="text-gray-600 dark:text-gray-300">{{ $ticket->asignadoA->name }}</span>
                        </div>
                        @endif
                    </div>
                </div>

                <!-- Descripción -->
                <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-600 rounded-lg p-6">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Descripción del Problema</h3>
                    <div class="prose dark:prose-invert max-w-none">
                        <p class="text-gray-700 dark:text-gray-300 whitespace-pre-wrap">{{ $ticket->descripcion }}</p>
                    </div>
                </div>

                <!-- Archivo adjunto -->
                @if($ticket->archivo_adjunto)
                <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-600 rounded-lg p-6">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Archivo Adjunto</h3>
                    <div class="flex items-center gap-3 p-3 bg-gray-50 dark:bg-gray-700 rounded-lg">
                        <svg class="w-8 h-8 text-blue-600" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M3 17a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm3.293-7.707a1 1 0 011.414 0L9 10.586V3a1 1 0 112 0v7.586l1.293-1.293a1 1 0 111.414 1.414l-3 3a1 1 0 01-1.414 0l-3-3a1 1 0 010-1.414z" clip-rule="evenodd"/>
                        </svg>
                        <div class="flex-1">
                            <p class="font-medium text-gray-900 dark:text-white">{{ basename($ticket->archivo_adjunto) }}</p>
                            <p class="text-sm text-gray-500 dark:text-gray-400">Adjuntado el {{ $ticket->created_at->format('d/m/Y') }}</p>
                        </div>
                        <a href="{{ Storage::url($ticket->archivo_adjunto) }}"
                           target="_blank"
                           class="px-3 py-1 bg-blue-600 hover:bg-blue-700 text-white text-sm rounded transition-colors">
                            Descargar
                        </a>
                    </div>
                </div>
                @endif

                <!-- Respuesta del administrador -->
                @if($ticket->respuesta_admin)
                <div class="bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-lg p-6">
                    <h3 class="text-lg font-semibold text-blue-900 dark:text-blue-100 mb-4">Respuesta del Equipo de Soporte</h3>
                    <div class="prose dark:prose-invert max-w-none">
                        <p class="text-blue-800 dark:text-blue-200 whitespace-pre-wrap">{{ $ticket->respuesta_admin }}</p>
                    </div>
                </div>
                @endif
            </div>

            <!-- Panel lateral - Solo para administradores -->
            @role('admin')
            <div class="space-y-6">
                <!-- Acciones rápidas -->
                <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-600 rounded-lg p-6">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Gestión del Ticket</h3>

                    <form action="{{ route('soporte.update', $ticket) }}" method="POST" class="space-y-4">
                        @csrf
                        @method('PUT')

                        <!-- Estado -->
                        <div>
                            <label for="estado" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                Estado
                            </label>
                            <select name="estado" id="estado"
                                    class="w-full border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-lg focus:ring-blue-500 focus:border-blue-500">
                                @foreach(\App\Models\TicketSoporte::ESTADOS as $key => $value)
                                    <option value="{{ $key }}" {{ $ticket->estado == $key ? 'selected' : '' }}>
                                        {{ $value }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Asignar a -->
                        <div>
                            <label for="asignado_a" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                Asignar a
                            </label>
                            <select name="asignado_a" id="asignado_a"
                                    class="w-full border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-lg focus:ring-blue-500 focus:border-blue-500">
                                <option value="">Sin asignar</option>
                                @foreach($admins as $admin)
                                    <option value="{{ $admin->id }}" {{ $ticket->asignado_a == $admin->id ? 'selected' : '' }}>
                                        {{ $admin->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Respuesta -->
                        <div>
                            <label for="respuesta_admin" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                Respuesta/Comentarios
                            </label>
                            <textarea name="respuesta_admin" id="respuesta_admin" rows="4"
                                      placeholder="Escribe tu respuesta o comentarios sobre la resolución..."
                                      class="w-full border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-lg focus:ring-blue-500 focus:border-blue-500">{{ $ticket->respuesta_admin }}</textarea>
                        </div>

                        <button type="submit"
                                class="w-full px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg transition-colors">
                            Actualizar Ticket
                        </button>
                    </form>
                </div>

                <!-- Información del usuario -->
                <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-600 rounded-lg p-6">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Información del Usuario</h3>
                    <div class="space-y-3 text-sm">
                        <div>
                            <span class="font-medium text-gray-900 dark:text-white">Nombre:</span>
                            <span class="text-gray-600 dark:text-gray-300">{{ $ticket->usuario->name }}</span>
                        </div>
                        <div>
                            <span class="font-medium text-gray-900 dark:text-white">Email:</span>
                            <span class="text-gray-600 dark:text-gray-300">{{ $ticket->usuario->email }}</span>
                        </div>
                        <div>
                            <span class="font-medium text-gray-900 dark:text-white">Tickets anteriores:</span>
                            <span class="text-gray-600 dark:text-gray-300">
                                {{ \App\Models\TicketSoporte::where('usuario_id', $ticket->usuario_id)->count() }}
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Estadísticas rápidas -->
                <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-600 rounded-lg p-6">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Resumen de Tickets</h3>
                    <div class="space-y-2 text-sm">
                        <div class="flex justify-between">
                            <span class="text-gray-600 dark:text-gray-300">Tickets abiertos:</span>
                            <span class="font-medium text-gray-900 dark:text-white">
                                {{ \App\Models\TicketSoporte::abiertos()->count() }}
                            </span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600 dark:text-gray-300">Alta prioridad:</span>
                            <span class="font-medium text-red-600">
                                {{ \App\Models\TicketSoporte::porPrioridad('alta')->abiertos()->count() }}
                            </span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600 dark:text-gray-300">Sin asignar:</span>
                            <span class="font-medium text-orange-600">
                                {{ \App\Models\TicketSoporte::whereNull('asignado_a')->abiertos()->count() }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>
            @endrole
        </div>
    </div>
</div>
@endsection