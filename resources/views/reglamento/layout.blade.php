<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ isset($title) ? $title . ' - ' : '' }}Reglamentos ANAPO</title>
    <link rel="icon" type="image/png" href="{{ asset('Logo/LOGO.png') }}" />
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    
    <!-- Use the main system's CSS -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <!-- Estilos específicos del módulo de reglamentos -->
    <style>
        .card-hover:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
        }
        .btn-reglamento:hover {
            transform: translateY(-1px);
            transition: all 0.2s ease;
        }
    </style>
</head>
<body class="bg-gray-50 font-sans antialiased">
    <!-- Header -->
    <div class="bg-gradient-to-br from-blue-800 to-blue-600 text-white py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between">
                <div class="flex-1">
                    <h1 class="text-3xl md:text-4xl font-bold">
                        <i class="fas fa-university mr-3"></i>
                        Academia Nacional de Policía
                    </h1>
                    <p class="text-xl mt-2 text-blue-100">Sistema de Consulta de Reglamentos</p>
                </div>
                <div class="hidden md:block">
                    <img src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='80' height='80' viewBox='0 0 100 100'%3E%3Ccircle cx='50' cy='50' r='50' fill='%23ffffff'/%3E%3Ctext x='50' y='60' font-family='Arial' font-size='30' font-weight='bold' text-anchor='middle' fill='%231e3c72'%3EANAPO%3C/text%3E%3C/svg%3E" alt="ANAPO" class="w-20 h-20">
                </div>
            </div>
        </div>
    </div>

    <!-- Navigation -->
    <nav class="bg-white shadow-sm border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <a href="{{ route('reglamento.index') }}" class="flex items-center font-bold text-xl text-gray-800 hover:text-blue-600">
                    <i class="fas fa-balance-scale text-blue-600 mr-2"></i>
                    Reglamentos
                </a>
                
                <div class="hidden md:flex space-x-8">
                    <a href="{{ route('reglamento.index') }}" class="flex items-center text-gray-700 hover:text-blue-600 px-3 py-2 rounded-md transition-colors duration-200">
                        <i class="fas fa-home mr-1"></i> Inicio
                    </a>
                    <a href="{{ route('reglamento.todos') }}" class="flex items-center text-gray-700 hover:text-blue-600 px-3 py-2 rounded-md transition-colors duration-200">
                        <i class="fas fa-list mr-1"></i> Todos
                    </a>
                    <a href="{{ route('reglamento.estadisticas') }}" class="flex items-center text-gray-700 hover:text-blue-600 px-3 py-2 rounded-md transition-colors duration-200">
                        <i class="fas fa-chart-bar mr-1"></i> Estadísticas
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="py-8">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white py-8 mt-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row justify-between items-center">
                <div class="text-center md:text-left mb-4 md:mb-0">
                    <h5 class="text-xl font-semibold">Academia Nacional de Policía</h5>
                    <p class="text-gray-300">Sistema de Consulta de Reglamentos</p>
                </div>
                <div class="text-center md:text-right">
                    <p class="text-gray-300">© {{ date('Y') }} ANAPO. Todos los derechos reservados.</p>
                </div>
            </div>
        </div>
    </footer>

    @yield('scripts')
</body>
</html>