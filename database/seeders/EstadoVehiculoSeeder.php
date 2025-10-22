<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\EstadoVehiculo;

class EstadoVehiculoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $estados = [
            [
                'IdEstadoVehiculo' => 1,
                'Estado' => 'Operativo',
                'Descripcion' => 'Vehículo en condiciones óptimas para el servicio'
            ],
            [
                'IdEstadoVehiculo' => 2,
                'Estado' => 'En Mantenimiento',
                'Descripcion' => 'Vehículo en proceso de mantenimiento preventivo o correctivo'
            ],
            [
                'IdEstadoVehiculo' => 3,
                'Estado' => 'Fuera de Servicio',
                'Descripcion' => 'Vehículo no disponible para el servicio por averías o problemas graves'
            ],
            [
                'IdEstadoVehiculo' => 4,
                'Estado' => 'En Reparación',
                'Descripcion' => 'Vehículo en proceso de reparación por daños o averías'
            ],
            [
                'IdEstadoVehiculo' => 5,
                'Estado' => 'Reservado',
                'Descripcion' => 'Vehículo reservado para uso específico o autoridad superior'
            ]
        ];

        foreach ($estados as $estado) {
            EstadoVehiculo::updateOrCreate(
                ['IdEstadoVehiculo' => $estado['IdEstadoVehiculo']],
                $estado
            );
        }
    }
}
