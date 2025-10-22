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
        Schema::create('oficiales', function (Blueprint $table) {
            $table->id();
            $table->string('codigo');
            $table->string('foto');
            $table->string('dni');
            $table->string('nombre');
            $table->string('segundo_nombre')->nullable();
            $table->string('apellido');
            $table->string('segundo_apellido')->nullable();
            $table->string('sexo');
            $table->date('fecha_nacimiento');
            $table->string('residencia');
            $table->enum('estado_civil', ['Soltero', 'Casado', 'Divorciado', 'Viudo', 'Unión Libre'])->nullable();
            $table->text('direccion')->nullable();
            $table->date('fecha_ingreso');
            $table->string('telefono');
            $table->string('correo');
            $table->boolean('estado')->default(1);
            
            // Información académica y profesional
            $table->string('nivel_academico')->nullable(); // licenciatura, maestría, doctorado
            $table->string('especialidad')->nullable();
            $table->string('grado_academico_alto')->nullable(); // Licenciatura, Maestría, Doctorado, etc.
            $table->string('pais_grado_academico')->nullable();
            $table->json('grados_imparte_clase')->nullable(); // JSON array de grados académicos
            $table->text('experiencia_profesional')->nullable();
            $table->date('fecha_contratacion')->nullable();
            $table->enum('tipo_contrato', ['fijo', 'temporal', 'por_horas'])->default('fijo');
            $table->decimal('salario', 10, 2)->nullable();
            $table->string('departamento')->nullable();
            $table->string('facultad')->nullable();
            $table->boolean('coordinador')->default(false);
            $table->text('certificaciones')->nullable();
            $table->integer('anos_experiencia')->default(0);
            $table->integer('experiencia_nes_anos')->default(0); // Experiencia en NES (años)
            $table->string('numero_colegiacion')->nullable();
            $table->string('hoja_vida_pdf')->nullable(); // Ruta del archivo PDF
            
            // Información bancaria
            $table->string('banco')->nullable();
            $table->string('numero_cuenta')->nullable();
            $table->string('tipo_cuenta', 50)->nullable(); // Ahorro, Corriente, etc.
            
            // Campos específicos para oficiales
            $table->string('rango')->nullable(); // Teniente, Capitán, Mayor, etc.
            $table->string('unidad_asignada')->nullable(); // Unidad donde está asignado
            $table->date('fecha_promocion')->nullable(); // Última fecha de promoción
            $table->string('especialidad_policial')->nullable(); // Especialidad dentro de la policía
            $table->text('condecoraciones')->nullable(); // Condecoraciones recibidas
            $table->enum('estado_servicio', ['Activo', 'Licencia', 'Suspendido', 'Retirado'])->default('Activo');
            
            // Referencias
            $table->unsignedBigInteger('user_id')->nullable();
            $table->foreign('user_id')
                ->references('id')
                ->on('users');
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->unsignedBigInteger('deleted_by')->nullable();
            
            // Campos de auditoría
            $table->string('ip_creacion')->nullable();
            $table->string('ip_modificacion')->nullable();
            
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('oficiales');
    }
};
