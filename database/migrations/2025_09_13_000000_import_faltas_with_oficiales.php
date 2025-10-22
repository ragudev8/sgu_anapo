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
        // Faltas adicionales que contienen la palabra "oficiales" o "oficial"
        $faltas = [
            // FALTAS LEVES (tipo_id = 1)
            [43, 1, 43, 'No mandar atención al entrar o salir de un local (o donde corresponda hacerlo) un Superior, Oficial, Catedrático o Cadete antiguo.', '1 hora de ejercicio físico supervisado', 2],
            [106, 1, 106, 'No bracear bien en ceremonias oficiales y desfiles.', '3 horas supervisadas de paso redoblado con equipo completo.', 10],
            [107, 1, 107, 'No llevar la vista al frente en ceremonias oficiales y desfiles.', '3 horas supervisadas de paso redoblado con equipo completo.', 10],
            [108, 1, 108, 'No alinearse en ceremonias oficiales y desfiles.', '3 horas supervisadas de paso redoblado con equipo completo.', 10],
            [109, 1, 109, 'Hablar en formación en ceremonias oficiales y desfiles.', '3 horas supervisadas de paso redoblado con equipo completo.', 10],
            [110, 1, 110, 'Dejar caer el fusil en ceremonias oficiales.', '4 horas supervisadas caminata con equipo completo dentro de la ANAPO.', 20],
            [111, 1, 111, 'Marchar con desgano en ceremonias oficiales y desfiles.', '4 horas supervisadas de paso redoblado con equipo completo.', 10],
            [112, 1, 112, 'Mostrar apatía o desinterés en ceremonias oficiales y desfiles.', '4 horas supervisadas de caminata con equipo completo dentro de la ANAPO.', 10],
            
            // FALTAS GRAVES (tipo_id = 2)
            [130, 2, 15, 'Empleo de palabras, gestos o actitudes no acorde con la cortesía y disciplina policial siempre que no lo haga de forma directa faltándole el respeto a un Superior, Oficial, Catedrático u otra persona.', 'Suspensión Severa: 30 días.', 45],
            [178, 2, 60, 'Amenazar, o agredir de palabras u obra a compañeros, subalternos, oficial o personal auxiliar, sus parientes dentro del 2º grado de afinidad y 4to grado de consanguinidad, dentro y fuera del Campus Universitario ANAPO.', 'Suspensión Severa: 30 días.', 45],
            [179, 2, 61, 'Bailar con una señorita o caballero cadete subalterno o superior, oficial o del personal auxiliar.', 'Suspensión Severa: 30 días.', 45],
            [202, 2, 83, 'Entablar relaciones amorosas o noviazgo con Oficiales, Sub-Oficiales, Personal de la Escala Básica, entre Compañeros, superiores y subalternos, Docentes, Personal Auxiliar dentro y fuera del Campus Universitario ANAPO.', 'Suspensión Severa: 30 días', 45],
            [208, 2, 89, 'Influenciar a cualquier oficial de la ANAPO, para favorecer situaciones personales.', 'Suspensión Severa: 30 días', 45],
            [213, 2, 93, 'No solicitar permiso al oficial de servicio para entregar y/o recibir servicio.', 'Suspensión severa 30 días', 45],
        ];

        foreach ($faltas as $falta) {
            // Usar insertOrIgnore para evitar duplicados
            DB::table('faltas')->insertOrIgnore([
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
        // Eliminar las faltas específicas importadas
        DB::table('faltas')->whereIn('id', [43, 106, 107, 108, 109, 110, 111, 112, 130, 178, 179, 202, 208, 213])->delete();
    }
};