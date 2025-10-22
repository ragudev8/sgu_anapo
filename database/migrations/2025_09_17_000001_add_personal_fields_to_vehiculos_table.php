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
        Schema::table('vehiculos', function (Blueprint $table) {
            // Campos del responsable/personal
            $table->string('identidad', 20)->nullable()->after('Responsable');
            $table->string('nombre_completo', 150)->nullable()->after('identidad');
            $table->string('grado', 50)->nullable()->after('nombre_completo');
            $table->string('celular', 15)->nullable()->after('grado');
            $table->string('foto_perfil')->nullable()->after('celular');

            // Campo para foto del vehículo
            $table->string('foto_vehiculo')->nullable()->after('foto_perfil');

            // Los campos de tiempo ya existen como created_at y updated_at
            // numero_placa ya existe como Placa
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('vehiculos', function (Blueprint $table) {
            // Revertir cambios
            $table->dropColumn([
                'identidad',
                'nombre_completo',
                'grado',
                'celular',
                'foto_perfil',
                'foto_vehiculo'
            ]);
        });
    }
};