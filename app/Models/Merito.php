<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Merito extends Model
{
    use HasFactory;
    
    protected $table = 'meritos';
    
    protected $primaryKey = 'IdMerito';
    
    protected $fillable = [
        'IdCadete',
        'Accion',
        'Manual',
        'Cantidad',
        'NombreOficial',
        'Anio',
    ];
    
    protected $casts = [
        'Anio' => 'integer',
        'Cantidad' => 'integer',
    ];
    
    // Scopes para filtros
    public function scopePorCadete($query, $idCadete)
    {
        return $query->where('IdCadete', $idCadete);
    }
    
    public function scopePorAnio($query, $anio)
    {
        return $query->where('Anio', $anio);
    }
    
    public function scopePorOficial($query, $oficial)
    {
        return $query->where('NombreOficial', $oficial);
    }
    
    // Relación con cadetes (usuarios)
    public function cadete()
    {
        return $this->belongsTo(\App\Models\User::class, 'IdCadete', 'identidad');
    }
}
