<?php

namespace Database\Factories;

use App\Models\Estudiante;
use App\Models\Periodo;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Calificacion>
 */
class CalificacionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'promedio' => $this->faker->randomFloat(2, 0, 5),
            'observacion' => $this->faker->text(),
            'estudiante_id' => Estudiante::inRandomOrder()->first()->id,
            'periodo_id' => Periodo::inRandomOrder()->first()->id,
            'estado' => $this->faker->randomElement([1, 0]),
        ];
    }
}
