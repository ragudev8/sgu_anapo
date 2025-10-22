<?php

namespace App\Http\Controllers;

use App\Http\Requests\SetRoleRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;

class SetRoleController extends Controller
{
    public function SetRole(SetRoleRequest $request, $role_id)
    {
        try {
            DB::beginTransaction();

            $user = Auth::user();
            $activeRole = $user->activeRole;

            // Verificar que solo administradores puedan cambiar roles
            if (!$activeRole || !in_array($activeRole->name, ['Administrador', 'root'])) {
                abort(403, 'No tienes permiso para cambiar roles');
            }

            $roleToChange = Role::findOrFail($request->validated()['role_id']);

            // Verificar que el role_id del request coincida con el parámetro de la URL
            if ((int)$role_id !== $request->validated()['role_id']) {
                return redirect()->route('dashboard')->with('error', 'Parámetros de rol no coinciden.');
            }

            // Registrar el cambio de rol para auditoría
            \Log::info('Role change attempt', [
                'user_id' => $user->id,
                'old_role' => $user->active_role_id,
                'new_role' => $roleToChange->id,
                'ip' => $request->ip(),
            ]);

            // Asignar el nuevo rol
            $user->active_role_id = $roleToChange->id;
            $user->save();

            DB::commit();

            return redirect()->route('dashboard')->with('success', 'Rol cambiado a ' . e($roleToChange->name));
            
        } catch (\Exception $e) {
            DB::rollback();
            \Log::error('Role change failed', [
                'user_id' => Auth::id(),
                'role_id' => $role_id,
                'error' => $e->getMessage()
            ]);
            
            return redirect()->route('dashboard')->with('error', 'Error al cambiar el rol. Intenta nuevamente.');
        }
    }
}
