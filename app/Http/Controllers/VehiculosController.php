<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Vehiculo;
use App\Models\EstadoVehiculo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class VehiculosController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Mostrar lista de vehículos
     */
    public function index(Request $request)
    {
        $query = Vehiculo::with('estadoVehiculo');

        // Filtros
        if ($request->filled('buscar')) {
            $buscar = $request->get('buscar');
            $query->where(function($q) use ($buscar) {
                $q->where('Placa', 'like', "%{$buscar}%")
                  ->orWhere('Marca', 'like', "%{$buscar}%")
                  ->orWhere('Modelo', 'like', "%{$buscar}%")
                  ->orWhere('Responsable', 'like', "%{$buscar}%");
            });
        }

        if ($request->filled('tipo')) {
            $query->porTipo($request->get('tipo'));
        }

        if ($request->filled('estado')) {
            $query->whereHas('estadoVehiculo', function($q) use ($request) {
                $q->where('IdEstadoVehiculo', $request->get('estado'));
            });
        }

        $vehiculos = $query->paginate(10);
        $estados = EstadoVehiculo::all();
        $tipos = Vehiculo::distinct()->pluck('Tipo')->filter();

        return view('vehiculos.index', compact('vehiculos', 'estados', 'tipos'));
    }

    /**
     * Mostrar formulario para crear vehículo
     */
    public function create()
    {
        $estados = EstadoVehiculo::all();
        return view('vehiculos.create', compact('estados'));
    }

    /**
     * Guardar nuevo vehículo
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'Placa' => 'required|string|max:10|unique:vehiculos,Placa',
            'Marca' => 'required|string|max:50',
            'Modelo' => 'required|string|max:50',
            'Tipo' => 'required|string|max:25',
            'Anio' => 'required|integer|min:1900|max:' . (date('Y') + 1),
            'Color' => 'required|string|max:30',
            'Motor' => 'nullable|string|max:20',
            'NumeroChasis' => 'nullable|string|max:50',
            'Registro' => 'nullable|string|max:10',
            'Equipo' => 'nullable|string|max:15',
            'Kilometro' => 'nullable|integer|min:0',
            'Responsable' => 'nullable|string|max:100',
            'Observacion' => 'nullable|string|max:200',
            'IdEstadoVehiculo' => 'required|exists:estado_vehiculos,IdEstadoVehiculo',
            'ConsumoPromedio' => 'nullable|numeric|min:0',
            'FechaUltimoMantenimiento' => 'nullable|date',
            'FechaProximoMantenimiento' => 'nullable|date|after_or_equal:today',
            'NumeroSeguro' => 'nullable|string|max:50',
            'VencimientoSeguro' => 'nullable|date',
            'NumeroTarjetaCirculacion' => 'nullable|string|max:50',
            'VencimientoTarjeta' => 'nullable|date',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        Vehiculo::create($request->all());

        return redirect()->route('vehiculos.index')
            ->with('success', 'Vehículo agregado exitosamente.');
    }

    /**
     * Mostrar detalles del vehículo
     */
    public function show(Vehiculo $vehiculo)
    {
        $vehiculo->load(['estadoVehiculo', 'registros' => function($query) {
            $query->latest()->take(10);
        }]);

        return view('vehiculos.show', compact('vehiculo'));
    }

    /**
     * Mostrar formulario para editar vehículo
     */
    public function edit(Vehiculo $vehiculo)
    {
        $estados = EstadoVehiculo::all();
        return view('vehiculos.edit', compact('vehiculo', 'estados'));
    }

    /**
     * Actualizar vehículo
     */
    public function update(Request $request, Vehiculo $vehiculo)
    {
        $validator = Validator::make($request->all(), [
            'Placa' => 'required|string|max:10|unique:vehiculos,Placa,' . $vehiculo->Placa . ',Placa',
            'Marca' => 'required|string|max:50',
            'Modelo' => 'required|string|max:50',
            'Tipo' => 'required|string|max:25',
            'Anio' => 'required|integer|min:1900|max:' . (date('Y') + 1),
            'Color' => 'required|string|max:30',
            'Motor' => 'nullable|string|max:20',
            'NumeroChasis' => 'nullable|string|max:50',
            'Registro' => 'nullable|string|max:10',
            'Equipo' => 'nullable|string|max:15',
            'Kilometro' => 'nullable|integer|min:0',
            'Responsable' => 'nullable|string|max:100',
            'Observacion' => 'nullable|string|max:200',
            'IdEstadoVehiculo' => 'required|exists:estado_vehiculos,IdEstadoVehiculo',
            'ConsumoPromedio' => 'nullable|numeric|min:0',
            'FechaUltimoMantenimiento' => 'nullable|date',
            'FechaProximoMantenimiento' => 'nullable|date',
            'NumeroSeguro' => 'nullable|string|max:50',
            'VencimientoSeguro' => 'nullable|date',
            'NumeroTarjetaCirculacion' => 'nullable|string|max:50',
            'VencimientoTarjeta' => 'nullable|date',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $vehiculo->update($request->all());

        return redirect()->route('vehiculos.index')
            ->with('success', 'Vehículo actualizado exitosamente.');
    }

    /**
     * Eliminar vehículo
     */
    public function destroy(Vehiculo $vehiculo)
    {
        try {
            $vehiculo->delete();
            return redirect()->route('vehiculos.index')
                ->with('success', 'Vehículo eliminado exitosamente.');
        } catch (\Exception $e) {
            return back()->with('error', 'No se puede eliminar el vehículo porque tiene registros asociados.');
        }
    }

    /**
     * Dashboard de estadísticas de vehículos
     */
    public function dashboard()
    {
        $stats = [
            'total' => Vehiculo::count(),
            'operativos' => Vehiculo::operativos()->count(),
            'por_tipo' => Vehiculo::selectRaw('Tipo, COUNT(*) as total')
                ->groupBy('Tipo')
                ->get(),
            'por_estado' => Vehiculo::join('estado_vehiculos', 'vehiculos.IdEstadoVehiculo', '=', 'estado_vehiculos.IdEstadoVehiculo')
                ->selectRaw('estado_vehiculos.Estado, COUNT(*) as total')
                ->groupBy('estado_vehiculos.Estado')
                ->get(),
            'mantenimientos_pendientes' => Vehiculo::whereNotNull('FechaProximoMantenimiento')
                ->where('FechaProximoMantenimiento', '<=', now()->addDays(30))
                ->count(),
            'documentos_por_vencer' => Vehiculo::where(function($query) {
                $query->where('VencimientoSeguro', '<=', now()->addDays(30))
                      ->orWhere('VencimientoTarjeta', '<=', now()->addDays(30));
            })->count(),
        ];

        return view('vehiculos.dashboard', compact('stats'));
    }

    /**
     * API para búsqueda AJAX
     */
    public function apiSearch(Request $request)
    {
        $query = $request->get('q', '');
        
        $vehiculos = Vehiculo::where('Placa', 'like', "%{$query}%")
            ->orWhere('Marca', 'like', "%{$query}%")
            ->orWhere('Modelo', 'like', "%{$query}%")
            ->with('estadoVehiculo')
            ->take(10)
            ->get();

        return response()->json($vehiculos);
    }
}