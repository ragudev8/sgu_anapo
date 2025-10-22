<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\PerfilCadete;
use App\Models\Vehiculo;
use App\Models\EstadoVehiculo;
use App\Models\RegistroVehiculo;
use App\Models\MeritoDemerito;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Hash;

class AnapoIntegrationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Crear roles si no existen
        $roles = ['Administrador', 'Oficial', 'Cadete', 'Auxiliar'];
        
        foreach ($roles as $roleName) {
            Role::firstOrCreate(['name' => $roleName]);
        }

        // Crear usuarios de ejemplo
        
        // 1. Administrador
        $admin = User::firstOrCreate(
            ['email' => 'admin@anapo.edu.hn'],
            [
                'name' => 'Administrador ANAPO',
                'identidad' => '0801200012345',
                'password' => Hash::make('password'),
                'sexo' => 'M',
                'rango_policial' => 'Comisionado',
                'fecha_ingreso' => '2020-01-15',
                'fecha_nacimiento' => '1975-05-20',
                'telefono' => '2220-1234',
                'estado_usuario' => 'Activo',
            ]
        );
        $admin->assignRole('Administrador');

        // 2. Oficial
        $oficial = User::firstOrCreate(
            ['email' => 'oficial@anapo.edu.hn'],
            [
                'name' => 'Carlos Mendoza',
                'identidad' => '0801198567890',
                'password' => Hash::make('password'),
                'sexo' => 'M',
                'rango_policial' => 'Inspector',
                'fecha_ingreso' => '2018-03-10',
                'fecha_nacimiento' => '1985-12-03',
                'telefono' => '2220-5678',
                'estado_usuario' => 'Activo',
            ]
        );
        $oficial->assignRole('Oficial');

        // 3. Cadetes de ejemplo
        $cadetes = [
            [
                'name' => 'Ana María López',
                'email' => 'ana.lopez@anapo.edu.hn',
                'identidad' => '0801200123456',
                'sexo' => 'F',
                'fecha_nacimiento' => '2000-03-15',
                'telefono' => '9876-5432',
                'nivel_formacion' => 2,
                'especialidad' => 'Seguridad Ciudadana',
                'nota_promedio' => 85.5,
            ],
            [
                'name' => 'José Roberto Flores',
                'email' => 'jose.flores@anapo.edu.hn',
                'identidad' => '0801200234567',
                'sexo' => 'M',
                'fecha_nacimiento' => '1999-08-22',
                'telefono' => '9876-6543',
                'nivel_formacion' => 3,
                'especialidad' => 'Investigación Criminal',
                'nota_promedio' => 78.2,
            ],
            [
                'name' => 'María Elena Vásquez',
                'email' => 'maria.vasquez@anapo.edu.hn',
                'identidad' => '0801200345678',
                'sexo' => 'F',
                'fecha_nacimiento' => '2001-01-10',
                'telefono' => '9876-7654',
                'nivel_formacion' => 1,
                'especialidad' => 'Tránsito',
                'nota_promedio' => 92.1,
            ]
        ];

        foreach ($cadetes as $cadeteData) {
            $user = User::firstOrCreate(
                ['email' => $cadeteData['email']],
                [
                    'name' => $cadeteData['name'],
                    'identidad' => $cadeteData['identidad'],
                    'password' => Hash::make('password'),
                    'sexo' => $cadeteData['sexo'],
                    'fecha_nacimiento' => $cadeteData['fecha_nacimiento'],
                    'telefono' => $cadeteData['telefono'],
                    'fecha_ingreso' => now()->subMonths(rand(6, 24)),
                    'estado_usuario' => 'Activo',
                ]
            );
            
            $user->assignRole('Cadete');

            // Crear perfil de cadete
            PerfilCadete::firstOrCreate(
                ['user_id' => $user->id],
                [
                    'nivel_formacion' => $cadeteData['nivel_formacion'],
                    'especialidad' => $cadeteData['especialidad'],
                    'nota_promedio' => $cadeteData['nota_promedio'],
                    'faltas_leves' => rand(0, 2),
                    'faltas_graves' => rand(0, 1),
                    'meritos' => rand(2, 8),
                    'demeritos' => rand(0, 3),
                ]
            );
        }

        // Crear vehículos de ejemplo
        $vehiculos = [
            [
                'Placa' => 'HN-P1234',
                'Marca' => 'Toyota',
                'Modelo' => 'Hilux',
                'Tipo' => 'Patrulla',
                'Anio' => 2020,
                'Color' => 'Blanco',
                'Kilometro' => 45000,
                'Responsable' => 'Inspector Carlos Mendoza',
            ],
            [
                'Placa' => 'HN-P5678',
                'Marca' => 'Nissan',
                'Modelo' => 'Frontier',
                'Tipo' => 'Patrulla',
                'Anio' => 2019,
                'Color' => 'Azul',
                'Kilometro' => 67000,
                'Responsable' => 'Sargento Pedro García',
            ],
            [
                'Placa' => 'HN-A9012',
                'Marca' => 'Honda',
                'Modelo' => 'CR-V',
                'Tipo' => 'Administrativo',
                'Anio' => 2021,
                'Color' => 'Negro',
                'Kilometro' => 23000,
                'Responsable' => 'Secretario Luis Herrera',
            ]
        ];

        // Obtener el estado "Operativo"
        $estadoOperativo = EstadoVehiculo::where('Estado', 'Operativo')->first();

        foreach ($vehiculos as $vehiculoData) {
            Vehiculo::firstOrCreate(
                ['Placa' => $vehiculoData['Placa']],
                array_merge($vehiculoData, [
                    'IdEstadoVehiculo' => $estadoOperativo->IdEstadoVehiculo,
                    'FechaUltimoMantenimiento' => now()->subDays(rand(30, 90)),
                    'FechaProximoMantenimiento' => now()->addDays(rand(30, 120)),
                ])
            );
        }

        // Crear algunos méritos y deméritos de ejemplo
        $cadeteUsers = User::whereHas('roles', function($q) {
            $q->where('name', 'Cadete');
        })->get();

        $meritosEjemplo = [
            [
                'tipo' => 'Merito',
                'titulo' => 'Excelencia Académica',
                'descripcion' => 'Obtención de las mejores calificaciones del trimestre',
                'categoria' => 'Académico',
                'puntos' => 5,
            ],
            [
                'tipo' => 'Merito',
                'titulo' => 'Servicio Comunitario',
                'descripcion' => 'Participación destacada en actividad de servicio social',
                'categoria' => 'Social',
                'puntos' => 3,
            ],
            [
                'tipo' => 'Demerito',
                'titulo' => 'Llegada Tardía',
                'descripcion' => 'Llegada tardía a formación matutina',
                'categoria' => 'Disciplina',
                'gravedad' => 'Leve',
                'puntos' => 1,
            ]
        ];

        foreach ($cadeteUsers->take(2) as $cadete) {
            foreach ($meritosEjemplo as $merito) {
                MeritoDemerito::create(array_merge($merito, [
                    'user_id' => $cadete->id,
                    'otorgado_por' => $oficial->id,
                    'fecha' => now()->subDays(rand(1, 30)),
                ]));
            }
        }

        $this->command->info('✅ Seeder de integración ANAPO ejecutado exitosamente');
        $this->command->info('📊 Datos creados:');
        $this->command->info('   - Usuarios: ' . User::count());
        $this->command->info('   - Cadetes: ' . PerfilCadete::count());
        $this->command->info('   - Vehículos: ' . Vehiculo::count());
        $this->command->info('   - Méritos/Deméritos: ' . MeritoDemerito::count());
    }
}