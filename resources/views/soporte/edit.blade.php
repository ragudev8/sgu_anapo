@extends('layouts.app')

@section('content')
<div class="bg-white dark:bg-gray-800 overflow-hidden shadow-xl sm:rounded-lg">
    <div class="p-6 lg:p-8 bg-white dark:bg-gray-800 dark:bg-gradient-to-bl dark:from-gray-700/50 dark:via-transparent border-b border-gray-200 dark:border-gray-700">
        <div class="flex justify-between items-center mb-6">
            <div>
                <h1 class="text-2xl font-semibold text-gray-900 dark:text-white">Editar Ticket de Soporte</h1>
                <p class="text-gray-600 dark:text-gray-400">Ticket #{{ $ticket->numero_ticket }} - {{ $ticket->titulo }}</p>
            </div>
            <a href="{{ route('soporte.index') }}"
               class="inline-flex items-center px-4 py-2 bg-gray-600 hover:bg-gray-700 text-white font-medium rounded-lg transition-colors">
                <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M9.707 16.707a1 1 0 01-1.414 0l-6-6a1 1 0 010-1.414l6-6a1 1 0 011.414 1.414L5.414 9H17a1 1 0 110 2H5.414l4.293 4.293a1 1 0 010 1.414z" clip-rule="evenodd"/>
                </svg>
                Volver
            </a>
        </div>

        @if($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
                <ul class="list-disc list-inside">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('soporte.update', $ticket) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Título -->
                <div class="md:col-span-2">
                    <label for="titulo" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Título del Problema *
                    </label>
                    <input type="text"
                           id="titulo"
                           name="titulo"
                           value="{{ old('titulo', $ticket->titulo) }}"
                           placeholder="Ej: No puedo acceder al sistema de notas"
                           class="w-full border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-lg focus:ring-blue-500 focus:border-blue-500"
                           required>
                </div>

                <!-- Prioridad -->
                <div>
                    <label for="prioridad" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Prioridad *
                    </label>
                    <select id="prioridad"
                            name="prioridad"
                            class="w-full border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-lg focus:ring-blue-500 focus:border-blue-500"
                            required>
                        <option value="">Selecciona la prioridad</option>
                        @foreach(\App\Models\TicketSoporte::PRIORIDADES as $key => $value)
                            <option value="{{ $key }}" {{ (old('prioridad', $ticket->prioridad) == $key) ? 'selected' : '' }}>
                                {{ $value }}
                            </option>
                        @endforeach
                    </select>
                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                        <strong>Baja:</strong> Consultas generales |
                        <strong>Media:</strong> Problemas que afectan el trabajo |
                        <strong>Alta:</strong> Sistemas críticos no funcionan
                    </p>
                </div>

                <!-- Categoría -->
                <div>
                    <label for="categoria" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Categoría *
                    </label>
                    <select id="categoria"
                            name="categoria"
                            class="w-full border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-lg focus:ring-blue-500 focus:border-blue-500"
                            required>
                        <option value="">Selecciona la categoría</option>
                        @foreach(\App\Models\TicketSoporte::CATEGORIAS as $key => $value)
                            <option value="{{ $key }}" {{ (old('categoria', $ticket->categoria) == $key) ? 'selected' : '' }}>
                                {{ $value }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Descripción -->
                <div class="md:col-span-2">
                    <label for="descripcion" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Descripción Detallada *
                    </label>
                    <textarea id="descripcion"
                              name="descripcion"
                              rows="6"
                              placeholder="Describe detalladamente el problema que estás experimentando, cuándo ocurrió, qué pasos seguiste y qué mensaje de error (si existe) aparece."
                              class="w-full border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-lg focus:ring-blue-500 focus:border-blue-500"
                              required>{{ old('descripcion', $ticket->descripcion) }}</textarea>
                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                        Incluye todos los detalles posibles: qué estabas haciendo, qué esperabas que pasara, qué pasó en realidad.
                    </p>
                </div>

                <!-- Archivo adjunto actual -->
                @if($ticket->archivo_adjunto)
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Archivo actual
                    </label>
                    <div class="bg-gray-50 dark:bg-gray-700 border border-gray-200 dark:border-gray-600 rounded-lg p-3">
                        <div class="flex items-center">
                            <svg class="w-5 h-5 text-gray-400 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M4 4a2 2 0 012-2h8a2 2 0 012 2v12a2 2 0 01-2 2H6a2 2 0 01-2-2V4zm2 0v12h8V4H6z" clip-rule="evenodd"/>
                            </svg>
                            <a href="{{ asset('storage/' . $ticket->archivo_adjunto) }}"
                               target="_blank"
                               class="text-blue-600 hover:text-blue-800 text-sm">
                                {{ basename($ticket->archivo_adjunto) }}
                            </a>
                        </div>
                    </div>
                </div>
                @endif

                <!-- Nuevo archivo adjunto -->
                <div class="md:col-span-2">
                    <label for="archivo_adjunto" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        {{ $ticket->archivo_adjunto ? 'Reemplazar archivo adjunto (opcional)' : 'Archivo Adjunto (opcional)' }}
                    </label>
                    <div class="border-2 border-dashed border-gray-300 dark:border-gray-600 rounded-lg p-6">
                        <div class="text-center">
                            <svg class="w-8 h-8 text-gray-400 mx-auto mb-2" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M4 3a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V5a2 2 0 00-2-2H4zm12 12H4l4-8 3 6 2-4 3 6z" clip-rule="evenodd"/>
                            </svg>
                            <label for="archivo_adjunto" class="cursor-pointer">
                                <span class="text-blue-600 hover:text-blue-500">Seleccionar archivo</span>
                                <span class="text-gray-500"> o arrastra y suelta aquí</span>
                            </label>
                            <input type="file"
                                   id="archivo_adjunto"
                                   name="archivo_adjunto"
                                   accept=".pdf,.doc,.docx,.jpg,.jpeg,.png"
                                   class="hidden">
                            <p class="text-xs text-gray-500 dark:text-gray-400 mt-2">
                                PNG, JPG, PDF, DOC, DOCX hasta 5MB
                                @if($ticket->archivo_adjunto)
                                    <br><strong>Nota:</strong> Si seleccionas un nuevo archivo, reemplazará el actual
                                @endif
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Información adicional -->
            <div class="bg-yellow-50 dark:bg-yellow-900/20 border border-yellow-200 dark:border-yellow-800 rounded-lg p-4">
                <div class="flex items-start">
                    <svg class="w-5 h-5 text-yellow-600 mt-0.5 mr-3" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                    </svg>
                    <div>
                        <h4 class="text-sm font-medium text-yellow-800 dark:text-yellow-200 mb-1">
                            Importante
                        </h4>
                        <ul class="text-sm text-yellow-700 dark:text-yellow-300 space-y-1">
                            <li>• Solo puedes editar tickets que estén en estado "Abierto"</li>
                            <li>• Una vez que el ticket sea asignado o procesado, no podrás editarlo</li>
                            <li>• Los cambios se guardarán y el ticket mantendrá su número de referencia</li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Botones -->
            <div class="flex justify-end space-x-4 pt-6 border-t border-gray-200 dark:border-gray-600">
                <a href="{{ route('soporte.index') }}"
                   class="px-6 py-2 border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                    Cancelar
                </a>
                <button type="submit"
                        class="px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg transition-colors">
                    Actualizar Ticket
                </button>
            </div>
        </form>
    </div>
</div>

<script>
// Preview del archivo seleccionado
document.getElementById('archivo_adjunto').addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
        const label = e.target.parentElement.querySelector('span');
        label.textContent = file.name;
    }
});

// Drag and drop functionality
const dropZone = document.querySelector('.border-dashed');

dropZone.addEventListener('dragover', function(e) {
    e.preventDefault();
    this.classList.add('border-blue-500', 'bg-blue-50');
});

dropZone.addEventListener('dragleave', function(e) {
    e.preventDefault();
    this.classList.remove('border-blue-500', 'bg-blue-50');
});

dropZone.addEventListener('drop', function(e) {
    e.preventDefault();
    this.classList.remove('border-blue-500', 'bg-blue-50');

    const files = e.dataTransfer.files;
    if (files.length > 0) {
        document.getElementById('archivo_adjunto').files = files;
        const label = this.querySelector('span');
        label.textContent = files[0].name;
    }
});
</script>
@endsection