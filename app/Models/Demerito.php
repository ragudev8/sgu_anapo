<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Demerito extends Model
{
    use HasFactory;
    
    protected $table = 'demeritos';
    
    protected $primaryKey = 'IdDesmerito';
    
    protected $fillable = [
        'IdCadete',
        'Falta',
        'Articulo',
        'Cantidad',
        'HorasEjercicio',
        'CumplioSancion',
        'NombreOficial',
        'Anio',
    ];
    
    protected $casts = [
        'Anio' => 'integer',
        'Cantidad' => 'integer',
        'HorasEjercicio' => 'integer',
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
    
    public function scopePendientes($query)
    {
        return $query->where('CumplioSancion', 'Pendiente');
    }
    
    public function scopeCumplidas($query)
    {
        return $query->where('CumplioSancion', 'Si');
    }
    
    // Clasificación por gravedad basada en cantidad de deméritos
    public function scopeLeves($query)
    {
        return $query->where('Cantidad', '<=', 5);
    }
    
    public function scopeGraves($query)
    {
        return $query->whereBetween('Cantidad', [6, 15]);
    }
    
    public function scopeMuyGraves($query)
    {
        return $query->where('Cantidad', '>', 15);
    }
    
    // Relación con cadetes (usuarios)
    public function cadete()
    {
        return $this->belongsTo(\App\Models\User::class, 'IdCadete', 'identidad');
    }
}
