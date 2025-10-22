<?php

namespace App\Http\Controllers;

use App\Models\Vehiculo;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class VehiculoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $vehiculos = Vehiculo::orderBy('created_at', 'desc')->paginate(10);
        return view('vehiculos.index', compact('vehiculos'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('vehiculos.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'placa' => 'required|string|max:10|unique:vehiculos,Placa',
            'marca' => 'required|string|max:50',
            'modelo' => 'required|string|max:50',
            'tipo' => 'required|string|max:50',
            'anio' => 'required|integer|min:1900|max:' . (date('Y') + 1),
            'color' => 'required|string|max:30',
            'motor' => 'nullable|string|max:100',
            'numero_chasis' => 'nullable|string|max:50',
            'registro' => 'nullable|string|max:50',
            'equipo' => 'nullable|string',
            'kilometro' => 'required|integer|min:0',
            'responsable' => 'nullable|string|max:100',
            'identidad' => 'nullable|string|max:20',
            'nombre_completo' => 'nullable|string|max:150',
            'grado' => 'nullable|string|max:50',
            'celular' => 'nullable|string|max:15',
            'foto_perfil' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'foto_vehiculo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'observacion' => 'nullable|string',
            'estado_vehiculo' => 'required|in:Activo,Inactivo,Mantenimiento,Accidentado',
        ]);

        // Procesar carga de archivos
        if ($request->hasFile('foto_perfil')) {
            $validatedData['foto_perfil'] = $request->file('foto_perfil')->store('vehiculos/perfiles', 'public');
        }

        if ($request->hasFile('foto_vehiculo')) {
            $validatedData['foto_vehiculo'] = $request->file('foto_vehiculo')->store('vehiculos/fotos', 'public');
        }

        // Mapear campos para compatibilidad con la BD
        $validatedData['Placa'] = $validatedData['placa'];
        $validatedData['Marca'] = $validatedData['marca'];
        $validatedData['Modelo'] = $validatedData['modelo'];
        $validatedData['Tipo'] = $validatedData['tipo'];
        $validatedData['Anio'] = $validatedData['anio'];
        $validatedData['Color'] = $validatedData['color'];
        $validatedData['Motor'] = $validatedData['motor'];
        $validatedData['NumeroChasis'] = $validatedData['numero_chasis'];
        $validatedData['Registro'] = $validatedData['registro'];
        $validatedData['Equipo'] = $validatedData['equipo'];
        $validatedData['Kilometro'] = $validatedData['kilometro'];
        $validatedData['Responsable'] = $validatedData['responsable'];
        $validatedData['Observacion'] = $validatedData['observacion'];
        $validatedData['IdEstadoVehiculo'] = 1; // Por defecto Operativo

        // Remover campos con nombres en minúscula para evitar duplicados
        unset($validatedData['placa'], $validatedData['marca'], $validatedData['modelo'],
              $validatedData['tipo'], $validatedData['anio'], $validatedData['color'],
              $validatedData['motor'], $validatedData['numero_chasis'], $validatedData['registro'],
              $validatedData['equipo'], $validatedData['kilometro'], $validatedData['responsable'],
              $validatedData['observacion'], $validatedData['estado_vehiculo']);

        Vehiculo::create($validatedData);

        return redirect()->route('vehiculos.index')->with('success', 'Vehículo creado exitosamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show($placa)
    {
        $vehiculo = Vehiculo::where('Placa', $placa)->firstOrFail();
        return view('vehiculos.show', compact('vehiculo'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($placa)
    {
        $vehiculo = Vehiculo::where('Placa', $placa)->firstOrFail();
        return view('vehiculos.edit', compact('vehiculo'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $placa)
    {
        $vehiculo = Vehiculo::where('Placa', $placa)->firstOrFail();

        $validatedData = $request->validate([
            'placa' => ['required', 'string', 'max:10', Rule::unique('vehiculos', 'Placa')->ignore($vehiculo->Placa, 'Placa')],
            'marca' => 'required|string|max:50',
            'modelo' => 'required|string|max:50',
            'tipo' => 'required|string|max:50',
            'anio' => 'required|integer|min:1900|max:' . (date('Y') + 1),
            'color' => 'required|string|max:30',
            'motor' => 'nullable|string|max:100',
            'numero_chasis' => 'nullable|string|max:50',
            'registro' => 'nullable|string|max:50',
            'equipo' => 'nullable|string',
            'kilometro' => 'required|integer|min:0',
            'responsable' => 'nullable|string|max:100',
            'identidad' => 'nullable|string|max:20',
            'nombre_completo' => 'nullable|string|max:150',
            'grado' => 'nullable|string|max:50',
            'celular' => 'nullable|string|max:15',
            'foto_perfil' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'foto_vehiculo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'observacion' => 'nullable|string',
            'estado_vehiculo' => 'required|in:Activo,Inactivo,Mantenimiento,Accidentado',
        ]);

        // Procesar carga de archivos
        if ($request->hasFile('foto_perfil')) {
            $validatedData['foto_perfil'] = $request->file('foto_perfil')->store('vehiculos/perfiles', 'public');
        }

        if ($request->hasFile('foto_vehiculo')) {
            $validatedData['foto_vehiculo'] = $request->file('foto_vehiculo')->store('vehiculos/fotos', 'public');
        }

        // Mapear campos para compatibilidad con la BD
        $updateData = [
            'Placa' => $validatedData['placa'],
            'Marca' => $validatedData['marca'],
            'Modelo' => $validatedData['modelo'],
            'Tipo' => $validatedData['tipo'],
            'Anio' => $validatedData['anio'],
            'Color' => $validatedData['color'],
            'Motor' => $validatedData['motor'],
            'NumeroChasis' => $validatedData['numero_chasis'],
            'Registro' => $validatedData['registro'],
            'Equipo' => $validatedData['equipo'],
            'Kilometro' => $validatedData['kilometro'],
            'Responsable' => $validatedData['responsable'],
            'Observacion' => $validatedData['observacion'],
            'identidad' => $validatedData['identidad'] ?? null,
            'nombre_completo' => $validatedData['nombre_completo'] ?? null,
            'grado' => $validatedData['grado'] ?? null,
            'celular' => $validatedData['celular'] ?? null,
        ];

        // Solo actualizar las fotos si se subieron nuevas
        if (isset($validatedData['foto_perfil'])) {
            $updateData['foto_perfil'] = $validatedData['foto_perfil'];
        }

        if (isset($validatedData['foto_vehiculo'])) {
            $updateData['foto_vehiculo'] = $validatedData['foto_vehiculo'];
        }

        $vehiculo->update($updateData);

        return redirect()->route('vehiculos.index')->with('success', 'Vehículo actualizado exitosamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($placa)
    {
        $vehiculo = Vehiculo::where('Placa', $placa)->firstOrFail();
        $vehiculo->delete();
        return redirect()->route('vehiculos.index')->with('success', 'Vehículo eliminado exitosamente.');
    }

    /**
     * Display inventory view.
     */
    public function inventario()
    {
        $vehiculos = Vehiculo::with([])
            ->orderBy('marca', 'asc')
            ->orderBy('modelo', 'asc')
            ->get();
            
        return view('vehiculos.inventario', compact('vehiculos'));
    }

    /**
     * Display personal vehicles view.
     */
    public function personales(Request $request)
    {
        $query = Vehiculo::with(['estadoVehiculo'])
            ->whereNotNull('Responsable')
            ->where('Responsable', '!=', '');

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

        $vehiculos = $query->orderBy('Responsable', 'asc')->get();

        return view('vehiculos.personales', compact('vehiculos'));
    }

    /**
     * Display academy vehicles view.
     */
    public function academia()
    {
        $vehiculos = Vehiculo::where(function($query) {
                $query->whereNull('Responsable')
                      ->orWhere('Responsable', '')
                      ->orWhere('Responsable', 'LIKE', '%Academia%')
                      ->orWhere('Responsable', 'LIKE', '%ANAPO%')
                      ->orWhere('Responsable', 'LIKE', '%Institución%');
            })
            ->orderBy('Placa', 'asc')
            ->get();

        return view('vehiculos.academia', compact('vehiculos'));
    }
}
