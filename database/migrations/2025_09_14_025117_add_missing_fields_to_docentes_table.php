<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('docentes', function (Blueprint $table) {
            // Información personal adicional
            $table->enum('estado_civil', ['Soltero', 'Casado', 'Divorciado', 'Viudo', 'Unión Libre'])->nullable()->after('residencia');
            $table->text('direccion')->nullable()->after('estado_civil');
            
            // Información académica
            $table->string('grado_academico_alto')->nullable()->after('especialidad'); // Licenciatura, Maestría, Doctorado, etc.
            $table->string('pais_grado_academico')->nullable()->after('grado_academico_alto');
            $table->json('grados_imparte_clase')->nullable()->after('pais_grado_academico'); // JSON array de grados académicos
            
            // Experiencia profesional específica
            $table->integer('experiencia_nes_anos')->default(0)->after('anos_experiencia'); // Experiencia en NES (años)
            $table->string('numero_colegiacion')->nullable()->after('experiencia_nes_anos');
            
            // Documentos
            $table->string('hoja_vida_pdf')->nullable()->after('numero_colegiacion'); // Ruta del archivo PDF
            
            // Información académica institucional
            $table->string('facultad')->nullable()->after('departamento');
            
            // Información bancaria adicional (ya existe banco y numero_cuenta en migración anterior)
            $table->string('tipo_cuenta', 50)->nullable()->after('numero_cuenta'); // Ahorro, Corriente, etc.
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('docentes', function (Blueprint $table) {
            $table->dropColumn([
                'estado_civil', 'direccion', 'grado_academico_alto', 'pais_grado_academico', 
                'grados_imparte_clase', 'experiencia_nes_anos', 'numero_colegiacion', 
                'hoja_vida_pdf', 'facultad', 'tipo_cuenta'
            ]);
        });
    }
};
