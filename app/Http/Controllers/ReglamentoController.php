<?php

namespace App\Http\Controllers;

use App\Models\CategoriaReglamento;
use App\Models\Reglamento;
use App\Models\ArticuloReglamento;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class ReglamentoController extends Controller
{
    public function __construct()
    {
        // Rate limiting deshabilitado temporalmente para testing
        // $this->middleware('throttle:120,1')->only(['index', 'categoria', 'show', 'todos']);
        // $this->middleware('throttle:30,1')->only(['apiSearch']);
        // $this->middleware('throttle:10,1')->only(['descargarPdf']);
    }
    /**
     * Mostrar página principal de reglamentos (ACCESO PÚBLICO)
     */
    public function index(Request $request)
    {
        try {
            // Datos básicos sin cache para testing
            $categorias = CategoriaReglamento::where('activo', true)
                ->orderBy('orden')
                ->get();

            $reglamentosDestacados = Reglamento::where('estado', 'Publicado')
                ->where('destacado', true)
                ->with(['categoria'])
                ->orderBy('fecha_publicacion', 'desc')
                ->limit(6)
                ->get();

            $reglamentosRecientes = Reglamento::where('estado', 'Publicado')
                ->with(['categoria'])
                ->orderBy('fecha_publicacion', 'desc')
                ->limit(10)
                ->get();

            // Estadísticas generales
            $totalCategorias = CategoriaReglamento::where('activo', true)->count();
            $totalReglamentos = Reglamento::where('estado', 'Publicado')->count();
            $totalArticulos = ArticuloReglamento::count();

            return view('reglamento.index', compact('categorias', 'reglamentosDestacados', 'reglamentosRecientes', 'totalCategorias', 'totalReglamentos', 'totalArticulos'));
        } catch (\Exception $e) {
            // Log del error para debugging
            \Log::error('Error en ReglamentoController@index: ' . $e->getMessage());
            return response('Error interno del servidor', 500);
        }
    }

    /**
     * Mostrar reglamentos por categoría (ACCESO PÚBLICO)
     */
    public function categoria(CategoriaReglamento $categoria, Request $request)
    {
        $reglamentos = Reglamento::where('categoria_id', $categoria->id)
            ->where('estado', 'Publicado')
            ->orderBy('fecha_publicacion', 'desc')
            ->paginate(12);

        // Todas las categorías para el menú
        $categorias = CategoriaReglamento::where('activo', true)
            ->orderBy('orden')
            ->get();

        return view('reglamento.categoria', compact('categoria', 'reglamentos', 'categorias'));
    }

    /**
     * Mostrar un reglamento específico (ACCESO PÚBLICO)
     */
    public function show(Reglamento $reglamento)
    {
        // Verificar que el reglamento esté publicado
        if ($reglamento->estado !== 'Publicado') {
            abort(404);
        }

        // Incrementar visualizaciones
        $reglamento->increment('visualizaciones');

        // Cargar relaciones necesarias
        $reglamento->load(['categoria', 'articulos' => function($query) {
            $query->orderBy('orden');
        }]);

        // Reglamentos relacionados de la misma categoría
        $reglamentosRelacionados = Reglamento::where('categoria_id', $reglamento->categoria_id)
            ->where('id', '!=', $reglamento->id)
            ->where('estado', 'Publicado')
            ->orderBy('visualizaciones', 'desc')
            ->limit(5)
            ->get();

        // Navegación (anterior/siguiente)
        $reglamentoAnterior = Reglamento::where('categoria_id', $reglamento->categoria_id)
            ->where('fecha_publicacion', '<', $reglamento->fecha_publicacion)
            ->where('estado', 'Publicado')
            ->orderBy('fecha_publicacion', 'desc')
            ->first();

        $reglamentoSiguiente = Reglamento::where('categoria_id', $reglamento->categoria_id)
            ->where('fecha_publicacion', '>', $reglamento->fecha_publicacion)
            ->where('estado', 'Publicado')
            ->orderBy('fecha_publicacion', 'asc')
            ->first();

        return view('reglamento.show', compact(
            'reglamento', 
            'reglamentosRelacionados', 
            'reglamentoAnterior', 
            'reglamentoSiguiente'
        ));
    }

    /**
     * Descargar PDF del reglamento (ACCESO PÚBLICO)
     */
    public function descargarPdf(Request $request, Reglamento $reglamento)
    {
        // Verificaciones de seguridad
        if ($reglamento->estado !== 'Publicado' || !$reglamento->archivo_pdf) {
            abort(404);
        }

        // Rate limiting especial para descargas
        $rateLimitKey = 'download_' . $request->ip() . '_' . $reglamento->id;
        
        if (RateLimiter::tooManyAttempts($rateLimitKey, 3)) {
            abort(429, 'Demasiadas descargas. Intenta en unos minutos.');
        }

        RateLimiter::hit($rateLimitKey, 300); // 3 descargas por 5 minutos

        // Sanitizar nombre del archivo
        $nombreArchivo = preg_replace('/[^a-zA-Z0-9\-_.]/', '', $reglamento->codigo);
        $tituloLimpio = preg_replace('/[^a-zA-Z0-9\-_.]/', '_', Str::limit($reglamento->titulo, 50));
        
        // Validar que el archivo existe y está dentro del directorio permitido
        $rutaArchivo = storage_path('app/public/' . $reglamento->archivo_pdf);
        $directorioPermitido = storage_path('app/public/');
        
        // Verificar que no hay path traversal
        if (strpos(realpath($rutaArchivo), realpath($directorioPermitido)) !== 0) {
            abort(403, 'Acceso denegado');
        }
        
        if (!file_exists($rutaArchivo) || !is_readable($rutaArchivo)) {
            abort(404, 'Archivo no encontrado');
        }

        // Verificar que es realmente un PDF
        $tipoMime = mime_content_type($rutaArchivo);
        if ($tipoMime !== 'application/pdf') {
            abort(403, 'Tipo de archivo no permitido');
        }

        return response()->download(
            $rutaArchivo,
            $nombreArchivo . '_' . $tituloLimpio . '.pdf',
            [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => 'attachment',
                'Cache-Control' => 'no-cache, no-store, must-revalidate',
                'Pragma' => 'no-cache',
                'Expires' => '0'
            ]
        );
    }

    /**
     * API pública para búsqueda de reglamentos
     */
    public function apiSearch(Request $request)
    {
        // Validación estricta para API
        $request->validate([
            'q' => 'required|string|min:2|max:50|regex:/^[a-zA-Z0-9\s\-_.áéíóúÁÉÍÓÚñÑ]+$/'
        ]);

        $query = strip_tags(trim($request->get('q', '')));
        
        // Rate limiting personalizado para búsquedas repetitivas
        $rateLimitKey = 'search_' . $request->ip() . '_' . md5($query);
        
        if (RateLimiter::tooManyAttempts($rateLimitKey, 5)) {
            return response()->json([
                'success' => false,
                'message' => 'Demasiadas búsquedas. Intenta en unos minutos.',
                'retry_after' => RateLimiter::availableIn($rateLimitKey)
            ], 429);
        }

        RateLimiter::hit($rateLimitKey, 60); // 5 búsquedas por minuto

        // Cache de resultados de búsqueda
        $cacheKey = 'search_' . md5($query);
        
        $reglamentos = Cache::remember($cacheKey, now()->addMinutes(15), function() use ($query) {
            return Reglamento::where('estado', 'Publicado')
                ->where(function($q) use ($query) {
                    $escapedQuery = addslashes($query);
                    $q->where('titulo', 'LIKE', "%{$escapedQuery}%")
                      ->orWhere('codigo', 'LIKE', "%{$escapedQuery}%")
                      ->orWhere('tags', 'LIKE', "%{$escapedQuery}%");
                })
                ->with(['categoria:id,nombre'])
                ->limit(10)
                ->select(['id', 'titulo', 'codigo', 'categoria_id', 'resumen'])
                ->get();
        });

        return response()->json([
            'success' => true,
            'data' => $reglamentos->map(function($reglamento) {
                return [
                    'id' => $reglamento->id,
                    'titulo' => Str::limit($reglamento->titulo, 80),
                    'codigo' => $reglamento->codigo,
                    'resumen' => Str::limit($reglamento->resumen ?? '', 150),
                    'categoria' => $reglamento->categoria->nombre ?? 'Sin categoría',
                    'url' => route('reglamento.show', $reglamento)
                ];
            })
        ]);
    }

    /**
     * Mostrar todos los reglamentos en formato de lista (ACCESO PÚBLICO)
     */
    public function todos(Request $request)
    {
        $query = Reglamento::where('estado', 'Publicado')
            ->with('categoria');

        // Filtrar por categoría si se especifica
        if ($request->filled('categoria')) {
            $query->where('categoria_id', $request->categoria);
        }

        // Ordenar
        $orden = $request->get('orden', 'reciente');
        switch ($orden) {
            case 'alfabetico':
                $query->orderBy('titulo', 'asc');
                break;
            case 'codigo':
                $query->orderBy('codigo', 'asc');
                break;
            case 'popular':
                $query->orderBy('visualizaciones', 'desc');
                break;
            default:
                $query->orderBy('fecha_publicacion', 'desc');
                break;
        }

        $reglamentos = $query->paginate(20)->withQueryString();

        // Categorías para filtro
        $categorias = CategoriaReglamento::where('activo', true)
            ->orderBy('orden')
            ->get();

        return view('reglamento.todos', compact('reglamentos', 'categorias', 'orden'));
    }

    /**
     * Mostrar estadísticas públicas (ACCESO PÚBLICO)
     */
    public function estadisticas()
    {
        try {
            // Estadísticas básicas
            $totalReglamentos = Reglamento::where('estado', 'Publicado')->count();
            $totalCategorias = CategoriaReglamento::where('activo', true)->count();
            $totalArticulos = ArticuloReglamento::whereHas('reglamento', function($q) {
                $q->where('estado', 'Publicado');
            })->count();
            
            // Visualizaciones totales
            $totalVisualizaciones = Reglamento::where('estado', 'Publicado')->sum('visualizaciones');
            
            // Reglamentos por categoría
            $reglamentosPorCategoria = CategoriaReglamento::where('activo', true)
                ->withCount(['reglamentos' => function($q) {
                    $q->where('estado', 'Publicado');
                }])
                ->get()
                ->filter(function($categoria) {
                    return $categoria->reglamentos_count > 0;
                })
                ->map(function($categoria) {
                    return (object)[
                        'nombre' => $categoria->nombre,
                        'total' => $categoria->reglamentos_count,
                        'color' => $categoria->color ?? 'blue'
                    ];
                });
            
            // Reglamentos más visitados
            $masVisitados = Reglamento::where('estado', 'Publicado')
                ->where('visualizaciones', '>', 0)
                ->orderBy('visualizaciones', 'desc')
                ->limit(5)
                ->get();
            
            // Reglamentos destacados
            $destacados = Reglamento::where('estado', 'Publicado')
                ->where('destacado', true)
                ->count();
            
            $listaDestacados = Reglamento::where('estado', 'Publicado')
                ->where('destacado', true)
                ->with('categoria')
                ->limit(6)
                ->get();

            $stats = [
                'total_reglamentos' => $totalReglamentos,
                'total_categorias' => $totalCategorias,
                'total_articulos' => $totalArticulos,
                'total_visualizaciones' => $totalVisualizaciones,
                'reglamentos_por_categoria' => $reglamentosPorCategoria,
                'mas_visitados' => $masVisitados,
                'destacados' => $destacados,
                'lista_destacados' => $listaDestacados,
            ];

            return view('reglamento.estadisticas', compact('stats'));
        } catch (\Exception $e) {
            \Log::error('Error en estadísticas: ' . $e->getMessage());
            
            // Datos por defecto en caso de error
            $stats = [
                'total_reglamentos' => 0,
                'total_categorias' => 0,
                'total_articulos' => 0,
                'total_visualizaciones' => 0,
                'reglamentos_por_categoria' => collect(),
                'mas_visitados' => collect(),
                'destacados' => 0,
                'lista_destacados' => collect(),
            ];
            
            return view('reglamento.estadisticas', compact('stats'));
        }
    }
}