<?php

namespace Database\Factories;

use App\Models\Asignatura;
use App\Models\AsignaturaDocente;
use App\Models\AsignaturaEstudiante;
use App\Models\Estudiante;
use App\Models\Periodo;
use Illuminate\Database\Eloquent\Factories\Factory;

class AsignaturaEstudianteFactory extends Factory
{
    protected $model = \App\Models\AsignaturaEstudiante::class;

    public function definition()
    {
        do {
            $asignatura_id = Asignatura::inRandomOrder()->first()->id;
            $estudiantes_id = Estudiante::inRandomOrder()->first()->id;
            $periodo_id = Periodo::inRandomOrder()->first()->id;

            // Verificar si ya existe una entrada con la misma combinación
            $exists = AsignaturaEstudiante::where('asignatura_id', $asignatura_id)
                        ->where('estudiantes_id', $estudiantes_id)
                        ->where('periodo_id', $periodo_id)
                        ->exists();
        } while ($exists);

        return [
            'asignatura_id' => $asignatura_id,
            'estudiantes_id' => $estudiantes_id,
            'periodo_id' => $periodo_id,
            'estado' => $this->faker->randomElement([1, 0]),
        ];
    }
    public function estudiante()
{
    return $this->belongsTo(Estudiante::class, 'estudiantes_id');
}

}
