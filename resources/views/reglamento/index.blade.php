@extends('reglamento.layout')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <!-- Búsqueda -->
    <div class="mb-8">
        <div class="max-w-2xl mx-auto">
            <div class="bg-white rounded-lg shadow-sm p-6">
                <div class="flex">
                    <input type="text" class="flex-1 px-4 py-3 border border-gray-300 rounded-l-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none text-lg" 
                           placeholder="Buscar reglamentos, artículos..." 
                           id="searchInput" data-search-url="{{ route('reglamento.api.search') }}">
                    <button class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-r-lg transition-colors duration-200 font-medium" type="button" onclick="buscarReglamentos()">
                        <i class="fas fa-search mr-2"></i> Buscar
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Resultados de búsqueda (oculto inicialmente) -->
    <div id="searchResults" class="mb-8 hidden">
        <div class="bg-white rounded-lg shadow-sm p-6">
            <h5 class="text-xl font-semibold text-gray-900 mb-4">
                <i class="fas fa-search mr-2 text-blue-600"></i>Resultados de Búsqueda
            </h5>
            <div id="searchContent"></div>
        </div>
    </div>

    <!-- Categorías de Reglamentos -->
    <div class="text-center mb-12">
        <h2 class="text-3xl font-bold text-gray-900 mb-4">
            <i class="fas fa-folder-open text-blue-600 mr-3"></i>
            Categorías de Reglamentos
        </h2>
        <p class="text-gray-600 text-lg">Selecciona una categoría para explorar los reglamentos</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-12">
        @foreach($categorias as $categoria)
        <div class="categoria-card card-hover bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
            <div class="p-6 text-center">
                <div class="mb-4">
                    @php
                        $colorMap = [
                            'primary' => 'text-blue-600',
                            'danger' => 'text-red-600', 
                            'success' => 'text-green-600',
                            'warning' => 'text-yellow-600',
                            'info' => 'text-cyan-600'
                        ];
                    @endphp
                    <i class="{{ $categoria->icono }} text-5xl {{ $colorMap[$categoria->color] ?? 'text-blue-600' }}"></i>
                </div>
                <h3 class="text-xl font-semibold text-gray-900 mb-2">{{ $categoria->nombre }}</h3>
                <p class="text-gray-600 mb-4">{{ $categoria->descripcion }}</p>
                <div class="mb-4">
                    @php
                        $bgColorMap = [
                            'primary' => 'bg-blue-100 text-blue-800',
                            'danger' => 'bg-red-100 text-red-800',
                            'success' => 'bg-green-100 text-green-800', 
                            'warning' => 'bg-yellow-100 text-yellow-800',
                            'info' => 'bg-cyan-100 text-cyan-800'
                        ];
                    @endphp
                    <span class="px-3 py-1 rounded-full text-sm font-medium {{ $bgColorMap[$categoria->color] ?? 'bg-blue-100 text-blue-800' }}">
                        {{ $categoria->reglamentos->count() }} 
                        {{ Str::plural('reglamento', $categoria->reglamentos->count()) }}
                    </span>
                </div>
            </div>
            <div class="p-6 pt-0">
                @php
                    $btnColorMap = [
                        'primary' => 'bg-blue-600 hover:bg-blue-700',
                        'danger' => 'bg-red-600 hover:bg-red-700',
                        'success' => 'bg-green-600 hover:bg-green-700',
                        'warning' => 'bg-yellow-600 hover:bg-yellow-700',
                        'info' => 'bg-cyan-600 hover:bg-cyan-700'
                    ];
                @endphp
                <a href="{{ route('reglamento.categoria', $categoria) }}" 
                   class="btn-reglamento w-full px-4 py-2 text-white rounded-md transition-colors {{ $btnColorMap[$categoria->color] ?? 'bg-blue-600 hover:bg-blue-700' }}">
                    <i class="fas fa-arrow-right mr-2"></i>Ver Reglamentos
                </a>
            </div>
        </div>
        @endforeach
    </div>

    <!-- Reglamentos Destacados -->
    @if($reglamentosDestacados->count() > 0)
    <div class="text-center mb-12">
        <h2 class="text-3xl font-bold text-gray-900">
            <i class="fas fa-star text-yellow-500 mr-3"></i>
            Reglamentos Destacados
        </h2>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-12">
        @foreach($reglamentosDestacados as $reglamento)
        <div class="card-hover bg-white rounded-lg shadow-sm border border-gray-200">
            <div class="p-6">
                <div class="flex justify-between items-start mb-4">
                    @php
                        $badgeColorMap = [
                            'primary' => 'bg-blue-100 text-blue-800',
                            'danger' => 'bg-red-100 text-red-800',
                            'success' => 'bg-green-100 text-green-800',
                            'warning' => 'bg-yellow-100 text-yellow-800',
                            'info' => 'bg-cyan-100 text-cyan-800'
                        ];
                    @endphp
                    <span class="px-3 py-1 rounded-full text-xs font-medium {{ $badgeColorMap[$reglamento->categoria->color] ?? 'bg-blue-100 text-blue-800' }}">
                        {{ $reglamento->categoria->nombre }}
                    </span>
                    <i class="fas fa-star text-yellow-500"></i>
                </div>
                <h3 class="text-lg font-semibold text-gray-900 mb-2">{{ $reglamento->titulo }}</h3>
                <p class="text-gray-600 mb-4">{{ Str::limit($reglamento->resumen, 100) }}</p>
                <div class="flex justify-between items-center text-sm text-gray-500 mb-4">
                    <span>
                        <i class="fas fa-code mr-1"></i>{{ $reglamento->codigo }}
                    </span>
                    <span>
                        <i class="fas fa-eye mr-1"></i>{{ $reglamento->visualizaciones }}
                    </span>
                </div>
                <a href="{{ route('reglamento.show', $reglamento) }}" 
                   class="w-full block text-center px-4 py-2 border border-blue-600 text-blue-600 rounded-md hover:bg-blue-50 transition-colors">
                    <i class="fas fa-book-open mr-2"></i>Ver Reglamento
                </a>
            </div>
        </div>
        @endforeach
    </div>
    @endif

    <!-- Estadísticas Rápidas -->
    <div class="text-center mb-12">
        <h3 class="text-2xl font-bold text-gray-900 mb-8">Estadísticas Generales</h3>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-blue-600 text-white rounded-lg p-6 text-center transform hover:scale-105 transition-transform duration-200">
                <i class="fas fa-folder text-4xl mb-4"></i>
                <div class="text-3xl font-bold">{{ $totalCategorias }}</div>
                <div class="text-blue-100">Categorías</div>
            </div>
            <div class="bg-green-600 text-white rounded-lg p-6 text-center transform hover:scale-105 transition-transform duration-200">
                <i class="fas fa-book text-4xl mb-4"></i>
                <div class="text-3xl font-bold">{{ $totalReglamentos }}</div>
                <div class="text-green-100">Reglamentos</div>
            </div>
            <div class="bg-cyan-600 text-white rounded-lg p-6 text-center transform hover:scale-105 transition-transform duration-200">
                <i class="fas fa-list-ol text-4xl mb-4"></i>
                <div class="text-3xl font-bold">{{ $totalArticulos }}</div>
                <div class="text-cyan-100">Artículos</div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
