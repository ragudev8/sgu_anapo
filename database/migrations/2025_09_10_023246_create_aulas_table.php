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
        Schema::create('aulas', function (Blueprint $table) {
            $table->id();
            $table->string('codigo', 20)->unique();
            $table->string('nombre', 100);
            $table->integer('capacidad');
            $table->enum('tipo', ['aula', 'laboratorio', 'auditorio', 'biblioteca'])->default('aula');
            $table->string('edificio', 50)->nullable();
            $table->integer('piso')->nullable();
            $table->text('recursos')->nullable(); // proyector, computadoras, etc
            $table->boolean('estado')->default(1);
            $table->unsignedBigInteger('instituto_id');
            
            // Campos de auditoría
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->unsignedBigInteger('deleted_by')->nullable();
            $table->string('ip_creacion')->nullable();
            $table->string('ip_modificacion')->nullable();
            $table->softDeletes();
            $table->timestamps();
            
            // Foreign keys
            $table->foreign('instituto_id')->references('id')->on('instituto')->onDelete('cascade');
            
            // Indices
            $table->index(['estado', 'tipo']);
            $table->index(['edificio', 'piso']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('aulas');
    }
};
