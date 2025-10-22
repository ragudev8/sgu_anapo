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
        Schema::create('meritos_demeritos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('otorgado_por')->constrained('users');
            $table->enum('tipo', ['Merito', 'Demerito']);
            $table->string('titulo', 200);
            $table->text('descripcion');
            $table->date('fecha');
            $table->integer('puntos')->default(1);
            $table->string('categoria', 50)->nullable();
            $table->enum('gravedad', ['Leve', 'Moderada', 'Grave', 'Muy Grave'])->nullable();
            $table->text('observaciones')->nullable();
            $table->boolean('activo')->default(true);
            $table->timestamps();

            // Índices
            $table->index('user_id');
            $table->index('tipo');
            $table->index('fecha');
            $table->index('categoria');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('meritos_demeritos');
    }
};
