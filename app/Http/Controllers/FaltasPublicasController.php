<?php

namespace App\Http\Controllers;

use App\Models\Falta;
use App\Models\TipoFalta;
use Illuminate\Http\Request;

class FaltasPublicasController extends Controller
{
    /**
     * Página principal del buscador de faltas
     */
    public function index(Request $request)
    {
        $query = Falta::with('tipoFalta');
        $resultados = null;
        
        // Solo buscar si hay un término de búsqueda
        if ($request->filled('buscar')) {
            $query->buscar($request->buscar);
            $resultados = $query->orderBy('tipo_id')->orderBy('nofalta')->get();
        }
        
        return view('faltas-publicas.index', compact('resultados'));
    }
    
    /**
     * Ver detalles de una falta específica
     */
    public function show(Falta $falta)
    {
        $falta->load('tipoFalta');
        
        // Obtener faltas relacionadas del mismo tipo
        $faltasRelacionadas = Falta::with('tipoFalta')
            ->where('tipo_id', $falta->tipo_id)
            ->where('id', '!=', $falta->id)
            ->limit(5)
            ->get();
        
        return view('faltas-publicas.show', compact('falta', 'faltasRelacionadas'));
    }
    
    /**
     * API para búsqueda AJAX
     */
    public function apiSearch(Request $request)
    {
        $query = Falta::with('tipoFalta');
        
        if ($request->filled('q')) {
            $query->buscar($request->q);
        }
        
        $faltas = $query->orderBy('tipo_id')->orderBy('nofalta')->limit(50)->get()->map(function ($falta) {
            return [
                'id' => $falta->id,
                'tipo_id' => $falta->tipo_id,
                'nofalta' => $falta->nofalta,
                'tipo' => $falta->tipoFalta->nombre,
                'articulo' => $falta->tipoFalta->articulo,
                'descripcion' => $falta->descripcion,
                'sancion' => $falta->sancion,
                'demerito' => $falta->demerito,
            ];
        });
        
        return response()->json($faltas);
    }
    
    /**
     * Ver faltas por categoría
     */
    public function categoria($categoria)
    {
        $tiposFaltas = TipoFalta::all();
        
        switch ($categoria) {
            case 'leves':
                $faltas = Falta::with('tipoFalta')->leves()->paginate(20);
                $titulo = 'Faltas Leves';
                break;
            case 'graves':
                $faltas = Falta::with('tipoFalta')->graves()->paginate(20);
                $titulo = 'Faltas Graves';
                break;
            case 'muy-graves':
                $faltas = Falta::with('tipoFalta')->muyGraves()->paginate(20);
                $titulo = 'Faltas Muy Graves';
                break;
            default:
                abort(404);
        }
        
        // Estadísticas
        $estadisticas = [
            'total' => Falta::count(),
            'leves' => Falta::leves()->count(),
            'graves' => Falta::graves()->count(),
            'muy_graves' => Falta::muyGraves()->count(),
        ];
        
        return view('faltas-publicas.categoria', compact('faltas', 'titulo', 'categoria', 'tiposFaltas', 'estadisticas'));
    }
    
    /**
     * Exportar faltas a PDF
     */
    public function exportarPdf(Request $request)
    {
        $query = Falta::with('tipoFalta');
        
        // Aplicar los mismos filtros que en el index
        if ($request->filled('buscar')) {
            $query->buscar($request->buscar);
        }
        
        if ($request->filled('tipo')) {
            $query->porTipo($request->tipo);
        }
        
        $faltas = $query->get();
        $tiposFaltas = TipoFalta::all();
        
        // Generar PDF (requiere instalar dompdf o similar)
        // Por ahora devolver una vista simple
        return view('faltas-publicas.pdf', compact('faltas', 'tiposFaltas'));
    }
}