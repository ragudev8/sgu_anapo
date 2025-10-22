<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Vehiculo;
use App\Models\EstadoVehiculo;
use App\Models\RegistroVehiculo;
use App\Models\CadeteServicio;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;

class InventarioAcademiaController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Mostrar inventario de vehículos de la academia
     */
    public function inventario(Request $request)
    {
        $query = Vehiculo::with(['estadoVehiculo']);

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
            $query->where('Tipo', $request->get('tipo'));
        }

        if ($request->filled('estado')) {
            $query->where('IdEstadoVehiculo', $request->get('estado'));
        }

        $vehiculos = $query->paginate(15);
        $estados = \App\Models\EstadoVehiculo::all();
        $tipos = Vehiculo::distinct()->pluck('Tipo')->filter();

        // Estadísticas simplificadas
        $stats = [
            'total' => Vehiculo::count(),
            'disponibles' => Vehiculo::where('IdEstadoVehiculo', 1)->count(),
            'en_mision' => 0, // Temporalmente desactivado
            'mantenimiento' => Vehiculo::where('IdEstadoVehiculo', '!=', 1)->count(),
        ];

        return view('vehiculos.inventario-academia', compact('vehiculos', 'estados', 'tipos', 'stats'));
    }

    /**
     * Mostrar registros de misiones
     */
    public function registrosMision(Request $request)
    {
        $query = RegistroVehiculo::with(['vehiculo', 'registradoPor']);

        // Filtros
        if ($request->filled('fecha_inicio')) {
            $query->where('hora_fecha', '>=', $request->get('fecha_inicio'));
        }

        if ($request->filled('fecha_fin')) {
            $query->where('hora_fecha', '<=', $request->get('fecha_fin') . ' 23:59:59');
        }

        if ($request->filled('placa')) {
            $query->where('placa', $request->get('placa'));
        }

        if ($request->filled('cadete')) {
            $query->where('id_cadete', 'like', '%' . $request->get('cadete') . '%');
        }

        if ($request->filled('tipo_registro')) {
            $query->where('tipo_registro', $request->get('tipo_registro'));
        }

        $registros = $query->orderBy('hora_fecha', 'desc')->paginate(20);
        $vehiculos = Vehiculo::select('Placa', 'Marca', 'Modelo')->get();

        return view('vehiculos.registros-mision', compact('registros', 'vehiculos'));
    }

    /**
     * Gestión de cadete de servicio
     */
    public function cadeteServicio(Request $request)
    {
        $fechaHoy = now()->toDateString();
        $cadeteActivo = CadeteServicio::getServicioActivo($fechaHoy);

        // Obtener historial de cadetes de servicio
        $historial = CadeteServicio::with('asignadoPor')
            ->orderBy('fecha_servicio', 'desc')
            ->paginate(10);

        return view('vehiculos.cadete-servicio', compact('cadeteActivo', 'historial'));
    }

    /**
     * Asignar cadete de servicio desde lista de estudiantes
     */
    public function asignarCadeteDesdeEstudiante(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'estudiante_id' => 'required|exists:estudiants,id',
            'fecha_servicio' => 'required|date',
            'hora_inicio' => 'required',
            'observaciones' => 'nullable|string|max:500',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        // Verificar que no haya otro cadete activo para la misma fecha
        if (CadeteServicio::hayServicioActivo($request->fecha_servicio)) {
            return response()->json(['error' => 'Ya existe un cadete de servicio activo para esta fecha.'], 400);
        }

        // Obtener datos del estudiante
        $estudiante = \App\Models\Estudiant::find($request->estudiante_id);

        CadeteServicio::create([
            'id_cadete' => $estudiante->id,
            'nombre_cadete' => $estudiante->nombre . ' ' . $estudiante->apellido,
            'fecha_servicio' => $request->fecha_servicio,
            'hora_inicio' => $request->hora_inicio,
            'observaciones' => $request->observaciones,
            'asignado_por' => Auth::id(),
        ]);

        return response()->json(['success' => true, 'message' => 'Cadete de servicio asignado exitosamente.']);
    }

    /**
     * Asignar cadete de servicio
     */
    public function asignarCadete(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'id_cadete' => 'required|string|max:20',
            'nombre_cadete' => 'required|string|max:255',
            'fecha_servicio' => 'required|date',
            'hora_inicio' => 'required',
            'observaciones' => 'nullable|string|max:500',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        // Verificar que no haya otro cadete activo para la misma fecha
        if (CadeteServicio::hayServicioActivo($request->fecha_servicio)) {
            return back()->with('error', 'Ya existe un cadete de servicio activo para esta fecha.');
        }

        CadeteServicio::create([
            'id_cadete' => $request->id_cadete,
            'nombre_cadete' => $request->nombre_cadete,
            'fecha_servicio' => $request->fecha_servicio,
            'hora_inicio' => $request->hora_inicio,
            'observaciones' => $request->observaciones,
            'asignado_por' => Auth::id(),
        ]);

        return back()->with('success', 'Cadete de servicio asignado exitosamente.');
    }

    /**
     * Finalizar servicio del cadete
     */
    public function finalizarServicio(CadeteServicio $cadete)
    {
        $cadete->finalizarServicio();

        return back()->with('success', 'Servicio finalizado exitosamente.');
    }

    /**
     * Registrar salida/entrada de vehículo
     */
    public function registrarMovimiento(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'placa' => 'required|exists:vehiculos,Placa',
            'kilometraje_nuevo' => 'required|integer|min:0',
            'tipo_registro' => 'required|in:entrada,salida',
            'id_cadete' => 'required|string|max:20',
            'conductor' => 'nullable|string|max:50',
            'observacion' => 'nullable|string|max:500',
            'id_departamento' => 'nullable|integer',
            'id_estado' => 'nullable|integer',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        // Verificar que hay un cadete de servicio activo
        if (!CadeteServicio::hayServicioActivo()) {
            return response()->json(['error' => 'No hay cadete de servicio activo para registrar movimientos.'], 400);
        }

        // Validar kilometraje
        $vehiculo = Vehiculo::where('Placa', $request->placa)->first();
        if ($request->kilometraje_nuevo < $vehiculo->Kilometro) {
            return response()->json(['error' => 'El kilometraje no puede ser menor al actual.'], 400);
        }

        $registro = RegistroVehiculo::create([
            'placa' => $request->placa,
            'kilometraje_nuevo' => $request->kilometraje_nuevo,
            'hora_fecha' => now(),
            'tipo_registro' => $request->tipo_registro,
            'id_cadete' => $request->id_cadete,
            'conductor' => $request->conductor,
            'observacion' => $request->observacion,
            'id_departamento' => $request->id_departamento,
            'id_estado' => $request->id_estado,
            'registrado_por' => Auth::id(),
        ]);

        // Actualizar kilometraje del vehículo
        $vehiculo->update(['Kilometro' => $request->kilometraje_nuevo]);

        return response()->json([
            'success' => true,
            'message' => 'Movimiento registrado exitosamente.',
            'registro' => $registro->load(['vehiculo', 'registradoPor'])
        ]);
    }

    /**
     * Obtener estado actual de un vehículo
     */
    public function estadoVehiculo($placa)
    {
        $vehiculo = Vehiculo::with(['estadoVehiculo', 'registros' => function($q) {
            $q->latest('hora_fecha')->take(1);
        }])->where('Placa', $placa)->first();

        if (!$vehiculo) {
            return response()->json(['error' => 'Vehículo no encontrado'], 404);
        }

        return response()->json([
            'vehiculo' => $vehiculo,
            'en_mision' => $vehiculo->estaEnMision(),
            'ultimo_registro' => $vehiculo->ultimoRegistro()
        ]);
    }

    /**
     * Dashboard con estadísticas
     */
    public function dashboard()
    {
        $stats = [
            'total_vehiculos' => Vehiculo::count(),
            'vehiculos_disponibles' => Vehiculo::count() - $this->contarVehiculosEnMision(),
            'vehiculos_en_mision' => $this->contarVehiculosEnMision(),
            'vehiculos_mantenimiento' => Vehiculo::where('IdEstadoVehiculo', '!=', 1)->count(),
            'cadete_activo' => CadeteServicio::hayServicioActivo(),
            'registros_hoy' => RegistroVehiculo::whereDate('hora_fecha', today())->count(),
            'mantenimientos_pendientes' => Vehiculo::whereNotNull('fecha_proximo_mantenimiento')
                ->where('fecha_proximo_mantenimiento', '<=', now()->addDays(30))
                ->count(),
            'documentos_por_vencer' => Vehiculo::where(function($query) {
                $query->where('vencimiento_seguro', '<=', now()->addDays(30))
                      ->orWhere('vencimiento_tarjeta', '<=', now()->addDays(30));
            })->count(),
        ];

        $registrosRecientes = RegistroVehiculo::with(['vehiculo', 'registradoPor'])
            ->latest('hora_fecha')
            ->take(10)
            ->get();

        return view('vehiculos.dashboard-inventario', compact('stats', 'registrosRecientes'));
    }

    /**
     * Reporte general de vehículos en misión
     */
    public function reporteVehiculos(Request $request)
    {
        $query = RegistroVehiculo::with(['vehiculo', 'registradoPor']);

        // Filtros
        if ($request->filled('fecha_inicio')) {
            $query->where(function($q) use ($request) {
                $q->whereDate('FechaSalida', '>=', $request->get('fecha_inicio'))
                  ->orWhereDate('FechaEntrada', '>=', $request->get('fecha_inicio'));
            });
        }

        if ($request->filled('fecha_fin')) {
            $query->where(function($q) use ($request) {
                $q->whereDate('FechaSalida', '<=', $request->get('fecha_fin'))
                  ->orWhereDate('FechaEntrada', '<=', $request->get('fecha_fin'));
            });
        }

        if ($request->filled('placa')) {
            $query->where('Placa', $request->get('placa'));
        }

        if ($request->filled('cadete')) {
            $query->where('IdUsuario', 'like', '%' . $request->get('cadete') . '%');
        }

        if ($request->filled('tipo_registro')) {
            if ($request->get('tipo_registro') === 'salida') {
                $query->whereNotNull('FechaSalida');
            } elseif ($request->get('tipo_registro') === 'entrada') {
                $query->whereNotNull('FechaEntrada');
            }
        }

        $registros = $query->orderBy('FechaSalida', 'desc')->paginate(50);
        $vehiculos = Vehiculo::select('Placa', 'Marca', 'Modelo')->get();
        $estados = EstadoVehiculo::all();

        // Estadísticas para el reporte
        $stats = [
            'total_registros' => $registros->total(),
            'registros_hoy' => RegistroVehiculo::where(function($q) {
                $q->whereDate('FechaSalida', today())
                  ->orWhereDate('FechaEntrada', today());
            })->count(),
            'vehiculos_diferentes' => RegistroVehiculo::distinct('Placa')->count(),
            'salidas_hoy' => RegistroVehiculo::whereDate('FechaSalida', today())->count(),
            'entradas_hoy' => RegistroVehiculo::whereDate('FechaEntrada', today())->count(),
        ];

        return view('reportes.vehiculos', compact('registros', 'vehiculos', 'stats', 'estados'));
    }

    /**
     * Contar vehículos en misión
     */
    private function contarVehiculosEnMision()
    {
        return RegistroVehiculo::select('placa')
            ->whereIn('id_reporte', function($subquery) {
                $subquery->select(\DB::raw('MAX(id_reporte)'))
                    ->from('registros_vehiculo')
                    ->groupBy('placa');
            })
            ->where('tipo_registro', 'salida')
            ->distinct()
            ->count();
    }
}