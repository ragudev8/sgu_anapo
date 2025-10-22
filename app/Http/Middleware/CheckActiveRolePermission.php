<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckActiveRolePermission
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @param  string  $permission
     */
    public function handle(Request $request, Closure $next, string $permission): Response
    {
        $user = Auth::user();

        if (!$user) {
            abort(403, 'No autenticado');
        }

        $activeRole = $user->activeRole;

        if (!$activeRole) {
            abort(403, 'No tienes un rol activo asignado');
        }

        // Evaluar permisos SOLO del rol activo
        $activeRolePermissions = $activeRole->permissions->pluck('name')->toArray();
        $hasPermission = in_array($permission, $activeRolePermissions);

        if (!$hasPermission) {
            abort(403, 'No tienes permiso para acceder a esta función con tu rol activo');
        }

        return $next($request);
    }
}
