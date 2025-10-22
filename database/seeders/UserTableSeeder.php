<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class UserTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = User::updateOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'name' => 'root',
                'password' => bcrypt('12345678'),
                'email_verified_at' => now()
            ]
        );
        $role = Role::firstOrCreate(['name' => 'root', 'guard_name' => 'web']);
         
        $permissions = Permission::pluck('id','id')->all();
       
        $role->syncPermissions($permissions);
         
        $user->assignRole([$role->id]);
        
        // Establecer rol activo
        $user->active_role_id = $role->id;
        $user->save();

    }
}