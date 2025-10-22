<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Limpiar datos previos
        DB::table('faltas')->truncate();
        
        // Insertar todas las faltas del archivo SQL
        $faltas = [
            // FALTAS LEVES (tipo_id = 1)
            [1, 1, 1, 'No peinarse.', '1 hora de ejercicio físico supervisado', 1],
            [2, 1, 2, 'Uñas sucias, largas y pintadas con otro color que no sea el transparente.', '1 hora de ejercicio físico supervisado', 1],
            [3, 1, 3, 'Usar en el cabello ganchos que no sean de color negro.', '1 hora de ejercicio físico supervisado', 1],
            [4, 1, 4, 'Usar calcetines, medias y calcetas no autorizadas.', '1 hora de ejercicio físico supervisado', 2],
            [5, 1, 5, 'No practicar el aseo bucal diariamente por lo menos tres (3) veces al día.', '1 hora de ejercicio físico supervisado', 2],
            [6, 1, 6, 'No afeitarse.', '1 hora de ejercicio físico supervisado', 2],
            [7, 1, 7, 'Presentar sucio en las orejas.', '1 hora de ejercicio físico supervisado', 2],
            [8, 1, 8, 'No portar correctamente el uniforme y sus respectivas insignias.', '2 horas de ejercicio físico supervisado', 3],
            [9, 1, 9, 'Zapatos sucios o mal amarrados.', '1 hora de ejercicio físico supervisado', 1],
            [10, 1, 10, 'Hebilla sucia o mal alineada.', '1 hora de ejercicio físico supervisado', 1],
            [11, 1, 11, 'Hebilla o faja no autorizada.', '1 hora de ejercicio físico supervisado', 1],
            [12, 1, 12, 'No llevar fichero o llevarlo sin que sea el propio.', '2 horas de ejercicio físico supervisado', 3],
            [13, 1, 13, 'Usar camisas sin la botonadura.', '1 hora de ejercicio físico supervisado', 1],
            [14, 1, 14, 'Andar el uniforme o ropa civil desabotonada.', '2 horas de ejercicio físico supervisado', 3],
            [15, 1, 15, 'Botones metálicos sucios o no autorizados.', '1 hora de ejercicio físico supervisado', 1],
            [16, 1, 16, 'Uniforme roto, sucio o con ruedos mal hechos e hilos de otro color.', '1 hora de ejercicio físico supervisado', 2],
            [17, 1, 17, 'Cinturón sucio.', '1 hora de ejercicio físico supervisado', 1],
            [18, 1, 18, 'No usar correctamente la gorra, birrete, kepí o chako en campo libre o usarla bajo techo, dentro y fuera del Campus Universitario.', '3 horas de ejercicio físico supervisado', 5],
            [19, 1, 19, 'Corbata y prensa corbata, mal puesta.', '1 hora de ejercicio físico supervisado', 1],
            [20, 1, 20, 'Vestir incorrectamente la ropa civil (Traje, casual y deportiva).', '2 horas de ejercicio físico supervisado', 5],
            
            // FALTAS GRAVES (tipo_id = 2) - Algunas representativas
            [115, 2, 1, 'Negligencia o incumplimiento de una orden.', 'Suspensión Severa: 30 días', 45],
            [116, 2, 2, 'Reprobar una Asignatura Extracurricular', 'Suspensión Severa: 30 días', 45],
            [117, 2, 3, 'Contraer Infecciones de transmisión sexual y no reportarlas.', 'Suspensión Especial: 21 días.', 30],
            [118, 2, 4, 'No solventar sus deudas personales cuando fuere denunciado como moroso por sus compañeros dentro del Campus Universitario.', 'Suspensión Especial: 21 días.', 30],
            [119, 2, 5, 'Contraer deudas no autorizadas con particulares dentro y fuera del Campus Universitario.', 'Suspensión Severa: 30 días.', 45],
            [120, 2, 6, 'Hacer necesidades fisiológicas en lugares no destinados para este fin dentro y fuera de las instalaciones.', 'Suspensión Severa: 30 días.', 45],
            [121, 2, 7, 'Visitar dependencias del campus sin autorización.', 'Suspensión Especial: 21 días.', 30],
            [122, 2, 8, 'Salir de la ciudad capital sin autorización cuando se goce de franquicia ordinaria.', 'Suspensión Especial: 21 días.', 30],
            [123, 2, 9, 'Extralimitarse en el goce de un permiso especial por un término de 06 a 12 horas.', 'Suspensión Especial: 21 días.', 30],
            [124, 2, 10, 'Relacionarse con personal auxiliar y de seguridad interna, en actos fuera de servicio dentro y fuera del Campus Universitario ANAPO, sin justificar su relación.', 'Suspensión Especial: 21 días.', 30],
        ];

        foreach ($faltas as $falta) {
            DB::table('faltas')->insert([
                'id' => $falta[0],
                'tipo_id' => $falta[1],
                'nofalta' => $falta[2],
                'descripcion' => $falta[3],
                'sancion' => $falta[4],
                'demerito' => $falta[5],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // No action needed
    }
};