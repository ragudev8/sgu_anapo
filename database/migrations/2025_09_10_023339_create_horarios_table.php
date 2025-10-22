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
        Schema::create('horarios', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('asignatura_docente_id');
            $table->unsignedBigInteger('aula_id');
            $table->enum('dia_semana', ['lunes', 'martes', 'miercoles', 'jueves', 'viernes', 'sabado']);
            $table->time('hora_inicio');
            $table->time('hora_fin');
            $table->unsignedBigInteger('periodo_id');
            $table->boolean('estado')->default(1);
            
            // Campos de auditoría
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->unsignedBigInteger('deleted_by')->nullable();
            $table->string('ip_creacion')->nullable();
            $table->string('ip_modificacion')->nullable();
            $table->softDeletes();
            $table->timestamps();
            
            // Foreign keys
            $table->foreign('asignatura_docente_id')->references('id')->on('asignaturadocentes')->onDelete('cascade');
            $table->foreign('aula_id')->references('id')->on('aulas')->onDelete('cascade');
            $table->foreign('periodo_id')->references('id')->on('periodos')->onDelete('cascade');
            
            // Indices
            $table->index(['periodo_id', 'dia_semana']);
            $table->index(['aula_id', 'dia_semana', 'hora_inicio']);
            $table->unique(['aula_id', 'dia_semana', 'hora_inicio', 'periodo_id'], 'unique_aula_horario');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('horarios');
    }
};
