<section class="relative lg:min-h-[580px] pt-24 pb-10 sm:pt-32 sm:pb-16 lg:pb-24">
    @if (session('message'))
        <div id="toast-message"
            class="fixed top-6 right-6 z-50 flex items-center w-auto max-w-xs p-4 mb-4 text-green-700 bg-green-100 rounded-lg shadow-lg animate-fade-in-down"
            role="alert">
            <svg class="w-6 h-6 mr-2 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
            </svg>
            <span class="font-medium">{{ session('message') }}</span>
            <button onclick="document.getElementById('toast-message').remove()"
                class="ml-4 text-green-700 hover:text-green-900">
                &times;
            </button>
        </div>
    @endif

    @if (session('error'))
        <div id="toast-error"
            class="fixed top-6 right-6 z-50 flex items-center w-auto max-w-xs p-4 mb-4 text-red-700 bg-red-100 rounded-lg shadow-lg animate-fade-in-down"
            role="alert">
            <svg class="w-6 h-6 mr-2 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
            <span class="font-medium">{{ session('error') }}</span>
            <button onclick="document.getElementById('toast-error').remove()" class="ml-4 text-red-700 hover:text-red-900">
                &times;
            </button>
        </div>
    @endif
    <div class="px-4 mx-auto max-w-7xl sm:px-6 lg:px-8 relative z-20">

        <div class="max-w-xl mx-auto text-center">
            <h1 class="text-4xl font-bold sm:text-6xl">
                <span class="text-transparent bg-clip-text bg-gradient-to-r from-red-600 to-yellow-600"> 
                    @php
                        $estudiante = Auth::user()->estudiante;
                        $docente = Auth::user()->docente;
                    @endphp
                    @if($estudiante)
                        {{ strtolower($estudiante->sexo) === 'femenino' ? 'Bienvenida' : 'Bienvenido' }},
                    @elseif($docente)
                        {{ strtolower($docente->sexo) === 'femenino' ? 'Bienvenida' : 'Bienvenido' }},
                    @else
                        Bienvenido
                    @endif
                    <br><span>{{Auth::user()->name}}</span> 
                </span>
            </h1>
            <p class="mt-5 text-base dark:text-white text-gray-800 sm:text-xl">Estás en la plataforma oficial de la
                Academia Nacional de Policias, aquí podrás revisar tu informacion.</p>
            @if (Auth::user()->activeRole && Auth::user()->activeRole->hasPermissionTo('estudiante-admin-userestudiante'))
                @php
                    $tieneMatricula = Auth::user()->estudiante &&
                    Auth::user()->estudiante->matriculas()->exists();
                @endphp

                @if(Auth::user()->estudiante && $tieneMatricula)
                    <a href="{{ route('notasEstudiante', ['asignaturaEstudianteId' => Auth::user()->estudiante->asignaturaEstudiantes->first()->id ?? 0]) }}"
                        class="inline-flex items-center px-6 py-4 mt-8 font-semibold text-white transition-all duration-200 bg-red-600 rounded-lg sm:mt-16 hover:bg-red-700 focus:bg-red-700">
                        Ver calificaciones
                        <svg class="w-6 h-6 ml-8 -mr-2" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                d="M13 9l3 3m0 0l-3 3m3-3H8m13 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </a>
                @elseif(Auth::user()->estudiante == null)
                    <a href="{{ route('userEstudiante') }}"
                        class="inline-flex items-center px-6 py-4 mt-8 font-semibold text-white transition-all duration-200 bg-red-600 rounded-lg sm:mt-16 hover:bg-red-700 focus:bg-red-700">
                        Registrar tus datos de estudiante
                        <svg class="w-6 h-6 ml-8 -mr-2" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                d="M13 9l3 3m0 0l-3 3m3-3H8m13 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </a>
                @else
                    <button
                        class="inline-flex items-center px-6 py-4 mt-8 font-semibold text-white transition-all duration-200 bg-red-600 rounded-lg sm:mt-16 hover:bg-red-700 focus:bg-red-700">
                        Esperando matrícula
                    </button>
                @endif
            @endif
        </div>

        <!-- Módulos ANAPO -->
        @if(Auth::check() && Auth::user()->hasRole(['Administrador', 'Oficial']))
            <div class="mt-16">
                <div class="text-center mb-8">
                    <h2 class="text-3xl font-bold text-gray-900 dark:text-white mb-2">Módulos ANAPO</h2>
                    <p class="text-gray-600 dark:text-gray-300">Accede a los sistemas especializados de la Academia</p>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 max-w-6xl mx-auto">
                    <!-- Módulo Cadetes -->
                    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 transform hover:-translate-y-2">
                        <div class="p-6">
                            <div class="w-12 h-12 bg-blue-100 dark:bg-blue-900 rounded-lg flex items-center justify-center mb-4">
                                <i class="fas fa-user-graduate text-2xl text-blue-600 dark:text-blue-400"></i>
                            </div>
                            <h3 class="text-xl font-semibold text-gray-900 dark:text-white mb-2">Cadetes</h3>
                            <p class="text-gray-600 dark:text-gray-300 mb-4">Gestión de cadetes, perfiles y seguimiento académico</p>
                            <div class="flex space-x-2">
                                <a href="{{ route('cadetes.index') }}" 
                                   class="flex-1 bg-blue-600 hover:bg-blue-700 text-white text-center py-2 px-4 rounded-lg transition duration-200">
                                    <i class="fas fa-list mr-2"></i>Ver Cadetes
                                </a>
                                <a href="{{ route('cadetes.estadisticas') }}" 
                                   class="bg-gray-100 hover:bg-gray-200 dark:bg-gray-700 dark:hover:bg-gray-600 text-gray-700 dark:text-gray-300 py-2 px-3 rounded-lg transition duration-200">
                                    <i class="fas fa-chart-bar"></i>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Módulo Vehículos -->
                    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 transform hover:-translate-y-2">
                        <div class="p-6">
                            <div class="w-12 h-12 bg-green-100 dark:bg-green-900 rounded-lg flex items-center justify-center mb-4">
                                <i class="fas fa-car text-2xl text-green-600 dark:text-green-400"></i>
                            </div>
                            <h3 class="text-xl font-semibold text-gray-900 dark:text-white mb-2">Vehículos</h3>
                            <p class="text-gray-600 dark:text-gray-300 mb-4">Control de flota vehicular institucional</p>
                            <div class="flex space-x-2">
                                <a href="{{ route('vehiculos.index') }}" 
                                   class="flex-1 bg-green-600 hover:bg-green-700 text-white text-center py-2 px-4 rounded-lg transition duration-200">
                                    <i class="fas fa-list mr-2"></i>Ver Vehículos
                                </a>
                                <a href="{{ route('vehiculos.dashboard') }}" 
                                   class="bg-gray-100 hover:bg-gray-200 dark:bg-gray-700 dark:hover:bg-gray-600 text-gray-700 dark:text-gray-300 py-2 px-3 rounded-lg transition duration-200">
                                    <i class="fas fa-chart-bar"></i>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Módulo Reglamentos -->
                    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 transform hover:-translate-y-2">
                        <div class="p-6">
                            <div class="w-12 h-12 bg-purple-100 dark:bg-purple-900 rounded-lg flex items-center justify-center mb-4">
                                <i class="fas fa-book text-2xl text-purple-600 dark:text-purple-400"></i>
                            </div>
                            <h3 class="text-xl font-semibold text-gray-900 dark:text-white mb-2">Reglamentos</h3>
                            <p class="text-gray-600 dark:text-gray-300 mb-4">Consulta de normativas y reglamentos</p>
                            <div class="flex space-x-2">
                                <a href="{{ route('reglamento.index') }}" 
                                   class="flex-1 bg-purple-600 hover:bg-purple-700 text-white text-center py-2 px-4 rounded-lg transition duration-200">
                                    <i class="fas fa-list mr-2"></i>Ver Reglamentos
                                </a>
                                <a href="{{ route('reglamento.estadisticas') }}" 
                                   class="bg-gray-100 hover:bg-gray-200 dark:bg-gray-700 dark:hover:bg-gray-600 text-gray-700 dark:text-gray-300 py-2 px-3 rounded-lg transition duration-200">
                                    <i class="fas fa-chart-bar"></i>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Módulo Inventario (Próximamente) -->
                    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg opacity-60">
                        <div class="p-6">
                            <div class="w-12 h-12 bg-orange-100 dark:bg-orange-900 rounded-lg flex items-center justify-center mb-4">
                                <i class="fas fa-boxes text-2xl text-orange-600 dark:text-orange-400"></i>
                            </div>
                            <h3 class="text-xl font-semibold text-gray-900 dark:text-white mb-2">Inventario</h3>
                            <p class="text-gray-600 dark:text-gray-300 mb-4">Control de equipos y materiales</p>
                            <div class="bg-gray-100 dark:bg-gray-700 text-gray-500 dark:text-gray-400 text-center py-2 px-4 rounded-lg">
                                <i class="fas fa-clock mr-2"></i>Próximamente
                            </div>
                        </div>
                    </div>

                    <!-- Módulo Vehículos Personales (Próximamente) -->
                    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg opacity-60">
                        <div class="p-6">
                            <div class="w-12 h-12 bg-cyan-100 dark:bg-cyan-900 rounded-lg flex items-center justify-center mb-4">
                                <i class="fas fa-id-card text-2xl text-cyan-600 dark:text-cyan-400"></i>
                            </div>
                            <h3 class="text-xl font-semibold text-gray-900 dark:text-white mb-2">Vehículos Personales</h3>
                            <p class="text-gray-600 dark:text-gray-300 mb-4">Registro de vehículos personales</p>
                            <div class="bg-gray-100 dark:bg-gray-700 text-gray-500 dark:text-gray-400 text-center py-2 px-4 rounded-lg">
                                <i class="fas fa-clock mr-2"></i>Próximamente
                            </div>
                        </div>
                    </div>

                    <!-- Módulo Incidencias (Próximamente) -->
                    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg opacity-60">
                        <div class="p-6">
                            <div class="w-12 h-12 bg-red-100 dark:bg-red-900 rounded-lg flex items-center justify-center mb-4">
                                <i class="fas fa-exclamation-triangle text-2xl text-red-600 dark:text-red-400"></i>
                            </div>
                            <h3 class="text-xl font-semibold text-gray-900 dark:text-white mb-2">Incidencias</h3>
                            <p class="text-gray-600 dark:text-gray-300 mb-4">Registro y seguimiento de incidencias</p>
                            <div class="bg-gray-100 dark:bg-gray-700 text-gray-500 dark:text-gray-400 text-center py-2 px-4 rounded-lg">
                                <i class="fas fa-clock mr-2"></i>Próximamente
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>
    <script>
        // Desaparecer automáticamente después de 4 segundos
        setTimeout(() => {
            document.getElementById('toast-message')?.remove();
            document.getElementById('toast-error')?.remove();
        }, 4000);
    </script>

    <style>
        @keyframes fade-in-down {
            0% {
                opacity: 0;
                transform: translateY(-20px);
            }

            100% {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-fade-in-down {
            animation: fade-in-down 0.5s;
        }
    </style>
</section>