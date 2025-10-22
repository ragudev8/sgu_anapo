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
        Schema::create('meritos', function (Blueprint $table) {
            $table->id('IdMerito');
            $table->string('IdCadete');
            $table->text('Accion');
            $table->string('Manual')->nullable();
            $table->integer('Cantidad');
            $table->string('NombreOficial');
            $table->year('Anio');
            $table->timestamps();
            
            // Índices para mejorar rendimiento
            $table->index('IdCadete');
            $table->index('Anio');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('meritos');
    }
};
