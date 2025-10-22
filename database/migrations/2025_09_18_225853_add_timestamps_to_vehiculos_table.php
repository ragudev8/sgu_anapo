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
            // Agregar campos adicionales para mejor gestión
            $table->decimal('consumo_promedio', 8, 2)->nullable()->after('Kilometro');
            $table->date('fecha_ultimo_mantenimiento')->nullable()->after('consumo_promedio');
            $table->date('fecha_proximo_mantenimiento')->nullable()->after('fecha_ultimo_mantenimiento');
            $table->string('numero_seguro', 50)->nullable()->after('fecha_proximo_mantenimiento');
            $table->date('vencimiento_seguro')->nullable()->after('numero_seguro');
            $table->string('numero_tarjeta_circulacion', 50)->nullable()->after('vencimiento_seguro');
            $table->date('vencimiento_tarjeta')->nullable()->after('numero_tarjeta_circulacion');
            $table->timestamps();

            // Agregar índices para mejorar performance
            $table->index('IdEstadoVehiculo');
            $table->index(['Tipo', 'IdEstadoVehiculo']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('vehiculos', function (Blueprint $table) {
            $table->dropColumn([
                'consumo_promedio',
                'fecha_ultimo_mantenimiento',
                'fecha_proximo_mantenimiento',
                'numero_seguro',
                'vencimiento_seguro',
                'numero_tarjeta_circulacion',
                'vencimiento_tarjeta',
                'created_at',
                'updated_at'
            ]);
            $table->dropIndex(['vehiculos_idestadovehiculo_index']);
            $table->dropIndex(['vehiculos_tipo_idestadovehiculo_index']);
        });
    }
};
