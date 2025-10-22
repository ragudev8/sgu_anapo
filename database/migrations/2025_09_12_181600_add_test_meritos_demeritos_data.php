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
        // Insert test meritos
        DB::table('meritos')->insert([
            [
                'IdCadete' => '0801199012345',
                'Accion' => 'Excelente desempeño en formación académica',
                'Manual' => 'Manual de Disciplina Art. 15',
                'Cantidad' => 5,
                'NombreOficial' => 'Capitán Roberto Martínez',
                'Anio' => 2024,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'IdCadete' => '0801199054321',
                'Accion' => 'Acto heroico durante simulacro de rescate',
                'Manual' => 'Manual de Disciplina Art. 12',
                'Cantidad' => 10,
                'NombreOficial' => 'Mayor Ana Flores',
                'Anio' => 2024,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ]);

        // Insert test demeritos
        DB::table('demeritos')->insert([
            [
                'IdCadete' => '0801199012345',
                'Falta' => 'Llegada tardía a formación',
                'Articulo' => 'Art. 45 - Puntualidad',
                'Cantidad' => 3,
                'HorasEjercicio' => 2,
                'CumplioSancion' => 'Si',
                'NombreOficial' => 'Teniente José García',
                'Anio' => 2024,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'IdCadete' => '0801199098765',
                'Falta' => 'Uniforme incompleto durante inspección',
                'Articulo' => 'Art. 23 - Presentación Personal',
                'Cantidad' => 8,
                'HorasEjercicio' => 4,
                'CumplioSancion' => 'Pendiente',
                'NombreOficial' => 'Capitán Luis Hernández',
                'Anio' => 2024,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'IdCadete' => '0801199054321',
                'Falta' => 'Conducta inadecuada durante ejercicio',
                'Articulo' => 'Art. 67 - Disciplina',
                'Cantidad' => 18,
                'HorasEjercicio' => 10,
                'CumplioSancion' => 'No',
                'NombreOficial' => 'Mayor Carmen Sánchez',
                'Anio' => 2024,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Remove test data
        DB::table('meritos')->whereIn('IdCadete', [
            '0801199012345',
            '0801199054321', 
            '0801199098765'
        ])->delete();
        
        DB::table('demeritos')->whereIn('IdCadete', [
            '0801199012345',
            '0801199054321', 
            '0801199098765'
        ])->delete();
    }
};