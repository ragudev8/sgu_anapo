<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Departamento extends Model
{
    protected $table = 'departamentos';

    protected $primaryKey = 'id';

    public $timestamps = false;

    protected $fillable = [
        'nombre',
        'descripcion',
        'activo'
    ];

    protected $casts = [
        'activo' => 'boolean',
    ];

    /**
     * Relación con registros de entrada
     */
    public function registrosEntrada()
    {
        return $this->hasMany(NuevoRegistroEntrada::class, 'IdDepartamento', 'id');
    }
}