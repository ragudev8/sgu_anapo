<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class SoportePermissionsSeeder extends Seeder
{
    public function run()
    {
        // Crear permisos para el módulo de soporte
        $permissions = [
            'soporte-admin-dashboard',
            'soporte-admin-gestionar-tickets',
            'soporte-admin-asignar-tickets',
            'soporte-admin-responder-tickets',
            'soporte-user-crear-tickets',
            'soporte-user-ver-mis-tickets',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // Asignar permisos a roles
        $adminRole = Role::where('name', 'Administrador')->first();
        $rootRole = Role::where('name', 'root')->first();

        if ($adminRole) {
            $adminRole->givePermissionTo([
                'soporte-admin-dashboard',
                'soporte-admin-gestionar-tickets',
                'soporte-admin-asignar-tickets',
                'soporte-admin-responder-tickets',
                'soporte-user-crear-tickets',
                'soporte-user-ver-mis-tickets',
            ]);
        }

        if ($rootRole) {
            $rootRole->givePermissionTo([
                'soporte-admin-dashboard',
                'soporte-admin-gestionar-tickets',
                'soporte-admin-asignar-tickets',
                'soporte-admin-responder-tickets',
                'soporte-user-crear-tickets',
                'soporte-user-ver-mis-tickets',
            ]);
        }

        // Dar permisos básicos a TODOS los roles para crear y ver sus tickets
        $allRoles = Role::all();

        foreach ($allRoles as $role) {
            // Solo admin roles tienen permisos administrativos, todos los demás solo permisos básicos
            if (in_array($role->name, ['Administrador', 'root'])) {
                // Los admins ya tienen todos los permisos asignados arriba
                continue;
            } else {
                // Todos los demás roles pueden crear y ver sus propios tickets
                $role->syncPermissions([
                    'soporte-user-crear-tickets',
                    'soporte-user-ver-mis-tickets',
                ]);
            }
        }

        $this->command->info('Permisos del módulo de soporte creados y asignados correctamente.');
    }
}