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
        Schema::create('faltas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tipo_id')->constrained('tipos_faltas');
            $table->integer('nofalta');
            $table->text('descripcion');
            $table->text('sancion');
            $table->integer('demerito');
            $table->timestamps();
            
            $table->index(['tipo_id']);
            $table->index(['demerito']);
        });

        // Insert sample data (first few records)
        $faltas = [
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
            
            // Faltas Graves (algunos ejemplos)
            [115, 2, 1, 'Negligencia o incumplimiento de una orden.', 'Suspensión Severa: 30 días', 45],
            [116, 2, 2, 'Reprobar una Asignatura Extracurricular', 'Suspensión Severa: 30 días', 45],
            [117, 2, 3, 'Contraer Infecciones de transmisión sexual y no reportarlas.', 'Suspensión Especial: 21 días.', 30],
            [118, 2, 4, 'No solventar sus deudas personales cuando fuere denunciado como moroso por sus compañeros dentro del Campus Universitario.', 'Suspensión Especial: 21 días.', 30],
            [119, 2, 5, 'Contraer deudas no autorizadas con particulares dentro y fuera del Campus Universitario.', 'Suspensión Severa: 30 días.', 45],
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
        Schema::dropIfExists('faltas');
    }
};