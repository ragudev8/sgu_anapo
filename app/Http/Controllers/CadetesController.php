<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\PerfilCadete;
use App\Models\MeritoDemerito;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class CadetesController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth')->except(['apiSearch']);
        $this->middleware('role:Administrador|Oficial')->except(['apiSearch']);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = User::with(['perfilCadete', 'roles'])
            ->whereHas('roles', function($q) {
                $q->where('name', 'Cadete');
            })
            ->orWhereHas('perfilCadete');

        // Filtros
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                  ->orWhere('identidad', 'LIKE', "%{$search}%")
                  ->orWhere('email', 'LIKE', "%{$search}%");
            });
        }

        if ($request->filled('nivel')) {
            $query->whereHas('perfilCadete', function($q) use ($request) {
                $q->where('nivel_formacion', $request->nivel);
            });
        }

        if ($request->filled('estado')) {
            $query->where('estado_usuario', $request->estado);
        }

        $cadetes = $query->paginate(15)->withQueryString();
        
        $niveles = PerfilCadete::distinct('nivel_formacion')
            ->whereNotNull('nivel_formacion')
            ->orderBy('nivel_formacion')
            ->pluck('nivel_formacion');

        return view('cadetes.index', compact('cadetes', 'niveles'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $roles = Role::whereIn('name', ['Cadete', 'Auxiliar'])->get();
        return view('cadetes.create', compact('roles'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'identidad' => 'required|string|max:20|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'sexo' => 'required|in:M,F',
            'fecha_nacimiento' => 'nullable|date',
            'telefono' => 'nullable|string|max:20',
            'nivel_formacion' => 'nullable|integer|min:1|max:4',
            'especialidad' => 'nullable|string|max:100',
            'role' => 'required|exists:roles,name',
        ]);

        // Crear usuario
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'identidad' => $request->identidad,
            'password' => Hash::make($request->password),
            'sexo' => $request->sexo,
            'fecha_nacimiento' => $request->fecha_nacimiento,
            'telefono' => $request->telefono,
            'fecha_ingreso' => now(),
            'estado_usuario' => 'Activo',
        ]);

        // Asignar rol
        $user->assignRole($request->role);

        // Crear perfil de cadete si el rol es Cadete
        if ($request->role === 'Cadete') {
            PerfilCadete::create([
                'user_id' => $user->id,
                'nivel_formacion' => $request->nivel_formacion,
                'especialidad' => $request->especialidad,
            ]);
        }

        return redirect()->route('cadetes.index')
            ->with('success', 'Cadete creado exitosamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(User $cadete)
    {
        $cadete->load(['perfilCadete', 'meritosDemeritos.otorgadoPorUsuario']);
        
        $meritosRecientes = $cadete->meritosDemeritos()
            ->where('tipo', 'Merito')
            ->orderBy('fecha', 'desc')
            ->limit(5)
            ->get();
            
        $demeritosRecientes = $cadete->meritosDemeritos()
            ->where('tipo', 'Demerito')
            ->orderBy('fecha', 'desc')
            ->limit(5)
            ->get();

        return view('cadetes.show', compact('cadete', 'meritosRecientes', 'demeritosRecientes'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $cadete)
    {
        $cadete->load('perfilCadete');
        $roles = Role::whereIn('name', ['Cadete', 'Auxiliar'])->get();
        
        return view('cadetes.edit', compact('cadete', 'roles'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, User $cadete)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $cadete->id,
            'identidad' => 'required|string|max:20|unique:users,identidad,' . $cadete->id,
            'sexo' => 'required|in:M,F',
            'fecha_nacimiento' => 'nullable|date',
            'telefono' => 'nullable|string|max:20',
            'estado_usuario' => 'required|in:Activo,Inactivo,Suspendido,Retirado',
            'nivel_formacion' => 'nullable|integer|min:1|max:4',
            'especialidad' => 'nullable|string|max:100',
            'observaciones' => 'nullable|string',
        ]);

        // Actualizar usuario
        $cadete->update($request->only([
            'name', 'email', 'identidad', 'sexo', 'fecha_nacimiento', 
            'telefono', 'estado_usuario'
        ]));

        // Actualizar perfil de cadete si existe
        if ($cadete->perfilCadete) {
            $cadete->perfilCadete->update($request->only([
                'nivel_formacion', 'especialidad', 'observaciones'
            ]));
        }

        return redirect()->route('cadetes.show', $cadete)
            ->with('success', 'Información del cadete actualizada exitosamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $cadete)
    {
        // Verificar que no tenga registros importantes
        if ($cadete->meritosDemeritos()->count() > 0) {
            return redirect()->route('cadetes.index')
                ->with('error', 'No se puede eliminar el cadete porque tiene méritos/deméritos registrados.');
        }

        $cadete->delete();

        return redirect()->route('cadetes.index')
            ->with('success', 'Cadete eliminado exitosamente.');
    }

    /**
     * Agregar mérito o demérito
     */
    public function agregarMeritoDemerito(Request $request, User $cadete)
    {
        $request->validate([
            'tipo' => 'required|in:Merito,Demerito',
            'titulo' => 'required|string|max:200',
            'descripcion' => 'required|string',
            'puntos' => 'required|integer|min:1|max:10',
            'categoria' => 'nullable|string|max:50',
            'gravedad' => 'nullable|in:Leve,Moderada,Grave,Muy Grave',
            'observaciones' => 'nullable|string',
        ]);

        MeritoDemerito::create([
            'user_id' => $cadete->id,
            'otorgado_por' => auth()->id(),
            'tipo' => $request->tipo,
            'titulo' => $request->titulo,
            'descripcion' => $request->descripcion,
            'fecha' => now(),
            'puntos' => $request->puntos,
            'categoria' => $request->categoria,
            'gravedad' => $request->gravedad,
            'observaciones' => $request->observaciones,
        ]);

        // Actualizar contadores en el perfil
        if ($cadete->perfilCadete) {
            if ($request->tipo === 'Merito') {
                $cadete->perfilCadete->increment('meritos', $request->puntos);
            } else {
                $cadete->perfilCadete->increment('demeritos', $request->puntos);
                if ($request->gravedad === 'Grave' || $request->gravedad === 'Muy Grave') {
                    $cadete->perfilCadete->increment('faltas_graves');
                } else {
                    $cadete->perfilCadete->increment('faltas_leves');
                }
            }
        }

        return redirect()->route('cadetes.show', $cadete)
            ->with('success', ucfirst($request->tipo) . ' registrado exitosamente.');
    }

    /**
     * Estadísticas de cadetes
     */
    public function estadisticas()
    {
        $totalCadetes = User::whereHas('roles', function($q) {
            $q->where('name', 'Cadete');
        })->count();

        $cadetesActivos = User::whereHas('roles', function($q) {
            $q->where('name', 'Cadete');
        })->where('estado_usuario', 'Activo')->count();

        $cadetesPorNivel = PerfilCadete::selectRaw('nivel_formacion, count(*) as total')
            ->groupBy('nivel_formacion')
            ->get();

        $cadetesPorSexo = User::whereHas('roles', function($q) {
            $q->where('name', 'Cadete');
        })->selectRaw('sexo, count(*) as total')
        ->groupBy('sexo')
        ->get();

        return view('cadetes.estadisticas', compact(
            'totalCadetes', 'cadetesActivos', 'cadetesPorNivel', 'cadetesPorSexo'
        ));
    }

    /**
     * API para búsqueda asíncrona de cadetes
     */
    public function apiSearch(Request $request)
    {
        $query = $request->get('q', '');
        
        if (strlen($query) < 2) {
            return response()->json([]);
        }

        $cadetes = User::whereHas('roles', function($q) {
                $q->where('name', 'Cadete');
            })
            ->where('estado_usuario', 'Activo')
            ->where(function($q) use ($query) {
                $q->where('name', 'LIKE', "%{$query}%")
                  ->orWhere('identidad', 'LIKE', "%{$query}%");
            })
            ->limit(10)
            ->get(['identidad', 'name'])
            ->map(function($cadete) {
                return [
                    'identidad' => $cadete->identidad,
                    'nombre' => $cadete->name
                ];
            });

        return response()->json($cadetes);
    }
}