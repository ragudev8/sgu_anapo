<?php

namespace Database\Seeders;

use App\Models\AsignaturaEstudiante;
use Illuminate\Database\Seeder;

class AsignaturaEstudianteSeeder extends Seeder
{
    public function run()
    {
        // Crear 10 asignaturas estudiantes aleatorias
        AsignaturaEstudiante::factory()->count(10)->create();
    }
}
