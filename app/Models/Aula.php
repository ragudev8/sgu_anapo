<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Aula extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'codigo',
        'nombre',
        'capacidad',
        'tipo',
        'edificio',
        'piso',
        'recursos',
        'estado',
        'instituto_id',
        'created_by',
        'updated_by',
        'deleted_by',
        'ip_creacion',
        'ip_modificacion',
    ];

    protected $casts = [
        'estado' => 'boolean',
        'piso' => 'integer',
        'capacidad' => 'integer',
        'recursos' => 'array',
    ];

    // Relaciones
    public function instituto()
    {
        return $this->belongsTo(Instituto::class);
    }

    public function horarios()
    {
        return $this->hasMany(Horario::class);
    }

    // Scopes
    public function scopeActivas($query)
    {
        return $query->where('estado', true);
    }

    public function scopePorTipo($query, $tipo)
    {
        return $query->where('tipo', $tipo);
    }

    public function scopeConCapacidad($query, $minCapacidad)
    {
        return $query->where('capacidad', '>=', $minCapacidad);
    }

    // Accessors
    public function getRecursosListaAttribute()
    {
        return is_array($this->recursos) ? implode(', ', $this->recursos) : $this->recursos;
    }

    public function getUbicacionCompletaAttribute()
    {
        return $this->edificio . ($this->piso ? " - Piso {$this->piso}" : '');
    }
}