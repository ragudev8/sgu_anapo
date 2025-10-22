@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="bg-white rounded-lg shadow-lg p-6">
        <div class="flex items-center mb-6">
            <a href="{{ route('faltas.historial') }}" class="mr-4 text-gray-600 hover:text-gray-800">
                <i class="fas fa-arrow-left text-xl"></i>
            </a>
            <h1 class="text-3xl font-bold text-gray-800">Crear Nuevo Demérito</h1>
        </div>

        <form action="{{ route('faltas.store-demerito') }}" method="POST" class="max-w-2xl">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Buscador de Cadete -->
                <div class="md:col-span-2">
                    <label for="cadete-search" class="block text-sm font-medium text-gray-700 mb-2">Buscar Cadete *</label>
                    <div class="relative">
                        <input type="text" id="cadete-search" placeholder="Escriba el nombre o identidad del cadete..." 
                               class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent">
                        <div id="cadetes-results" class="absolute z-10 w-full bg-white border border-gray-300 rounded-md shadow-lg max-h-48 overflow-y-auto hidden"></div>
                    </div>
                    <input type="hidden" name="IdCadete" id="IdCadete" required>
                    <div id="cadete-selected" class="hidden mt-2 p-2 bg-green-50 border border-green-200 rounded-md">
                        <i class="fas fa-user text-green-600 mr-2"></i>
                        <span id="cadete-info"></span>
                        <button type="button" id="clear-cadete" class="float-right text-red-500 hover:text-red-700">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                    @error('IdCadete')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Cantidad (Auto-completado) -->
                <div>
                    <label for="Cantidad" class="block text-sm font-medium text-gray-700 mb-2">Cantidad de Deméritos *</label>
                    <input type="number" name="Cantidad" id="Cantidad" min="1" max="50" value="{{ old('Cantidad') }}" required readonly
                           class="w-full border border-gray-300 rounded-md px-3 py-2 bg-gray-100 focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent">
                    <small class="text-gray-500">Se completa automáticamente al seleccionar la falta</small>
                    @error('Cantidad')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Buscador de Falta -->
                <div class="md:col-span-2">
                    <label for="falta-search" class="block text-sm font-medium text-gray-700 mb-2">Buscar Falta *</label>
                    <div class="relative">
                        <input type="text" id="falta-search" placeholder="Escriba parte de la descripción de la falta..." 
                               class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent">
                        <div id="faltas-results" class="absolute z-10 w-full bg-white border border-gray-300 rounded-md shadow-lg max-h-64 overflow-y-auto hidden"></div>
                    </div>
                    <input type="hidden" name="Falta" id="Falta" required>
                    <input type="hidden" name="falta_id" id="falta_id">
                    <div id="falta-selected" class="hidden mt-2 p-3 bg-blue-50 border border-blue-200 rounded-md">
                        <div class="flex justify-between items-start">
                            <div class="flex-1">
                                <div class="font-medium text-blue-800 mb-1" id="falta-descripcion"></div>
                                <div class="text-sm text-blue-600" id="falta-detalle"></div>
                            </div>
                            <button type="button" id="clear-falta" class="text-red-500 hover:text-red-700 ml-2">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                    </div>
                    @error('Falta')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Artículo (Auto-completado) -->
                <div>
                    <label for="Articulo" class="block text-sm font-medium text-gray-700 mb-2">Artículo</label>
                    <input type="text" name="Articulo" id="Articulo" value="{{ old('Articulo') }}" readonly
                           class="w-full border border-gray-300 rounded-md px-3 py-2 bg-gray-100 focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent"
                           placeholder="Se completa automáticamente">
                    @error('Articulo')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Sanción (Auto-completado) -->
                <div class="md:col-span-2">
                    <label for="sancion-display" class="block text-sm font-medium text-gray-700 mb-2">Sanción</label>
                    <textarea name="sancion_display" id="sancion-display" rows="3" readonly
                              class="w-full border border-gray-300 rounded-md px-3 py-2 bg-gray-100 focus:outline-none"
                              placeholder="Se completa automáticamente al seleccionar la falta"></textarea>
                </div>

                <!-- Horas de Ejercicio (Manual) -->
                <div>
                    <label for="HorasEjercicio" class="block text-sm font-medium text-gray-700 mb-2">Horas de Ejercicio Adicionales</label>
                    <input type="number" name="HorasEjercicio" id="HorasEjercicio" min="0" max="200" value="{{ old('HorasEjercicio', 0) }}" 
                           class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent">
                    <small class="text-gray-500">Horas adicionales si aplica</small>
                    @error('HorasEjercicio')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Estado de Sanción -->
                <div>
                    <label for="CumplioSancion" class="block text-sm font-medium text-gray-700 mb-2">Estado de la Sanción *</label>
                    <select name="CumplioSancion" id="CumplioSancion" required class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent">
                        <option value="Pendiente" {{ old('CumplioSancion') == 'Pendiente' ? 'selected' : '' }}>Pendiente</option>
                        <option value="Si" {{ old('CumplioSancion') == 'Si' ? 'selected' : '' }}>Sí (Cumplida)</option>
                        <option value="No" {{ old('CumplioSancion') == 'No' ? 'selected' : '' }}>No (Incumplida)</option>
                    </select>
                    @error('CumplioSancion')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Año -->
                <div>
                    <label for="Anio" class="block text-sm font-medium text-gray-700 mb-2">Año *</label>
                    <input type="number" name="Anio" id="Anio" min="2020" max="{{ date('Y') + 1 }}" value="{{ old('Anio', date('Y')) }}" required 
                           class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent">
                    @error('Anio')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Buscador de Oficial -->
                <div>
                    <label for="oficial-search" class="block text-sm font-medium text-gray-700 mb-2">Buscar Oficial de Servicio *</label>
                    <div class="relative">
                        <input type="text" id="oficial-search" placeholder="Escriba el nombre del oficial..." 
                               class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent">
                        <div id="oficiales-results" class="absolute z-10 w-full bg-white border border-gray-300 rounded-md shadow-lg max-h-48 overflow-y-auto hidden"></div>
                    </div>
                    <input type="hidden" name="NombreOficial" id="NombreOficial" required>
                    <div id="oficial-selected" class="hidden mt-2 p-2 bg-purple-50 border border-purple-200 rounded-md">
                        <i class="fas fa-star text-purple-600 mr-2"></i>
                        <span id="oficial-info"></span>
                        <button type="button" id="clear-oficial" class="float-right text-red-500 hover:text-red-700">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                    @error('NombreOficial')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="flex justify-end space-x-4 mt-8">
                <a href="{{ route('faltas.historial') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-2 rounded-md transition duration-200">
                    Cancelar
                </a>
                <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-6 py-2 rounded-md transition duration-200">
                    <i class="fas fa-save mr-2"></i>Guardar Demérito
                </button>
            </div>
        </form>
    </div>
