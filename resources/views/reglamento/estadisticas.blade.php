@extends('reglamento.layout')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900 mb-2">
            <i class="fas fa-chart-bar mr-3 text-blue-600"></i>Estadísticas del Sistema
        </h1>
        <p class="text-gray-600 text-lg">Información estadística sobre los reglamentos de ANAPO</p>
    </div>

    <!-- Estadísticas Generales -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="bg-blue-600 text-white rounded-lg p-6 text-center transform hover:scale-105 transition-transform duration-200 shadow-lg">
            <i class="fas fa-folder text-4xl mb-4"></i>
            <h2 class="text-3xl font-bold">{{ $stats['total_categorias'] }}</h2>
            <p class="text-blue-100">Categorías</p>
        </div>
        <div class="bg-green-600 text-white rounded-lg p-6 text-center transform hover:scale-105 transition-transform duration-200 shadow-lg">
            <i class="fas fa-book text-4xl mb-4"></i>
            <h2 class="text-3xl font-bold">{{ $stats['total_reglamentos'] }}</h2>
            <p class="text-green-100">Reglamentos</p>
        </div>
        <div class="bg-cyan-600 text-white rounded-lg p-6 text-center transform hover:scale-105 transition-transform duration-200 shadow-lg">
            <i class="fas fa-list-ol text-4xl mb-4"></i>
            <h2 class="text-3xl font-bold">{{ $stats['total_articulos'] }}</h2>
            <p class="text-cyan-100">Artículos</p>
        </div>
        <div class="bg-yellow-500 text-white rounded-lg p-6 text-center transform hover:scale-105 transition-transform duration-200 shadow-lg">
            <i class="fas fa-eye text-4xl mb-4"></i>
            <h2 class="text-3xl font-bold">{{ number_format($stats['total_visualizaciones'] ?? 0) }}</h2>
            <p class="text-yellow-100">Visualizaciones</p>
        </div>
    </div>

    <!-- Reglamentos por Categoría -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
        <div class="bg-white rounded-lg shadow-sm p-6">
            <h5 class="text-xl font-semibold text-gray-900 mb-6">Reglamentos por Categoría</h5>
            @if(isset($stats['reglamentos_por_categoria']))
                @foreach($stats['reglamentos_por_categoria'] as $item)
                <div class="mb-4">
                    <div class="flex justify-between items-center mb-2">
                        <span class="text-gray-700 font-medium">{{ $item->nombre }}</span>
                        <span class="px-3 py-1 rounded-full text-sm font-medium @if($item->color === 'blue') bg-blue-100 text-blue-800 @elseif($item->color === 'green') bg-green-100 text-green-800 @elseif($item->color === 'red') bg-red-100 text-red-800 @else bg-gray-100 text-gray-800 @endif">{{ $item->total }}</span>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-2">
                        <div class="h-2 rounded-full transition-all duration-300 @if($item->color === 'blue') bg-blue-600 @elseif($item->color === 'green') bg-green-600 @elseif($item->color === 'red') bg-red-600 @else bg-gray-600 @endif" 
                             style="width: {{ ($item->total / max($stats['total_reglamentos'], 1)) * 100 }}%"></div>
                    </div>
                </div>
                @endforeach
            @else
                <p class="text-gray-500">No hay datos disponibles</p>
            @endif
        </div>
        <div class="bg-white rounded-lg shadow-sm p-6">
            <h5 class="text-xl font-semibold text-gray-900 mb-6">Reglamentos Más Visitados</h5>
            @if(isset($stats['mas_visitados']))
                @foreach($stats['mas_visitados'] as $reglamento)
                <div class="flex justify-between items-center mb-4 p-3 bg-gray-50 rounded-lg hover:bg-gray-100 transition-colors">
                    <div>
                        <div class="font-semibold text-gray-900">{{ $reglamento->codigo }}</div>
                        <div class="text-sm text-gray-600">{{ Str::limit($reglamento->titulo, 40) }}</div>
                    </div>
                    <span class="px-3 py-1 bg-blue-100 text-blue-800 rounded-full text-sm font-medium">{{ $reglamento->visualizaciones }}</span>
                </div>
                @endforeach
            @else
                <p class="text-gray-500">No hay datos disponibles</p>
            @endif
        </div>
    </div>

    <!-- Reglamentos Destacados -->
    <div class="bg-white rounded-lg shadow-sm p-6">
        <h5 class="text-xl font-semibold text-gray-900 mb-6">
            <i class="fas fa-star text-yellow-500 mr-2"></i>
            Reglamentos Destacados ({{ $stats['destacados'] ?? 0 }})
        </h5>
        @if(isset($stats['destacados']) && $stats['destacados'] > 0 && isset($stats['lista_destacados']))
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach($stats['lista_destacados'] as $reglamento)
            <div class="border border-yellow-200 rounded-lg p-4 hover:shadow-md transition-shadow bg-yellow-50">
                <div class="flex justify-between items-start mb-3">
                    <span class="px-3 py-1 bg-{{ $reglamento->categoria->color ?? 'blue' }}-100 text-{{ $reglamento->categoria->color ?? 'blue' }}-800 rounded-full text-xs font-medium">{{ $reglamento->codigo }}</span>
                    <i class="fas fa-star text-yellow-500"></i>
                </div>
                <h6 class="font-semibold text-gray-900 mb-2">{{ Str::limit($reglamento->titulo, 50) }}</h6>
                <p class="text-sm text-gray-600">{{ $reglamento->categoria->nombre ?? 'Sin categoría' }}</p>
            </div>
            @endforeach
        </div>
        @else
        <div class="text-center py-8">
            <i class="fas fa-star text-gray-300 text-4xl mb-4"></i>
            <p class="text-gray-500">No hay reglamentos destacados en este momento.</p>
        </div>
        @endif
    </div>
</div>
@endsection