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
        Schema::create('demeritos', function (Blueprint $table) {
            $table->id('IdDesmerito');
            $table->string('IdCadete');
            $table->text('Falta');
            $table->string('Articulo')->nullable();
            $table->integer('Cantidad');
            $table->integer('HorasEjercicio')->default(0);
            $table->enum('CumplioSancion', ['Si', 'No', 'Pendiente'])->default('Pendiente');
            $table->string('NombreOficial');
            $table->year('Anio');
            $table->timestamps();
            
            // Índices para mejorar rendimiento
            $table->index('IdCadete');
            $table->index('Anio');
            $table->index('CumplioSancion');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('demeritos');
    }
};
