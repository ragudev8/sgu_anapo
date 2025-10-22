@extends('layouts.app')

@section('content')
<div class="bg-white dark:bg-gray-800 overflow-hidden shadow-xl sm:rounded-lg">
    <div class="p-6 lg:p-8 bg-white dark:bg-gray-800 dark:bg-gradient-to-bl dark:from-gray-700/50 dark:via-transparent border-b border-gray-200 dark:border-gray-700">
        <div class="flex justify-between items-center mb-6">
            <div>
                <h1 class="text-2xl font-semibold text-gray-900 dark:text-white">Crear Nuevo Ticket de Soporte</h1>
                <p class="text-gray-600 dark:text-gray-400">Describe tu problema o solicitud de soporte técnico</p>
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

        <form action="{{ route('soporte.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Título -->
                <div class="md:col-span-2">
                    <label for="titulo" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Título del Problema *
                    </label>
                    <input type="text"
                           id="titulo"
                           name="titulo"
                           value="{{ old('titulo') }}"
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
                            <option value="{{ $key }}" {{ old('prioridad') == $key ? 'selected' : '' }}>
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
                            <option value="{{ $key }}" {{ old('categoria') == $key ? 'selected' : '' }}>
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
                              required>{{ old('descripcion') }}</textarea>
                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                        Incluye todos los detalles posibles: qué estabas haciendo, qué esperabas que pasara, qué pasó en realidad.
                    </p>
                </div>

                <!-- Archivo adjunto -->
                <div class="md:col-span-2">
                    <label for="archivo_adjunto" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Archivo Adjunto (opcional)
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
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Información adicional -->
            <div class="bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-lg p-4">
                <div class="flex items-start">
                    <svg class="w-5 h-5 text-blue-600 mt-0.5 mr-3" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                    </svg>
                    <div>
                        <h4 class="text-sm font-medium text-blue-800 dark:text-blue-200 mb-1">
                            Información importante
                        </h4>
                        <ul class="text-sm text-blue-700 dark:text-blue-300 space-y-1">
                            <li>• Los tickets se atienden por orden de prioridad y fecha de creación</li>
                            <li>• Recibirás notificaciones cuando tu ticket sea asignado y resuelto</li>
                            <li>• Puedes adjuntar capturas de pantalla para ayudarnos a entender mejor el problema</li>
                            <li>• Los tickets de alta prioridad se atienden en menos de 4 horas hábiles</li>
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
                        class="px-6 py-2 bg-green-600 hover:bg-green-700 text-white font-medium rounded-lg transition-colors">
                    Crear Ticket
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