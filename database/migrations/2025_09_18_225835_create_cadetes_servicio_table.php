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
        Schema::create('cadetes_servicio', function (Blueprint $table) {
            $table->id();
            $table->string('id_cadete', 20);
            $table->string('nombre_cadete');
            $table->date('fecha_servicio');
            $table->time('hora_inicio');
            $table->time('hora_fin')->nullable();
            $table->enum('estado', ['activo', 'finalizado'])->default('activo');
            $table->text('observaciones')->nullable();
            $table->foreignId('asignado_por')->constrained('users')->onDelete('cascade');
            $table->timestamps();

            // Solo un cadete de servicio activo por día
            $table->unique(['fecha_servicio', 'estado']);
            $table->index(['fecha_servicio', 'estado']);
            $table->index('id_cadete');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cadetes_servicio');
    }
};
