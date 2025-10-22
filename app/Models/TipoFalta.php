<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TipoFalta extends Model
{
    use HasFactory;
    
    protected $table = 'tipos_faltas';
    
    protected $fillable = [
        'nombre',
        'articulo',
    ];
    
    // Relación con faltas
    public function faltas()
    {
        return $this->hasMany(Falta::class, 'tipo_id');
    }
    
    // Scope para buscar por nombre
    public function scopePorNombre($query, $nombre)
    {
        return $query->where('nombre', 'like', "%{$nombre}%");
    }
}