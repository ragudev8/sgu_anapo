<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Demerito;
use App\Models\Merito;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FaltasController extends Controller
{
    // Middleware de autenticación manejado por las rutas

    /**
     * Mostrar historial de méritos y deméritos por cadete
     */
    public function historial()
    {
        // Obtener resumen por cadete con totales de méritos y deméritos
        $resumenCadetes = DB::table('users as c')
            ->leftJoin('meritos as m', 'c.identidad', '=', 'm.IdCadete')
            ->leftJoin('demeritos as d', 'c.identidad', '=', 'd.IdCadete')
            ->select(
                'c.name as cadete',
                'c.anio_policial as AnioPolicial',
                'c.identidad as Identidad',
                DB::raw('COALESCE(SUM(m.Cantidad), 0) as total_meritos'),
                DB::raw('COALESCE(SUM(d.Cantidad), 0) as total_demeritos')
            )
            ->whereNotNull('c.identidad') // Solo usuarios que tienen identidad (cadetes)
            ->groupBy('c.identidad', 'c.name', 'c.anio_policial')
            ->orderBy('c.name')
            ->get();

        $meritos = Merito::with('cadete')->latest()->get();
        $demeritos = Demerito::with('cadete')->latest()->get();

        return view('faltas.historial', compact('resumenCadetes', 'meritos', 'demeritos'));
    }

    /**
     * Mostrar faltas leves
     */
    public function leves()
    {
        $demeritos = Demerito::leves()->with('cadete')->latest()->paginate(10);
        return view('faltas.leves', compact('demeritos'));
    }

    /**
     * Mostrar faltas graves
     */
    public function graves()
    {
        $demeritos = Demerito::graves()->with('cadete')->latest()->paginate(10);
        return view('faltas.graves', compact('demeritos'));
    }

    /**
     * Mostrar faltas muy graves
     */
    public function muyGraves()
    {
        $demeritos = Demerito::muyGraves()->with('cadete')->latest()->paginate(10);
        return view('faltas.muy-graves', compact('demeritos'));
    }

    /**
     * Crear nuevo mérito
     */
    public function crearMerito()
    {
        // Obtener lista de cadetes para el formulario
        $cadetes = DB::table('users')->select('identidad as Identidad', 'name as Nombre')->whereNotNull('identidad')->orderBy('name')->get();
        return view('faltas.crear-merito', compact('cadetes'));
    }

    /**
     * Almacenar nuevo mérito
     */
    public function storeMerito(Request $request)
    {
        $request->validate([
            'IdCadete' => 'required|string',
            'Accion' => 'required|string|max:500',
            'Manual' => 'nullable|string|max:255',
            'Cantidad' => 'required|integer|min:1|max:50',
            'NombreOficial' => 'required|string|max:255',
            'Anio' => 'required|integer|min:2020|max:' . (date('Y') + 1),
        ]);

        Merito::create($request->all());

        return redirect()->route('faltas.historial')
            ->with('success', 'Mérito registrado exitosamente.');
    }

    /**
     * Crear nuevo demérito
     */
    public function crearDemerito()
    {
        // Obtener lista de cadetes para el formulario
        $cadetes = DB::table('users')->select('identidad as Identidad', 'name as Nombre')->whereNotNull('identidad')->orderBy('name')->get();
        return view('faltas.crear-demerito', compact('cadetes'));
    }

    /**
     * Almacenar nuevo demérito
     */
    public function storeDemerito(Request $request)
    {
        $request->validate([
            'IdCadete' => 'required|string',
            'Falta' => 'required|string|max:500',
            'Articulo' => 'nullable|string|max:255',
            'Cantidad' => 'required|integer|min:1|max:50',
            'HorasEjercicio' => 'required|integer|min:0|max:200',
            'CumplioSancion' => 'required|in:Si,No,Pendiente',
            'NombreOficial' => 'required|string|max:255',
            'Anio' => 'required|integer|min:2020|max:' . (date('Y') + 1),
        ]);

        Demerito::create($request->all());

        return redirect()->route('faltas.historial')
            ->with('success', 'Demérito registrado exitosamente.');
    }

    /**
     * Ver detalles de un cadete específico
     */
    public function verCadete($idCadete)
    {
        $cadete = DB::table('users')->where('identidad', $idCadete)->first();
        
        if (!$cadete) {
            abort(404);
        }

        $meritos = Merito::porCadete($idCadete)->latest()->get();
        $demeritos = Demerito::porCadete($idCadete)->latest()->get();
        
        $totalMeritos = $meritos->sum('Cantidad');
        $totalDemeritos = $demeritos->sum('Cantidad');

        return view('faltas.ver-cadete', compact('cadete', 'meritos', 'demeritos', 'totalMeritos', 'totalDemeritos'));
    }

    /**
     * API para búsqueda asíncrona de faltas
     */
    public function apiSearch(Request $request)
    {
        $query = $request->get('q', '');
        
        if (strlen($query) < 3) {
            return response()->json([]);
        }

        $faltas = \App\Models\Falta::with('tipoFalta')
            ->buscar($query)
            ->limit(15)
            ->get()
            ->map(function($falta) {
                return [
                    'id' => $falta->id,
                    'tipo_id' => $falta->tipo_id,
                    'nofalta' => $falta->nofalta,
                    'descripcion' => $falta->descripcion,
                    'sancion' => $falta->sancion,
                    'demerito' => $falta->demerito,
                    'tipo' => $falta->tipoFalta->nombre,
                    'articulo' => $falta->tipoFalta->articulo,
                ];
            });

        return response()->json($faltas);
    }

    /**
     * API para búsqueda asíncrona de oficiales
     */
    public function apiOficialesSearch(Request $request)
    {
        $query = $request->get('q', '');
        
        if (strlen($query) < 2) {
            return response()->json([]);
        }

        // Buscar en deméritos y méritos existentes para obtener nombres de oficiales
        $oficiales = collect();
        
        // Obtener oficiales únicos de deméritos
        $oficialesDemeritos = Demerito::where('NombreOficial', 'LIKE', "%{$query}%")
            ->distinct()
            ->pluck('NombreOficial')
            ->take(5);
        
        // Obtener oficiales únicos de méritos
        $oficialesMeritos = Merito::where('NombreOficial', 'LIKE', "%{$query}%")
            ->distinct()
            ->pluck('NombreOficial')
            ->take(5);
        
        // Combinar y eliminar duplicados
        $oficiales = $oficialesDemeritos->merge($oficialesMeritos)
            ->unique()
            ->take(10)
            ->map(function($nombre) {
                return [
                    'nombre' => $nombre
                ];
            })
            ->values();

        return response()->json($oficiales);
    }
}