</div>

<script>
let cadeteSearchTimeout, faltaSearchTimeout, oficialSearchTimeout;

// Buscador de Cadetes
document.getElementById('cadete-search').addEventListener('input', function(e) {
    clearTimeout(cadeteSearchTimeout);
    const query = e.target.value;
    
    if (query.length < 2) {
        document.getElementById('cadetes-results').classList.add('hidden');
        return;
    }
    
    cadeteSearchTimeout = setTimeout(() => {
        fetch(`/api/cadetes/search?q=${encodeURIComponent(query)}`)
            .then(response => response.json())
            .then(cadetes => {
                const resultsDiv = document.getElementById('cadetes-results');
                if (cadetes.length === 0) {
                    resultsDiv.innerHTML = '<div class="p-3 text-gray-500">No se encontraron cadetes</div>';
                } else {
                    resultsDiv.innerHTML = cadetes.map(cadete => `
                        <div class="p-3 hover:bg-gray-100 cursor-pointer cadete-option" 
                             data-id="${cadete.identidad}" 
                             data-nombre="${cadete.nombre}">
                            <div class="font-medium">${cadete.nombre}</div>
                            <div class="text-sm text-gray-500">${cadete.identidad}</div>
                        </div>
                    `).join('');
                }
                resultsDiv.classList.remove('hidden');
            })
            .catch(error => console.error('Error:', error));
    }, 300);
});

// Seleccionar Cadete
document.addEventListener('click', function(e) {
    if (e.target.closest('.cadete-option')) {
        const option = e.target.closest('.cadete-option');
        const id = option.dataset.id;
        const nombre = option.dataset.nombre;
        
        document.getElementById('IdCadete').value = id;
        document.getElementById('cadete-info').textContent = `${nombre} (${id})`;
        document.getElementById('cadete-selected').classList.remove('hidden');
        document.getElementById('cadetes-results').classList.add('hidden');
        document.getElementById('cadete-search').value = '';
    }
});

// Limpiar Cadete
document.getElementById('clear-cadete').addEventListener('click', function() {
    document.getElementById('IdCadete').value = '';
    document.getElementById('cadete-selected').classList.add('hidden');
    document.getElementById('cadete-search').value = '';
});

