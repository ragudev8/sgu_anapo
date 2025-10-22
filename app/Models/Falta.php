<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Falta extends Model
{
    use HasFactory;
    
    protected $table = 'faltas';
    
    protected $fillable = [
        'tipo_id',
        'nofalta',
        'descripcion',
        'sancion',
        'demerito',
    ];
    
    protected $casts = [
        'tipo_id' => 'integer',
        'nofalta' => 'integer',
        'demerito' => 'integer',
    ];
    
    // Relación con tipo de falta
    public function tipoFalta()
    {
        return $this->belongsTo(TipoFalta::class, 'tipo_id');
    }
    
    // Scopes para filtros
    public function scopePorTipo($query, $tipoId)
    {
        return $query->where('tipo_id', $tipoId);
    }
    
    public function scopePorDescripcion($query, $descripcion)
    {
        return $query->where('descripcion', 'like', "%{$descripcion}%");
    }
    
    public function scopePorDemerito($query, $demerito)
    {
        return $query->where('demerito', $demerito);
    }
    
    public function scopePorRangoDemerito($query, $min, $max)
    {
        return $query->whereBetween('demerito', [$min, $max]);
    }
    
    // Scope para búsqueda general
    public function scopeBuscar($query, $termino)
    {
        return $query->where(function($q) use ($termino) {
            $q->where('descripcion', 'like', "%{$termino}%")
              ->orWhere('sancion', 'like', "%{$termino}%")
              ->orWhere('nofalta', 'like', "%{$termino}%");
        });
    }
    
    // Clasificación por gravedad
    public function scopeLeves($query)
    {
        return $query->where('tipo_id', 1);
    }
    
    public function scopeGraves($query)
    {
        return $query->where('tipo_id', 2);
    }
    
    public function scopeMuyGraves($query)
    {
        return $query->where('tipo_id', 3);
    }
}