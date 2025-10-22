<?php

namespace App\Http\Controllers;

use App\Models\TicketSoporte;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class TicketSoporteController extends Controller
{
    public function index(Request $request)
    {
        $query = TicketSoporte::with(['usuario', 'asignadoA']);

        $filtros = $request->only(['estado', 'prioridad', 'categoria']);

        if (!empty($filtros['estado'])) {
            $query->where('estado', $filtros['estado']);
        }
        if (!empty($filtros['prioridad'])) {
            $query->where('prioridad', $filtros['prioridad']);
        }
        if (!empty($filtros['categoria'])) {
            $query->where('categoria', $filtros['categoria']);
        }

        // Evaluar permisos SOLO del rol activo, no de todos los roles del usuario
        $user = Auth::user();
        $activeRole = $user->activeRole;
        $canManageTickets = false;

        if ($activeRole) {
            $activeRolePermissions = $activeRole->permissions->pluck('name')->toArray();
            $canManageTickets = in_array('soporte-admin-gestionar-tickets', $activeRolePermissions);
        }

        if ($canManageTickets) {
            $tickets = $query->ordenadosPorUrgencia()->paginate(10);
        } else {
            // Filtrar por usuario_id Y rol_id para mostrar solo tickets del rol activo
            $tickets = $query->where('usuario_id', Auth::id())
                           ->where('rol_id', $user->activeRole->id)
                           ->orderBy('created_at', 'desc')
                           ->paginate(10);
        }

        $estadisticas = [
            'total' => TicketSoporte::count(),
            'abiertos' => TicketSoporte::abiertos()->count(),
            'alta_prioridad' => TicketSoporte::porPrioridad('alta')->abiertos()->count(),
            'sin_asignar' => TicketSoporte::whereNull('asignado_a')->abiertos()->count()
        ];

        return view('soporte.index', compact('tickets', 'estadisticas', 'filtros'));
    }

    public function create()
    {
        return view('soporte.create');
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'titulo' => 'required|string|max:255',
            'descripcion' => 'required|string',
            'prioridad' => 'required|in:baja,media,alta',
            'categoria' => 'required|in:hardware,software,red,acceso,otro',
            'archivo_adjunto' => 'nullable|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:5120'
        ], [
            'titulo.required' => 'El título es obligatorio',
            'descripcion.required' => 'La descripción es obligatoria',
            'prioridad.required' => 'La prioridad es obligatoria',
            'categoria.required' => 'La categoría es obligatoria',
            'archivo_adjunto.mimes' => 'El archivo debe ser PDF, DOC, DOCX, JPG, JPEG o PNG',
            'archivo_adjunto.max' => 'El archivo no puede superar los 5MB'
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $data = $request->all();
        $data['usuario_id'] = Auth::id();
        $data['rol_id'] = Auth::user()->activeRole->id;

        if ($request->hasFile('archivo_adjunto')) {
            $archivo = $request->file('archivo_adjunto');
            $nombreArchivo = time() . '_' . $archivo->getClientOriginalName();
            $data['archivo_adjunto'] = $archivo->storeAs('tickets', $nombreArchivo, 'public');
        }

        TicketSoporte::create($data);

        return redirect()->route('soporte.index')->with('success', 'Ticket creado exitosamente');
    }

    public function show(TicketSoporte $ticket)
    {
        // Evaluar permisos SOLO del rol activo, no de todos los roles del usuario
        $user = Auth::user();
        $activeRole = $user->activeRole;
        $canManageTickets = false;

        if ($activeRole) {
            $activeRolePermissions = $activeRole->permissions->pluck('name')->toArray();
            $canManageTickets = in_array('soporte-admin-gestionar-tickets', $activeRolePermissions);
        }

        if (!$canManageTickets && ($ticket->usuario_id !== Auth::id() || $ticket->rol_id !== $user->activeRole->id)) {
            abort(403, 'No tienes permiso para ver este ticket');
        }

        $ticket->load(['usuario', 'asignadoA']);

        $admins = User::role(['Administrador', 'root'])->get();

        return view('soporte.show', compact('ticket', 'admins'));
    }

    public function edit(TicketSoporte $ticket)
    {
        // Solo el usuario que creó el ticket con el rol activo puede editarlo
        if ($ticket->usuario_id !== Auth::id() || $ticket->rol_id !== Auth::user()->activeRole->id) {
            abort(403, 'No tienes permiso para editar este ticket');
        }

        // Solo se pueden editar tickets abiertos
        if ($ticket->estado !== 'abierto') {
            return redirect()->route('soporte.index')->with('error', 'Solo puedes editar tickets que estén abiertos');
        }

        return view('soporte.edit', compact('ticket'));
    }

    public function update(Request $request, TicketSoporte $ticket)
    {
        // Evaluar permisos SOLO del rol activo, no de todos los roles del usuario
        $user = Auth::user();
        $activeRole = $user->activeRole;
        $canRespondTickets = false;

        if ($activeRole) {
            $activeRolePermissions = $activeRole->permissions->pluck('name')->toArray();
            $canRespondTickets = in_array('soporte-admin-responder-tickets', $activeRolePermissions);
        }

        // Distinguir entre actualización por admin vs edición por usuario
        if ($canRespondTickets) {
            // Actualización administrativa
            $validator = Validator::make($request->all(), [
                'estado' => 'required|in:abierto,en_proceso,resuelto,cerrado',
                'asignado_a' => 'nullable|exists:users,id',
                'respuesta_admin' => 'nullable|string'
            ]);

            if ($validator->fails()) {
                return back()->withErrors($validator)->withInput();
            }

            $data = $request->only(['estado', 'asignado_a', 'respuesta_admin']);

            if ($request->estado === 'en_proceso' && !$ticket->fecha_asignacion) {
                $data['fecha_asignacion'] = now();
            }

            if (in_array($request->estado, ['resuelto', 'cerrado']) && !$ticket->fecha_resolucion) {
                $data['fecha_resolucion'] = now();
            }

            $ticket->update($data);
            return back()->with('success', 'Ticket actualizado exitosamente');

        } else {
            // Edición por usuario propietario
            if ($ticket->usuario_id !== Auth::id() || $ticket->rol_id !== Auth::user()->activeRole->id) {
                abort(403, 'No tienes permiso para editar este ticket');
            }

            if ($ticket->estado !== 'abierto') {
                return redirect()->route('soporte.index')->with('error', 'Solo puedes editar tickets que estén abiertos');
            }

            $validator = Validator::make($request->all(), [
                'titulo' => 'required|string|max:255',
                'descripcion' => 'required|string',
                'prioridad' => 'required|in:baja,media,alta',
                'categoria' => 'required|in:hardware,software,red,acceso,otro',
                'archivo_adjunto' => 'nullable|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:5120'
            ], [
                'titulo.required' => 'El título es obligatorio',
                'descripcion.required' => 'La descripción es obligatoria',
                'prioridad.required' => 'La prioridad es obligatoria',
                'categoria.required' => 'La categoría es obligatoria',
                'archivo_adjunto.mimes' => 'El archivo debe ser PDF, DOC, DOCX, JPG, JPEG o PNG',
                'archivo_adjunto.max' => 'El archivo no puede superar los 5MB'
            ]);

            if ($validator->fails()) {
                return back()->withErrors($validator)->withInput();
            }

            $data = $request->only(['titulo', 'descripcion', 'prioridad', 'categoria']);

            if ($request->hasFile('archivo_adjunto')) {
                // Eliminar archivo anterior si existe
                if ($ticket->archivo_adjunto) {
                    Storage::disk('public')->delete($ticket->archivo_adjunto);
                }

                $archivo = $request->file('archivo_adjunto');
                $nombreArchivo = time() . '_' . $archivo->getClientOriginalName();
                $data['archivo_adjunto'] = $archivo->storeAs('tickets', $nombreArchivo, 'public');
            }

            $ticket->update($data);
            return redirect()->route('soporte.index')->with('success', 'Ticket actualizado exitosamente');
        }
    }

    public function destroy(TicketSoporte $ticket)
    {
        // Solo el usuario que creó el ticket con el rol activo puede eliminarlo
        if ($ticket->usuario_id !== Auth::id() || $ticket->rol_id !== Auth::user()->activeRole->id) {
            abort(403, 'No tienes permiso para eliminar este ticket');
        }

        // Solo se pueden eliminar tickets abiertos
        if ($ticket->estado !== 'abierto') {
            return redirect()->route('soporte.index')->with('error', 'Solo puedes eliminar tickets que estén abiertos');
        }

        // Eliminar archivo adjunto si existe
        if ($ticket->archivo_adjunto) {
            Storage::disk('public')->delete($ticket->archivo_adjunto);
        }

        $ticket->delete();

        return redirect()->route('soporte.index')->with('success', 'Ticket eliminado exitosamente');
    }

    public function dashboard()
    {
        // Evaluar permisos SOLO del rol activo, no de todos los roles del usuario
        $user = Auth::user();
        $activeRole = $user->activeRole;
        $canAccessDashboard = false;

        if ($activeRole) {
            $activeRolePermissions = $activeRole->permissions->pluck('name')->toArray();
            $canAccessDashboard = in_array('soporte-admin-dashboard', $activeRolePermissions);
        }

        if (!$canAccessDashboard) {
            abort(403, 'No tienes permiso para acceder al dashboard');
        }

        $estadisticas = [
            'total_tickets' => TicketSoporte::count(),
            'tickets_abiertos' => TicketSoporte::abiertos()->count(),
            'tickets_alta_prioridad' => TicketSoporte::porPrioridad('alta')->abiertos()->count(),
            'tickets_sin_asignar' => TicketSoporte::whereNull('asignado_a')->abiertos()->count(),
            'tickets_vencidos' => TicketSoporte::where('created_at', '<', now()->subDays(3))
                                              ->abiertos()
                                              ->count()
        ];

        $ticketsUrgentes = TicketSoporte::with(['usuario', 'asignadoA'])
                                       ->abiertos()
                                       ->ordenadosPorUrgencia()
                                       ->limit(10)
                                       ->get();

        $ticketsPorCategoria = TicketSoporte::selectRaw('categoria, COUNT(*) as total')
                                           ->groupBy('categoria')
                                           ->pluck('total', 'categoria')
                                           ->toArray();

        $ticketsPorEstado = TicketSoporte::selectRaw('estado, COUNT(*) as total')
                                        ->groupBy('estado')
                                        ->pluck('total', 'estado')
                                        ->toArray();

        return view('soporte.dashboard', compact(
            'estadisticas',
            'ticketsUrgentes',
            'ticketsPorCategoria',
            'ticketsPorEstado'
        ));
    }

    public function misTickets()
    {
        $tickets = TicketSoporte::where('usuario_id', Auth::id())
                                ->orderBy('created_at', 'desc')
                                ->paginate(10);

        return view('soporte.mis-tickets', compact('tickets'));
    }

    public function asignar(Request $request, TicketSoporte $ticket)
    {
        // Evaluar permisos SOLO del rol activo, no de todos los roles del usuario
        $user = Auth::user();
        $activeRole = $user->activeRole;
        $canAssignTickets = false;

        if ($activeRole) {
            $activeRolePermissions = $activeRole->permissions->pluck('name')->toArray();
            $canAssignTickets = in_array('soporte-admin-asignar-tickets', $activeRolePermissions);
        }

        if (!$canAssignTickets) {
            abort(403, 'No tienes permiso para asignar tickets');
        }

        $validator = Validator::make($request->all(), [
            'asignado_a' => 'required|exists:users,id'
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator);
        }

        $ticket->update([
            'asignado_a' => $request->asignado_a,
            'estado' => 'en_proceso',
            'fecha_asignacion' => now()
        ]);

        return back()->with('success', 'Ticket asignado exitosamente');
    }
}