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
        // Extender la tabla users existente con campos específicos para personal policial
        Schema::table('users', function (Blueprint $table) {
            $table->string('identidad', 20)->nullable()->unique()->after('email');
            $table->enum('sexo', ['M', 'F'])->nullable()->after('identidad');
            $table->integer('anio_policial')->nullable()->after('sexo');
            $table->string('rango_policial', 50)->nullable()->after('anio_policial');
            $table->date('fecha_ingreso')->nullable()->after('rango_policial');
            $table->date('fecha_nacimiento')->nullable()->after('fecha_ingreso');
            $table->string('telefono', 20)->nullable()->after('fecha_nacimiento');
            $table->text('direccion')->nullable()->after('telefono');
            $table->string('contacto_emergencia', 100)->nullable()->after('direccion');
            $table->string('telefono_emergencia', 20)->nullable()->after('contacto_emergencia');
            $table->enum('estado_usuario', ['Activo', 'Inactivo', 'Suspendido', 'Retirado'])->default('Activo')->after('telefono_emergencia');
        });

        // Crear tabla específica para perfiles de cadetes (extiende usuarios)
        Schema::create('perfiles_cadetes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->integer('nivel_formacion')->nullable();
            $table->string('especialidad', 100)->nullable();
            $table->decimal('nota_promedio', 5, 2)->nullable();
            $table->integer('faltas_leves')->default(0);
            $table->integer('faltas_graves')->default(0);
            $table->integer('meritos')->default(0);
            $table->integer('demeritos')->default(0);
            $table->text('observaciones')->nullable();
            $table->timestamps();

            // Índices
            $table->index('user_id');
            $table->index('nivel_formacion');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('perfiles_cadetes');
        
        // Remover columnas añadidas a la tabla users
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'identidad', 'sexo', 'anio_policial', 'rango_policial',
                'fecha_ingreso', 'fecha_nacimiento', 'telefono', 'direccion',
                'contacto_emergencia', 'telefono_emergencia', 'estado_usuario'
            ]);
        });
    }
};
