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
        Schema::table('estudiantes', function (Blueprint $table) {
            // Información personal adicional
            $table->string('segundo_nombre')->nullable()->after('nombre');
            $table->string('segundo_apellido')->nullable()->after('apellido');
            $table->string('cedula_padre')->nullable()->after('dni');
            $table->string('cedula_madre')->nullable()->after('cedula_padre');
            $table->string('lugar_nacimiento')->nullable()->after('fecha_nacimiento');
            $table->string('nacionalidad')->default('dominicana')->after('lugar_nacimiento');
            $table->enum('estado_civil', ['soltero', 'casado', 'divorciado', 'viudo'])->default('soltero')->after('nacionalidad');
            $table->text('direccion_completa')->nullable()->after('residencia');
            $table->string('ciudad')->nullable()->after('direccion_completa');
            $table->string('provincia')->nullable()->after('ciudad');
            $table->string('telefono_emergencia')->nullable()->after('telefono');
            $table->string('contacto_emergencia')->nullable()->after('telefono_emergencia');
            
            // Información académica
            $table->string('nivel_educativo_previo')->nullable()->after('fecha_ingreso');
            $table->string('institucion_procedencia')->nullable()->after('nivel_educativo_previo');
            $table->decimal('promedio_bachillerato', 4, 2)->nullable()->after('institucion_procedencia');
            
            // Información médica y especial
            $table->string('tipo_sangre')->nullable()->after('promedio_bachillerato');
            $table->text('alergias_medicas')->nullable()->after('tipo_sangre');
            $table->text('condiciones_especiales')->nullable()->after('alergias_medicas');
            
            // Información de becas
            $table->boolean('beca')->default(false)->after('condiciones_especiales');
            $table->decimal('porcentaje_beca', 5, 2)->nullable()->after('beca');
            $table->string('tipo_beca')->nullable()->after('porcentaje_beca');
            
            // Campos de auditoría
            $table->string('ip_creacion')->nullable()->after('created_at');
            $table->string('ip_modificacion')->nullable()->after('ip_creacion');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('estudiantes', function (Blueprint $table) {
            $table->dropColumn([
                'segundo_nombre', 'segundo_apellido', 'cedula_padre', 'cedula_madre',
                'lugar_nacimiento', 'nacionalidad', 'estado_civil', 'direccion_completa',
                'ciudad', 'provincia', 'telefono_emergencia', 'contacto_emergencia',
                'nivel_educativo_previo', 'institucion_procedencia', 'promedio_bachillerato',
                'tipo_sangre', 'alergias_medicas', 'condiciones_especiales',
                'beca', 'porcentaje_beca', 'tipo_beca',
                'ip_creacion', 'ip_modificacion'
            ]);
        });
    }
};