async function buscarReglamentos() {
    const query = document.getElementById('searchInput').value.trim();
    const searchResults = document.getElementById('searchResults');
    const searchContent = document.getElementById('searchContent');
    
    if (query.length < 2) {
        alert('Ingrese al menos 2 caracteres para buscar');
        return;
    }

    try {
        const response = await fetch(`{{ route('reglamento.api.search') }}?q=${encodeURIComponent(query)}`);
        const data = await response.json();
        
        if (data.reglamentos && data.reglamentos.length > 0) {
            let html = '<div class="grid grid-cols-1 md:grid-cols-2 gap-4">';
            data.reglamentos.forEach(reglamento => {
                html += `
                    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4 hover:shadow-md transition-shadow">
                        <div class="flex justify-between items-start mb-3">
                            <span class="px-2 py-1 bg-blue-100 text-blue-800 rounded-full text-xs font-medium">${reglamento.categoria}</span>
                            <span class="text-gray-500 text-sm">${reglamento.codigo}</span>
                        </div>
                        <h6 class="font-semibold text-gray-900 mb-2">${reglamento.titulo}</h6>
                        <p class="text-gray-600 text-sm mb-3">${reglamento.resumen.substring(0, 100)}...</p>
                        <a href="/reglamento/${reglamento.id}" class="inline-flex items-center px-3 py-2 border border-blue-600 text-blue-600 rounded-md hover:bg-blue-50 transition-colors text-sm">
                            Ver Reglamento
                        </a>
                    </div>
                `;
            });
            html += '</div>';
            
            searchContent.innerHTML = html;
            searchResults.classList.remove('hidden');
            searchResults.scrollIntoView({ behavior: 'smooth' });
        } else {
            searchContent.innerHTML = '<div class="bg-blue-50 border border-blue-200 text-blue-700 p-4 rounded-md">No se encontraron resultados para "' + query + '"</div>';
            searchResults.classList.remove('hidden');
        }
    } catch (error) {
        console.error('Error en la búsqueda:', error);
        searchContent.innerHTML = '<div class="bg-red-50 border border-red-200 text-red-700 p-4 rounded-md">Error al realizar la búsqueda</div>';
        searchResults.classList.remove('hidden');
    }
}

// Buscar con Enter
document.getElementById('searchInput').addEventListener('keypress', function(e) {
    if (e.key === 'Enter') {
        buscarReglamentos();
    }
});
</script>
@endsection