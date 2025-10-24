<?php

namespace Database\Factories;

use App\Models\Docente;
use App\Models\Estudiante;
use App\Models\Periodo;
use App\Models\AsignacionDocentesEstudiantes;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\AsignacionDocentesEstudiantes>
 */
class AsignacionDocentesEstudiantesFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        do {
            $docente_id = Docente::inRandomOrder()->first()->id;
            $estudiante_id = Estudiante::inRandomOrder()->first()->id;
            $periodo_id = Periodo::inRandomOrder()->first()->id;

            // Verificar si ya existe una entrada con la misma combinación
            $exists = AsignacionDocentesEstudiantes::where('docente_id', $docente_id)
                        ->where('estudiante_id', $estudiante_id)
                        ->where('periodo_id', $periodo_id)
                        ->exists();
        } while ($exists);

        return [
            'docente_id' => $docente_id,
            'estudiante_id' => $estudiante_id,
            'periodo_id' => $periodo_id,
            'estado' => $this->faker->randomElement([1, 0]),
        ];
    }
}