// Buscador de Faltas
document.getElementById('falta-search').addEventListener('input', function(e) {
    clearTimeout(faltaSearchTimeout);
    const query = e.target.value;
    
    if (query.length < 3) {
        document.getElementById('faltas-results').classList.add('hidden');
        return;
    }
    
    faltaSearchTimeout = setTimeout(() => {
        fetch(`/api/faltas/search?q=${encodeURIComponent(query)}`)
            .then(response => response.json())
            .then(faltas => {
                const resultsDiv = document.getElementById('faltas-results');
                if (faltas.length === 0) {
                    resultsDiv.innerHTML = '<div class="p-3 text-gray-500">No se encontraron faltas</div>';
                } else {
                    resultsDiv.innerHTML = faltas.map(falta => `
                        <div class="p-3 hover:bg-gray-100 cursor-pointer falta-option border-b border-gray-100" 
                             data-id="${falta.id}"
                             data-descripcion="${falta.descripcion}"
                             data-sancion="${falta.sancion}"
                             data-articulo="${falta.articulo}"
                             data-demerito="${falta.demerito}"
                             data-tipo="${falta.tipo}">
                            <div class="flex justify-between items-start">
                                <div class="flex-1">
                                    <div class="font-medium text-sm">${falta.descripcion}</div>
                                    <div class="text-xs text-gray-500 mt-1">
                                        <span class="bg-${falta.tipo_id === 1 ? 'yellow' : falta.tipo_id === 2 ? 'orange' : 'red'}-100 text-${falta.tipo_id === 1 ? 'yellow' : falta.tipo_id === 2 ? 'orange' : 'red'}-800 px-2 py-1 rounded-full text-xs">
                                            ${falta.tipo}
                                        </span>
                                        | Art. ${falta.articulo} - Inciso ${falta.nofalta}
                                    </div>
                                </div>
                                <div class="text-right">
                                    <div class="text-lg font-bold text-red-500">${falta.demerito}</div>
                                    <div class="text-xs text-gray-500">demérito${falta.demerito != 1 ? 's' : ''}</div>
                                </div>
                            </div>
                        </div>
                    `).join('');
                }
                resultsDiv.classList.remove('hidden');
            })
            .catch(error => console.error('Error:', error));
    }, 300);
});

// Seleccionar Falta
document.addEventListener('click', function(e) {
    if (e.target.closest('.falta-option')) {
        const option = e.target.closest('.falta-option');
        
        document.getElementById('falta_id').value = option.dataset.id;
        document.getElementById('Falta').value = option.dataset.descripcion;
        document.getElementById('Cantidad').value = option.dataset.demerito;
        document.getElementById('Articulo').value = option.dataset.articulo;
        document.getElementById('sancion-display').value = option.dataset.sancion;
        
        document.getElementById('falta-descripcion').textContent = option.dataset.descripcion;
        document.getElementById('falta-detalle').textContent = `${option.dataset.tipo} | Art. ${option.dataset.articulo} | ${option.dataset.demerito} demérito${option.dataset.demerito != 1 ? 's' : ''}`;
        
        document.getElementById('falta-selected').classList.remove('hidden');
        document.getElementById('faltas-results').classList.add('hidden');
        document.getElementById('falta-search').value = '';
    }
});

// Limpiar Falta
document.getElementById('clear-falta').addEventListener('click', function() {
    document.getElementById('falta_id').value = '';
    document.getElementById('Falta').value = '';
    document.getElementById('Cantidad').value = '';
    document.getElementById('Articulo').value = '';
    document.getElementById('sancion-display').value = '';
    document.getElementById('falta-selected').classList.add('hidden');
    document.getElementById('falta-search').value = '';
});

// Buscador de Oficiales
document.getElementById('oficial-search').addEventListener('input', function(e) {
    clearTimeout(oficialSearchTimeout);
    const query = e.target.value;
    
    if (query.length < 2) {
        document.getElementById('oficiales-results').classList.add('hidden');
        return;
    }
    
    oficialSearchTimeout = setTimeout(() => {
        fetch(`/api/oficiales/search?q=${encodeURIComponent(query)}`)
            .then(response => response.json())
            .then(oficiales => {
                const resultsDiv = document.getElementById('oficiales-results');
                if (oficiales.length === 0) {
                    resultsDiv.innerHTML = '<div class="p-3 text-gray-500">No se encontraron oficiales</div>';
                } else {
                    resultsDiv.innerHTML = oficiales.map(oficial => `
                        <div class="p-3 hover:bg-gray-100 cursor-pointer oficial-option" 
                             data-nombre="${oficial.nombre}">
                            <div class="font-medium">${oficial.nombre}</div>
                        </div>
                    `).join('');
                }
                resultsDiv.classList.remove('hidden');
            })
            .catch(error => console.error('Error:', error));
    }, 300);
});

// Seleccionar Oficial
document.addEventListener('click', function(e) {
    if (e.target.closest('.oficial-option')) {
        const option = e.target.closest('.oficial-option');
        const nombre = option.dataset.nombre;
        
        document.getElementById('NombreOficial').value = nombre;
        document.getElementById('oficial-info').textContent = nombre;
        document.getElementById('oficial-selected').classList.remove('hidden');
        document.getElementById('oficiales-results').classList.add('hidden');
        document.getElementById('oficial-search').value = '';
    }
});

// Limpiar Oficial
document.getElementById('clear-oficial').addEventListener('click', function() {
    document.getElementById('NombreOficial').value = '';
    document.getElementById('oficial-selected').classList.add('hidden');
    document.getElementById('oficial-search').value = '';
});

// Ocultar dropdowns al hacer click fuera
document.addEventListener('click', function(e) {
    if (!e.target.closest('#cadetes-results') && !e.target.closest('#cadete-search')) {
        document.getElementById('cadetes-results').classList.add('hidden');
    }
    if (!e.target.closest('#faltas-results') && !e.target.closest('#falta-search')) {
        document.getElementById('faltas-results').classList.add('hidden');
    }
    if (!e.target.closest('#oficiales-results') && !e.target.closest('#oficial-search')) {
        document.getElementById('oficiales-results').classList.add('hidden');
    }
});
</script>

@endsection