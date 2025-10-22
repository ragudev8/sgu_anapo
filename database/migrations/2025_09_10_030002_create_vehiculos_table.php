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
        // Crear tabla de estados de vehículo primero
        Schema::create('estados_vehiculo', function (Blueprint $table) {
            $table->id('IdEstadoVehiculo');
            $table->string('Estado', 50)->unique();
            $table->text('Descripcion')->nullable();
            $table->boolean('Activo')->default(true);
            $table->timestamps();
        });

        // Insertar estados básicos
        DB::table('estados_vehiculo')->insert([
            ['Estado' => 'Operativo', 'Descripcion' => 'Vehículo en condiciones operativas', 'Activo' => true],
            ['Estado' => 'En Mantenimiento', 'Descripcion' => 'Vehículo en proceso de mantenimiento', 'Activo' => true],
            ['Estado' => 'Fuera de Servicio', 'Descripcion' => 'Vehículo no disponible para uso', 'Activo' => true],
            ['Estado' => 'En Reparación', 'Descripcion' => 'Vehículo en proceso de reparación', 'Activo' => true],
        ]);

        // Crear tabla principal de vehículos
        Schema::create('vehiculos', function (Blueprint $table) {
            $table->string('Placa', 10)->primary();
            $table->string('Marca', 50)->nullable();
            $table->string('Modelo', 50)->nullable();
            $table->string('Tipo', 25)->nullable();
            $table->year('Anio')->nullable();
            $table->string('Color', 30)->nullable();
            $table->string('Motor', 20)->nullable();
            $table->string('NumeroChasis', 50)->nullable();
            $table->string('Registro', 10)->nullable();
            $table->string('Equipo', 15)->nullable();
            $table->integer('Kilometro')->default(0);
            $table->string('Responsable', 100)->nullable();
            $table->text('Observacion')->nullable();
            $table->foreignId('IdEstadoVehiculo')->constrained('estados_vehiculo', 'IdEstadoVehiculo');
            $table->decimal('ConsumoPromedio', 8, 2)->nullable();
            $table->date('FechaUltimoMantenimiento')->nullable();
            $table->date('FechaProximoMantenimiento')->nullable();
            $table->string('NumeroSeguro', 50)->nullable();
            $table->date('VencimientoSeguro')->nullable();
            $table->string('NumeroTarjetaCirculacion', 50)->nullable();
            $table->date('VencimientoTarjeta')->nullable();
            $table->timestamps();

            // Índices para optimización
            $table->index('Marca');
            $table->index('Tipo');
            $table->index('IdEstadoVehiculo');
            $table->index('Responsable');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vehiculos');
        Schema::dropIfExists('estados_vehiculo');
    }
};
