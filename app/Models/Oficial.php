<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Oficial extends BaseModel
{
    use HasFactory;
    use SoftDeletes;
    
    protected $fillable = [
        'user_id',
        'codigo', 
        'dni', 
        'foto', 
        'nombre',
        'segundo_nombre', 
        'apellido',
        'segundo_apellido', 
        'fecha_nacimiento', 
        'residencia',
        'estado_civil',
        'direccion', 
        'sexo', 
        'telefono', 
        'correo', 
        'fecha_ingreso',
        'nivel_academico',
        'especialidad',
        'grado_academico_alto',
        'pais_grado_academico',
        'grados_imparte_clase',
        'experiencia_profesional',
        'fecha_contratacion',
        'tipo_contrato',
        'salario',
        'departamento',
        'facultad',
        'coordinador',
        'certificaciones',
        'anos_experiencia',
        'experiencia_nes_anos',
        'numero_colegiacion',
        'hoja_vida_pdf',
        'banco',
        'numero_cuenta',
        'tipo_cuenta',
        // Campos específicos para oficiales
        'rango',
        'unidad_asignada',
        'fecha_promocion',
        'especialidad_policial',
        'condecoraciones',
        'estado_servicio',
        'ip_creacion',
        'ip_modificacion',
        'created_by', 
        'deleted_by', 
        'updated_by'
    ];
    
    protected $table = 'oficiales';
    
    protected $casts = [
        'estado' => 'boolean',
        'coordinador' => 'boolean',
        'grados_imparte_clase' => 'array',
        'fecha_nacimiento' => 'date',
        'fecha_ingreso' => 'date',
        'fecha_contratacion' => 'date',
        'fecha_promocion' => 'date',
        'salario' => 'decimal:2',
        'anos_experiencia' => 'integer',
        'experiencia_nes_anos' => 'integer',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
