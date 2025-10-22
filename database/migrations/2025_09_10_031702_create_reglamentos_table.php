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
        // Tabla de categorías de reglamentos
        Schema::create('categorias_reglamento', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 100);
            $table->text('descripcion')->nullable();
            $table->string('icono', 50)->default('fas fa-book');
            $table->string('color', 20)->default('primary');
            $table->integer('orden')->default(0);
            $table->boolean('activo')->default(true);
            $table->timestamps();
        });

        // Tabla principal de reglamentos
        Schema::create('reglamentos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('categoria_id')->constrained('categorias_reglamento');
            $table->string('titulo', 200);
            $table->string('codigo', 20)->unique(); // Ej: REG-001
            $table->text('resumen')->nullable();
            $table->longText('contenido');
            $table->string('archivo_pdf', 255)->nullable(); // Ruta al PDF si existe
            $table->date('fecha_publicacion');
            $table->date('fecha_vigencia')->nullable();
            $table->string('version', 10)->default('1.0');
            $table->enum('estado', ['Borrador', 'Publicado', 'Archivado'])->default('Publicado');
            $table->string('tags', 500)->nullable(); // Tags separados por comas
            $table->integer('visualizaciones')->default(0);
            $table->boolean('destacado')->default(false);
            $table->timestamps();

            // Índices para optimización
            $table->index('codigo');
            $table->index('estado');
            $table->index('destacado');
            $table->index('fecha_publicacion');
        });

        // Tabla de artículos dentro de cada reglamento
        Schema::create('articulos_reglamento', function (Blueprint $table) {
            $table->id();
            $table->foreignId('reglamento_id')->constrained('reglamentos')->onDelete('cascade');
            $table->string('numero_articulo', 20); // Ej: Art. 1, Art. 2.1
            $table->string('titulo', 200)->nullable();
            $table->longText('contenido');
            $table->integer('orden')->default(0);
            $table->timestamps();

            // Índices
            $table->index('reglamento_id');
            $table->index('orden');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('articulos_reglamento');
        Schema::dropIfExists('reglamentos');
        Schema::dropIfExists('categorias_reglamento');
    }
};
