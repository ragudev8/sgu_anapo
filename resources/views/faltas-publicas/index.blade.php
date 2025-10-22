<!DOCTYPE html>
<html lang="es" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buscador de Faltas - ANAPO</title>
    <link rel="icon" type="image/png" href="{{ asset('Logo/LOGO.png') }}" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <script>
        // Dark mode support (same as main project)
        if (localStorage.getItem('color-theme') === 'dark' || (!('color-theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark')
        }
    </script>
</head>
<body class="bg-gray-100 dark:bg-gray-900 min-h-screen")
    <!-- Header -->
    <header class="bg-white border-b border-gray-200 dark:bg-gray-800 dark:border-gray-700 shadow-sm">
        <div class="container mx-auto px-4 py-4">
            <div class="flex justify-between items-center">
                <div class="flex items-center space-x-4">
                    <img src="{{ asset('Logo/LOGO.png') }}" alt="ANAPO" class="h-12 w-12">
                    <div>
                        <h1 class="text-2xl font-bold text-gray-900 dark:text-white">ANAPO</h1>
                        <p class="text-gray-600 dark:text-gray-300 text-sm">Academia Nacional de Policía</p>
                    </div>
                </div>
                <a href="{{ route('dashboard') }}" class="text-gray-900 dark:text-white hover:bg-red-500 dark:hover:bg-red-500 hover:text-white px-4 py-2 rounded-lg transition duration-200 flex items-center">
                    <i class="fas fa-home mr-2"></i>Página Principal
                </a>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="container mx-auto px-4 py-8">
        <!-- Título y Descripción -->
        <div class="text-center mb-8">
            <h2 class="text-4xl font-bold text-gray-900 dark:text-white mb-4">Buscador de Faltas Disciplinarias</h2>
            <p class="text-gray-600 dark:text-gray-300 text-lg">Consulta el reglamento disciplinario de la Academia Nacional de Policía</p>
        </div>

        <!-- Buscador -->
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-4 md:p-6 mb-8 max-w-4xl mx-auto border border-gray-200 dark:border-gray-700">
            <form class="mb-4 md:mb-6">
                <div class="flex flex-col sm:flex-row gap-3 md:gap-4">
                    <div class="flex-1 relative">
                        <input 
                            type="text" 
                            id="search-input"
                            placeholder="Buscar faltas disciplinarias..."
                            class="w-full px-3 md:px-4 py-3 border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent text-base md:text-lg"
                            autofocus
                        >
                        <!-- Loading indicator -->
                        <div id="loading" class="hidden absolute right-3 top-1/2 transform -translate-y-1/2">
                            <svg class="animate-spin h-4 w-4 md:h-5 md:w-5 text-red-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                        </div>
                    </div>
                    <button type="button" id="clear-search" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-3 rounded-lg transition duration-200 flex items-center justify-center shrink-0" title="Limpiar búsqueda">
                        <i class="fas fa-times text-sm md:text-base"></i>
                    </button>
                </div>
            </form>

            <!-- Instrucciones -->
            <div id="initial-message" class="text-center text-gray-500 dark:text-gray-400 py-8">
                <i class="fas fa-search text-4xl text-gray-300 dark:text-gray-600 mb-4"></i>
                <p class="text-lg">Ingresa una palabra clave para buscar faltas disciplinarias</p>
                <p class="text-sm mt-2">Puedes buscar por descripción, tipo de sanción o número de falta</p>
            </div>
        </div>

        <!-- Resultados dinámicos -->
        <div id="results-container" class="hidden max-w-6xl mx-auto"></div>
    </main>

    <!-- Footer -->
    <footer class="bg-gray-800 dark:bg-gray-900 text-white border-t border-gray-700 mt-16">
        <div class="container mx-auto px-4 py-8">
            <div class="text-center">
                <p class="text-gray-300 dark:text-gray-400">© {{ date('Y') }} Academia Nacional de Policía - ANAPO</p>
                <p class="text-gray-400 dark:text-gray-500 text-sm mt-2">Buscador de Faltas Disciplinarias</p>
            </div>
        </div>
    </footer>

    <script>
        let searchTimeout;
        const searchInput = document.getElementById('search-input');
        const resultsContainer = document.getElementById('results-container');
        const initialMessage = document.getElementById('initial-message');
        const loadingIndicator = document.getElementById('loading');
        const clearButton = document.getElementById('clear-search');

        // Función para realizar la búsqueda
        async function performSearch(query) {
            if (query.trim() === '') {
                showInitialMessage();
                return;
            }

            showLoading(true);
            
            try {
                const response = await fetch(`{{ route('faltas-publicas.api.search') }}?q=${encodeURIComponent(query)}`, {
                    method: 'GET',
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });

                if (!response.ok) {
                    throw new Error('Error en la búsqueda');
                }

                const faltas = await response.json();
                showResults(faltas, query);
                
            } catch (error) {
                console.error('Error:', error);
                showError('Error al realizar la búsqueda. Inténtalo de nuevo.');
            } finally {
                showLoading(false);
            }
        }

        // Mostrar mensaje inicial
        function showInitialMessage() {
            initialMessage.classList.remove('hidden');
            resultsContainer.classList.add('hidden');
        }

        // Mostrar/ocultar indicador de carga
        function showLoading(show) {
            if (show) {
                loadingIndicator.classList.remove('hidden');
            } else {
                loadingIndicator.classList.add('hidden');
            }
        }

        // Mostrar resultados
        function showResults(faltas, query) {
            initialMessage.classList.add('hidden');
            resultsContainer.classList.remove('hidden');

            if (faltas.length === 0) {
                resultsContainer.innerHTML = `
                    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-8 text-center border border-gray-200 dark:border-gray-700">
                        <i class="fas fa-search text-4xl text-gray-300 dark:text-gray-600 mb-4"></i>
                        <h3 class="text-xl font-semibold text-gray-800 dark:text-white mb-2">No se encontraron resultados</h3>
                        <p class="text-gray-600 dark:text-gray-300 mb-4">No se encontraron faltas que coincidan con: <strong>"${query}"</strong></p>
                    </div>
                `;
                return;
            }

            const resultadosHTML = faltas.map(falta => {
                const tipoClass = falta.tipo_id === 1 ? 
                    'bg-yellow-100 dark:bg-yellow-900 text-yellow-800 dark:text-yellow-200' :
                    falta.tipo_id === 2 ? 
                    'bg-orange-100 dark:bg-orange-900 text-orange-800 dark:text-orange-200' :
                    'bg-red-100 dark:bg-red-900 text-red-800 dark:text-red-200';

                return `
                    <div class="p-6 hover:bg-gray-50 dark:hover:bg-gray-700 transition duration-200">
                        <div class="flex flex-col md:flex-row md:items-start md:justify-between gap-4">
                            <div class="flex-1">
                                <div class="flex items-center gap-4 mb-3">
                                    <span class="px-3 py-1 rounded-full text-sm font-semibold ${tipoClass}">
                                        ${falta.tipo}
                                    </span>
                                    <div class="text-sm text-gray-600 dark:text-gray-300">
                                        <span class="font-medium">Artículo:</span> ${falta.articulo}
                                        <span class="mx-2">|</span>
                                        <span class="font-medium">Inciso:</span> ${falta.nofalta}
                                    </div>
                                </div>
                                <h4 class="text-lg font-medium text-gray-900 dark:text-white mb-2">${falta.descripcion}</h4>
                                <div class="mb-3">
                                    <span class="text-sm font-medium text-gray-700 dark:text-gray-300">Sanción:</span>
                                    <p class="text-gray-600 dark:text-gray-400">${falta.sancion}</p>
                                </div>
                            </div>
                            <div class="flex items-center">
                                <div class="bg-gray-100 dark:bg-gray-700 rounded-lg p-4 text-center border border-gray-200 dark:border-gray-600">
                                    <div class="text-2xl font-bold text-red-500">${falta.demerito}</div>
                                    <div class="text-sm text-gray-600 dark:text-gray-400">Démerito${falta.demerito != 1 ? 's' : ''}</div>
                                </div>
                            </div>
                        </div>
                    </div>
                `;
            }).join('');

            resultsContainer.innerHTML = `
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg border border-gray-200 dark:border-gray-700">
                    <div class="p-6 border-b border-gray-200 dark:border-gray-700">
                        <h3 class="text-xl font-semibold text-gray-800 dark:text-white">
                            Se encontraron ${faltas.length} resultado${faltas.length != 1 ? 's' : ''}
                        </h3>
                    </div>
                    <div class="divide-y divide-gray-200 dark:divide-gray-700">
                        ${resultadosHTML}
                    </div>
                </div>
            `;
        }

        // Mostrar error
        function showError(message) {
            initialMessage.classList.add('hidden');
            resultsContainer.classList.remove('hidden');
            resultsContainer.innerHTML = `
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-8 text-center border border-gray-200 dark:border-gray-700">
                    <i class="fas fa-exclamation-triangle text-4xl text-red-400 mb-4"></i>
                    <h3 class="text-xl font-semibold text-gray-800 dark:text-white mb-2">Error</h3>
                    <p class="text-gray-600 dark:text-gray-300">${message}</p>
                </div>
            `;
        }

        // Event listener para búsqueda en tiempo real
        searchInput.addEventListener('input', function(e) {
            clearTimeout(searchTimeout);
            const query = e.target.value;
            
            // Debounce la búsqueda para evitar muchas peticiones
            searchTimeout = setTimeout(() => {
                performSearch(query);
            }, 300);
        });

        // Event listener para limpiar búsqueda
        clearButton.addEventListener('click', function() {
            searchInput.value = '';
            showInitialMessage();
            searchInput.focus();
        });
    </script>
</body>
</html>