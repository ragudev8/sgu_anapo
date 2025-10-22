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
        Schema::table('docentes', function (Blueprint $table) {
            // Información personal adicional
            $table->string('segundo_nombre')->nullable()->after('nombre');
            $table->string('segundo_apellido')->nullable()->after('apellido');
            
            // Información profesional
            $table->string('nivel_academico')->nullable()->after('fecha_ingreso'); // licenciatura, maestría, doctorado
            $table->string('especialidad')->nullable()->after('nivel_academico');
            $table->text('experiencia_profesional')->nullable()->after('especialidad');
            $table->date('fecha_contratacion')->nullable()->after('experiencia_profesional');
            $table->enum('tipo_contrato', ['fijo', 'temporal', 'por_horas'])->default('fijo')->after('fecha_contratacion');
            $table->decimal('salario', 10, 2)->nullable()->after('tipo_contrato');
            $table->string('departamento')->nullable()->after('salario');
            $table->boolean('coordinador')->default(false)->after('departamento');
            $table->text('certificaciones')->nullable()->after('coordinador');
            $table->integer('anos_experiencia')->default(0)->after('certificaciones');
            
            // Información bancaria
            $table->string('banco')->nullable()->after('anos_experiencia');
            $table->string('numero_cuenta')->nullable()->after('banco');
            
            // Campos de auditoría
            $table->string('ip_creacion')->nullable()->after('created_at');
            $table->string('ip_modificacion')->nullable()->after('ip_creacion');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('docentes', function (Blueprint $table) {
            $table->dropColumn([
                'segundo_nombre', 'segundo_apellido', 'nivel_academico', 'especialidad',
                'experiencia_profesional', 'fecha_contratacion', 'tipo_contrato', 'salario',
                'departamento', 'coordinador', 'certificaciones', 'anos_experiencia',
                'banco', 'numero_cuenta', 'ip_creacion', 'ip_modificacion'
            ]);
        });
    }
};
