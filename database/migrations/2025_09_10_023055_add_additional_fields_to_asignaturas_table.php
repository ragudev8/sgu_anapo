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
        Schema::table('asignaturas', function (Blueprint $table) {
            // Información académica detallada
            $table->integer('semestre')->nullable()->after('creditos'); // 1-8
            $table->enum('modalidad', ['presencial', 'virtual', 'mixta'])->default('presencial')->after('semestre');
            $table->integer('horas_teoricas')->default(0)->after('horas');
            $table->integer('horas_practicas')->default(0)->after('horas_teoricas');
            $table->decimal('creditos_teoricos', 3, 1)->default(0)->after('horas_practicas');
            $table->decimal('creditos_practicos', 3, 1)->default(0)->after('creditos_teoricos');
            
            // Contenido académico
            $table->text('objetivos')->nullable()->after('descripcion');
            $table->text('contenido_programatico')->nullable()->after('objetivos');
            $table->text('bibliografia')->nullable()->after('contenido_programatico');
            
            // Configuración de cupos
            $table->integer('cupo_maximo')->default(30)->after('bibliografia');
            $table->integer('cupo_minimo')->default(5)->after('cupo_maximo');
            
            // Características especiales
            $table->boolean('es_electiva')->default(false)->after('cupo_minimo');
            $table->boolean('es_practica')->default(false)->after('es_electiva');
            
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
        Schema::table('asignaturas', function (Blueprint $table) {
            $table->dropColumn([
                'semestre', 'modalidad', 'horas_teoricas', 'horas_practicas',
                'creditos_teoricos', 'creditos_practicos', 'objetivos',
                'contenido_programatico', 'bibliografia', 'cupo_maximo',
                'cupo_minimo', 'es_electiva', 'es_practica',
                'ip_creacion', 'ip_modificacion'
            ]);
        });
    }
};
