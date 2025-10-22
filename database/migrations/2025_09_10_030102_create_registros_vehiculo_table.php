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
            $table->id('IdRegistro');
            $table->string('Placa', 10);
            $table->foreign('Placa')->references('Placa')->on('vehiculos');
            $table->foreignId('IdUsuario')->constrained('users', 'id');
            $table->date('FechaSalida');
            $table->time('HoraSalida');
            $table->date('FechaEntrada')->nullable();
            $table->time('HoraEntrada')->nullable();
            $table->integer('KilometrajeInicial');
            $table->integer('KilometrajeFinal')->nullable();
            $table->string('Destino', 200);
            $table->string('Motivo', 200);
            $table->text('Observaciones')->nullable();
            $table->string('CombustibleInicial', 20)->nullable();
            $table->string('CombustibleFinal', 20)->nullable();
            $table->string('EstadoVehiculo', 100)->nullable();
            $table->boolean('Completado')->default(false);
            $table->timestamps();

            // Índices
            $table->index('Placa');
            $table->index('IdUsuario');
            $table->index('FechaSalida');
            $table->index('Completado');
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
