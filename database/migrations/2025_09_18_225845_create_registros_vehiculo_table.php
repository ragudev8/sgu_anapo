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
        Schema::create('registros_vehiculo', function (Blueprint $table) {
            $table->id('id_reporte');
            $table->integer('kilometraje_nuevo');
            $table->dateTime('hora_fecha');
            $table->text('observacion')->nullable();
            $table->string('placa', 10);
            $table->string('id_cadete', 20);
            $table->integer('id_departamento')->nullable();
            $table->integer('id_estado')->nullable();
            $table->string('conductor', 50)->nullable();
            $table->enum('tipo_registro', ['salida', 'entrada'])->default('entrada');
            $table->foreignId('registrado_por')->constrained('users')->onDelete('cascade');
            $table->timestamps();

            // Índices para optimizar búsquedas
            $table->index('placa');
            $table->index('id_cadete');
            $table->index(['hora_fecha', 'tipo_registro']);
            $table->index('registrado_por');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('registros_vehiculo');
    }
};
